<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Flight;
use App\Models\Booking;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // ── TOP STATS ──
        $totalFlights = Flight::count();

        if ($user->hasRole('admin')) {
            $totalBookings = Booking::count();
            $totalRevenue  = Booking::sum('total_price');
        } else {
            $totalBookings = Booking::where('user_id', $user->id)->count();
            $totalRevenue  = Booking::where('user_id', $user->id)->sum('total_price');
        }

        // ── RECENT BOOKINGS ──
        if ($user->hasRole('admin')) {
            $bookings = Booking::with('flight', 'user')->latest()->take(5)->get();
        } else {
            $bookings = Booking::with('flight', 'user')
                        ->where('user_id', $user->id)->latest()->take(5)->get();
        }

        // ── FLIGHT SHARE (Donut) ──
        if ($user->hasRole('admin')) {
            $flightShare = Booking::join('flights', 'bookings.flight_id', '=', 'flights.id')
                            ->select('flights.id', DB::raw('count(bookings.id) as total'))
                            ->groupBy('flights.id')
                            ->get();
        } else {
            $flightShare = collect([]);
        }

        // ── MONTHLY STATS ──
        $months      = [];
        $bookingData = [];
        $revenueData = [];

        for ($i = 5; $i >= 0; $i--) {
            $month    = now()->subMonths($i)->format('M Y');
            $months[] = $month;

            $query = Booking::whereYear('created_at',  now()->subMonths($i)->year)
                            ->whereMonth('created_at', now()->subMonths($i)->month);

            if (!$user->hasRole('admin')) {
                $query->where('user_id', $user->id);
            }

            $monthlyStats = $query->select(
                DB::raw('count(*) as total_bookings'),
                DB::raw('sum(total_price) as total_revenue')
            )->first();

            $bookingData[] = $monthlyStats->total_bookings ?? 0;
            $revenueData[] = $monthlyStats->total_revenue  ?? 0;
        }

        // ── HELPDESK STATS ──
        if ($user->hasRole('admin')) {
            $supportStats = [
                'total'       => SupportTicket::count(),
                'open'        => SupportTicket::where('status', 'open')->count(),
                'in_progress' => SupportTicket::where('status', 'in_progress')->count(),
                'solved'      => SupportTicket::where('status', 'solved')->count(),
            ];
            $supportTickets = SupportTicket::with(['user', 'assignedAgent'])
                                ->latest()->take(5)->get();
            $staffUsers = User::where('role', 'staff')->get();

        } elseif ($user->role === 'staff') {
            $supportStats = [
                'total'       => SupportTicket::where('assigned_to', $user->id)->count(),
                'in_progress' => SupportTicket::where('assigned_to', $user->id)
                                    ->where('status', 'in_progress')->count(),
                'solved'      => SupportTicket::where('assigned_to', $user->id)
                                    ->where('status', 'solved')->count(),
                'open'        => 0,
            ];
            $supportTickets = SupportTicket::where('assigned_to', $user->id)
                                ->with(['user'])->latest()->get();
            $staffUsers = collect([]);

        } else {
            $supportStats = [
                'total'  => SupportTicket::where('user_id', $user->id)->count(),
                'open'   => SupportTicket::where('user_id', $user->id)
                                ->whereIn('status', ['open', 'pending'])->count(),
                'solved' => SupportTicket::where('user_id', $user->id)
                                ->where('status', 'solved')->count(),
                'in_progress' => 0,
            ];
            $supportTickets = SupportTicket::where('user_id', $user->id)
                                ->latest()->take(5)->get();
            $staffUsers = collect([]);
        }

        return view('dashboard', compact(
            'totalFlights',
            'totalBookings',
            'totalRevenue',
            'bookings',
            'flightShare',
            'months',
            'bookingData',
            'revenueData',
            'supportStats',
            'supportTickets',
            'staffUsers'
        ));
    }
}