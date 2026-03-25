<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class productSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products=[
            [
                "name"=>"cocacola",
                "price"=>12,
                "qty"=>2,
                "created_at"=>now(),
                "created_at"=>now(),
            ],
            [
                "name"=>"water",
                "price"=>12,
                "qty"=>2,
                "created_at"=>now(),
                "created_at"=>now(),
            ]
        ];
        DB::table('products')->insert($products);

        
    }
}
