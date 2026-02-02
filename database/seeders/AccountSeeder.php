<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AccountHead;
use App\Models\Account;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        /* ================= BANK HEAD ================= */
        $bankHead = AccountHead::firstOrCreate(
            ['name' => 'Bank'],
            ['status' => 1]
        );

        // HBL Account
        Account::firstOrCreate(
            ['account_code' => 'BANK-001'],
            [
                'head_id'          => $bankHead->id,
                'title'            => 'HBL',
                'type'             => 'Debit',
                'opening_balance'  => 0,
                'status'           => 1,
            ]
        );

        // BAHL Account
        Account::firstOrCreate(
            ['account_code' => 'BANK-002'],
            [
                'head_id'          => $bankHead->id,
                'title'            => 'BAHL',
                'type'             => 'Debit',
                'opening_balance'  => 0,
                'status'           => 1,
            ]
        );

        /* ================= CASH HEAD ================= */
        $cashHead = AccountHead::firstOrCreate(
            ['name' => 'Cash'],
            ['status' => 1]
        );

        // Petty Cash Account
        Account::firstOrCreate(
            ['account_code' => 'CASH-001'],
            [
                'head_id'          => $cashHead->id,
                'title'            => 'Petty Cash',
                'type'             => 'Debit',
                'opening_balance'  => 0,
                'status'           => 1,
            ]
        );
    }
}
