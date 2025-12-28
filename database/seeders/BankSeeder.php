<?php

namespace Database\Seeders;

use App\Models\Bank;
use App\Services\Banks\AcmeBank\AcmeBankService;
use App\Services\Banks\FoodicsBank\FoodicsBankService;
use Illuminate\Database\Seeder;

class BankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $banks = [
            [
                'name' => 'Foodics Bank',
                'key' => 'foodics',
                'service_class' => FoodicsBankService::class,
            ],
            [
                'name' => 'Acme Bank',
                'key' => 'acme',
                'service_class' => AcmeBankService::class,
            ],
        ];

        foreach ($banks as $bankData) {
            Bank::firstOrCreate(
                ['key' => $bankData['key']],
                $bankData
            );
        }
    }
}
