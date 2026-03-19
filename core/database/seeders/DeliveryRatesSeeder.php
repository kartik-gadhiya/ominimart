<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;
use App\Models\DeliveryRate;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;

class DeliveryRatesSeeder extends Seeder
{
    public function run()
    {
        $spreadsheet = IOFactory::load(storage_path('app/ship-rates-N.xlsx'));
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        foreach ($rows as $index => $row) {
            if ($index === 0) continue; // Skip header row

            $countryName = trim($row[1]);
            $first = $row[2] ?? null;
            $second = $row[3] ?? null;
            $third = $row[4] ?? null;
            $fourth = $row[5] ?? null;

            if (!$countryName || !$first || !$second) {
                continue; // skip empty or malformed rows
            }

            $country = Country::where('name', $countryName)->first();
            if (!$country) {
                echo "Missing country: $countryName\n";
                continue;
            }

            DeliveryRate::updateOrCreate([
                'country_id' => $country->id,
            ], [
                'first_item_charge' => $first,
                'additional_item_charge' => $second,
            ]);
        }
    }
}
