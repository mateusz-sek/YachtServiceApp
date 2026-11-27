@extends('layouts.app')

@section('content')

    {{-- Główny kontener - ciemne tło --}}
    <div class="mx-auto px-4 sm:px-6 lg:px-8 py-8 text-white"> 

        {{-- Nagłówek informacyjny --}}
        <div class="p-6 bg-gray-800 rounded-xl border border-gray-700 shadow-2xl mb-8">
            <h1 class="text-3xl font-extrabold text-white mb-2">
                Dodaj Nowe Zlecenie Naprawy 🔧
            </h1>
            <p class="text-gray-400">
                Wprowadź opis prac serwisowych — możesz skorzystać z asystenta AI do wstępnej wyceny kosztów.
            </p>
        </div>

        {{-- Karta formularza --}}
        <div class="p-6 bg-gray-800 rounded-xl border border-gray-700 shadow-2xl">
            
            <form method="post" action="/repairs/store/{{$ship->id}}">
                @csrf 
                
                {{-- Pole: Opis --}}
                <div class="mb-5">
                    <label for="desc" class="block text-sm font-medium text-gray-300 mb-2">Opis Naprawy</label>
                    <textarea class="w-full px-4 py-2 bg-gray-800 text-white rounded-lg border 
                                     @error('desc') border-red-500 @else border-gray-700 @enderror
                                     focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 shadow-inner" 
                              style="height: 150px" name="desc" id="desc" placeholder="Np. Wymiana pompy wody w silniku oraz przegląd instalacji elektrycznej...">{{ old('desc') }}</textarea>
                    
                    @error('desc') 
                        <div class="text-sm text-red-400 mt-1">{{ $message }}</div> 
                    @enderror
                </div>
                
                {{-- Pole: Cena + Przycisk Wyceń z AI --}}
                <div class="mb-5">
                    <label for="price" class="block text-sm font-medium text-gray-300 mb-2">Cena (PLN)</label>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <input type="number" step="0.01" name="price" id="price" value="{{ old('price') }}"
                               class="flex-1 px-4 py-2 bg-gray-800 text-white rounded-lg border 
                                      @error('price') border-red-500 @else border-gray-700 @enderror
                                      focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 shadow-inner"
                               placeholder="Np. 1500.00">
                        
                        <button type="button" id="ai-estimate-btn"
                                class="px-5 py-2 bg-purple-600 hover:bg-purple-700 text-white font-semibold rounded-lg shadow-md transition duration-150 flex items-center justify-center whitespace-nowrap">
                            ✨ Wyceń z AI
                        </button>
                    </div>

                    {{-- Miejsce na wynik i uzasadnienie kosztorysu AI --}}
                    <div id="ai-estimate-feedback" class="hidden mt-3 p-3 rounded-lg bg-purple-900/30 border border-purple-700/60 text-sm text-purple-200"></div>
                           
                    @error('price') 
                        <div class="text-sm text-red-400 mt-1">{{ $message }}</div> 
                    @enderror
                </div>
                
                {{-- Pole: Data płatności --}}
                <div class="mb-8">
                    <label for="date_of_payment" class="block text-sm font-medium text-gray-300 mb-2">Termin Płatności</label>
                    <input type="date" name="date_of_payment" id="date_of_payment" value="{{ old('date_of_payment') }}"
                           class="w-full px-4 py-2 bg-gray-800 text-white rounded-lg border 
                                  @error('date_of_payment') border-red-500 @else border-gray-700 @enderror
                                  focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 shadow-inner">
                           
                    @error('date_of_payment') 
                        <div class="text-sm text-red-400 mt-1">{{ $message }}</div> 
                    @enderror
                </div>
                
                {{-- Przycisk Submit --}}
                <button type="submit" class="w-full px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-md transition duration-150 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-900">
                    Dodaj Zamówienie
                </button>
            </form>
        </div>

    </div>

    <script>
        document.getElementById('ai-estimate-btn').addEventListener('click', async function () {
            const desc = document.getElementById('desc').value.trim();
            const priceInput = document.getElementById('price');
            const feedback = document.getElementById('ai-estimate-feedback');
            const btn = this;

            if (desc.length < 3) {
                feedback.classList.remove('hidden');
                feedback.textContent = '⚠️ Wpisz najpierw krótki opis usterki w polu powyżej, aby AI mogło oszacować koszt.';
                return;
            }

            btn.disabled = true;
            btn.textContent = '⏳ Analizuję kosztorys...';

            try {
                const response = await fetch('{{ route('repairs.ai.estimate') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ desc: desc })
                });

                const data = await response.json();

                if (response.ok && data.estimated_price) {
                    priceInput.value = Number(data.estimated_price).toFixed(2);
                    feedback.classList.remove('hidden');
                    feedback.innerHTML = `<strong>Sugerowana wycena (${data.source}): ${data.estimated_price} PLN</strong><br><span class="text-xs text-purple-300">${data.breakdown}</span>`;
                } else {
                    feedback.classList.remove('hidden');
                    feedback.textContent = '❌ Nie udało się wygenerować wyceny. Sprawdź opis zlecenia.';
                }
            } catch (error) {
                feedback.classList.remove('hidden');
                feedback.textContent = '❌ Błąd połączenia z usługą wyceny.';
            } finally {
                btn.disabled = false;
                btn.textContent = '✨ Wyceń z AI';
            }
        });
    </script>

@endsection
