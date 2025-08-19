<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Notification')</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 2rem; color: #333;">
    <div style="max-width: 600px; margin: auto; background: #fff; padding: 2rem; border-radius: 6px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
        <h1 style="color: #10b981;">{{ config('app.name') }}</h1>
        <hr style="border-color: #e5e7eb;">
        
        @yield('content')

        <hr style="margin-top: 2rem; border-color: #e5e7eb;">
        <p style="font-size: 12px; color: #999;">
            This is an automated email. Please do not reply.<br>
            &copy; {{ now()->year }} {{ config('app.name') }}
        </p>
    </div>
</body>
</html>
