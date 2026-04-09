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
        ['label' => 'Services', 'route' => 'services'],
        ['label' => 'Subscriptions', 'route' => 'subscriptions'],
        ['label' => 'Appointments', 'route' => 'appointments'],
        ['label' => 'About', 'route' => 'about'],
        ['label' => 'Contact', 'route' => 'contact'],
        ['label' => 'FAQ', 'route' => 'faq'],
    ],

    'services' => [
        ['name' => 'School', 'note' => 'Reduced fare for enrolled students', 'accent' => '#2840a0'],
        ['name' => 'University', 'note' => 'Monthly pass for campus riders', 'accent' => '#15806e'],
        ['name' => 'Appointments', 'note' => 'Book your visit before heading in', 'accent' => '#6a4dff'],
        ['name' => 'Verification', 'note' => 'Confirm and download the PDFs', 'accent' => '#d94b39'],
        ['name' => 'Contact', 'note' => 'Requests, suggestions, and claims', 'accent' => '#0f89d0'],
        ['name' => 'FAQ', 'note' => 'Portal guide and help topics', 'accent' => '#bf7f17'],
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
            'badge' => 'School',
            'save' => '01',
            'title' => 'School subscriptions',
            'text' => 'Reduced-fare passes for enrolled students under 25.',
            'meta' => [
                ['label' => 'Audience', 'value' => 'Students'],
                ['label' => 'Proof', 'value' => 'CIN + school certificate'],
                ['label' => 'Access', 'value' => 'Online request'],
            ],
            'toneA' => '#dbe6ff',
            'toneB' => '#9eb8ff',
        ],
        [
            'badge' => 'University',
            'save' => '02',
            'title' => 'University subscriptions',
            'text' => 'Monthly passes for campus riders in Nador.',
            'meta' => [
                ['label' => 'Audience', 'value' => 'University students'],
                ['label' => 'Proof', 'value' => 'CNE + enrollment'],
                ['label' => 'Access', 'value' => 'Online request'],
            ],
            'toneA' => '#dff6ec',
            'toneB' => '#8fdfb0',
        ],
        [
            'badge' => 'Documents',
            'save' => '03',
            'title' => 'Required documents',
            'text' => 'CIN, CNE, MASSAR, and the school certificate are the usual files.',
            'meta' => [
                ['label' => 'Files', 'value' => 'CIN, CNE, MASSAR'],
                ['label' => 'Mode', 'value' => 'PDF copy'],
                ['label' => 'Check', 'value' => 'Before visiting'],
            ],
            'toneA' => '#efe4ff',
            'toneB' => '#c4a8ff',
        ],
        [
            'badge' => 'Process',
            'save' => '04',
            'title' => 'How to proceed',
            'text' => 'Submit online, wait for approval, then download the PDFs after validation.',
            'meta' => [
                ['label' => 'Step 1', 'value' => 'Online form'],
                ['label' => 'Step 2', 'value' => 'Approval'],
                ['label' => 'Step 3', 'value' => 'Download PDFs'],
            ],
            'toneA' => '#ffe7cf',
            'toneB' => '#ffb66f',
        ],
    ],

    'appointment_cards' => [
        [
            'badge' => 'Step 1',
            'save' => '01',
            'title' => 'Prepare your request',
            'text' => 'Check the documents you need before starting the process.',
            'meta' => [
                ['label' => 'Focus', 'value' => 'Request ready'],
                ['label' => 'Docs', 'value' => 'CIN, CNE, MASSAR'],
                ['label' => 'Result', 'value' => 'Clean submission'],
            ],
            'toneA' => '#dbe6ff',
            'toneB' => '#9eb8ff',
        ],
        [
            'badge' => 'Step 2',
            'save' => '02',
            'title' => 'Book an appointment',
            'text' => 'Use the online flow to select a visit before going to the office.',
            'meta' => [
                ['label' => 'Channel', 'value' => 'Portal'],
                ['label' => 'Timing', 'value' => 'Any day'],
                ['label' => 'Result', 'value' => 'Visit slot'],
            ],
            'toneA' => '#dff6ec',
            'toneB' => '#8fdfb0',
        ],
        [
            'badge' => 'Step 3',
            'save' => '03',
            'title' => 'Verify the request',
            'text' => 'Return after approval to confirm the request and continue the flow.',
            'meta' => [
                ['label' => 'Delay', 'value' => 'After approval'],
                ['label' => 'Check', 'value' => 'Identity'],
                ['label' => 'Result', 'value' => 'Verified file'],
            ],
            'toneA' => '#efe4ff',
            'toneB' => '#c4a8ff',
        ],
        [
            'badge' => 'Step 4',
            'save' => '04',
            'title' => 'Download the PDFs',
            'text' => 'Collect the files you need after validation and keep them for the office visit.',
            'meta' => [
                ['label' => 'Output', 'value' => '2 PDFs'],
                ['label' => 'Status', 'value' => 'Ready to use'],
                ['label' => 'Access', 'value' => 'Official portal'],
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
            'text' => 'Reach the Nador office for subscription and service questions.',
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
            'text' => 'Use this address for requests, subscription questions, and support.',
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
        ['question' => 'Who can request a student subscription?', 'answer' => 'The portal points to school and university subscriptions, centered on riders under 25.'],
        ['question' => 'How do I book an appointment?', 'answer' => 'Use the online appointment flow, then return after approval to verify and download the PDFs.'],
        ['question' => 'Where is the Nador office located?', 'answer' => 'RN16, SECTEUR NADOR, PK 408+600 Route Assahili, Bloc 12, Nador.'],
        ['question' => 'How do I contact support?', 'answer' => 'Email support@nadorbusonline.ma or call 0536335389.'],
    ],
];
