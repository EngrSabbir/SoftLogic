<?php

use App\Models\User;
use App\Models\Company;
use Illuminate\Support\Facades\Auth;

echo "Starting reproduction script...\n";

// Ensure there is a company
$company = Company::first();
if (!$company) {
    $company = Company::create(['name' => 'Test Company', 'email' => 'test@test.com', 'is_active' => true]);
}

// Create a test user
$user = User::create([
    'name' => 'Test Toggle User',
    'email' => 'toggle_test_' . time() . '@example.com',
    'password' => bcrypt('password'),
    'role' => 'employee',
    'is_active' => true,
]);
$user->companies()->attach($company->id);

echo "Created user {$user->id} with is_active: " . ($user->is_active ? 'true' : 'false') . "\n";

// Mock Auth
Auth::login($user); // Login as the user itself? No, need admin.
// Let's create an admin user to perform the toggle
$admin = User::where('role', 'super_admin')->first();
if (!$admin) {
    $admin = User::create([
        'name' => 'Super Admin',
        'email' => 'admin_' . time() . '@example.com',
        'password' => bcrypt('password'),
        'role' => 'super_admin',
        'is_active' => true,
    ]);
}
Auth::login($admin);
echo "Logged in as {$admin->name} ({$admin->role})\n";

// Simulate toggleStatus controller logic
$target = User::find($user->id);
echo "Before first toggle: " . ($target->is_active ? 'true' : 'false') . "\n";

$target->is_active = ! $target->is_active;
$target->save();

$target->refresh();
echo "After first toggle (should be false): " . ($target->is_active ? 'true' : 'false') . "\n";

if ($target->is_active) {
    echo "ERROR: Failed to deactivate user.\n";
} else {
    echo "User deactivated successfully.\n";
}

// Toggle again (Activate)
$target->is_active = ! $target->is_active;
$target->save();

$target->refresh();
echo "After second toggle (should be true): " . ($target->is_active ? 'true' : 'false') . "\n";

if (!$target->is_active) {
    echo "ERROR: Failed to activate user.\n";
} else {
    echo "User activated successfully.\n";
}

// Cleanup
$user->delete();
echo "Cleanup done.\n";
