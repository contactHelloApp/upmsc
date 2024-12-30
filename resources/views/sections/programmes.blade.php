<section class="section" id="programmes">
    <h2>Nos Programmes</h2>
    <div class="programs">
        <!-- Licences -->
        @foreach($formations->where('type', 'licence') as $formation)
            <div class="program-card" style="background-image: url('{{ asset('storage/' . $formation->image) }}')">
                <h3>{{ $formation->name }}</h3>
                <p class="description">{{ $formation->description }}</p>
                <!-- <a class="btn" href="programmes/{{ Str::slug($formation->name) }}">En savoir plus</a> -->
            </div>
        @endforeach

        <!-- Masters -->
        <div style="grid-column: 1/-1; margin: 2rem 0;">
            <h2 style="color: var(--accent);">Masters</h2>
        </div>

        @foreach($formations->where('type', 'master') as $formation)
            <div class="program-card" style="background-image: url('{{ asset('storage/' . $formation->image) }}')">
                <h3>{{ $formation->name }}</h3>
                <p class="description">{{ $formation->description }}</p>
                <!-- <a class="btn" href="programmes/{{ Str::slug($formation->name) }}">En savoir plus</a> -->
            </div>
        @endforeach
    </div>
</section>
