<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studentská cestovka</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F4F7FC] font-sans text-slate-900">

    <header class="border-b border-slate-100 bg-white">
        <nav class="mx-auto flex h-16 max-w-6xl items-center justify-between px-6">
            <a href="/" class="flex items-center gap-3 font-bold">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-xl text-blue-600">✈</span>
                <span>Studentská cestovka</span>
            </a>

            <div class="hidden items-center gap-8 text-sm text-slate-600 md:flex">
                <a href="/prehled" class="hover:text-blue-600">Přehled</a>
                <a href="/destinace" class="hover:text-blue-600">Destinace</a>
                <a href="/moje-cesty" class="hover:text-blue-600">Moje cesty</a>
                <a href="/rozpocet" class="hover:text-blue-600">Rozpočet</a>
            </div>

            <div class="flex items-center gap-4 text-sm font-semibold">
                <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700">Přihlásit se</a>
                <a href="{{ route('register') }}"
                   class="rounded-lg bg-blue-600 px-4 py-2 text-white shadow-sm hover:bg-blue-700">
                    Registrovat
                </a>
            </div>
        </nav>
    </header>

    <main class="mx-auto flex max-w-4xl flex-col items-center px-6 pt-20 text-center sm:pt-24">
        <h1 class="text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl">
            Tvé cesty,<br>
            tvůj rozpočet,<br>
            <span class="text-blue-600">tvoje zážitky</span>
        </h1>

        <p class="mt-5 max-w-xl text-base leading-7 text-slate-600">
            Plánuj své výlety, objevuj nová místa a měj přehled o svém rozpočtu
            bez zbytečného stresu.
        </p>

        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="{{ route('register') }}"
               class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-md shadow-blue-600/20 hover:bg-blue-700">
                Začít zdarma
            </a>
            <a href="{{ route('login') }}"
               class="rounded-xl border border-blue-200 bg-white px-6 py-3 text-sm font-semibold text-blue-600 hover:bg-blue-50">
                Přihlásit se
            </a>
        </div>
    </main>

</body>
</html>
