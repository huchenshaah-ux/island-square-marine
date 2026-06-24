<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Quotation extends Model
{
    protected $fillable = [
        'reference', 'full_name', 'company_name', 'email', 'phone',
        'location', 'boat_type', 'material', 'length', 'width',
        'passenger_capacity', 'engine_requirements', 'intended_use',
        'budget', 'description', 'attachments', 'status', 'admin_notes',
    ];

    protected $casts = [
        'attachments' => 'array',
    ];

    public static function booted(): void
    {
        static::creating(function (Quotation $quotation) {
            if (empty($quotation->reference)) {
                $quotation->reference = 'ISB-'.strtoupper(Str::random(8));
            }
            $quotation->status = $quotation->status ?? 'pending';
        });
    }

    public static function statuses(): array
    {
        return [
            'pending' => 'Pending',
            'reviewing' => 'Reviewing',
            'quoted' => 'Quoted',
            'accepted' => 'Accepted',
            'declined' => 'Declined',
        ];
    }
}
