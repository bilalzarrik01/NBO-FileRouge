@extends('layouts.portal')

@section('title', 'Services - Nador Bus Online')
@section('description', 'Explore the service categories, network scope, and transport standards of Nador Bus Online.')

@section('content')
    <section class="section section-panel">
        <div class="section-heading section-heading--center">
            <p>Services</p>
            <h2>Everything the portal covers</h2>
            <span>Services are grouped around the actions riders use most often in Nador.</span>
        </div>

        <div class="style-grid">
            @foreach ($portal['services'] as $service)
                <article class="style-card" style="--accent: {{ $service['accent'] }};">
                    <div class="style-card__vehicle" aria-hidden="true">
                        <span></span>
                    </div>
                    <strong>{{ $service['name'] }}</strong>
                    <span>{{ $service['note'] }}</span>
                </article>
            @endforeach
        </div>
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
