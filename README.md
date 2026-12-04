# YachtServiceApp (Laravel / PHP 8 / MySQL)

> **Live Demo (Wersja produkcyjna online):** [https://yachtserviceapp.onrender.com](https://yachtserviceapp.onrender.com) *(pierwsze uruchomienie uśpionego kontenera trwa ok. 20–30 s)*

Aplikacja webowa klasy ERP/CRM wspierająca kompleksowe zarządzanie zleceniami serwisowymi, flotą jachtów oraz rozliczeniami finansowymi w stoczni jachtowej.

## Główne funkcjonalności
- **Ewidencja klientów, jachtów i zleceń (CRUD + AJAX):** Pełne zarządzanie kontrahentami, jednostkami pływającymi oraz naprawami z dynamicznym autouzupełnianiem.
- **Dashboard analityczny (KPI):** Zestawienie przychodów, nieopłaconych zleceń oraz wykresów miesięcznych i rok do roku.
- **Rozpoznawanie części ze zdjęcia & Web Scraping (AI Vision):** Identyfikacja części jachtowych ze zdjęcia (Gemini Vision API z lokalnym fallbackiem) oraz wyszukiwanie ofert w sklepach żeglarskich.
- **Generowanie kart zlecenia PDF (`DomPDF`) oraz REST API (`/api/repairs/unpaid`) z testami `PHPUnit`.**

## Podgląd aplikacji

![Zrzut 1](docs/images/1.png)

![Zrzut 2](docs/images/2.png)

![Zrzut 3](docs/images/3.png)

![Zrzut 4](docs/images/4.png)

![Zrzut 5](docs/images/5.png)
