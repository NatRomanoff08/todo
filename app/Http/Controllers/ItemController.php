<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with(['category', 'histories' => function ($q) {
            $q->latest();
        }])->latest()->get();

        return view('items.index', compact('items'));
    }


    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // VALIDASI biar aman + rapih
        $data = $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'title'            => 'required|min:3|max:150',
            'description'      => 'nullable|string',
            'type'             => 'required|in:lost,found',
            'status'           => 'required|in:open,claimed,returned',
            'location'         => 'nullable|string|max:150',
            'date'             => 'nullable|date',
            'contact'          => 'nullable|string|max:150',

            // "report" digabung di item
            'reporter_name'    => 'nullable|string|max:100',
            'reporter_contact' => 'nullable|string|max:150',
        ]);

        // bikin item
        $item = Item::create($data);

        // auto bikin RIWAYAT awal (reported)
        $item->histories()->create([
            'action'        => 'reported',
            'actor_name'    => $data['reporter_name'] ?? null,
            'actor_contact' => $data['reporter_contact'] ?? null,
            'note'          => 'Item dibuat / dilaporkan',
        ]);

        return redirect()->route('items.index')->with('ok', 'Item ditambah');
    }

    public function show(Item $item)
    {
        $item->load(['category', 'histories' => function ($q) {
            $q->latest();
        }]);

        return view('items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        $categories = Category::orderBy('name')->get();
        return view('items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item)
    {
        $data = $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'title'            => 'required|min:3|max:150',
            'description'      => 'nullable|string',
            'type'             => 'required|in:lost,found',
            'status'           => 'required|in:open,claimed,returned',
            'location'         => 'nullable|string|max:150',
            'date'             => 'nullable|date',
            'contact'          => 'nullable|string|max:150',

            'reporter_name'    => 'nullable|string|max:100',
            'reporter_contact' => 'nullable|string|max:150',
        ]);

        // cek perubahan status (buat bikin riwayat otomatis)
        $oldStatus = $item->status;

        $item->update($data);

        // OPTIONAL: auto tambah history kalau status berubah
        if ($oldStatus !== $item->status) {
            $action = match ($item->status) {
                'open'     => 'note',
                'claimed'  => 'claimed',
                'returned' => 'returned',
            };

            $note = match ($item->status) {
                'open'     => 'Status diubah menjadi OPEN',
                'claimed'  => 'Status diubah menjadi CLAIMED',
                'returned' => 'Status diubah menjadi RETURNED',
            };

            $item->histories()->create([
                'action'        => $action,
                'actor_name'    => $data['reporter_name'] ?? null,
                'actor_contact' => $data['reporter_contact'] ?? null,
                'note'          => $note,
            ]);
        }

        return redirect()->route('items.index')->with('ok', 'Item diupdate');
    }

    public function destroy(Item $item)
    {
        $item->delete();
        return back()->with('ok', 'Item dihapus');
    }
}
