<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\{
    StoreEventRequest, UpdateEventRequest, ExtendEventRequest,
    CloseEventRequest, CancelEventRequest
};
use App\Http\Resources\EventResource;
use App\Http\Resources\EventDetailResource;
use App\Models\Event;
use App\Services\EventService;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function __construct(private EventService $service) {}

    public function index(Request $request)
    {
        $q = Event::query()->with('host')->orderByDesc('start_date');
        if ($s = $request->query('status'))   $q->where('status', $s);
        if ($p = $request->query('privacy'))  $q->where('privacy', $p);
        if ($request->boolean('mine'))        $q->where('user_id', $request->user()->id);
        return EventResource::collection($q->paginate(20));
    }

    public function store(StoreEventRequest $request)
    {
        $event = $this->service->create($request->user(), $request->validated());
        return new EventDetailResource($event->load('host','commissionLevel'));
    }

    public function show(Event $event)
    {
        $this->authorize('view', $event);
        return new EventDetailResource($event->load('host','commissionLevel','raffles','invitations.invitee'));
    }

    public function update(UpdateEventRequest $request, Event $event)
    {
        $event = $this->service->update($event, $request->validated());
        return new EventDetailResource($event->load('host','commissionLevel'));
    }

    public function extend(ExtendEventRequest $request, Event $event)
    {
        $event = $this->service->extend($event, $request->validated());
        return new EventDetailResource($event->load('host','commissionLevel'));
    }

    public function close(CloseEventRequest $request, Event $event)
    {
        $event = $this->service->close($event, $request->input('reason'));
        return new EventDetailResource($event->load('host','commissionLevel'));
    }

    public function cancel(CancelEventRequest $request, Event $event)
    {
        $event = $this->service->cancel($event, $request->input('reason'));
        return new EventDetailResource($event->load('host','commissionLevel'));
    }
}