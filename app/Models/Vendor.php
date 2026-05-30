<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $fillable = [
        'name',
        'description'
    ];

    /* ================= RELATIONS ================= */

    public function offers()
    {
        return $this->hasMany(Offer::class);
    }

    /* ================= HELPERS ================= */

    public function activeOffers()
    {
        return $this->offers()->where('status', Offer::STATUS_LIVE);
    }
}
