# YachtServiceApp (Laravel / PHP 8 / MySQL)

> **Live Demo (Wersja produkcyjna online):** [https://yachtserviceapp.onrender.com](https://yachtserviceapp.onrender.com) *(pierwsze uruchomienie uśpionego kontenera trwa ok. 20–30 s)*

Aplikacja webowa klasy ERP/CRM wspierająca kompleksowe zarządzanie zleceniami serwisowymi, flotą jachtów oraz rozliczeniami finansowymi w stoczni jachtowej.

## Główne funkcjonalności
- **Ewidencja klientów, jachtów i zleceń (CRUD):** Pełne zarządzanie bazą kontrahentów, jednostek pływających oraz przypisanych do nich napraw z dynamicznym wyszukiwaniem i autouzupełnianiem (AJAX/JSON).
- **Dashboard analityczny (KPI):** Podsumowanie liczby klientów, statków, przychodów oraz nieopłaconych zleceń wraz z wykresami miesięcznymi i rok do roku.
- **Rozpoznawanie części ze zdjęcia & Web Scraping ofert (AI Vision):** Identyfikacja części jachtowych i tabliczek znamionowych ze zdjęcia (Gemini Vision API z lokalnym fallbackiem) oraz automatyczne wyszukiwanie ofert i cen w sklepach żeglarskich (DOMDocument/XPath scraping).
- **Generowanie dokumentów PDF:** Automatyczny eksport kart zlecenia serwisowego do pliku PDF (`barryvdh/laravel-dompdf`) bezpośrednio z widoku tabeli napraw.
- **REST API:** Własny endpoint JSON (`/api/repairs/unpaid`) zwracający listę nieopłaconych zleceń oraz łączną sumę zaległości finansowych.
- **Testy automatyczne (PHPUnit):** Zestaw testów integracyjnych i jednostkowych (`php artisan test`) weryfikujących logikę rozliczeń finansowych, poprawność endpointu API oraz obsługę błędów.

## Podgląd aplikacji
### Dashboard analityczny (KPI i wykresy przychodów)
<img width="1920" height="1080" alt="2" src="https://github.com/user-attachments/assets/a5f41a6f-4363-46c8-a1bb-488d22db0869" />




### Baza klientów z dynamicznym wyszukiwaniem i autouzupełnianiem (AJAX / JSON)
<img width="1920" height="1080" alt="1" src="https://github.com/user-attachments/assets/eb51803a-6a47-47c7-8ab1-c3313ad86469" />




### Ewidencja zleceń serwisowych i eksport do PDF
<img width="1920" height="1080" alt="2" src="https://github.com/user-attachments/assets/9512a700-c729-48a9-890d-809422e7080d" />



### Wygenerowana karta zlecenia serwisowego (DomPDF)
<img width="1920" height="1080" alt="4" src="https://github.com/user-attachments/assets/bf40f157-d485-4a27-ab91-c88f5f82c532" />



## Technologie
- PHP 8.3, Laravel, MySQL, Eloquent ORM, Tailwind CSS, JavaScript, DomPDF, PHPUnit

## Uruchomienie lokalne
1. `git clone https://github.com/mateusz-sek/YachtServiceApp.git && cd YachtServiceApp`
2. `composer install && cp .env.example .env && php artisan key:generate`
3. Skonfiguruj połączenie z bazą MySQL w `.env` i wykonaj: `php artisan migrate`
4. Uruchom testy automatyczne: `php artisan test`
