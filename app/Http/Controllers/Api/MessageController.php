<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\RespondInvitationRequest;
use App\Http\Resources\Api\EventInvitationResource;
use App\Models\Event;
use App\Models\EventInvitation;
use App\Services\EventInvitationService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventInvitationController extends Controller
{
    public function __construct(private EventInvitationService $service) {}

    public function index(Event $event)
    {
        $this->authorize('manage', $event);
        return EventInvitationResource::collection($event->invitations()->with('invitee')->get());
    }

    public function store(Request $request, Event $event)
    {
        $this->authorize('manage', $event);
        $data = $request->validate([
            'invitee_ids'   => ['required','array','min:1'],
            'invitee_ids.*' => ['integer','exists:users,id'],
            'message'       => ['nullable','string','max:1000'],
            'expires_at'    => ['nullable','date','after:now'],
        ]);
        $created = $this->service->invite(
            $event, $request->user(),
            $data['invitee_ids'], $data['message'] ?? null, $data['expires_at'] ?? null
        );
        return EventInvitationResource::collection($created);
    }

    public function accept(RespondInvitationRequest $r, EventInvitation $invitation)
    {
        $inv = $this->service->respond($invitation, $r->user(), 'accept');
        return new EventInvitationResource($inv->load('event','invitee'));
    }

    public function reject(RespondInvitationRequest $r, EventInvitation $invitation)
    {
        $inv = $this->service->respond($invitation, $r->user(), 'reject');
        return new EventInvitationResource($inv->load('event','invitee'));
    }

    public function showByCode(string $code)
    {
        $inv = EventInvitation::where('code', $code)->firstOrFail();
        return new EventInvitationResource($inv->load('event','invitee'));
    }
}