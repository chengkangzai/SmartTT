<?php

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\UserRoleSeeder;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\artisan;
use function Pest\Laravel\seed;

it('should not give the seeded accounts the old default password', function () {
    seed([PermissionSeeder::class, UserRoleSeeder::class]);

    $users = User::all();

    expect($users)->toHaveCount(4);
    $users->each(fn (User $user) => expect(Hash::check('P@$$w0rd', $user->password))->toBeFalse());
});

it('should show the generated password when seeding', function () {
    seed(PermissionSeeder::class);

    artisan('db:seed', ['--class' => UserRoleSeeder::class])
        ->expectsOutputToContain('Password for the seeded accounts:')
        ->assertSuccessful();
});
