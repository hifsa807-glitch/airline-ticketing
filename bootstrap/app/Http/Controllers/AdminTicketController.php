<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Http\Request;

class AdminTicketController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function assign(Request $request, SupportTicket $ticket)
    {
        $request->validate(['assigned_to' => 'required|exists:users,id']);

        $ticket->update([
            'assigned_to' => $request->assigned_to,
            'status'      => 'pending',
        ]);

        return back()->with('success', 'Agent assigned!');
    }

    public function updateStatus(Request $request, SupportTicket $ticket)
    {
        $request->validate([
            'status' => 'required|in:open,pending,in_progress,solved',
        ]);

        $ticket->update(['status' => $request->status]);
        return back()->with('success', 'Status updated!');
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate(['role' => 'required|in:user,staff,admin']);
        $user->update(['role' => $request->role]);
        return back()->with('success', 'Role updated!');
    }
}