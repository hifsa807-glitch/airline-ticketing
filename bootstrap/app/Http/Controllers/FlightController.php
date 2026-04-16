<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Flight;
use App\Models\Airport;
use App\Models\Ticket;
use App\Mail\BookingConfirmed;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

class FlightController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // ✅ FIXED: airports bhi pass kar raha hai + filters support
    public function index(Request $request)
    {
        $airports = Airport::all();

        $query = Flight::with(['fromAirport', 'toAirport']);

        if ($request->filled('from')) {
            $query->where('source_airport_id', $request->from);
        }

        if ($request->filled('to')) {
            $query->where('destination_airport_id', $request->to);
        }

        if ($request->filled('date')) {
            $query->whereDate('departure_time', $request->date);
        }

        $flights = $query->get();

        return view('flights.index', compact('flights', 'airports'));
    }

    public function book(Flight $flight)
    {
        return view('flights.book', compact('flight'));
    }

    public function storeBooking(Request $request, Flight $flight)
    {
        $request->validate([
            'passenger_name'  => 'required|string|max:255',
            'passenger_email' => 'required|email',
            'passenger_phone' => 'required|string|max:20',
        ]);

        $seats = $request->seats_booked ?? 1;
        $totalPrice = $flight->price * $seats;

        $booking = $flight->bookings()->create([
            'user_id'         => Auth::id(),
            'passenger_name'  => $request->passenger_name,
            'passenger_email' => $request->passenger_email,
            'passenger_phone' => $request->passenger_phone,
            'seats_booked'    => $seats,
            'total_price'     => $totalPrice,
            'status'          => 'confirmed',
        ]);

        $ticketNumber = 'TKT-' . date('Y') . '-' . str_pad($booking->id, 5, '0', STR_PAD_LEFT);

        Ticket::create([
            'booking_id'      => $booking->id,
            'user_id'         => Auth::id(),
            'flight_id'       => $flight->id,
            'ticket_number'   => $ticketNumber,
            'passenger_name'  => $request->passenger_name,
            'passenger_email' => $request->passenger_email,
            'passenger_phone' => $request->passenger_phone,
            'seats_booked'    => $seats,
            'total_price'     => $totalPrice,
            'status'          => 'confirmed',
        ]);

        Mail::to($request->passenger_email)->send(new BookingConfirmed($flight));

        return redirect()->route('tickets.index')->with('success', 'Booking confirmed! Your ticket is ready.');
    }

    public function create()
    {
        $airports = Airport::all();
        return view('flights.create', compact('airports'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'flight_number'          => 'required',
            'source_airport_id'      => 'required',
            'destination_airport_id' => 'required',
            'departure_time'         => 'required',
            'arrival_time'           => 'required',
            'price'                  => 'required',
        ]);

        Flight::create([
            'flight_number'          => $request->flight_number,
            'source_airport_id'      => $request->source_airport_id,
            'destination_airport_id' => $request->destination_airport_id,
            'departure_time'         => $request->departure_time,
            'arrival_time'           => $request->arrival_time,
            'price'                  => $request->price,
            'total_seats'            => $request->total_seats ?? 100,
            'available_seats'        => $request->total_seats ?? 100,
        ]);

        return redirect()->route('flights.index')->with('success', 'Flight added successfully');
    }

    public function searchForm()
    {
        $airports = Airport::all();
        return view('flights.search', compact('airports'));
    }

    public function searchResults(Request $request)
    {
        $request->validate([
            'source_airport_id'      => 'required',
            'destination_airport_id' => 'required',
        ]);

        $flights = Flight::with(['fromAirport', 'toAirport'])
            ->where('source_airport_id', $request->source_airport_id)
            ->where('destination_airport_id', $request->destination_airport_id)
            ->get();

        return view('flights.results', compact('flights'));
    }
}