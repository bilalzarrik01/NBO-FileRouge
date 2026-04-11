<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#2f3442">
    <meta
        name="description"
        content="Nador Bus Online helps riders find tickets, recharge, appointments, schedules, and support in one clear transport experience."
    >
    <title>Nador Bus Online</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $navLinks = [
        ['label' => 'Home', 'href' => route('home')],
        ['label' => 'Services', 'href' => route('services')],
        ['label' => 'Subscriptions', 'href' => route('subscriptions')],
        ['label' => 'Appointments', 'href' => route('appointments')],
        ['label' => 'About', 'href' => route('about')],
        ['label' => 'Contact', 'href' => route('contact')],
    ];

    $heroFilters = [
        ['label' => 'Service', 'value' => 'Nador Bus Online'],
        ['label' => 'Network', 'value' => '11 communes'],
        ['label' => 'Lines', 'value' => '22 lines'],
        ['label' => 'Fleet', 'value' => '150 buses'],
    ];

    $routeTypes = [
        [
            'name' => 'School',
            'note' => 'Reduced fare for enrolled students',
            'accent' => '#2840a0',
            'image' => asset('images/services/school-bus.jpg'),
            'alt' => 'School bus on the road',
        ],
        [
            'name' => 'University',
            'note' => 'Monthly pass for campus riders',
            'accent' => '#15806e',
            'image' => asset('images/services/university-students.jpg'),
            'alt' => 'University students on campus',
        ],
        [
            'name' => 'Appointments',
            'note' => 'Book your visit before heading in',
            'accent' => '#6a4dff',
            'image' => asset('images/services/appointment-phone.jpg'),
            'alt' => 'Appointment on a smartphone screen',
        ],
        [
            'name' => 'Verification',
            'note' => 'Confirm and download the PDFs',
            'accent' => '#d94b39',
            'image' => asset('images/services/verification-qr.jpg'),
            'alt' => 'QR ticket displayed on a phone',
        ],
        [
            'name' => 'Contact',
            'note' => 'Requests, suggestions, and claims',
            'accent' => '#0f89d0',
            'image' => asset('images/services/contact-support.jpg'),
            'alt' => 'Customer support agent on headset',
        ],
        [
            'name' => 'FAQ',
            'note' => 'Portal guide and help topics',
            'accent' => '#bf7f17',
            'image' => asset('images/services/faq-desk.jpg'),
            'alt' => 'Help desk and office workspace',
        ],
    ];

    $features = [
        [
            'icon' => 'discount',
            'title' => '11 communes served',
            'text' => 'Nador Bus Online serves riders across the Grand Nador area.',
        ],
        [
            'icon' => 'shield',
            'title' => '22 lines in the network',
            'text' => 'The contract covers 22 bus lines, including 10 existing and 12 new ones.',
        ],
        [
            'icon' => 'pricing',
            'title' => '150 buses planned',
            'text' => 'The fleet rollout begins with 80 buses, then 40, then 30.',
        ],
        [
            'icon' => 'service',
            'title' => 'Modern service standards',
            'text' => 'Air conditioning, ramps, QR codes, cameras, LED stops, ticket machines, and Euro 5 / 6 buses.',
        ],
    ];

    $routeTabs = ['Portal', 'Subscriptions', 'Appointments', 'Support'];

    $routeCards = [
        [
            'badge' => 'Official',
            'save' => '>',
            'title' => 'Book a subscription appointment',
            'text' => 'Submit your request online before visiting the office.',
            'href' => route('appointments'),
            'image' => asset('images/hero/bus-road.jpg'),
            'imageAlt' => 'Bus on the road for the Nador transport network',
            'meta' => [
                ['label' => 'Eligible', 'value' => 'School and university'],
                ['label' => 'Age', 'value' => 'Under 25'],
                ['label' => 'Step', 'value' => 'Online form'],
            ],
            'toneA' => '#dbe6ff',
            'toneB' => '#9eb8ff',
        ],
        [
            'badge' => 'Guide',
            'save' => '>',
            'title' => 'Verify an appointment',
            'text' => 'Confirm the request, then download the required PDFs.',
            'href' => route('appointments'),
            'image' => asset('images/recharge/pay.jpg'),
            'imageAlt' => 'Contactless payment confirmation',
            'meta' => [
                ['label' => 'Docs', 'value' => 'CIN, CNE, MASSAR'],
                ['label' => 'Delay', 'value' => 'After 24h'],
                ['label' => 'Output', 'value' => '2 PDF files'],
            ],
            'toneA' => '#dff6ec',
            'toneB' => '#8fdfb0',
        ],
        [
            'badge' => 'Passes',
            'save' => '>',
            'title' => 'School and university subscriptions',
            'text' => 'Reduced-fare options for student riders in Nador.',
            'href' => route('subscriptions'),
            'image' => asset('images/tickets/student.jpg'),
            'imageAlt' => 'Passenger inside a modern city bus',
            'meta' => [
                ['label' => 'Type', 'value' => 'Reduced fare'],
                ['label' => 'Channel', 'value' => 'Online request'],
                ['label' => 'Help', 'value' => 'Support portal'],
            ],
            'toneA' => '#efe4ff',
            'toneB' => '#c4a8ff',
        ],
        [
            'badge' => 'Help',
            'save' => '>',
            'title' => 'Contact and complaints',
            'text' => 'Use the portal for requests, suggestions, and claims.',
            'href' => route('contact'),
            'image' => asset('images/recharge/history.jpg'),
            'imageAlt' => 'Transport support and records inside the bus',
            'meta' => [
                ['label' => 'Email', 'value' => 'support@nadorbusonline.ma'],
                ['label' => 'Phone', 'value' => '0536335389'],
                ['label' => 'Address', 'value' => 'RN16, Bloc 12'],
            ],
            'toneA' => '#ffe7cf',
            'toneB' => '#ffb66f',
        ],
    ];

    $promos = [
        [
            'tone' => 'blue',
            'eyebrow' => 'Appointment flow',
            'title' => 'Deposit your request online.',
            'text' => 'Fill the form, wait for approval, then verify and download the PDFs after 24h.',
            'cta' => 'Open guide',
            'href' => route('appointments'),
        ],
        [
            'tone' => 'rose',
            'eyebrow' => 'Support',
            'title' => 'Questions, proposals, or claims?',
            'text' => 'The Nador portal accepts information requests, suggestions, and complaints through contact.',
            'cta' => 'Go to contact',
            'href' => route('contact'),
        ],
    ];

    $faqItems = [
        [
            'question' => 'Who can request a student subscription?',
            'answer' => 'The portal points to school and university subscriptions, centered on riders under 25.',
        ],
        [
            'question' => 'How do I book an appointment?',
            'answer' => 'Use the online appointment form, then return after approval to verify and download the PDFs.',
        ],
        [
            'question' => 'Where is the Nador office located?',
            'answer' => 'RN16, SECTEUR NADOR, PK 408+600 Route Assahili, Bloc 12, Nador.',
        ],
        [
            'question' => 'How do I contact support?',
            'answer' => 'Email support@nadorbusonline.ma or call 0536335389.',
        ],
    ];

