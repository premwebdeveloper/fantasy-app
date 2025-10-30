<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fixture;
use Illuminate\Http\Request;

class FixtureController extends Controller
{
    public function index()
    {
        $fixtures = Fixture::latest()->get();
        return view('admin.fixtures.index', compact('fixtures'));
    }

    public function create()
    {
        return view('admin.fixtures.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'team_a' => 'required|string|max:255',
            'team_b' => 'required|string|max:255',
            'venue' => 'nullable|string|max:255',
            'format' => 'required|in:T10,T20,ODI,Test',
            'start_time' => 'required|date',
        ]);

        Fixture::create($request->all());
        return redirect()->route('admin.fixtures.index')->with('success', 'Fixture created successfully!');
    }

    public function edit(Fixture $fixture)
    {
        return view('admin.fixtures.edit', compact('fixture'));
    }

    public function update(Request $request, Fixture $fixture)
    {
        $request->validate([
            'team_a' => 'required|string|max:255',
            'team_b' => 'required|string|max:255',
            'venue' => 'nullable|string|max:255',
            'format' => 'required|in:T10,T20,ODI,Test',
            'start_time' => 'required|date',
        ]);

        $fixture->update($request->all());
        return redirect()->route('admin.fixtures.index')->with('success', 'Fixture updated successfully!');
    }

    public function destroy(Fixture $fixture)
    {
        $fixture->delete();
        return redirect()->route('admin.fixtures.index')->with('success', 'Fixture deleted!');
    }
}
