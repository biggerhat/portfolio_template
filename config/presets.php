<?php

/**
 * Starter presets: they only set wording and starter text, never your content.
 * Add your own by copying an entry. Apply in Admin → Site settings or with `php artisan portfolio:install --preset=key`.
 */
return [
    'general' => [
        'name' => 'General creative',
        'settings' => [
            'tagline' => 'Creative Portfolio', 'hero_subheading' => 'A selection of things I\'ve made.',
            'nav_work_label' => 'Work', 'label_brief' => 'The brief', 'label_process' => 'Process', 'label_outcome' => 'The outcome',
            'label_skills' => 'Skills', 'skills' => "Creativity\nCommunication\nProblem solving",
        ],
    ],
    'design' => [
        'name' => 'Graphic design / art school',
        'settings' => [
            'tagline' => 'Graphic Design Student', 'hero_subheading' => 'I design brands, posters, and editorial layouts.',
            'nav_work_label' => 'Work', 'label_brief' => 'The brief', 'label_process' => 'Process', 'label_outcome' => 'The outcome',
            'label_skills' => 'Skills', 'skills' => "Branding\nTypography\nIllustration\nLayout",
            'heading_font' => 'Space Grotesk', 'body_font' => 'Inter',
        ],
    ],
    'photography' => [
        'name' => 'Photography',
        'settings' => [
            'tagline' => 'Photographer', 'hero_subheading' => 'Light, place, and the people in between.',
            'nav_work_label' => 'Galleries', 'label_brief' => 'The story', 'label_process' => 'Behind the scenes', 'label_outcome' => 'The result',
            'label_skills' => 'Specialties', 'skills' => "Portrait\nLandscape\nEvent\nFilm",
            'grid_columns' => '3', 'card_style' => 'tall', 'dark_mode' => '1', 'heading_font' => 'Playfair Display', 'body_font' => 'DM Sans',
            'show_story' => '0',
        ],
    ],
    'development' => [
        'name' => 'Web / software development',
        'settings' => [
            'tagline' => 'Developer', 'hero_subheading' => 'I build useful things for the web.',
            'nav_work_label' => 'Projects', 'label_brief' => 'The challenge', 'label_process' => 'How I built it', 'label_outcome' => 'The result',
            'label_skills' => 'Stack', 'skills' => "PHP / Laravel\nJavaScript\nSQL\nGit",
            'grid_columns' => '2', 'card_style' => 'rounded', 'heading_font' => 'Space Mono', 'body_font' => 'Inter',
        ],
    ],
    'architecture' => [
        'name' => 'Architecture / interior / product design',
        'settings' => [
            'tagline' => 'Architecture Student', 'hero_subheading' => 'Spaces, models, and the thinking behind them.',
            'nav_work_label' => 'Projects', 'label_brief' => 'The site & brief', 'label_process' => 'Concept & development', 'label_outcome' => 'Final design',
            'label_skills' => 'Software', 'skills' => "AutoCAD\nRevit\nRhino\nModel making",
            'heading_font' => 'Syne', 'body_font' => 'Work Sans',
        ],
    ],
    'writing' => [
        'name' => 'Writing / journalism',
        'settings' => [
            'tagline' => 'Writer', 'hero_subheading' => 'Stories, essays, and reporting.',
            'nav_work_label' => 'Writing', 'label_brief' => 'The assignment', 'label_process' => 'Approach', 'label_outcome' => 'Impact',
            'label_skills' => 'Skills', 'skills' => "Reporting\nEditing\nResearch\nCopywriting",
            'grid_columns' => '2', 'heading_font' => 'Lora', 'body_font' => 'Lora',
        ],
    ],
];
