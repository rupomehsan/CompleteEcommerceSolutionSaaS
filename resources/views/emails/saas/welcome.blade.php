<!DOCTYPE html>
<html lang="bn">
<body style="font-family:Arial,sans-serif;color:#0f172a;line-height:1.6">
    <h2>স্বাগতম! {{ $tenant->name }} তৈরি হয়েছে 🎉</h2>
    <p>আপনার শপের ঠিকানা: <a href="{{ $shopUrl }}">{{ $shopUrl }}</a></p>
    <p>অ্যাডমিন প্যানেলে লগইন: <a href="{{ $adminUrl }}">{{ $adminUrl }}</a></p>
    @if($tenant->trial_ends_at)
        <p>আপনার ফ্রি ট্রায়াল চলবে {{ $tenant->trial_ends_at->format('d M Y') }} পর্যন্ত।</p>
    @endif
</body>
</html>
