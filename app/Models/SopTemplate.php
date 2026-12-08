<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SopTemplate extends Model
{
    use HasFactory;

    protected $table = 'sop_templates';

    protected $fillable = [
        'service_type',
        'area_key',
        'title',
        'is_required',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Daftar template SOP standar bawaan untuk fallback saat tabel sop_templates kosong.
     *
     * @return array<int, array<string, mixed>>
     */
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
}
