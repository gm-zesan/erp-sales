<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            ['name' => 'John Doe', 'email' => 'john@example.com', 'phone' => '01711111111'],
            ['name' => 'Jane Smith', 'email' => 'jane@example.com', 'phone' => '01722222222'],
            ['name' => 'Alice Brown', 'email' => 'alice@example.com', 'phone' => '01733333333'],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}
