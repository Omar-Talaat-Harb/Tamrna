<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $names = collect(Route::getRoutes()->getRoutesByName())
        ->keys()
        ->reject(fn ($name) => str_starts_with($name, 'sanctum.')
             || str_starts_with($name, 'storage.'))
        ->values();


        foreach ($names as $name) {
           Permission::firstOrCreate(['name' => $name]);
        }

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $user  = Role::firstOrCreate(['name' => 'user']);

        //$admin->permissions()->pluck('id');
        $admin->permissions()->sync(Permission::pluck('id'));
        

        $userNames = $names->reject(fn ($name) => Str::is([
            'roles.*',
            'categories.store', 'categories.update', 'categories.destroy',
            'products.store', 'products.update', 'products.destroy',
        ], $name));

        $user->permissions()->sync(
            Permission::whereIn('name', $userNames)->pluck('id')
        );


        // first admin account 
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'change-me-123')),
                'phone_number' => '01001690683',
                'role_id'  => $admin->id,
                'email_verified_at' => now(),
            ]
        );
    }

}
