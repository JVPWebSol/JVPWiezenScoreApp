<!DOCTYPE html>
<html lang="nl">
<head>
    
    <!-- PWA deploy -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#4A90E2">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js');
        }
    </script>


    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JVP Wiezen Score</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-white min-h-screen flex flex-col items-center justify-center p-6">

    <div class="max-w-2xl w-full text-center space-y-8">
        <div class="flex justify-center">
            <div class="bg-blue-600 p-4 rounded-2xl shadow-2xl shadow-blue-500/20 transform -rotate-6">
                <span class="text-4xl font-bold">♠️</span>
            </div>
        </div>

        <div class="space-y-4">
            <h1 class="text-5xl font-extrabold tracking-tight">
                JVP <span class="text-blue-500">Wiezen</span> Score
            </h1>
            <p class="text-slate-400 text-lg">
                Beheer je kleurenwiezen-avond met 5 spelers. <br>
                Eenvoudig, professioneel en volgens de regels.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-4 justify-center pt-8">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-8 py-4 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl transition-all shadow-lg">
                        Naar Dashboard
                    </a>
                @else
                    <a href="/login" class="px-8 py-4 bg-slate-800 hover:bg-slate-700 text-white font-bold rounded-xl border border-slate-700 transition-all">
                        Inloggen
                    </a>

                    @if (Route::has('register'))
                        <a href="/register" class="px-8 py-4 bg-white hover:bg-slate-100 text-slate-900 font-bold rounded-xl transition-all">
                            Registreren
                        </a>
                    @endif
                @endauth
            @endif
        </div>

        <footer class="pt-12 text-slate-500 text-sm">
            &copy; {{ date('Y') }} JVP Web Solutions - Gebouwd met Laravel & Tailwind
        </footer>
    </div>

</body>
</html>