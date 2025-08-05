<?php

namespace App\Http\Controllers;
use App\Models\Comment;
abstract class Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        $request->validate(['content' => 'required']);
        
        Comment::create([
            'content' => $request->content,
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id()
        ]);
        
        return back();
    }
    
}
