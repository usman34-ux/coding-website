<?php

use App\Models\Project;
use Illuminate\Contracts\Console\Kernel;

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

Project::where('slug', 'car-rent-project')->update([
    'image_url' => 'https://tec-prod-bucket.s3.me-south-1.amazonaws.com/epublic/v49zlA4h33IZGesFgHM1CMrIxdC1aDKj3hjBl0e6.jpg',
]);

echo "Project image updated to external URL.\n";
