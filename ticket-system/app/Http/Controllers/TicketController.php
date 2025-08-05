<?php

namespace App\Http\Controllers;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tickets = Ticket::with('responsible')->latest()->get();
    return view('tickets.index', compact('tickets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $technicians = User::where('role', 'technician')->get();
    return view('tickets.create', compact('technicians'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'equipment' => 'required',
            'fault_type' => 'required',
            'problem_description' => 'required',
            'client' => 'required'
        ]);
    
        Ticket::create([
            'number' => 'TKT-' . uniqid(),
            'added_at' => now(),
            ...$request->all(),
            'status' => 'waiting'
        ]);
    
        return redirect()->route('tickets.index');
    }

    /**
     * Display the specified resource.
     */
    public function stats()
    {
        $completed = Ticket::where('status', 'completed')->count();
        
        $avgTime = Ticket::where('status', 'completed')
            ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, added_at, updated_at)) as avg_time')
            ->first()->avg_time ?? 0;
        
        $faultTypes = Ticket::groupBy('fault_type')
            ->selectRaw('fault_type, COUNT(*) as count')
            ->pluck('count', 'fault_type');
            
        return view('stats', compact('completed', 'avgTime', 'faultTypes'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket)
    {
        $technicians = User::where('role', 'technician')->get();
        return view('tickets.edit', compact('ticket', 'technicians'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ticket $ticket)
    {
        $ticket->update($request->all());
        return redirect()->route('tickets.index');
    }
    public function updateStatus(Request $request, Ticket $ticket)
    {
        $oldStatus = $ticket->status;
        $ticket->update(['status' => $request->status]);
        
        // Отправить уведомление
        $users = User::whereIn('role', ['admin', 'technician'])->get();
        Notification::send($users, new StatusChangedNotification($ticket, $oldStatus));
        
        return back();
    }
    public function search(Request $request)
    {
        $tickets = Ticket::where('number', 'like', "%{$request->term}%")
            ->orWhere('client', 'like', "%{$request->term}%")
            ->get();
            
        return view('tickets.index', compact('tickets'));
    }
    public function show(Ticket $ticket)
    {
        // Пометить уведомления как прочитанные
        auth()->user()->unreadNotifications()
            ->where('data->ticket_id', $ticket->id)
            ->update(['read_at' => now()]);
        
        return view('tickets.show', compact('ticket'));
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
