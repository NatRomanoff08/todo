<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemImage;
use Illuminate\Http\Request;

class ItemImageController extends Controller
{
    public function store(Request $request, Item $item)
    {
        $data = $request->validate([
            'image'   => 'required|image|max:2048',
            'caption' => 'nullable|string|max:150',
        ]);

        $path = $request->file('image')->store('items','public');

        $item->images()->create([
            'image_path' => $path,
            'caption'    => $data['caption'] ?? null,
        ]);

        return back()->with('ok','Gambar ditambahkan');
    }

    public function destroy(Item $item, ItemImage $image)
    {
        if ($image->item_id !== $item->id) abort(404);

        \Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return back()->with('ok','Gambar dihapus');
    }
}
