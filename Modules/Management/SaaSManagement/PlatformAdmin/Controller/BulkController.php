<?php

namespace Modules\Management\SaaSManagement\PlatformAdmin\Controller;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Modules\Management\SaaSManagement\Plan\Database\Models\Model as Plan;
use Modules\Management\SaaSManagement\PlatformAdmin\Database\Models\AuditLogModel as Audit;
use Modules\Management\SaaSManagement\Subscription\Database\Models\InvoiceModel as Invoice;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

/**
 * "Bulk action" of the platform tables: POST {tenants|plans|invoices}/bulk {action, ids}.
 *
 * Each row goes through the same code as its single button, so the rules and the
 * audit log are identical. Rows the action does not fit are skipped, not failed.
 */
class BulkController extends BaseController
{
    public function tenants(Request $request, TenantAdminController $single)
    {
        return $this->each($request, Tenant::class, [
            'suspend'  => fn (Tenant $t) => !in_array($t->status, ['suspended', 'cancelled'], true) && $this->ok($single->suspend($request, $t->id)),
            // Never on a trial: "activate" would turn it into a paid shop
            'activate' => fn (Tenant $t) => $t->status === 'suspended' && $this->ok($single->activate($request, $t->id)),
        ]);
    }

    public function plans(Request $request)
    {
        $set = fn (bool $on) => function (Plan $plan) use ($request, $on) {
            if ($plan->is_active === $on) {
                return false;
            }
            $plan->update(['is_active' => $on]);
            Audit::record($request->user('sanctum')->id, 'plan.update', null, ['plan' => $plan->slug, 'on_sale' => $on]);

            return true;
        };

        return $this->each($request, Plan::class, ['sell' => $set(true), 'hide' => $set(false)]);
    }

    public function invoices(Request $request, InvoiceAdminController $single)
    {
        return $this->each($request, Invoice::class, [
            // Only payments the merchant has reported with a TrxID
            'mark-paid' => fn (Invoice $i) => $i->status === 'unpaid' && !empty($i->payment_submission['transaction_id'])
                && $this->ok($single->markPaid($request, $i->id)),
            'void'      => fn (Invoice $i) => $i->status === 'unpaid' && $this->ok($single->void($request, $i->id)),
        ]);
    }

    /** @param class-string<Model> $model @param array<string, callable(Model): bool> $actions */
    private function each(Request $request, string $model, array $actions)
    {
        $data = $request->validate([
            'action' => 'required|in:' . implode(',', array_keys($actions)),
            'ids'    => 'required|array|min:1|max:500',
            'ids.*'  => 'integer',
        ]);

        $ids  = array_unique($data['ids']);
        $done = 0;
        foreach ($ids as $id) {
            $row = $model::find($id);                    // fresh: an earlier row may have changed this one
            if ($row && $actions[$data['action']]($row)) {
                $done++;
            }
        }

        return messageResponse("$done done", ['done' => $done, 'skipped' => count($ids) - $done]);
    }

    private function ok($response): bool
    {
        return $response->getStatusCode() < 400;
    }
}
