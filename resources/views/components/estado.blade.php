@props(['activa'])

@if ($activa)
    <mark class="activa">Activa</mark>
@else
    <mark class="inactiva">Inactiva</mark>
@endif
