<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KnownError extends Model
{
    use HasFactory;

    protected $fillable = [
        'error_code',
        'title',
        'description',
        'category',    // TAMBAHAN BARU
        'subcategory', // TAMBAHAN BARU
        'root_cause',
        'workaround',
        'resolution',
        'impact',
        'status',
    ];

    /**
     * Relasi ke Model Incident (One-to-Many)
     * Satu Known Error bisa dihubungkan ke banyak insiden yang memiliki masalah serupa.
     */
    public function incidents()
    {
        return $this->hasMany(Incident::class);
    }

    /**
     * Generate Kode KEDB Otomatis (Format: KE-YYYY-001)
     */
    public static function generateErrorCode(): string
    {
        $year = date('Y');

        $last = self::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        $number = $last ? ((int) substr($last->error_code, -3)) + 1 : 1;

        return 'KE-' . $year . '-' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }
}