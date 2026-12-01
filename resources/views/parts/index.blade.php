@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-6">
        <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white flex items-center gap-3">
            <i class="fas fa-camera-retro text-indigo-500"></i>
            Rozpoznawanie Części ze Zdjęcia & Wyszukiwarka Ofert
        </h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">
            Wgraj zdjęcie części (nawet bez wpisywania nazwy) — AI rozpozna podzespół i wyszuka aktualne oferty w sklepach.
        </p>
    </div>

    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-800 p-6 mb-8">
        <form action="{{ route('parts.estimate') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="bg-indigo-500/5 border-2 border-dashed border-indigo-500/40 rounded-xl p-5">
                <label for="part_photo" class="block text-sm font-bold text-indigo-400 mb-2">
                    <i class="fas fa-upload mr-1"></i> 1. Wgraj zdjęcie części lub tabliczki znamionowej (wystarczy samo zdjęcie!)
                </label>
                <input type="file" id="part_photo" name="part_photo" accept="image/*"
                       class="w-full text-sm text-gray-600 dark:text-gray-300 file:mr-4 file:py-2.5 file:px-5 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-500 cursor-pointer">
                @error('part_photo')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="part_name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        2. Nazwa części (opcjonalnie, jeśli dodajesz zdjęcie)
                    </label>
                    <input type="text" id="part_name" name="part_name"
                           value="{{ old('part_name', $partName ?? '') }}"
                           placeholder="np. wirnik pompy wody, filtr oleju..."
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none">
                    @error('part_name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="engine_model" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        3. Model silnika / jachtu (opcjonalnie)
                    </label>
                    <input type="text" id="engine_model" name="engine_model"
                           value="{{ old('engine_model', $engineModel ?? '') }}"
                           placeholder="np. Volvo Penta D2-40, Yanmar 3YM30..."
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit"
                        class="px-6 py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl shadow-lg transition flex items-center gap-2 cursor-pointer">
                    <i class="fas fa-search"></i> Rozpoznaj część i znajdź oferty
                </button>
            </div>
        </form>
    </div>

    @if(isset($result))
        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-xl border border-indigo-500/30 p-6 space-y-6">
            <div class="flex flex-col md:flex-row gap-6 border-b border-gray-200 dark:border-gray-800 pb-6">
                @if(!empty($photoPreview))
                    <div class="shrink-0">
                        <img src="{{ $photoPreview }}" alt="Wgrane zdjęcie części" class="w-40 h-40 object-cover rounded-xl border border-indigo-500/40 shadow">
                    </div>
                @endif

                <div class="flex-1 flex flex-col justify-between">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-500/10 text-indigo-400 mb-2">
                            <i class="fas fa-eye"></i> {{ $result['source'] ?? 'AI Vision' }}
                        </span>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $result['name'] }}</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $result['oem_number'] ?? '' }}</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mt-3 bg-gray-50 dark:bg-gray-800/70 p-3 rounded-xl">
                            <i class="fas fa-info-circle text-indigo-400 mr-1"></i> {{ $result['tips'] ?? '' }}
                        </p>
                    </div>
                </div>

                <div class="bg-emerald-500/10 border border-emerald-500/30 rounded-xl px-5 py-4 text-right self-start">
                    <div class="text-xs uppercase tracking-wider text-emerald-400 font-semibold">Szacowany przedział cen</div>
                    <div class="text-2xl font-extrabold text-emerald-500 mt-1">
                        {{ number_format($result['price_min'], 0, ',', ' ') }} – {{ number_format($result['price_max'], 0, ',', ' ') }} zł
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                    <i class="fas fa-shopping-bag text-emerald-400"></i>
                    Gdzie kupić (Wyniki wyszukiwania i web scrapingu dla: <span class="text-indigo-400">{{ $queryFull }}</span>)
                </h3>

                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 dark:bg-gray-800/80 text-xs uppercase text-gray-500 dark:text-gray-400">
                                <th class="py-3 px-4">Źródło / Sklep</th>
                                <th class="py-3 px-4">Dopasowana oferta</th>
                                <th class="py-3 px-4">Cena</th>
                                <th class="py-3 px-4 text-right">Akcja</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                            @foreach(($offers ?? []) as $offer)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40 transition">
                                    <td class="py-3 px-4 font-semibold text-gray-900 dark:text-white">
                                        @if(($offer['type'] ?? '') === 'scraped')
                                            <span class="inline-flex items-center gap-1.5 text-emerald-400">
                                                <i class="fas fa-spider"></i> {{ $offer['store'] }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 text-indigo-400">
                                                <i class="fas fa-store"></i> {{ $offer['store'] }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-gray-700 dark:text-gray-300">{{ $offer['title'] }}</td>
                                    <td class="py-3 px-4 font-bold text-emerald-500 whitespace-nowrap">{{ $offer['price'] }}</td>
                                    <td class="py-3 px-4 text-right whitespace-nowrap">
                                        <a href="{{ $offer['url'] }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-semibold transition">
                                            Przejdź do oferty <i class="fas fa-external-link-alt"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
