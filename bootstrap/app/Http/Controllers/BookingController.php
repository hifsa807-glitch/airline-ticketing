<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use App\Models\Ticket;

class BookingController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('admin') || $user->hasRole('staff')) {
            // Admin/staff see all bookings
            $bookings = Booking::all();
        } else {
            // Passenger sees only their own bookings
            $bookings = Booking::where('user_id', $user->id)->get();
        }

        return view('bookings.index', compact('bookings'));
    }

public function store(Request $request)
{
    // Booking banao
    $booking = Booking::create([
        'user_id'      => Auth::id(),
        'flight_id'    => $request->flight_id,
        'seats_booked' => $request->seats_booked ?? 1,
        'total_price'  => $request->total_price ?? 1000,
        'status'       => 'confirmed',
    ]);

    // Unique ticket number generate karo
    $ticketNumber = 'TKT-' . date('Y') . '-' . str_pad($booking->id, 5, '0', STR_PAD_LEFT);

    // Ticket banao
    Ticket::create([
        'booking_id'      => $booking->id,
        'user_id'         => Auth::id(),
        'flight_id'       => $request->flight_id,
        'ticket_number'   => $ticketNumber,
        'passenger_name'  => $request->passenger_name,
        'passenger_email' => $request->passenger_email,
        'passenger_phone' => $request->passenger_phone,
        'seats_booked'    => $request->seats_booked ?? 1,
        'total_price'     => $request->total_price ?? 1000,
        'status'          => 'confirmed',
    ]);

    return redirect()->route('tickets.index')->with('success', 'Booking confirmed! Your ticket is ready.');
}

}