<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call(RoleAndPermissionSeeder::class);

        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@pnc.com',
            'password' => 'Password@123',
        ]);
        $admin->assignRole('Admin');
        $admin->update(['role_id' => \Spatie\Permission\Models\Role::where('name', 'Admin')->first()?->id]);

        $officer = User::factory()->create([
            'name' => 'Partnership Officer',
            'email' => 'officer@pnc.com',
        ]);
        $officer->assignRole('Partnership Officer');
        $officer->update(['role_id' => \Spatie\Permission\Models\Role::where('name', 'Partnership Officer')->first()?->id]);

        $manager = User::factory()->create([
            'name' => 'Manager',
            'email' => 'manager@pnc.com',
        ]);
        $manager->assignRole('Manager');
        $manager->update(['role_id' => \Spatie\Permission\Models\Role::where('name', 'Manager')->first()?->id]);

        $extraUsers = [
            ['name' => 'sothin', 'email' => 'sothin@gmail.com', 'role' => 'Manager', 'password' => '12345678'],
            ['name' => 'chavy', 'email' => 'chavy@gmail.com', 'role' => 'Manager', 'phone' => '098765434', 'password' => '12345678'],
            ['name' => 'Rida yom', 'email' => 'ridayom@gmail.com', 'role' => 'Manager', 'password' => '12345678'],
        ];
        foreach ($extraUsers as $userData) {
            $user = User::factory()->create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => $userData['password'],
                'phone' => $userData['phone'] ?? null,
            ]);
            $user->assignRole($userData['role']);
            $user->update(['role_id' => \Spatie\Permission\Models\Role::where('name', $userData['role'])->first()?->id]);
        }

        $this->call(AgreementCategorySeeder::class);
        $this->call(DefaultDataSeeder::class);
        $this->call(AgreementSeeder::class);
        $this->call(NotificationSeeder::class);

        // Generate default avatar images for users without one
        $this->call(AvatarSeeder::class);
    }
}
