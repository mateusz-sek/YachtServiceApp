# YachtServiceApp (Laravel / PHP 8 / MySQL)

Aplikacja webowa klasy ERP/CRM wspierająca kompleksowe zarządzanie zleceniami serwisowymi, flotą jachtów oraz rozliczeniami finansowymi w stoczni jachtowej.

## Główne funkcjonalności
- **Ewidencja klientów, jachtów i zleceń (CRUD):** Pełne zarządzanie bazą kontrahentów, jednostek pływających oraz przypisanych do nich napraw z dynamicznym wyszukiwaniem i autouzupełnianiem (AJAX/JSON).
- **Dashboard analityczny (KPI):** Podsumowanie liczby klientów, statków, przychodów oraz nieopłaconych zleceń wraz z wykresami miesięcznymi i rok do roku.
- **Generowanie dokumentów PDF:** Automatyczny eksport kart zlecenia serwisowego do pliku PDF (`barryvdh/laravel-dompdf`) bezpośrednio z widoku tabeli napraw.
- **REST API:** Własny endpoint JSON (`/api/repairs/unpaid`) zwracający listę nieopłaconych zleceń oraz łączną sumę zaległości finansowych.
- **Testy automatyczne (PHPUnit):** Zestaw testów integracyjnych i jednostkowych (`php artisan test`) weryfikujących logikę rozliczeń finansowych, poprawność endpointu API oraz obsługę błędów.

## Podgląd aplikacji
<img width="1024" height="502" alt="1" src="https://github.com/user-attachments/assets/acb64448-9859-489e-9d2b-59278309201c" />
<img width="1000" height="490" alt="4" src="https://github.com/user-attachments/assets/945b05ae-037f-4730-8a76-4504586fe602" />
<img width="1000" height="448" alt="3" src="https://github.com/user-attachments/assets/aa826045-a21a-42ca-a2cf-df2e3d3afddd" />
<img width="998" height="863" alt="5" src="https://github.com/user-attachments/assets/ff89edab-8905-47a5-a428-c704a96113c0" />



## Technologie
- PHP 8.3, Laravel, MySQL, Eloquent ORM, Tailwind CSS, JavaScript, DomPDF, PHPUnit

## Uruchomienie lokalne
1. `git clone https://github.com/mateusz-sek/YachtServiceApp.git && cd YachtServiceApp`
2. `composer install && cp .env.example .env && php artisan key:generate`
3. Skonfiguruj połączenie z bazą MySQL w `.env` i wykonaj: `php artisan migrate`
4. Uruchom testy automatyczne: `php artisan test`
