@extends('layouts.portal')

@section('title', 'Lines - Nador Bus Online')
@section('description', 'Explore the lines, schedules, stops, and digital transport services of Nador Bus Online.')

@section('content')
    <section class="section section-panel">
        <div class="section-heading section-heading--center">
            <p>Lines</p>
            <h2>Everything riders need to move</h2>
            <span>Each service card below maps to a real transport task used in Nador Bus Online.</span>
        </div>

        <div class="style-grid">
            @foreach ($portal['services'] as $service)
                <article class="style-card" style="--accent: {{ $service['accent'] }};">
                    <div class="style-card__vehicle" aria-hidden="true">
                        <img
                            class="style-card__image"
                            src="{{ asset($service['image']) }}"
                            alt="{{ $service['alt'] }}"
                        >
                    </div>
                    <strong>{{ $service['name'] }}</strong>
                    <span>{{ $service['note'] }}</span>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section bus-spotlight">
        <div class="bus-spotlight__copy section-heading section-heading--left">
            <p>Fleet visual</p>
            <h2>A clean bus image for the network</h2>
            <span>
                Kept intentionally simple so the page feels premium and the transport
                service stays the focus.
            </span>
        </div>

        <figure class="bus-spotlight__media">
            <img
                src="{{ asset('images/hero/bus-road.jpg') }}"
                alt="Bus driving on the road"
            >
            <figcaption>Reference image for the Lines section</figcaption>
        </figure>
    </section>

    <section class="section info-slab">
        <div class="info-slab__intro section-heading section-heading--left">
            <p>Network scope</p>
            <h2>Official service data</h2>
            <span>The portal is backed by the current Nador transport data and service standards.</span>
        </div>

        <div class="features-grid">
            @foreach ($portal['features'] as $feature)
                <article class="feature-card">
                    <div class="feature-card__icon" aria-hidden="true">{{ $feature['icon'] }}</div>
                    <h3>{{ $feature['title'] }}</h3>
                    <p>{{ $feature['text'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endsection
