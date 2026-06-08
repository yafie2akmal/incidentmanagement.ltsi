<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    use HasFactory;

    protected $fillable = [
        'incident_number',
        'raised_by',
        'received_by',
        'location',
        'is_major',
        'incident_date',
        'incident_time',
        'duration_minutes',
        'short_description',
        'description',
        'category',
        'subcategory',
        'priority',
        'state',
        'assigned_to', 
        'closed_at',  
        'known_error_id', // Relasi KEDB sudah siap
    ];

    protected $casts = [
        'is_major' => 'boolean',
        'incident_date' => 'date',
        'incident_time' => 'datetime:H:i',
        'closed_at' => 'datetime', 
    ];

    // ===============================================================
    // TAMBAHAN: Helper untuk mengecek apakah insiden terkunci
    // ===============================================================
    /**
     * Cek apakah status insiden sudah 'Closed' (Terkunci)
     */
    public function isClosed(): bool
    {
        return $this->state === 'Closed';
    }

    /**
     * Relasi ke Known Error Database (KEDB)
     */
    public function knownError()
    {
        return $this->belongsTo(KnownError::class);
    }

    /**
     * Auto-generate Incident Number
     * Format: INC-YYYY-001
     */
    public static function generateIncidentNumber(): string
    {
        $year = now()->year;

        $last = self::whereYear('created_at', $year)
            ->orderByDesc('id')
            ->first();

        $next = $last
            ? ((int) substr($last->incident_number, -3)) + 1
            : 1;

        return sprintf('INC-%s-%03d', $year, $next);
    }
}