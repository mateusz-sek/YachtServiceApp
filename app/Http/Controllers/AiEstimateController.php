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
}