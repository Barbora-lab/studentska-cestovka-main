<x-app-layout>


    <main class="min-h-screen bg-[#F4F7FC] py-8">
        <div class="mx-auto max-w-5xl space-y-5 px-4 sm:px-6 lg:px-8">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Moje cestování</h1>
                <p class="mt-1 text-sm text-slate-500">Tvůj cestovní přehled</p>
            </div>
            <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Můj rozpočet</p>
                    <p class="mt-1 text-xl font-bold text-slate-900">
                        {{ number_format($totalBudget, 0, ',', ' ') }} Kč
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Plánované cesty</p>
                    <p class="mt-1 text-xl font-bold text-slate-900">{{ $plannedTrips->count() }}</p>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Splněné cíle</p>
                    <p class="mt-1 text-xl font-bold text-slate-900">{{ $completedCount }}</p>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Zbývající rozpočet</p>
                    <p class="mt-1 text-xl font-bold {{ $remainingBudget >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                        {{ number_format($remainingBudget, 0, ',', ' ') }} Kč
                    </p>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                <div class="mb-5 flex items-center justify-between">
                    <h3 class="font-bold text-slate-900">Moje plánované cesty</h3>
                    <a href="{{ route('trips.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                        Zobrazit všechny →
                    </a>
                </div>

                <div class="space-y-3">
                    @forelse ($plannedTrips as $trip)
                        <a href="{{ route('trips.show', $trip) }}"
                           class="flex items-center justify-between rounded-xl bg-slate-50 p-4 transition hover:bg-blue-50">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $trip->destination }}</p>
                                <p class="mt-1 text-sm text-slate-500">
                                    {{ $trip->title }} · {{ number_format($trip->budget_limit, 0, ',', ' ') }} Kč
                                </p>
                                <p class="text-xs text-slate-400">
                                    {{ \Carbon\Carbon::parse($trip->start_date)->format('j. n. Y') }}
                                    – {{ \Carbon\Carbon::parse($trip->end_date)->format('j. n. Y') }}
                                </p>
                            </div>
                            <span class="text-slate-400">›</span>
                        </a>
                    @empty
                        <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">
                            Zatím nemáš naplánovanou žádnou cestu.
                        </p>
                    @endforelse
                </div>

                <a href="{{ route('trips.index') }}"
                   class="mt-4 flex items-center justify-between rounded-xl border border-blue-100 bg-blue-50/60 p-4">
                    <div>
                        <p class="font-semibold text-slate-900">Chceš přidat vlastní cestu?</p>
                        <p class="mt-1 text-sm text-slate-500">Přidej výlet a nastav mu termín a rozpočet.</p>
                    </div>
                    <span class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">
                        Přidat cestu
                    </span>
                </a>
            </section>

        </div>
    </main>
</x-app-layout>
