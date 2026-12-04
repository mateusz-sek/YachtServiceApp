<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table("clients")->count() > 0) {
            return;
        }

        $now = Carbon::now();

        DB::table("clients")->insert([
            ["id" => 1, "first_name" => "Marek", "last_name" => "Kowalski", "image" => null, "city" => "Gdańsk", "street" => "ul. Sienna Grobla", "number" => "14/3", "phone_number" => "501 234 567", "created_at" => $now, "updated_at" => $now],
            ["id" => 2, "first_name" => "Anna", "last_name" => "Wiśniewska", "image" => null, "city" => "Gdynia", "street" => "al. Jana Pawła II", "number" => "9", "phone_number" => "602 987 654", "created_at" => $now, "updated_at" => $now],
            ["id" => 3, "first_name" => "Piotr", "last_name" => "Zieliński", "image" => null, "city" => "Sopot", "street" => "ul. Powstańców Warszawy", "number" => "22", "phone_number" => "512 445 778", "created_at" => $now, "updated_at" => $now],
            ["id" => 4, "first_name" => "Tomasz", "last_name" => "Lewandowski", "image" => null, "city" => "Pruszcz Gdański", "street" => "ul. Wojska Polskiego", "number" => "18B", "phone_number" => "664 112 339", "created_at" => $now, "updated_at" => $now],
        ]);

        DB::table("ships")->insert([
            ["id" => 1, "clients_id" => 1, "name" => "Bavaria Cruiser 37 \"Baltic Star\"", "image" => "default_yacht.jpg", "created_at" => $now, "updated_at" => $now],
            ["id" => 2, "clients_id" => 1, "name" => "Jeanneau Sun Odyssey 410 \"Neptun\"", "image" => "default_yacht.jpg", "created_at" => $now, "updated_at" => $now],
            ["id" => 3, "clients_id" => 2, "name" => "Delphia 33 \"Morska Bryza\"", "image" => "default_yacht.jpg", "created_at" => $now, "updated_at" => $now],
            ["id" => 4, "clients_id" => 3, "name" => "Hanse 388 \"Valkyrie\"", "image" => "default_yacht.jpg", "created_at" => $now, "updated_at" => $now],
            ["id" => 5, "clients_id" => 4, "name" => "Antila 27 \"Wiślinka\"", "image" => "default_yacht.jpg", "created_at" => $now, "updated_at" => $now],
        ]);

        DB::table("repairs")->insert([
            ["ship_id" => 1, "price" => 4850.00, "date_of_payment" => Carbon::now()->subMonths(3)->format("Y-m-d"), "payemnt_done" => 1, "pay_date" => Carbon::now()->subMonths(3)->addDays(2)->format("Y-m-d"), "desc" => "Serwis silnika Volvo Penta D1-30, wymiana filtrów, oleju oraz wirnika pompy wody.", "created_at" => $now, "updated_at" => $now],
            ["ship_id" => 2, "price" => 6200.00, "date_of_payment" => Carbon::now()->subMonths(2)->format("Y-m-d"), "payemnt_done" => 1, "pay_date" => Carbon::now()->subMonths(2)->addDays(1)->format("Y-m-d"), "desc" => "Konserwacja podwodzia (antifouling), polerowanie burt oraz przegląd instalacji elektrycznej 12V/230V.", "created_at" => $now, "updated_at" => $now],
            ["ship_id" => 3, "price" => 3400.00, "date_of_payment" => Carbon::now()->subMonth()->format("Y-m-d"), "payemnt_done" => 1, "pay_date" => Carbon::now()->subMonth()->addDays(4)->format("Y-m-d"), "desc" => "Wymiana pompy zęzowej automatycznej, kalibracja echosondy Raymarine oraz naprawa oświetlenia nawigacyjnego.", "created_at" => $now, "updated_at" => $now],
            ["ship_id" => 4, "price" => 7900.00, "date_of_payment" => Carbon::now()->subDays(12)->format("Y-m-d"), "payemnt_done" => 1, "pay_date" => Carbon::now()->subDays(10)->format("Y-m-d"), "desc" => "Montaż ogrzewania postojowego Webasto Air Top, wymiana akumulatorów hotelowych AGM 2x140Ah.", "created_at" => $now, "updated_at" => $now],
            ["ship_id" => 5, "price" => 2650.00, "date_of_payment" => Carbon::now()->addDays(7)->format("Y-m-d"), "payemnt_done" => 0, "pay_date" => null, "desc" => "Przegląd olinowania stałego, wymiana fału grota oraz uszczelnienie luków pokładowych.", "created_at" => $now, "updated_at" => $now],
            ["ship_id" => 1, "price" => 3150.00, "date_of_payment" => Carbon::now()->addDays(14)->format("Y-m-d"), "payemnt_done" => 0, "pay_date" => null, "desc" => "Diagnostyka alternatora, wymiana paska klinowego oraz regeneracja kabestanu Lewmar.", "created_at" => $now, "updated_at" => $now],
        ]);
    }
}