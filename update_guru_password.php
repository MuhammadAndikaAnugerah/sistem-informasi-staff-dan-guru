<?php

require 'vendor/autoload.php';

use Illuminate\Support\Facades\Hash;
use App\Models\User;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Update guru password
$guru = User::where('email', 'guru@example.com')->first();
if ($guru) {
    $guru->update(['password' => Hash::make('guru123')]);
    echo "Guru password updated! New password: guru123\n";
} else {
    echo "Guru not found\n";
}
