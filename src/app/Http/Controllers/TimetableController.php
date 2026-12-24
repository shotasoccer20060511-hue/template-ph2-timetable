<?php

namespace App\Http\Controllers;

use App\Models\TimetableEntry;
use Illuminate\Http\Request;

class TimetableEntryController extends Controller
{
    public function index()
    {
        $entries = TimetableEntry::query()
            ->orderBy('day')
            ->orderBy('period')
            ->get();

        $dayLabels = [
            1 => '月',
            2 => '火',
            3 => '水',
            4 => '木',
            5 => '金',
        ];

        return view('entries.index', compact('entries', 'dayLabels'));
    }

    public function create()
    {
        $dayLabels = [
            1 => '月',
            2 => '火',
            3 => '水',
            4 => '木',
            5 => '金',
        ];

        return view('entries.create', compact('dayLabels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'day' => ['required', 'integer', 'between:1,5'],
            'period' => ['required', 'integer', 'between:1,6'],
            'title' => ['required', 'string', 'max:255'],
            'room' => ['nullable', 'string', 'max:255'],
        ]);

        TimetableEntry::create($validated);

        return redirect('/entries');
    }
}