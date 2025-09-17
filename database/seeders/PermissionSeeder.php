<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Resetear caché de permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Lista de permisos
        $permissions = [
            'ver usuarios',
            'crear usuarios',
            'editar usuarios',
            'eliminar usuarios',
            'asignar roles a usuarios',
            'ver reportes',
            'ver certificados',
            'descargar documentos',
            'gestionar archivos',
        ];

        // Crear permisos si no existen
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Crear roles si no existen
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $jefeUnidad = Role::firstOrCreate(['name' => 'jefe_unidad', 'guard_name' => 'web']);
        $tecnico = Role::firstOrCreate(['name' => 'tecnico', 'guard_name' => 'web']);
        $archivos = Role::firstOrCreate(['name' => 'archivo', 'guard_name' => 'web']);

        // Asignar permisos
        // Admin tiene todos los permisos
        $admin->syncPermissions(Permission::all());

        // Jefe de unidad
        $jefeUnidad->syncPermissions([
            'ver usuarios',
            'crear usuarios',
            'editar usuarios',
            'eliminar usuarios',
            'asignar roles a usuarios',
            'ver reportes',
            'ver certificados'
        ]);

        // Técnico
        $tecnico->syncPermissions([
            'ver usuarios',
            'ver certificados',
            'descargar documentos'
        ]);

        // Archivo
        $archivos->syncPermissions([
            'gestionar archivos',
            'descargar documentos'
        ]);

        $this->command->info('✅ Roles y permisos creados/asignados correctamente.');
    }
}
