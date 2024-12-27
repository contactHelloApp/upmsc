@props(['icon', 'title', 'description'])

<div class="mission-card">
    <svg class="mission-icon" fill="none" stroke="#e74c3c" stroke-width="2" viewbox="0 0 24 24">
        {!! $icon !!}
    </svg>
    <h3>{{ $title }}</h3>
    <p>{{ $description }}</p>
</div>
