<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ROLES
        $adminRole = Role::create(['name' => 'admin']);
        $userRole = Role::create(['name' => 'user']);

        // PERMISOS REQUERIMIENTOS
        $permissionIndexRequest = Permission::create(['name' => 'view requests']);
        $permissionCreateRequest = Permission::create(['name' => 'create requests']);
        $permissionEditRequest = Permission::create(['name' => 'edit requests']);
        $permissionDeleteRequest = Permission::create(['name' => 'delete requests']);

        // PERMISOS USUARIOS
        $permissionIndexUser = Permission::create(['name' => 'view users']);
        $permissionCreateUser = Permission::create(['name' => 'create users']);
        $permissionEditUser = Permission::create(['name' => 'edit users']);
        $permissionDeleteUser = Permission::create(['name' => 'delete users']);
        $permissionAssignRole = Permission::create(['name' => 'assign roles']);
        $permissionAssignPermission = Permission::create(['name' => 'assign permissions']);

        // ASIGNAR PERMISOS A LOS ROLES
        // ROL ADMIN
        $adminRole->givePermissionTo(Permission::all());
        // ROL USER
        $userRole->givePermissionTo([
            $permissionIndexRequest
        ]);

        // PERMISOS TECNICOS
        $permissionIndexTechnician = Permission::create(['name' => 'view technicians']);
        $permissionCreateTechnician = Permission::create(['name' => 'create technicians']);
        $permissionEditTechnician = Permission::create(['name' => 'edit technicians']);
        $permissionDeleteTechnician = Permission::create(['name' => 'delete technicians']);
    }
}
