<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SanPhamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('san_phams')->insert([
    ['ten_san_pham' => 'iPhone 15', 'gia' => 25000000, 'danh_muc_id' => 1],
    ['ten_san_pham' => 'Macbook M2', 'gia' => 30000000, 'danh_muc_id' => 2],
    ['ten_san_pham' => 'Tai nghe', 'gia' => 500000, 'danh_muc_id' => 3],
]);
    }
}
