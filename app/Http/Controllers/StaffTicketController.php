<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;

class StaffTicketController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'staff']);
    }

    public function resolve(SupportTicket $ticket)
    {
        if ($ticket->assigned_to !== auth()->id()) {
            abort(403);
        }

        $ticket->update(['status' => 'solved']);
        return back()->with('success', 'Ticket marked as solved!');
    }
}