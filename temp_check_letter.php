<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use App\Models\Letter;
$id = 637;
$letter = Letter::find($id);
if (!$letter) { echo "not found"; exit; }
echo json_encode($letter->content_data, JSON_PRETTY_PRINT);
