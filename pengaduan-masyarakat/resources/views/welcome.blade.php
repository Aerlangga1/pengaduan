<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <script>
            // Redirect to login
            @guest
                window.location.href = "{{ route('login') }}";
            @else
                window.location.href = "{{ url('/dashboard') }}";
            @endguest
        </script>
    </head>
    <body class="font-sans antialiased dark:bg-black dark:text-white/50">
        <div class="min-h-screen bg-gradient-to-br from-zinc-900 via-slate-900 to-zinc-900 flex items-center justify-center">
            <p class="text-white text-lg">Redirecting...</p>
        </div>
    </body>
</html>
