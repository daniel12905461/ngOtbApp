<?php

namespace Database\Seeders;

use App\Models\Permiso;
use Illuminate\Database\Seeder;

class PermisoSeeder extends Seeder
{
    /**
     * Catálogo de permisos del sistema agrupados por módulo.
     *
     * El nombre sigue la convención "modulo.accion".
     */
    public function run(): void
    {
        $modulos = [
            'personas' => [
                'nombre' => 'Personas',
                'acciones' => ['ver', 'crear', 'editar', 'eliminar'],
            ],
            'socios' => [
                'nombre' => 'Socios',
                'acciones' => ['ver', 'crear', 'editar', 'dar_baja', 'reactivar'],
            ],
            'acciones_agua' => [
                'nombre' => 'Acciones de agua',
                'acciones' => ['ver', 'crear', 'editar', 'activar', 'transferir'],
            ],
            'medidores' => [
                'nombre' => 'Medidores',
                'acciones' => ['ver', 'crear', 'editar', 'cambiar', 'activar'],
            ],
            'tarifas_agua' => [
                'nombre' => 'Tarifas de agua',
                'acciones' => ['ver', 'crear', 'editar'],
            ],
            'lecturas_agua' => [
                'nombre' => 'Lecturas de agua',
                'acciones' => ['ver', 'crear', 'editar', 'anular'],
            ],
            'cargos_agua' => [
                'nombre' => 'Cargos de agua',
                'acciones' => ['ver', 'editar', 'anular'],
            ],
            'tipos_actividad' => [
                'nombre' => 'Tipos de actividad',
                'acciones' => ['ver', 'crear', 'editar'],
            ],
            'configuraciones_actividad' => [
                'nombre' => 'Configuraciones de actividad',
                'acciones' => ['ver', 'crear', 'editar'],
            ],
            'actividades' => [
                'nombre' => 'Actividades',
                'acciones' => ['ver', 'crear', 'editar', 'cancelar'],
            ],
            'actividad_controles' => [
                'nombre' => 'Controles de actividad',
                'acciones' => ['ver', 'crear', 'editar'],
            ],
            'asistencias' => [
                'nombre' => 'Asistencias',
                'acciones' => ['ver', 'crear', 'editar'],
            ],
            'tipos_multa' => [
                'nombre' => 'Tipos de multa',
                'acciones' => ['ver', 'crear', 'editar'],
            ],
            'multas' => [
                'nombre' => 'Multas',
                'acciones' => ['ver', 'crear', 'editar', 'anular'],
            ],
            'pagos' => [
                'nombre' => 'Pagos',
                'acciones' => ['ver', 'crear', 'anular'],
            ],
            'categorias_ingreso' => [
                'nombre' => 'Categorías de ingreso',
                'acciones' => ['ver', 'crear', 'editar'],
            ],
            'ingresos' => [
                'nombre' => 'Ingresos',
                'acciones' => ['ver', 'crear', 'editar', 'anular'],
            ],
            'categorias_egreso' => [
                'nombre' => 'Categorías de egreso',
                'acciones' => ['ver', 'crear', 'editar'],
            ],
            'egresos' => [
                'nombre' => 'Egresos',
                'acciones' => ['ver', 'crear', 'editar', 'anular'],
            ],
            'gestiones' => [
                'nombre' => 'Gestiones',
                'acciones' => ['ver', 'crear', 'editar', 'activar'],
            ],
            'cargos' => [
                'nombre' => 'Cargos',
                'acciones' => ['ver', 'crear', 'editar'],
            ],
            'asignacion_cargos' => [
                'nombre' => 'Asignación de cargos',
                'acciones' => ['ver', 'crear', 'editar'],
            ],
            'usuarios' => [
                'nombre' => 'Usuarios',
                'acciones' => ['ver', 'crear', 'editar', 'desactivar'],
            ],
            'roles' => [
                'nombre' => 'Roles',
                'acciones' => ['ver', 'crear', 'editar', 'asignar_permisos'],
            ],
            'permisos' => [
                'nombre' => 'Permisos',
                'acciones' => ['ver', 'crear', 'editar'],
            ],
            'reportes' => [
                'nombre' => 'Reportes',
                'acciones' => ['ver', 'exportar'],
            ],
        ];

        $etiquetas = [
            'ver' => 'Ver',
            'crear' => 'Crear',
            'editar' => 'Editar',
            'eliminar' => 'Eliminar',
            'dar_baja' => 'Dar de baja',
            'reactivar' => 'Reactivar',
            'activar' => 'Activar o desactivar',
            'transferir' => 'Transferir titularidad',
            'cambiar' => 'Cambiar medidor',
            'anular' => 'Anular',
            'cancelar' => 'Cancelar',
            'desactivar' => 'Desactivar',
            'asignar_permisos' => 'Asignar permisos',
            'exportar' => 'Exportar',
        ];

        foreach ($modulos as $modulo => $configuracion) {
            foreach ($configuracion['acciones'] as $accion) {
                $etiqueta = $etiquetas[$accion] ?? ucfirst($accion);

                Permiso::firstOrCreate(
                    ['nombre' => "{$modulo}.{$accion}"],
                    [
                        'descripcion' => "{$etiqueta} en {$configuracion['nombre']}",
                        'modulo' => $modulo,
                    ]
                );
            }
        }
    }
}
