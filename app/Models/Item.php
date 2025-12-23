<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'description',
        'type',
        'status',
        'location',
        'date',
        'contact',
        'reporter_name',
        'reporter_contact'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function histories()
    {
        return $this->hasMany(ItemHistory::class);
    }

    public function images()
    {
        return $this->hasMany(ItemImage::class);
    }
}
