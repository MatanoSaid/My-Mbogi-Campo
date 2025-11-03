<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventType extends Model
{
    protected $fillable = ['name', 'color'];

    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'event_type_id');
    }
    public function scopePublic($query)
{
    return $query->where('is_admin_only', false);
}

}