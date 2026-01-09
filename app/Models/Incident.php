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
        'sla_breached',
        'incident_date',
        'incident_time',
        'duration_minutes',
        'short_description',
        'description',
        'category',
        'subcategory',
        'priority',
        'state',
    ];

    protected $casts = [
        'is_major' => 'boolean',
        'sla_breached' => 'boolean',
        'incident_date' => 'date',
        'incident_time' => 'datetime:H:i',
    ];

    /**
     * Auto-generate Incident Number
     * Format: INC-2024-001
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
