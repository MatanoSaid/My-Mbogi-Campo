<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attendee extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'avatar',
        'organization',
        'job_title',
        'gender',
        'age',
        'event_id',
        'member_id',
        'ticket_type',
        'ticket_price',
        'registration_date',
        'status',
        'notes',
        'interests',
        'dietary_restrictions',
        'requires_accommodation',
        'newsletter_subscription',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'ticket_price' => 'decimal:2',
        'registration_date' => 'date',
        'requires_accommodation' => 'boolean',
        'newsletter_subscription' => 'boolean',
        'is_active' => 'boolean',
        'interests' => 'array',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the event that the attendee belongs to.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the member that the attendee belongs to.
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}