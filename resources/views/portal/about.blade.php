@extends('layouts.portal')

@section('title', 'About - Nador Bus Online')
@section('description', 'See the official service scope and key figures behind the Nador Bus Online portal.')

@section('content')
    <section class="section info-slab">
        <div class="info-slab__intro section-heading section-heading--left">
            <p>About</p>
            <h2>Built around what riders need</h2>
            <span>The portal presents the official service figures, standards, and support flow for Nador.</span>
        </div>

        <div class="features-grid">
            @foreach ($portal['stats'] as $stat)
                <article class="feature-card">
                    <div class="feature-card__icon" aria-hidden="true">{{ $stat['value'] }}</div>
                    <h3>{{ $stat['label'] }}</h3>
                    <p>Official data surfaced in a clean, easy-to-scan format for riders and families.</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section section-panel">
        <div class="section-heading section-heading--center">
            <p>Standards</p>
            <h2>Service quality in one view</h2>
            <span>The network is designed with practical features that improve comfort, safety, and clarity.</span>
        </div>

        <div class="style-grid">
            @foreach ($portal['features'] as $service)
                <article class="style-card" style="--accent: #2f3442;">
                    <div class="style-card__vehicle" aria-hidden="true">
                        <span></span>
                    </div>
                    <strong>{{ $service['title'] }}</strong>
                    <span>{{ $service['text'] }}</span>
                </article>
            @endforeach
        </div>
    </section>
@endsection
