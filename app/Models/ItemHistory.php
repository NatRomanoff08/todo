<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemHistory extends Model
{
    protected $fillable = ['item_id', 'action', 'actor_name', 'actor_contact', 'note'];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}

