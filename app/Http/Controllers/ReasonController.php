<?php

namespace App\Http\Controllers;

use App\Models\Reason;
use Illuminate\Http\Request;

class ReasonController extends Controller
{
    public function index()
    {
        $reasons = Reason::all();
        return view('reasons.index', compact('reasons'));
    }

    public function create()
    {
        return view('reasons.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        Reason::create($request->all());

        return redirect()->route('reasons.index')->with('success', 'Reason created successfully.');
    }

    public function edit(Reason $reason)
    {
        return view('reasons.edit', compact('reason'));
    }

    public function update(Request $request, Reason $reason)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $reason->update($request->all());

        return redirect()->route('reasons.index')->with('success', 'Reason updated successfully.');
    }

    public function destroy(Reason $reason)
    {
        $reason->delete();

        return redirect()->route('reasons.index')->with('success', 'Reason deleted successfully.');
    }
}
