<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use App\Models\SupportReply;
use Illuminate\Http\Request;

class HelpdeskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            $tickets = SupportTicket::with(['user', 'assignedAgent'])
                        ->latest()->get();
        } elseif ($user->role === 'staff') {
            $tickets = SupportTicket::where('assigned_to', $user->id)
                        ->with(['user'])->latest()->get();
        } else {
            $tickets = SupportTicket::where('user_id', $user->id)
                        ->latest()->get();
        }

        return view('helpdesk.index', compact('tickets'));
    }

    public function create()
    {
        return view('helpdesk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|min:5',
            'description' => 'required|min:10',
            'priority'    => 'required|in:low,medium,high',
        ]);

        SupportTicket::create([
            'user_id'     => auth()->id(),
            'title'       => $request->title,
            'description' => $request->description,
            'priority'    => $request->priority,
            'status'      => 'open',
        ]);

        return redirect()->route('helpdesk.index')
            ->with('success', 'Support ticket submitted successfully!');
    }

    public function show(SupportTicket $ticket)
    {
        $user = auth()->user();

        if (!$user->hasRole('admin') &&
            $user->role !== 'staff' &&
            $ticket->user_id !== $user->id) {
            abort(403);
        }

        $ticket->load(['replies.user', 'assignedAgent', 'user']);
        return view('helpdesk.show', compact('ticket'));
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        $request->validate(['message' => 'required|min:2']);

        SupportReply::create([
            'ticket_id' => $ticket->id,
            'user_id'   => auth()->id(),
            'message'   => $request->message,
        ]);

        if (auth()->user()->role === 'staff' || auth()->user()->hasRole('admin')) {
            $ticket->update(['status' => 'in_progress']);
        }

        return back()->with('success', 'Reply sent!');
    }
}