<?php

namespace Database\Seeders;

use App\Models\Bank;
use Illuminate\Database\Seeder;

class BanksSeeder extends Seeder
{
    public function run(): void
    {
        $banks = [
            ['bank_name' => 'CRDB Bank', 'bank_code' => 'CRDB'],
            ['bank_name' => 'NMB Bank', 'bank_code' => 'NMB'],
            ['bank_name' => 'NBC Bank', 'bank_code' => 'NBC'],
            ['bank_name' => 'Equity Bank Tanzania', 'bank_code' => 'EQTY'],
            ['bank_name' => 'Absa Bank Tanzania', 'bank_code' => 'ABSA'],
            ['bank_name' => 'Stanbic Bank Tanzania', 'bank_code' => 'STANBIC'],
            ['bank_name' => 'Standard Chartered Bank', 'bank_code' => 'SCB'],
            ['bank_name' => 'Exim Bank Tanzania', 'bank_code' => 'EXIM'],
            ['bank_name' => 'Azania Bank', 'bank_code' => 'AZANIA'],
            ['bank_name' => 'Bank of Africa Tanzania', 'bank_code' => 'BOA'],
            ['bank_name' => 'KCB Bank Tanzania', 'bank_code' => 'KCB'],
            ['bank_name' => 'Diamond Trust Bank', 'bank_code' => 'DTB'],
            ['bank_name' => 'I&M Bank Tanzania', 'bank_code' => 'IM'],
            ['bank_name' => 'Access Bank Tanzania', 'bank_code' => 'ACCESS'],
            ['bank_name' => 'Ecobank Tanzania', 'bank_code' => 'ECO'],
            ['bank_name' => 'Amana Bank', 'bank_code' => 'AMANA'],
            ['bank_name' => 'DCB Commercial Bank', 'bank_code' => 'DCB'],
            ['bank_name' => 'Akiba Commercial Bank', 'bank_code' => 'ACB'],
            ['bank_name' => "People's Bank of Zanzibar", 'bank_code' => 'PBZ'],
            ['bank_name' => 'Tanzania Commercial Bank', 'bank_code' => 'TCB'],
            ['bank_name' => 'Mwalimu Commercial Bank', 'bank_code' => 'MCB'],
            ['bank_name' => 'Maendeleo Bank', 'bank_code' => 'MB'],
            ['bank_name' => 'Uchumi Commercial Bank', 'bank_code' => 'UCB'],
            ['bank_name' => 'Habib African Bank', 'bank_code' => 'HABIB'],
            ['bank_name' => 'Guaranty Trust Bank', 'bank_code' => 'GTB'],
            ['bank_name' => 'Bank of Baroda', 'bank_code' => 'BOB'],
            ['bank_name' => 'Canara Bank', 'bank_code' => 'CANARA'],
            ['bank_name' => 'Citibank Tanzania', 'bank_code' => 'CITI'],
            ['bank_name' => 'Mwanga Hakika Bank', 'bank_code' => 'MHB'],
            ['bank_name' => 'TIB Development Bank', 'bank_code' => 'TIB'],
            ['bank_name' => 'Tanzania Agricultural Development Bank', 'bank_code' => 'TADB'],
            ['bank_name' => 'China Dasheng Bank', 'bank_code' => 'CDB'],
            ['bank_name' => 'Mkombozi Commercial Bank', 'bank_code' => 'MKOMBOZI'],
        ];

        foreach ($banks as $row) {
            // Preserve existing short name "CRDB" — just fill code if missing
            if (strcasecmp($row['bank_code'], 'CRDB') === 0) {
                $legacy = Bank::where('bank_name', 'CRDB')->first();
                if ($legacy) {
                    if (empty($legacy->bank_code)) {
                        $legacy->bank_code = 'CRDB';
                        $legacy->save();
                    }
                    continue;
                }
            }

            Bank::firstOrCreate(
                ['bank_name' => $row['bank_name']],
                [
                    'bank_code' => $row['bank_code'],
                    'status' => 'Active',
                ]
            );
        }
    }
}