@endphp
<body class="landing-page">
    <div class="page-shell">
        <header class="site-header">
            <div class="site-header__bar">
                <a class="brand" href="#top" aria-label="Nador Bus Online home">
                    <span class="brand__logo-wrap" aria-hidden="true">
                        <img class="brand__logo" src="{{ asset('images/logo/logo.png') }}" alt="">
                    </span>
                    <span class="brand__copy">
                        <strong>Nador Bus Online</strong>
                        <small>Grand Nador transport portal</small>
                    </span>
                </a>

                <nav class="site-nav" aria-label="Primary navigation">
                    @foreach ($navLinks as $link)
                        <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                    @endforeach
                </nav>

                <div class="header-actions">
                    <a class="header-phone" href="tel:0536335389">
                        <span class="header-phone__dot" aria-hidden="true"></span>
                        <span>0536335389</span>
                    </a>
                    <a class="button button--ghost" href="{{ route('faq') }}">Guide</a>
                    <a class="button button--primary" href="{{ route('appointments') }}">Appointments</a>
                </div>
            </div>
        </header>

        <main class="page">
            <section class="hero" id="top">
                <div class="hero__shell">
                    <div class="hero__stage">
                        <video class="hero__video" autoplay muted loop playsinline preload="metadata" aria-hidden="true">
                            <source src="{{ asset('video.mp4') }}" type="video/mp4">
                        </video>
                        <div class="hero__scrim" aria-hidden="true"></div>

                        <div class="hero__copy">
                            <p class="hero__eyebrow">Nador Bus Online</p>
                            <h1 class="hero__title">Mobility for 11 communes of Grand Nador.</h1>
                            <p class="hero__subtitle">
                                11 communes, 22 lines, 150 buses, and one portal for subscriptions, appointments, and support.
                            </p>
                        </div>

                        <div class="hero__arrows" aria-hidden="true">
                            <button class="hero__arrow" type="button" aria-label="Previous route">&lsaquo;</button>
                            <button class="hero__arrow" type="button" aria-label="Next route">&rsaquo;</button>
                        </div>

                        <div class="hero__search" aria-label="Quick search">
                            <div class="hero__filters">
                                @foreach ($heroFilters as $filter)
                                    <div class="search-field">
                                        <span>{{ $filter['label'] }}</span>
                                        <strong>{{ $filter['value'] }}</strong>
                                    </div>
                                @endforeach
                                <a class="search-button" href="{{ route('appointments') }}">Open portal</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="section section-panel" id="services">
                <div class="section-heading section-heading--center">
                    <p>Choose by service</p>
                    <h2>Select a transport service</h2>
                </div>

                <div class="style-grid" id="subscriptions">
                    @foreach ($routeTypes as $type)
                        <article class="style-card" style="--accent: {{ $type['accent'] }};">
                            <div class="style-card__vehicle" aria-hidden="true">
                                <img class="style-card__image" src="{{ $type['image'] }}" alt="{{ $type['alt'] }}">
                            </div>
                            <strong>{{ $type['name'] }}</strong>
                            <span>{{ $type['note'] }}</span>
                        </article>
                    @endforeach
                </div>
            </section>

            <section class="section info-slab" id="about">
                <div class="info-slab__intro section-heading section-heading--left">
                    <p>What matters</p>
                    <h2>Built around what riders need</h2>
                    <span>
                        Clear service standards, student support, and practical help when you need it.
                    </span>
                </div>

                <div class="features-grid">
                    @foreach ($features as $feature)
                        <article class="feature-card">
                            <div class="feature-card__icon">
                                @switch($feature['icon'])
                                    @case('discount')
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M5 7h14v10H5z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                                            <path d="M9 7V5.5A1.5 1.5 0 0 1 10.5 4h3A1.5 1.5 0 0 1 15 5.5V7" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                            <path d="M9 12.5h6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                        </svg>
                                        @break
                                    @case('shield')
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M12 3 19 6v5c0 4.5-3 8.5-7 10-4-1.5-7-5.5-7-10V6l7-3Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                                            <path d="M9.5 12.5 11 14l3.5-4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        @break
                                    @case('pricing')
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M4 12.5V6a2 2 0 0 1 2-2h6.5L20 11.5l-6.5 6.5L4 12.5Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                                            <circle cx="8.5" cy="7.5" r="1.1" fill="none" stroke="currentColor" stroke-width="1.6"/>
                                        </svg>
                                        @break
                                    @case('service')
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <rect x="4" y="6.5" width="16" height="9" rx="2" fill="none" stroke="currentColor" stroke-width="1.6"/>
                                            <path d="M7 16.5v1.5M17 16.5v1.5M8 9.5h8M8 12h8" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                        </svg>
                                        @break
                                @endswitch
                            </div>
                            <h3>{{ $feature['title'] }}</h3>
                            <p>{{ $feature['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </section>

            <section class="section section-panel" id="appointments">
                <div class="section-heading section-heading--center">
                    <p>Online service</p>
                    <h2>The most used portal actions</h2>
                </div>

                <div class="tabs" role="tablist" aria-label="Portal actions">
                    @foreach ($routeTabs as $tab)
                        <button type="button" class="tab-button {{ $loop->first ? 'is-active' : '' }}">
                            {{ $tab }}
                        </button>
                    @endforeach
                </div>

                <div class="cards-grid">
                    @foreach ($routeCards as $card)
                        <article class="route-card" style="--tone-a: {{ $card['toneA'] }}; --tone-b: {{ $card['toneB'] }};">
                            <div class="route-card__media">
                                <img
                                    class="route-card__image"
                                    src="{{ $card['image'] }}"
                                    alt="{{ $card['imageAlt'] }}"
                                >
                                <span class="route-card__badge">{{ $card['badge'] }}</span>
                                <span class="route-card__save">{{ $card['save'] }}</span>
                            </div>

                            <div class="route-card__body">
                                <div class="route-card__copy">
                                    <h3>{{ $card['title'] }}</h3>
                                    <p>{{ $card['text'] }}</p>
                                </div>

                                <dl class="route-card__meta">
                                    @foreach ($card['meta'] as $meta)
                                        <div>
                                            <dt>{{ $meta['label'] }}</dt>
                                            <dd>{{ $meta['value'] }}</dd>
                                        </div>
                                    @endforeach
                                </dl>

                                <div class="route-card__footer">
                                    <strong>{{ $card['badge'] }}</strong>
                                    <a href="{{ $card['href'] }}">View details</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="pager" aria-label="Route pagination">
                    <button type="button" class="pager__button" aria-label="Previous page">&lsaquo;</button>
                    <button type="button" class="pager__button" aria-label="Next page">&rsaquo;</button>
                </div>
            </section>

            <section class="section promo-grid" id="pricing">
                @foreach ($promos as $promo)
                    <article class="promo-card promo-card--{{ $promo['tone'] }}">
                        <div>
                            <p>{{ $promo['eyebrow'] }}</p>
                            <h3>{{ $promo['title'] }}</h3>
                            <span>{{ $promo['text'] }}</span>
                        </div>

                <a class="button {{ $loop->first ? 'button--primary' : 'button--ghost' }}" href="{{ $promo['href'] }}">
                            {{ $promo['cta'] }}
                        </a>
                    </article>
                @endforeach
            </section>

            <section class="section section-panel" id="faq">
                <div class="section-heading section-heading--center">
                    <p>FAQ</p>
                    <h2>Questions we get most often</h2>
                    <span>Official portal information for subscriptions, appointments, and contact.</span>
                </div>

                <div class="features-grid">
                    @foreach ($faqItems as $faq)
                        <article class="feature-card">
                            <div class="feature-card__icon" aria-hidden="true">?</div>
                            <h3>{{ $faq['question'] }}</h3>
                            <p>{{ $faq['answer'] }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
        </main>

        <footer class="site-footer" id="contact">
            <div class="site-footer__inner">
                <div class="site-footer__brand">
                    <a class="brand brand--footer" href="#top" aria-label="Nador Bus Online home">
                        <span class="brand__logo-wrap" aria-hidden="true">
                            <img class="brand__logo" src="{{ asset('images/logo/logo.png') }}" alt="">
                        </span>
                        <span class="brand__copy">
                            <strong>Nador Bus Online</strong>
                            <small>Grand Nador transport portal</small>
                        </span>
                    </a>
                    <p>
                        Official portal data for subscriptions, appointments, contact,
                        and service information across Grand Nador.
                    </p>
                </div>

                <div class="site-footer__group">
                    <p class="footer-label">Platform</p>
                    <div class="footer-links">
                        @foreach ($navLinks as $link)
                            <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                        @endforeach
                    </div>
                </div>

                <div class="site-footer__group">
                    <p class="footer-label">Contact</p>
                    <div class="footer-links">
                        <a href="mailto:support@nadorbusonline.ma">support@nadorbusonline.ma</a>
                        <a href="tel:0536335389">0536335389</a>
                        <span>RN16, SECTEUR NADOR, Bloc 12, Route Assahili</span>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
