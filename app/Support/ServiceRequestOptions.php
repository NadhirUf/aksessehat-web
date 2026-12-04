<?php

namespace App\Support;

/**
 * Daftar pilihan layanan dan label status kunjungan pendamping.
 * Nilai kunci diselaraskan dengan seeder dan migrasi proyek.
 */
class ServiceRequestOptions
{
    public const TYPES = [
        'juru_bahasa_isyarat' => 'Juru bahasa isyarat',
        'pendamping' => 'Pendampingan petugas',
        'komunikasi_tertulis' => 'Media komunikasi tertulis',
        'kursi_roda' => 'Bantuan kursi roda',
    ];

    public const VISIT_STATUSES = [
        'terjadwal' => 'Terjadwal',
        'berlangsung' => 'Sedang berlangsung',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const REQUEST_STATUSES = [
        'diminta' => 'Diminta',
        'diproses' => 'Diproses',
        'disetujui' => 'Disetujui',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    public static function typeLabel(string $key): string
    {
        return self::TYPES[$key] ?? ucfirst(str_replace('_', ' ', $key));
    }

    public static function visitStatusLabel(string $key): string
    {
        return self::VISIT_STATUSES[$key] ?? ucfirst(str_replace('_', ' ', $key));
    }

    public static function requestStatusLabel(string $key): string
    {
        return self::REQUEST_STATUSES[$key] ?? ucfirst(str_replace('_', ' ', $key));
    }
}
