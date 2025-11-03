<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'names', // Added this critical field
        'gender',
        'phone', // Added since used in getFormattedPhoneAttribute
        'emergency_contact',
        'joined_date',
        'membership_type',
        'membership_id',
        'is_active',
        'skills',
        'preferred_language',
        'occupation',
        'email', // Recommended to add if used
        'avatar',
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
        'skills' => 'array',
        'joined_date' => 'date'
    ];

    protected $appends = ['formatted_phone']; // Makes it available in JSON

    // Relationship to events where member is organizer
    public function organizedEvents(): HasMany
    {
        return $this->hasMany(Event::class, 'organizer_id');
    }

    // Accessor for formatted phone number
    public function getFormattedPhoneAttribute(): string
    {
        $phone = $this->phone ?? '';
        
        if (empty($phone)) {
            return '';
        }

        if (str_starts_with($phone, '254')) {
            return '+'.$phone;
        }

        if (str_starts_with($phone, '0')) {
            return '+254'.substr($phone, 1);
        }

        return $phone;
    }

    // Helper method for select dropdowns
    public function getFullNameAttribute(): string
    {
        return $this->names . ($this->membership_id ? " ({$this->membership_id})" : '');
    }
}