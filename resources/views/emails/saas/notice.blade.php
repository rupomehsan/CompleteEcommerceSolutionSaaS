<!DOCTYPE html>
<html lang="bn">
<body style="font-family:Arial,sans-serif;color:#0f172a;line-height:1.6">
    <h2>{{ $heading }}</h2>
    <p>{!! nl2br(e($body)) !!}</p>
    @if($actionUrl)
        <p><a href="{{ $actionUrl }}" style="background:#0f766e;color:#fff;padding:10px 18px;border-radius:8px;text-decoration:none">{{ $actionText ?? 'খুলুন' }}</a></p>
    @endif
</body>
</html>
