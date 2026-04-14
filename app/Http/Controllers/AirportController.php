<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Airport;

class AirportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // Optional: add role later
        // $this->middleware('role:admin');
    }

    public function index()
    {
        $airports = Airport::all();
        return view('airports.index', compact('airports'));
    }

    public function create()
    {
        return view('airports.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:airports,code',
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
        ]);

        Airport::create($request->all());

        return redirect()->route('airports.index')->with('success', 'Airport added successfully.');
    }

    public function edit(Airport $airport)
    {
        return view('airports.edit', compact('airport'));
    }

    public function update(Request $request, Airport $airport)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:airports,code,'.$airport->id,
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
        ]);

        $airport->update($request->all());

        return redirect()->route('airports.index')->with('success', 'Airport updated successfully.');
    }

    public function destroy(Airport $airport)
    {
        $airport->delete();
        return redirect()->route('airports.index')->with('success', 'Airport deleted successfully.');
    }
}