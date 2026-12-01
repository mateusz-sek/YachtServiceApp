<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiEstimateController 
{
    public function estimate(Request $request)
    {
        $validated = $request->validate([
            'desc' => 'required|string|min:3|max:1000',
        ]);

        $description = $validated['desc'];
        $apiKey = env('GEMINI_API_KEY');

        if ($apiKey) {
            try {
                $prompt = "Jesteś kosztorysantem w stoczni jachtowej w Polsce. Oszacuj koszt usługi serwisowej na podstawie opisu: '{$description}'. Zwróć WYŁĄCZNIE poprawny JSON w formacie: {\"estimated_price\": liczba_calkowita_w_PLN, \"breakdown\": \"krótkie 1-zdaniowe uzasadnienie kosztów części i robocizny\"}.";

                $response = Http::timeout(10)->post(
                    "https://googleapis.com{$apiKey}",
                    [
                        'contents' => [
                            ['parts' => [['text' => $prompt]]]
                        ]
                    ]
                );

                if ($response->successful()) {
                    $rawText = $response->json('candidates.0.content.parts.0.text', '');
                    $cleanJson = trim(preg_replace('/```json|```/', '', $rawText));
                    $parsed = json_decode($cleanJson, true);

                    if (isset($parsed['estimated_price'])) {
                        return response()->json([
                            'source' => 'gemini-ai',
                            'estimated_price' => (int) $parsed['estimated_price'],
                            'breakdown' => $parsed['breakdown'] ?? 'Wycena wygenerowana przez model AI.',
                        ], 200);
                    }
                }
            } catch (\Throwable $e) {
                // Przejście do wyceny awaryjnej poniżej
            }
        }

        // Inteligentny fallback (działa offline i bez klucza API)
        $lower = mb_strtolower($description);
        $price = 800;
        $note = 'Standardowy przegląd serwisowy i robocizna stoczniowa.';

        if (str_contains($lower, 'silnik') || str_contains($lower, 'przekładn') || str_contains($lower, 'pomp')) {
            $price = 2600;
            $note = 'Diagnostyka układu napędowego, części zamienne oraz robocizna mechanika.';
        } elseif (str_contains($lower, 'elektryk') || str_contains($lower, 'autopilot') || str_contains($lower, 'nawigac')) {
            $price = 1900;
            $note = 'Przegląd instalacji elektrycznej/elektroniki pokładowej i kalibracja.';
        } elseif (str_contains($lower, 'kadłub') || str_contains($lower, 'osmoz') || str_contains($lower, 'żelkot') || str_contains($lower, 'pokład')) {
            $price = 3400;
            $note = 'Prace szkutnicze, materiały żywiczne/lakiernicze oraz szlifowanie.';
        }

        return response()->json([
            'source' => 'rule-based-fallback',
            'estimated_price' => $price,
            'breakdown' => $note,
        ], 200);
    }

        public function partsIndex()
    {
        return view('parts.index');
    }

    public function partsEstimate(Request $request)
    {
        $validated = $request->validate([
            'part_name' => 'nullable|required_without:part_photo|string|min:3|max:150',
            'engine_model' => 'nullable|string|max:100',
            'part_photo' => 'nullable|required_without:part_name|image|mimes:jpeg,png,jpg,webp|max:4096',
        ], [
            'part_name.required_without' => 'Wgraj zdjęcie części albo wpisz jej nazwę.',
            'part_photo.required_without' => 'Wgraj zdjęcie części albo wpisz jej nazwę.',
        ]);

        $partName = trim($validated['part_name'] ?? '');
        $engineModel = trim($validated['engine_model'] ?? '');

        $photoPreview = null;
        $photoBase64 = null;
        $photoMime = null;
        $originalFileName = '';

        if ($request->hasFile('part_photo')) {
            $file = $request->file('part_photo');
            $originalFileName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $photoMime = $file->getMimeType();
            $photoBase64 = base64_encode(file_get_contents($file->getRealPath()));
            $photoPreview = 'data:' . $photoMime . ';base64,' . $photoBase64;
        }

        // 1. Rozpoznanie części ze zdjęcia (Gemini Vision) lub opisu
        $identified = $this->identifyPartFromVisionOrText($partName, $engineModel, $photoBase64, $photoMime, $originalFileName);
        $queryFull = trim($identified['search_query']);

        // 2. Web Scraping ofert rynkowych (Ceneo / sklepy żeglarskie) + linki bezpośrednie
        $offers = $this->scrapeMarineOffers($queryFull);

        return view('parts.index', [
            'result' => $identified,
            'offers' => $offers,
            'partName' => $partName,
            'engineModel' => $engineModel,
            'queryFull' => $queryFull,
            'photoPreview' => $photoPreview,
        ]);
    }

    private function identifyPartFromVisionOrText(string $partName, string $engineModel, ?string $photoBase64, ?string $photoMime, string $fileName): array
    {
        $apiKey = env('GEMINI_API_KEY');

        if (!empty($apiKey)) {
            try {
                $prompt = "Jesteś ekspertem serwisu jachtowego. Rozpoznaj część na podstawie załączonego zdjęcia"
                    . ($partName ? " oraz podpowiedzi użytkownika: '{$partName}'" : "")
                    . ($engineModel ? " (silnik/jednostka: '{$engineModel}')" : "")
                    . ". Zwróć WYŁĄCZNIE czysty JSON: "
                    . '{"name":"dokładna nazwa rozpoznanej części","oem_number":"odczytany lub dopasowany numer OEM",'
                    . '"search_query":"krótka fraza do wyszukiwarki sklepowej np. wirnik pompy wody Volvo Penta",'
                    . '"price_min":150,"price_max":350,"tips":"krótka wskazówka montażowa po polsku"}';

                $parts = [['text' => $prompt]];
                if ($photoBase64 && $photoMime) {
                    $parts[] = ['inline_data' => ['mime_type' => $photoMime, 'data' => $photoBase64]];
                }

                $response = Http::timeout(15)->post(
                    "https://googleapis.com{$apiKey}",
                    ['contents' => [['parts' => $parts]], 'generationConfig' => ['temperature' => 0.1]]
                );

                if ($response->successful()) {
                    $raw = $response->json('candidates.0.content.parts.0.text', '');
                    $clean = trim(preg_replace('/^```json|```$/m', '', $raw));
                    $decoded = json_decode($clean, true);
                    if (is_array($decoded) && !empty($decoded['name'])) {
                        $decoded['source'] = $photoBase64 ? 'Gemini Vision AI (Analiza obrazu)' : 'Gemini AI';
                        return $decoded;
                    }
                }
            } catch (\Throwable $e) {
            }
        }

        // Lokalna detekcja (gdy brak klucza GEMINI_API_KEY w .env)
        $hint = mb_strtolower(trim($partName . ' ' . str_replace(['_', '-'], ' ', $fileName)));
        $detectedName = $partName !== '' ? $partName : 'Rozpoznana część jachtowa (ze zdjęcia)';
        $oem = 'Weryfikacja po tabliczce znamionowej';
        $min = 160;
        $max = 590;
        $tips = 'Porównaj wymiary oraz numer seryjny podzespołu przed złożeniem zamówienia w sklepie żeglarskim.';

        if (str_contains($hint, 'wirnik') || str_contains($hint, 'impeller') || str_contains($hint, 'pomp')) {
            $detectedName = $partName ?: 'Wirnik pompy wody zaburtowej (Impeller)';
            $oem = 'OEM: 21951348 / Jabsco 1210-0001';
            $min = 140;
            $max = 380;
            $tips = 'Przy wymianie wirnika wymień też uszczelkę pokrywy pompy i przesmaruj łopatki gliceryną.';
        } elseif (str_contains($hint, 'filtr')) {
            $detectedName = $partName ?: 'Filtr oleju / paliwa silnika stacjonarnego';
            $oem = 'OEM: 22030848 / Mann W712';
            $min = 55;
            $max = 165;
            $tips = 'Po wymianie filtra paliwa odpowietrz układ przed rozruchem.';
        } elseif (str_contains($hint, 'anod')) {
            $detectedName = $partName ?: 'Anoda ochronna (cynkowa / aluminiowa)';
            $oem = 'OEM: 3858399 / Tecnoseal';
            $min = 85;
            $max = 290;
            $tips = 'Na wody słonawe Bałtyku i Martwej Wisły zalecane są anody aluminiowe.';
        }

        $searchQuery = trim(($partName ?: $detectedName) . ' ' . $engineModel);

        return [
            'name' => $detectedName . ($engineModel ? " ({$engineModel})" : ''),
            'oem_number' => $oem,
            'search_query' => $searchQuery,
            'price_min' => $min,
            'price_max' => $max,
            'tips' => $tips,
            'source' => $photoBase64 ? 'Analiza obrazu + Katalog części (Tryb lokalny)' : 'Katalog części (Tryb lokalny)',
        ];
    }

    private function scrapeMarineOffers(string $query): array
    {
        $scraped = [];

        // Próba live web scrapingu z Ceneo.pl po frazie części
        try {
            $url = 'https://ceneo.pl' . urlencode($query);
            $html = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 Chrome/122.0 Safari/537.36',
                'Accept-Language' => 'pl-PL,pl;q=0.9',
            ])->timeout(6)->get($url)->body();

            if (!empty($html)) {
                libxml_use_internal_errors(true);
                $dom = new \DOMDocument();
                $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
                $xpath = new \DOMXPath($dom);

                $nodes = $xpath->query("//div[contains(@class, 'cat-prod-row')]");
                foreach ($nodes as $index => $node) {
                    if ($index >= 4) {
                        break;
                    }
                    $titleNode = $xpath->query(".//a[contains(@class, 'go-to-product')]", $node)->item(0);
                    $priceNode = $xpath->query(".//span[contains(@class, 'price')]", $node)->item(0);

                    if ($titleNode) {
                        $href = $titleNode->getAttribute('href');
                        $fullLink = str_starts_with($href, 'http') ? $href : 'https://ceneo.pl' . $href;
                        $priceText = $priceNode ? trim($priceNode->textContent) . ' zł' : 'Sprawdź cenę';

                        $scraped[] = [
                            'store' => 'Ceneo (Live Scraping)',
                            'title' => trim($titleNode->textContent),
                            'price' => $priceText,
                            'url' => $fullLink,
                            'type' => 'scraped',
                        ];
                    }
                }
            }
        } catch (\Throwable $e) {
            // Jeśli Ceneo zablokuje zapytanie, zwracamy bezpośrednie wyszukiwarki sklepów żeglarskich poniżej
        }

        // Zawsze dołączamy bezpośrednie wyszukiwania w kluczowych sklepach jachtowych i marketplace'ach
        $marineStores = [
            [
                'store' => 'Allegro.pl',
                'title' => "Oferty dla: {$query}",
                'price' => 'Porównaj oferty',
                'url' => 'https://allegro.pl' . urlencode($query),
                'type' => 'direct',
            ],
            [
                'store' => 'Szopeneria.pl (Sklep żeglarski)',
                'title' => "Szukaj w katalogu Szopeneria: {$query}",
                'price' => 'Sklep morski',
                'url' => 'https://szopeneria.pl' . urlencode($query),
                'type' => 'direct',
            ],
            [
                'store' => 'Mazuria.com (Osprzęt jachtowy)',
                'title' => "Szukaj w Mazuria: {$query}",
                'price' => 'Sklep żeglarski',
                'url' => 'https://mazuria.com' . urlencode($query),
                'type' => 'direct',
            ],
            [
                'store' => 'Ceneo.pl',
                'title' => "Porównywarka cen: {$query}",
                'price' => 'Wszystkie sklepy',
                'url' => 'https://ceneo.pl' . urlencode($query),
                'type' => 'direct',
            ],
        ];

        return array_merge($scraped, $marineStores);
    }
}
