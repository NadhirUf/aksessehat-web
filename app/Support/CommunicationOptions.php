<?php

namespace App\Support;

/**
 * Daftar pilihan untuk profil komunikasi.
 * Dipakai bersama oleh Form Request dan tampilan.
 * Sesuaikan isinya dengan kebutuhan proyek.
 */
class CommunicationOptions
{
    public const DISABILITY_TYPES = [
        'tuli' => 'Tuli',
        'tuna_wicara' => 'Tuna wicara',
        'lainnya' => 'Lainnya',
    ];

    public const PREFERRED_METHODS = [
        'bisindo' => 'Bahasa isyarat (BISINDO)',
        'tulisan' => 'Tulisan',
        'baca_bibir' => 'Baca gerak bibir',
        'gambar' => 'Gambar atau kartu',
        'bicara' => 'Bicara',
    ];

    public static function label(string $group, string $key): string
    {
        $options = $group === 'disability' ? self::DISABILITY_TYPES : self::PREFERRED_METHODS;

        return $options[$key] ?? $key;
    }
}
