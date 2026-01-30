<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <title>Self Order - {{ config('app.name', 'RESO Prime') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
        }

        /* Mobile container simulation */
        .mobile-container {
            max-width: 430px;
            /* Max width for standard large phones */
            margin: 0 auto;
            min-height: 100vh;
            background-color: #ffffff;
            position: relative;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body class="bg-gray-100 text-slate-800 antialiased selection:bg-orange-100 selection:text-orange-600">
    <div class="mobile-container flex flex-col">
        <!-- Main Content -->
        <main class="flex-1 flex flex-col relative w-full">
            {{ $slot }}
        </main>

        <!-- Sticky Bottom Bar Placement (if needed) -->
        @if (isset($bottomBar))
            <div class="fixed bottom-0 left-0 right-0 z-50">
                <div class="max-w-[430px] mx-auto w-full">
                    {{ $bottomBar }}
                </div>
            </div>
            <!-- Spacer to prevent content from being hidden behind bottom bar -->
            <div class="h-24"></div>
        @endif
    </div>
</body>

</html>