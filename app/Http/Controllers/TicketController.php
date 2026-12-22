<?php
namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Jobs\LogTicketCreated;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with('activities')->get();

        return response()->json($tickets);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,normal,high',
        ]);

        $ticket = Ticket::create($validated);

        LogTicketCreated::dispatch($ticket->id);

        return response()->json($ticket, 201);
    }

    public function show(Ticket $ticket)
    {
        return response()->json($ticket->load('activities'));
    }


    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'priority' => 'sometimes|required|in:low,normal,high',
            'status' => 'sometimes|required|string',
        ]);

        $ticket->update($validated);

        $ticket->activities()->create([
            'message' => 'Ticket updated successfully',
        ]);

        return response()->json($ticket->load('activities'));
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();

        return response()->json([
            'message' => 'Ticket deleted successfully'
        ]);
    }
}
