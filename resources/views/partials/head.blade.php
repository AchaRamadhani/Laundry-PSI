<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>
    {{ filled($title ?? null) ? $title.' - '.config('app.name', 'Laravel') : config('app.name', 'Laravel') }}
</title>

<link rel="icon" href="{{ asset('images/logo-g-laundry.png') }}" type="image/png">
<link rel="apple-touch-icon" href="{{ asset('images/logo-g-laundry.png') }}">
<link rel="stylesheet" href="{{ asset('css/typography.css') }}?v={{ filemtime(public_path('css/typography.css')) }}">

@fonts

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance
<script src="{{ asset('js/localized-validation.js') }}?v={{ filemtime(public_path('js/localized-validation.js')) }}" defer></script>
