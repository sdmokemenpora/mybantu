<?php

namespace Database\Seeders;

use App\Models\SopTemplate;
use Illuminate\Database\Seeder;

class SopTemplateSeeder extends Seeder
{
    public static function defaultTemplates(): array
    {
        $core = [
            ['area_key' => 'ruang_tamu', 'title' => 'Menyapu & mengepel lantai ruang tamu hingga bersih', 'is_required' => true, 'sort_order' => 10],
            ['area_key' => 'ruang_tamu', 'title' => 'Mengelap debu meja, sofa, rak, dan permukaan kaca', 'is_required' => true, 'sort_order' => 20],
            ['area_key' => 'dapur', 'title' => 'Mencuci peralatan makan/masak & membersihkan bak cuci piring', 'is_required' => true, 'sort_order' => 30],
            ['area_key' => 'dapur', 'title' => 'Mengelap meja dapur, kompor, dan membuang sampah dapur', 'is_required' => true, 'sort_order' => 40],
            ['area_key' => 'kamar_mandi', 'title' => 'Menyikat lantai, kloset, dan membersihkan wastafel kamar mandi', 'is_required' => true, 'sort_order' => 50],
            ['area_key' => 'kamar', 'title' => 'Merapikan tempat tidur, menyapu/mengepel lantai, dan membuang sampah', 'is_required' => true, 'sort_order' => 60],
        ];

        $weeklyExtra = [
            ['area_key' => 'kamar', 'title' => 'Mengganti sprei/sarung bantal & merapikan lemari bagian luar', 'is_required' => true, 'sort_order' => 70],
            ['area_key' => 'dapur', 'title' => 'Membersihkan bagian luar kulkas, dispenser, dan rak bumbu', 'is_required' => true, 'sort_order' => 80],
        ];

        $rows = [];
        foreach ($core as $item) {
            $rows[] = array_merge($item, ['service_type' => 'Harian', 'is_active' => true]);
            $rows[] = array_merge($item, ['service_type' => 'Mingguan', 'is_active' => true]);
        }
        foreach ($weeklyExtra as $item) {
            $rows[] = array_merge($item, ['service_type' => 'Mingguan', 'is_active' => true]);
        }

        return $rows;
    }

    public function run(): void
    {
        foreach (self::defaultTemplates() as $row) {
            SopTemplate::updateOrCreate(
                [
                    'service_type' => $row['service_type'],
                    'area_key' => $row['area_key'],
                    'title' => $row['title'],
                ],
                [
                    'is_required' => $row['is_required'],
                    'sort_order' => $row['sort_order'],
                    'is_active' => $row['is_active'],
                ]
            );
        }
    }
}
