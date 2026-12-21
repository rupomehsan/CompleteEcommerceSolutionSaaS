<?php

namespace Modules\Management\SaaSManagement\PlatformAdmin\Controller;

use App\Http\Controllers\Controller as BaseController;
use App\Http\Middleware\IdentifyTenant;
use App\Tenancy\Billing;
use Illuminate\Http\Request;
use Modules\Management\SaaSManagement\PlatformAdmin\Database\Models\AuditLogModel as Audit;
use Modules\Management\SaaSManagement\Subscription\Database\Models\InvoiceModel as Invoice;

/** Platform admin: invoices and manual payment review. */
class InvoiceAdminController extends BaseController
{
    public function index(Request $request)
    {
        $invoices = Invoice::with(['tenant:id,name,slug', 'plan:id,name'])
            ->when($request->input('status'), fn ($q, $s) => $q->where('status', $s))
            ->when($request->boolean('needs_review'), fn ($q) => $q->where('status', 'unpaid')->whereNotNull('submitted_at'))
            ->when($request->input('tenant_id'), fn ($q, $t) => $q->where('tenant_id', $t))
            ->when($request->input('search'), fn ($q, $s) => $q->where(fn ($q) => $q
                ->where('invoice_number', 'like', "%{$s}%")
                ->orWhere('transaction_id', 'like', "%{$s}%")
                ->orWhere('payment_submission->transaction_id', 'like', "%{$s}%")
                ->orWhereHas('tenant', fn ($q) => $q->where('name', 'like', "%{$s}%"))))
            ->orderByRaw('CASE WHEN status = "unpaid" AND submitted_at IS NOT NULL THEN 0 ELSE 1 END')
            ->latest('id')
            ->paginate(min(100, max(1, (int) $request->input('limit', 10))));

        return entityResponse($invoices->toArray() + [
            'counts' => Invoice::selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status')
                ->put('review', Invoice::where('status', 'unpaid')->whereNotNull('submitted_at')->count()),
        ]);
    }

    public function markPaid(Request $request, int $id)
    {
        $data    = $request->validate(['transaction_id' => 'nullable|string|max:100', 'gateway' => 'nullable|string|max:30']);
        $invoice = Invoice::findOrFail($id);

        $trx = $data['transaction_id'] ?? ($invoice->payment_submission['transaction_id'] ?? null);
        if ($trx && Invoice::where('transaction_id', $trx)->where('id', '!=', $invoice->id)->exists()) {
            return messageResponse('এই Transaction ID আরেকটি ইনভয়েসে ব্যবহার হয়েছে।', [], 422, 'error');
        }

        try {
            $invoice = Billing::markPaid($invoice, $data['gateway'] ?? ($invoice->payment_submission['method'] ?? 'manual'), $trx);
        } catch (\RuntimeException $e) {
            return messageResponse($e->getMessage(), [], 422, 'error');
        }

        IdentifyTenant::forgetHost($invoice->tenant->primaryDomain());
        Audit::record($request->user('sanctum')->id, 'invoice.mark_paid', $invoice->tenant_id, ['invoice' => $invoice->invoice_number, 'transaction_id' => $trx]);

        return messageResponse('পেমেন্ট নিশ্চিত হয়েছে, শপ চালু', $invoice);
    }

    public function void(Request $request, int $id)
    {
        $invoice = Invoice::findOrFail($id);
        if ($invoice->status !== 'unpaid') {
            return messageResponse('শুধু unpaid ইনভয়েস বাতিল করা যায়।', [], 422, 'error');
        }

        $invoice->update(['status' => 'void', 'notes' => mb_substr((string) $request->input('reason', 'Voided by admin'), 0, 255)]);
        Audit::record($request->user('sanctum')->id, 'invoice.void', $invoice->tenant_id, ['invoice' => $invoice->invoice_number]);

        return messageResponse('ইনভয়েস বাতিল হয়েছে', $invoice);
    }
}
