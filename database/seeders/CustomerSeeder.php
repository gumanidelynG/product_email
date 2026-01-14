<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        Customer::create([
            'first_name' => 'Elyn',
            'last_name'  => 'Gumanid',
            'email'      => 'elyngumanid12@gmail.com',
            'phone'      => '09703856815'
        ]);



    }
}
