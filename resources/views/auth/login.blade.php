<x-guest-layout>
    <div class="mb-7 text-center">
        <h1 class="mt-5 text-2xl font-bold text-slate-900">Přihlášení</h1>
        <p class="mt-2 text-sm text-slate-500">Vítej zpět! Přihlas se ke svému účtu.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">E-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   required autofocus autocomplete="username"
                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100">
            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Heslo</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100">
            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember"
                   class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
            Zapamatovat si mě
        </label>

        <button type="submit"
                class="w-full rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-md shadow-blue-600/20 transition hover:bg-blue-700">
            Přihlásit se
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        Ještě nemáš účet?
        <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-700">
            Zaregistruj se
        </a>
    </p>
</x-guest-layout>
