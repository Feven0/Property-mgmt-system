<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $role = Role::find(1);
        $user = User::firstOrCreate([
            'email' => 'admin@admin.com',
        ], [
            'name' => 'Admin Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin'),
            'role' => $role
        ]);
        $user->save();


        $permissions = Permission::all();

        $role->syncPermissions($permissions);

        $user->assignRole([$role->id]);
    }
}