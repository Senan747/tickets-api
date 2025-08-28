<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\TicketFilter;
use App\Http\Requests\Api\V1\ReplaceTicketRequest;
use App\Http\Requests\Api\V1\StoreTicketRequest;
use App\Http\Requests\Api\V1\UpdateTicketRequest;
use App\Http\Resources\V1\TicketResource;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Http\Controllers\Api\V1\ApiController;

class UserTicketsController extends ApiController
{
    public function index($user_id, TicketFilter $filters) {
        return TicketResource::collection(Ticket::where('user_id', $user_id)->filter($filters)->get());
    }

    public function store($user_id, StoreTicketRequest $request) {
        return new TicketResource(Ticket::create($request->mappedAttributes()));
    }

    public function replace($user_id, $ticket_id, ReplaceTicketRequest $request) {
        try {
            $ticket = Ticket::findOrFail($ticket_id);

            if($ticket->user_id == $user_id) {
                $ticket->update($request->mappedAttributes());

                return new TicketResource($ticket);
            } else {
                return $this->response('Ticket doesn\'t belong to this user', [], 400);
            }
        } catch (ModelNotFoundException $e) {
            return $this->response('Ticket not found', [], 404);
        }
    }

    public function update($user_id, $ticket_id, UpdateTicketRequest $request) {
        try {
            $ticket = Ticket::findOrFail($ticket_id);

            if($ticket->user_id == $user_id) {
                $ticket->update($request->mappedAttributes());

                return new TicketResource($ticket);
            } else {
                return $this->response('Ticket doesn\'t belong to this user', [], 400);
            }
        } catch (ModelNotFoundException $e) {
            return $this->response('Ticket not found', [], 404);
        }
    }
    public function destroy($user_id, $ticket_id)
    {
        try {
            $ticket = Ticket::findOrFail($ticket_id);

            $user = User::find($user_id);
            if (!$user) {
                return $this->response('User not found', [], 404);
            }

            $ticket = Ticket::findOrFail($ticket_id);

            if ($ticket->user_id != $user_id) {
                return $this->response('User does not have that ticket', [], 403);
            }

            $ticket->delete();

            return $this->response('Ticket deleted successfully', [], 200);
        } catch (ModelNotFoundException $e) {
            return $this->response('Ticket not found', [], 404);
        }
    }
}
