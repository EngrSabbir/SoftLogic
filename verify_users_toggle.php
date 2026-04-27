<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

echo "Starting verification script...\n";

// Create a test user
$user = User::create([
    'name' => 'Verify Toggle User',
    'email' => 'verify_toggle_' . time() . '@example.com',
    'password' => bcrypt('password'),
    'role' => 'employee',
    'is_active' => true,
]);

echo "Created user: {$user->id}, is_active: " . ($user->is_active ? 'true' : 'false') . "\n";

// Simulate toggle using update()
$user->update(['is_active' => ! $user->is_active]);
echo "After first toggle (should be false): " . ($user->is_active ? 'true' : 'false') . "\n";

$user->update(['is_active' => ! $user->is_active]);
echo "After second toggle (should be true): " . ($user->is_active ? 'true' : 'false') . "\n";

// Clean up
$user->delete();
echo "Cleanup done.\n";
