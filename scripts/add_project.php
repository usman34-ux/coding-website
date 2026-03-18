<?php

use App\Models\Project;
use Illuminate\Contracts\Console\Kernel;

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

Project::updateOrCreate(
    ['slug' => 'car-rent-project'],
    [
        'title' => 'Car Rent Project',
        'excerpt' => 'Car rental website with vehicle listings, registration, login, and contact flow.',
        'description' => 'A complete car rental website with vehicle browsing, member registration, login system, and contact/feedback pages. Built as a multi-page PHP site with Bootstrap styling.',
        'tech_stack' => 'HTML, CSS, Bootstrap, PHP',
        'image_url' => null,
        'project_url' => null,
        'github_url' => 'https://github.com/usman34-ux/car-rent-project-.git',
        'is_featured' => true,
        'sort_order' => 1,
        'published_at' => now(),
    ]
);

echo "Project saved.\n";
