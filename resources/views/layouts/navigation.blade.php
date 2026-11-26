<header class="border-b border-slate-100 bg-white">
    <nav class="mx-auto flex h-16 max-w-6xl items-center justify-between px-6">
        <a href="/" class="flex items-center gap-3 font-bold text-slate-900">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-xl text-blue-600">✈</span>
            <span>Studentská cestovka</span>
        </a>

        <div class="hidden items-center gap-8 text-sm text-slate-600 md:flex">
            <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Přehled</a>
            <a href="/destinace" class="hover:text-blue-600">Destinace</a>
            <a href="{{ route('trips.index') }}" class="hover:text-blue-600">Moje cesty</a>
            <a href="/rozpocet" class="hover:text-blue-600">Rozpočet</a>
        </div>

        <div class="flex items-center gap-4 text-sm">
            @auth
                <span class="hidden text-slate-600 sm:inline">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="font-semibold text-blue-600 hover:text-blue-700">
                        Odhlásit se
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="font-semibold text-blue-600">Přihlásit se</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">
                    Registrovat
                </a>
            @endauth
        </div>
    </nav>
</header>
