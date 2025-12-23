<?php

namespace App\Http\Controllers;

use App\Models\Item;

class ImagePageController extends Controller
{
    public function index()
    {
        $items = Item::latest()->get();
        return view('images.index', compact('items'));
    }
}
