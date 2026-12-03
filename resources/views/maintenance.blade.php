<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ setting('brand_name', 'Dream Trips Ireland') }} | Back soon</title>
    <style>
        :root { --green: #13301f; --orange: #a34700; --cream: #f6f1e7; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; background: var(--green); color: #fff; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; text-align: center; }
        main { max-width: 560px; }
        .logo { display: block; max-width: 220px; height: auto; margin: 0 auto 28px; }
        h1 { margin: 0 0 14px; font: 700 clamp(28px, 6vw, 40px)/1.15 Georgia, "Times New Roman", serif; letter-spacing: .5px; }
        p { margin: 0 0 12px; font-size: 18px; line-height: 1.6; color: #eee; }
        .contact { margin-top: 26px; padding: 18px 20px; background: var(--cream); color: #1b1b1b; border-radius: 6px; }
        .contact a { color: var(--orange); font-weight: 700; text-decoration: none; }
        .contact a:hover, .contact a:focus-visible { text-decoration: underline; }
    </style>
</head>
<body>
<main>
    @if (setting('logo'))<img class="logo" src="{{ img_url(setting('logo')) }}" alt="{{ setting('brand_name', 'Dream Trips Ireland') }}">@endif
    <h1>We'll be back soon</h1>
    <p>{{ setting('maintenance_message') ?: 'Our website is having a short update. Please check back shortly.' }}</p>
    <div class="contact">
        Need help planning your trip right now?<br>
        @if (setting('phone'))Call <a href="{{ phone_href() }}">{{ setting('phone') }}</a>@endif
        @if (setting('phone') && setting('email')) or @endif
        @if (setting('email'))email <a href="mailto:{{ setting('email') }}">{{ setting('email') }}</a>@endif
    </div>
</main>
</body>
</html>
