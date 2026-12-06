<?php

namespace App\Http\Controllers;


namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    // GET: Obtener todos los tickets
    public function index()
    {
        return response()->json(
            Ticket::orderBy('created_at', 'desc')->get()
        );
    }

    // POST: Crear un nuevo ticket
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'sometimes|in:open,in_progress,resolved,closed',
            'priority' => 'sometimes|in:low,medium,high,critical',
            'user_id' => 'required|string',
            'assigned_to' => 'nullable|string',
        ]);

        $ticket = Ticket::create($validated);

        return response()->json($ticket, 201);
    }


    // GET: Obtener un ticket por su ID
    public function show(string $id)
    {
        $ticket = Ticket::find($id);

        if (!$ticket) {
            return response()->json([
                'message' => 'Ticket not found'
            ], 404);
        }

        return response()->json($ticket, 200);
    }


    // PUT: Actualizar un ticket existente
    public function update(Request $request, string $id)
    {
        $ticket = Ticket::find($id);

        if (!$ticket) {
            return response()->json([
                'message' => 'Ticket not found'
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'status' => 'sometimes|in:open,in_progress,resolved,closed',
            'priority' => 'sometimes|in:low,medium,high,critical',
            'user_id' => 'sometimes|string',
            'assigned_to' => 'nullable|string',
        ]);

        $ticket->update($validated);

        return response()->json($ticket, 200);
    }

    // DELETE: Eliminar un ticket
    public function destroy(string $id)
    {
        $ticket = Ticket::find($id);

        if (!$ticket) {
            return response()->json([
                'message' => 'Ticket not found'
            ], 404);
        }

        $ticket->delete();

        return response()->json([
            'message' => 'Ticket deleted successfully'
        ], 200);
    }
}
