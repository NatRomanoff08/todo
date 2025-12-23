<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemHistory;
use Illuminate\Http\Request;

class ItemHistoryController extends Controller
{
    public function store(Request $request, Item $item)
    {
        $data = $request->validate([
            'action' => 'required|in:reported,found,claimed,returned,note',
            'actor_name' => 'nullable|string|max:100',
            'actor_contact' => 'nullable|string|max:100',
            'note' => 'nullable|string',
        ]);

        $data['item_id'] = $item->id;
        ItemHistory::create($data);

        // OPTIONAL: sinkron status item dari action
        if ($data['action'] === 'claimed') $item->update(['status' => 'claimed']);
        if ($data['action'] === 'returned') $item->update(['status' => 'returned']);

        return back()->with('ok', 'Riwayat ditambah');
    }

    public function destroy(Item $item, ItemHistory $history)
    {
        // pastiin history milik item yang sama
        if ($history->item_id !== $item->id) abort(404);

        $history->delete();
        return back()->with('ok', 'Riwayat dihapus');
    }
}
