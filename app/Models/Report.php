<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'item_id', 'reporter_name', 'reporter_contact', 'status', 'message'
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
