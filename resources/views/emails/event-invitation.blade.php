<h2>Invitación: {{ $event->name }}</h2>
<p>{{ $event->description }}</p>
<p>Inicio: {{ $event->start_date }} ({{ $event->time_zone }})</p>
@if($message)
  <p><strong>Mensaje del anfitrión:</strong> {{ $message }}</p>
@endif
<p><a href="{{ $acceptUrl }}">Aceptar / Ver invitación</a></p>