<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    protected $fillable = [
        'vendor_id',
        'title',
        'description',
        'reward',
        'start_date',
        'end_date',
        'max_applications',
        'status'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'reward' => 'float'
    ];

    /* ================= CONSTANTS ================= */

    const STATUS_DRAFT = 'draft';
    const STATUS_LIVE = 'live';
    const STATUS_PAUSED = 'paused';
    const STATUS_CLOSED = 'closed';

    /* ================= RELATIONS ================= */

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    /* ================= SCOPES ================= */

    public function scopeLive($query)
    {
        return $query->where('status', self::STATUS_LIVE)
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now());
    }

    /* ================= HELPERS ================= */

    public function isLive()
    {
        return $this->status === self::STATUS_LIVE
            && now()->between($this->start_date, $this->end_date);
    }
}
