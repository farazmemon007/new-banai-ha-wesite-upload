<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        /* ================= RABNAWA ================= */
        Customer::create([
            'customer_id'       => 'CUST-001',
            'customer_name'     => 'Rabnawa',
            'customer_name_ur'  => 'ربناوہ',
            'cnic'              => '12345-6789012-3',
            'filer_type'        => 'Active',
            'zone'              => 'Zone-A',
            'contact_person'    => 'Rabnawan ',
            'mobile'            => '03001234567',
            'email_address'     => 'rabnawa@example.com',
            'contact_person_2'  => null,
            'mobile_2'          => null,
            'email_address_2'   => null,
            'opening_balance'   => 1000,

            'credit_limit'      => 100000,
            'address'           => 'Karachi, Sindh',
            'status'            => 1,
            'customer_type'     => 'Walking',
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        /* ================= ABBAS ================= */
        Customer::create([
            'customer_id'       => 'CUST-002',
            'customer_name'     => 'Abbas',
            'customer_name_ur'  => 'عباس',
            'cnic'              => '12345-6789013-4',
            'filer_type'        => 'Active',
            'zone'              => 'Zone-B',
            'contact_person'    => 'Abbas Ahmed',
            'mobile'            => '03009876543',
            'email_address'     => 'abbas@example.com',
            'contact_person_2'  => null,
            'mobile_2'          => null,
            'email_address_2'   => null,
            'opening_balance'   => 1000,

            'credit_limit'      => 150000,
            'address'           => 'Lahore, Punjab',
            'status'            => 1,
            'customer_type'     => 'Main Customer',
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        /* ================= HAIDER ================= */
        Customer::create([
            'customer_id'       => 'CUST-003',
            'customer_name'     => 'Haider',
            'customer_name_ur'  => 'حیدر',
            'cnic'              => '12345-6789014-5',
            'filer_type'        => 'Active',
            'zone'              => 'Zone-C',
            'contact_person'    => 'Haider Ali',
            'mobile'            => '03115551234',
            'email_address'     => 'haider@example.com',
            'contact_person_2'  => null,
            'mobile_2'          => null,
            'email_address_2'   => null,
            'opening_balance'   => 1000,

            'credit_limit'      => 75000,
            'address'           => 'Islamabad, ICT',
            'status'            => 1,
            'customer_type'     => 'Main Customer',
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);
    }
}
