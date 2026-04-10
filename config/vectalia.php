<?php

return [
    'brand' => [
        'name' => 'Nador Bus Online',
        'tagline' => 'Grand Nador transport portal',
        'description' => 'Official portal for tickets, card recharge, appointments, contact, FAQ, and service information across Nador.',
    ],

    'contact' => [
        'phone_display' => '0536335389',
        'phone_href' => 'tel:0536335389',
        'email' => 'support@nadorbusonline.ma',
        'email_href' => 'mailto:support@nadorbusonline.ma',
        'address' => 'RN16, SECTEUR NADOR, PK 408+600 Route Assahili, Bloc 12, Nador',
    ],

    'nav' => [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'Lines', 'route' => 'services'],
        ['label' => 'Tickets', 'route' => 'subscriptions'],
        ['label' => 'Recharge', 'route' => 'appointments'],
        ['label' => 'About', 'route' => 'about'],
        ['label' => 'Support', 'route' => 'contact'],
        ['label' => 'FAQ', 'route' => 'faq'],
    ],

    'services' => [
        ['name' => 'Line map', 'note' => 'Browse every route with its origin and destination', 'accent' => '#2840a0'],
        ['name' => 'Schedules', 'note' => 'See estimated time windows and stop frequency', 'accent' => '#15806e'],
        ['name' => 'Stops', 'note' => 'Consult the main and secondary stop points', 'accent' => '#6a4dff'],
        ['name' => 'Ticketing', 'note' => 'Buy and manage digital tickets in one place', 'accent' => '#d94b39'],
        ['name' => 'Recharge', 'note' => 'Top up transport cards online', 'accent' => '#0f89d0'],
        ['name' => 'Support', 'note' => 'Send complaints, questions, or suggestions', 'accent' => '#bf7f17'],
    ],

    'features' => [
        ['icon' => '11', 'title' => '11 communes served', 'text' => 'The Grand Nador network connects riders across 11 municipalities.'],
        ['icon' => '22', 'title' => '22 lines in the network', 'text' => 'The contract covers 22 bus lines, including 10 existing and 12 new ones.'],
        ['icon' => '150', 'title' => '150 buses planned', 'text' => 'The fleet rollout begins with 80 buses, then 40, then 30.'],
        ['icon' => 'NBO', 'title' => 'Modern service standards', 'text' => 'Air conditioning, ramps, QR codes, cameras, LED stops, ticket machines, and Euro 5 / 6 buses.'],
    ],

    'stats' => [
        ['label' => 'Communes', 'value' => '11'],
        ['label' => 'Lines', 'value' => '22'],
        ['label' => 'Fleet', 'value' => '150 buses'],
        ['label' => 'Focus', 'value' => 'Official portal'],
    ],

    'subscription_cards' => [
        [
            'badge' => 'Single',
            'save' => '01',
            'title' => 'Single trip ticket',
            'text' => 'One digital ticket for a single ride with a QR code.',
            'image' => 'images/tickets/single-qr.jpg',
            'image_alt' => 'QR code on a smartphone screen',
            'meta' => [
                ['label' => 'Audience', 'value' => 'Occasional riders'],
                ['label' => 'Format', 'value' => 'QR ticket'],
                ['label' => 'Access', 'value' => 'Online purchase'],
            ],
            'toneA' => '#dbe6ff',
            'toneB' => '#9eb8ff',
        ],
        [
            'badge' => 'Day pass',
            'save' => '02',
            'title' => 'Day pass ticket',
            'text' => 'A digital pass for several rides during the same day.',
            'image' => 'images/tickets/day-pass.jpg',
            'image_alt' => 'Contactless payment at a counter',
            'meta' => [
                ['label' => 'Audience', 'value' => 'Daily riders'],
                ['label' => 'Format', 'value' => 'QR pass'],
                ['label' => 'Access', 'value' => 'Online purchase'],
            ],
            'toneA' => '#dff6ec',
            'toneB' => '#8fdfb0',
        ],
        [
            'badge' => 'Student',
            'save' => '03',
            'title' => 'Student discounted ticket',
            'text' => 'Reduced fare for students with an attached proof of enrollment.',
            'image' => 'images/tickets/student.jpg',
            'image_alt' => 'A ticket machine and a mobile phone',
            'meta' => [
                ['label' => 'Audience', 'value' => 'Students'],
                ['label' => 'Proof', 'value' => 'School document'],
                ['label' => 'Access', 'value' => 'Online purchase'],
            ],
            'toneA' => '#efe4ff',
            'toneB' => '#c4a8ff',
        ],
        [
            'badge' => 'History',
            'save' => '04',
            'title' => 'Purchase history',
            'text' => 'Keep past digital tickets and receipts in one place.',
            'image' => 'images/tickets/history.jpg',
            'image_alt' => 'Interior of a modern bus',
            'meta' => [
                ['label' => 'Output', 'value' => 'Receipts'],
                ['label' => 'Status', 'value' => 'Saved online'],
                ['label' => 'Access', 'value' => 'Account history'],
            ],
            'toneA' => '#ffe7cf',
            'toneB' => '#ffb66f',
        ],
    ],

    'appointment_cards' => [
        [
            'badge' => 'Balance',
            'save' => '01',
            'title' => 'Check card balance',
            'text' => 'See the current card balance before starting the recharge.',
            'meta' => [
                ['label' => 'Focus', 'value' => 'Balance'],
                ['label' => 'Docs', 'value' => 'Card number'],
                ['label' => 'Result', 'value' => 'Ready to top up'],
            ],
            'toneA' => '#dbe6ff',
            'toneB' => '#9eb8ff',
        ],
        [
            'badge' => 'Amount',
            'save' => '02',
            'title' => 'Choose recharge amount',
            'text' => 'Pick the amount that matches your transport usage.',
            'meta' => [
                ['label' => 'Channel', 'value' => 'Portal'],
                ['label' => 'Timing', 'value' => 'Any time'],
                ['label' => 'Result', 'value' => 'Recharge request'],
            ],
            'toneA' => '#dff6ec',
            'toneB' => '#8fdfb0',
        ],
        [
            'badge' => 'Pay',
            'save' => '03',
            'title' => 'Pay securely online',
            'text' => 'Complete the payment before the recharge is applied.',
            'meta' => [
                ['label' => 'Delay', 'value' => 'Instant'],
                ['label' => 'Check', 'value' => 'Payment status'],
                ['label' => 'Result', 'value' => 'Top-up request'],
            ],
            'toneA' => '#efe4ff',
            'toneB' => '#c4a8ff',
        ],
        [
            'badge' => 'History',
            'save' => '04',
            'title' => 'Keep recharge history',
            'text' => 'Review past recharge operations and keep the receipts.',
            'meta' => [
                ['label' => 'Output', 'value' => 'Receipts'],
                ['label' => 'Status', 'value' => 'Saved online'],
                ['label' => 'Access', 'value' => 'Account history'],
            ],
            'toneA' => '#ffe7cf',
            'toneB' => '#ffb66f',
        ],
    ],

    'contact_cards' => [
        [
            'badge' => 'Phone',
            'save' => 'Call',
            'title' => '0536335389',
            'text' => 'Reach the Nador office for ticketing, recharge, and support questions.',
            'meta' => [
                ['label' => 'Type', 'value' => 'Office line'],
                ['label' => 'Use', 'value' => 'Support calls'],
                ['label' => 'Reply', 'value' => 'Working hours'],
            ],
            'toneA' => '#dbe6ff',
            'toneB' => '#9eb8ff',
        ],
        [
            'badge' => 'Email',
            'save' => 'Mail',
            'title' => 'support@nadorbusonline.ma',
            'text' => 'Use this address for requests, claims, and support.',
            'meta' => [
                ['label' => 'Type', 'value' => 'Official email'],
                ['label' => 'Use', 'value' => 'Requests'],
                ['label' => 'Reply', 'value' => 'Support team'],
            ],
            'toneA' => '#dff6ec',
            'toneB' => '#8fdfb0',
        ],
        [
            'badge' => 'Office',
            'save' => 'Map',
            'title' => 'RN16, Bloc 12',
            'text' => 'Grand Nador office address on Route Assahili, Nador.',
            'meta' => [
                ['label' => 'Area', 'value' => 'SECTEUR NADOR'],
                ['label' => 'Road', 'value' => 'RN16'],
                ['label' => 'City', 'value' => 'Nador'],
            ],
            'toneA' => '#efe4ff',
            'toneB' => '#c4a8ff',
        ],
        [
            'badge' => 'Help',
            'save' => 'FAQ',
            'title' => 'Portal guidance',
            'text' => 'Check the FAQ section for the most common questions before visiting.',
            'meta' => [
                ['label' => 'Topic', 'value' => 'Common doubts'],
                ['label' => 'Use', 'value' => 'Quick help'],
                ['label' => 'Result', 'value' => 'Faster visit'],
            ],
            'toneA' => '#ffe7cf',
            'toneB' => '#ffb66f',
        ],
    ],

    'faq' => [
        ['question' => 'How do I buy a ticket online?', 'answer' => 'Choose a ticket type, pay online, then download the digital ticket and QR code.'],
        ['question' => 'How do I recharge my bus card?', 'answer' => 'Open the recharge flow, check the balance, complete payment, and keep the history for later.'],
        ['question' => 'Where is the Nador office located?', 'answer' => 'RN16, SECTEUR NADOR, PK 408+600 Route Assahili, Bloc 12, Nador.'],
        ['question' => 'How do I contact support?', 'answer' => 'Email support@nadorbusonline.ma or call 0536335389.'],
    ],
];
