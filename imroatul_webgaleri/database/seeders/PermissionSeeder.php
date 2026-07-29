<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // app()[PermissionRegistrar::class]->forgetCachePermissions();
       $role_admin = Role::updateOrcreate(['name' => 'admin'],['name' => 'admin']);
       $role_user = Role::updateOrcreate(['name' => 'user'],['name' => 'user']);
        
        $permission = Permission::updateOrcreate(
           
                [
                    'name' => 'view_dashboard'
                ],
                [
                    'name' => 'view_dashboard'
                ]
           
        );
        $permission = Permission::updateOrcreate(
           
            [
                'name' => 'view_user'
            ],
            [
                'name' => 'view_user'
            ]
       
    );
    $permission = Permission::updateOrcreate(
           
        [
            'name' => 'view_penjualan'
        ],
        [
            'name' => 'view_penjualan'
        ]
   
);

    $role_admin->givePermissionTo('view_dashboard');
    $role_admin->givePermissionTo('view_user');
    $role_user->givePermissionTo('view_dashboard');
    $role_user->givePermissionTo('view_penjualan');


    $user = User::find(1);
    $user1 = User::find(2);
    $user2 = User::find(6);

    $user->assignRole($role_admin);
    $user1->assignRole($role_user);
    $user2->assignRole($role_user);

    }
}
