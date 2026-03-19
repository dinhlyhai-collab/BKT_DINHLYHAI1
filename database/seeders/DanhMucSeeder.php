<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DanhMucSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       DB::table('danh_mucs')->insert([
    ['ten_danh_muc' => 'Điện thoại'],
    ['ten_danh_muc' => 'Laptop'],
    ['ten_danh_muc' => 'Phụ kiện']
]);
    }
}
