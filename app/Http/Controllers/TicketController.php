<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Flight;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;




class TicketController extends Controller
{
    // Passenger: apni tickets dekhe
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('admin') || $user->hasRole('staff')) {
            $tickets = Ticket::with(['user', 'flight'])->latest()->get();
        } else {
            $tickets = Ticket::with(['flight'])
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        }

        return view('tickets.index', compact('tickets'));
    }


public function cancel(Ticket $ticket)
{
    if (!Auth::user()->hasRole('admin') && $ticket->user_id !== Auth::id()) {
        abort(403);
    }
    $ticket->update(['status' => 'cancelled']);
    $ticket->booking->update(['status' => 'cancelled']);
    return redirect()->route('tickets.index')->with('success', 'Ticket cancelled successfully.');
}
    // ✅ Create form
    // public function create()
    // {
    //     $flights = Flight::all();
    //     return view('tickets.create', compact('flights'));
    // }

    // ✅ Store ticket
    public function store(Request $request)
    {
        $request->validate([
            'flight_id' => 'required|exists:flights,id',
            'seats' => 'required|integer|min:1',
        ]);

        Ticket::create([
            'user_id' => Auth::id(),
            'flight_id' => $request->flight_id,
            'seats' => $request->seats,
            'price' => 1000 * $request->seats, // simple calculation
            'status' => 'booked',
        ]);

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket booked successfully!');
    }

    // Single ticket detail / print view
    public function show(Ticket $ticket)
    {
        if (!Auth::user()->hasRole('admin') && $ticket->user_id !== Auth::id()) {
            abort(403);
        }

        return view('tickets.show', compact('ticket'));
    }
}