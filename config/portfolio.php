<?php

/*
 * Profile content shown on the homepage. Edit here; projects are managed in /admin.
 */

return [
    'name' => 'Vlad Surubaru',
    'role' => 'Solutions Engineer',
    'location' => 'Iași, Romania · Remote across CET, EST and PST',
    'headline' => 'I help engineering teams say yes to software.',
    'intro' => 'Solutions Engineer at Waydev, promoted from full-stack developer. I run discovery, demos and proofs of concept for enterprise buyers, and I still build in Laravel and Vue when the job calls for it.',

    'email' => 'vlad.surubaru@yahoo.com',
    'linkedin' => 'https://www.linkedin.com/in/vlad-constantin-surubaru',
    'github' => 'https://github.com/adaran9',
    'cv' => '/cv.pdf',

    'stats' => [
        ['value' => '50+', 'label' => 'Enterprise technical evaluations led'],
        ['value' => '~70%', 'label' => 'Of POCs converted to deployment'],
        ['value' => '100+', 'label' => 'Discovery calls and product demos'],
        ['value' => '3 yrs', 'label' => 'In software and pre-sales'],
    ],

    'experience' => [
        [
            'company' => 'Waydev',
            'context' => 'Engineering intelligence, B2B SaaS',
            'role' => 'Solutions Engineer',
            'period' => '2025 – Present',
            'points' => [
                'Own the technical relationship with enterprise prospects, from discovery and POC through security review and onboarding.',
                'Led 50+ technical evaluations on deals up to ~$200K ACV; about 35 of 50 POCs went to deployment.',
                'Run 10–12 concurrent POCs across aviation, insurance, banking and workforce analytics, each within 2–4 weeks.',
                'Built a guided onboarding flow that shortened most POCs by about a week.',
                'Unblocked ~40 POCs by diagnosing integration and ingestion issues with the prospect\'s engineers.',
            ],
        ],
        [
            'company' => 'Waydev',
            'context' => 'Engineering intelligence, B2B SaaS',
            'role' => 'Full-Stack Web Developer',
            'period' => '2024 – 2025',
            'points' => [
                'Built the Velocity and Hygiene Reports analytics modules in Laravel and Vue.js, used by 100+ enterprise users.',
                'Implemented platform-wide role-based access control and refactored core REST endpoints.',
            ],
        ],
        [
            'company' => 'CloudLab',
            'context' => 'Iași',
            'role' => 'Junior Full-Stack Web Developer',
            'period' => '2022 – 2023',
            'points' => [
                'Built custom Magento and CMS components for 5+ client platforms generating $200K+ a year.',
            ],
        ],
        [
            'company' => 'FuzeRobotics',
            'context' => 'Iași',
            'role' => 'Hardware Engineering Intern',
            'period' => '2022',
            'points' => [
                'Ran 150+ test cases across 3 robotic systems and improved calibration accuracy through software fixes.',
            ],
        ],
    ],

    'skills' => [
        'Pre-sales' => 'Technical discovery, product demos, POC and POV delivery, solution design, executive presentations, onboarding',
        'Integrations & security' => 'REST APIs, OAuth, webhooks, SSO/SAML, RBAC, API token auth, security and procurement reviews',
        'Development' => 'PHP, Laravel, Vue.js, TypeScript, Node.js, MySQL, Docker, AWS EC2, Linux, Nginx',
        'Analytics' => 'DORA metrics, SDLC and delivery analytics, custom client reporting',
    ],

    'education' => [
        ['degree' => 'M.Sc. Engineering and Management', 'school' => 'Gheorghe Asachi Technical University of Iași', 'period' => '2024 – 2026'],
        ['degree' => 'B.Sc. Electrical Engineering, Informatics and Management', 'school' => 'Gheorghe Asachi Technical University of Iași', 'period' => '2020 – 2024'],
    ],

    'languages' => 'Romanian (native), English (C1), French (B1)',
];
