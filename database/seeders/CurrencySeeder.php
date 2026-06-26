<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    public function run(): void
    {
        $currencies = [
            ['name' => 'Indonesian Rupiah', 'code' => 'IDR', 'symbol' => 'Rp'],
            ['name' => 'US Dollar', 'code' => 'USD', 'symbol' => '$'],
        ];

        foreach ($currencies as $currency) {
            Currency::create($currency);
        }
    }
}
