<?php

declare(strict_types=1);

return [
    'registration' => [
        'open' => (bool) env('CAMPUS_REGISTRATION_OPEN', true),
        'max_courses_per_student' => (int) env('CAMPUS_MAX_COURSES_PER_STUDENT', 6),
    ],
    'api' => [
        'per_page_default' => 15,
        'per_page_max' => 100,
    ],
];