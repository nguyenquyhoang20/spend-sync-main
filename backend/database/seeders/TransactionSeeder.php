<?php

namespace Database\Seeders;

use App\Models\Transaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['user_id' => 1, 'name' => 'Salary', 'type' => 'income', 'color_code' => '#28a745', 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => 1, 'name' => 'Rent', 'type' => 'expense', 'color_code' => '#dc3545', 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => 1, 'name' => 'Food', 'type' => 'expense', 'color_code' => '#ffc107', 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => 1, 'name' => 'Utilities', 'type' => 'expense', 'color_code' => '#17a2b8', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('categories')->insert($categories);

        $payload = [
            [
                'user_id' => 1,
                'category_id' => 1,
                'label' => 'Monthly Salary',
                'amount' => 1000,
                'type' => 'income',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 1,
                'category_id' => 2,
                'label' => 'Apartment Rent',
                'amount' => -500,
                'type' => 'expense',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 1,
                'category_id' => 3,
                'label' => 'Groceries',
                'amount' => -200,
                'type' => 'expense',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 1,
                'category_id' => 1,
                'label' => 'Bonus',
                'amount' => 500,
                'type' => 'income',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 1,
                'category_id' => 4,
                'label' => 'Electricity Bill',
                'amount' => -100,
                'type' => 'expense',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::transaction(function () use ($payload) {
            Transaction::insert($payload);
        });
    }
}
