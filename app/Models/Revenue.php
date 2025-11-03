<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Revenue extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'event_id',
        'source_type',
        'amount',
        'revenue_date',
        'payment_method',
        'status',
        'member_id',
        'attendee_id',
        'reference_number',
        'transaction_id',
        'description',
        'receipt',
        'is_recurring',
        'is_taxable',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'revenue_date' => 'date',
        'is_recurring' => 'boolean',
        'is_taxable' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    protected $with = ['event']; // automatically load event

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function attendee(): BelongsTo
    {
        return $this->belongsTo(Attendee::class);
    }
}
