<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Item;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::with('item')->latest()->get();
        return view('reports.index', compact('reports'));
    }

    public function create()
    {
        $items = Item::orderBy('title')->get();
        return view('reports.create', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_id'          => 'required|exists:items,id',
            'reporter_name'    => 'required|min:2',
            'reporter_contact' => 'nullable',
            'status'           => 'required|in:pending,verified,rejected',
            'message'          => 'nullable',
        ]);

        Report::create($data);
        return redirect()->route('reports.index')->with('ok', 'Report ditambah');
    }

    public function edit(Report $report)
    {
        $items = Item::orderBy('title')->get();
        return view('reports.edit', compact('report','items'));
    }

    public function update(Request $request, Report $report)
    {
        $data = $request->validate([
            'item_id'          => 'required|exists:items,id',
            'reporter_name'    => 'required|min:2',
            'reporter_contact' => 'nullable',
            'status'           => 'required|in:pending,verified,rejected',
            'message'          => 'nullable',
        ]);

        $report->update($data);
        return redirect()->route('reports.index')->with('ok', 'Report diupdate');
    }

    public function destroy(Report $report)
    {
        $report->delete();
        return back()->with('ok', 'Report dihapus');
    }
}
