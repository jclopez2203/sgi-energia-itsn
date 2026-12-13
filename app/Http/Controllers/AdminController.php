<?php
// Path: app/Http/Controllers/AdminController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\LineaBaseEngine;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\MetaEnergetica;

class AdminController extends Controller
{
    /**
     * Muestra el Dashboard principal con la gráfica de Línea Base y el módulo de Metas.
     */
    public function index(LineaBaseEngine $engine)
    {
        // ---------------------------------------------------------
        // 1. LÓGICA DE LÍNEA BASE (EXISTENTE)
        // ---------------------------------------------------------
        $tabla = [];
        $pronosticos = [];
        $error = null;

        try {
            // Ejecutamos el modelo Winter (Optimizado con C++ si disponible)
            $params = $engine->optimizarConCpp();
            $resultado = $engine->generarTablaWinter($params);
            
            // Obtenemos históricos y proyectamos 12 meses a futuro
            $tabla = $resultado['tabla'];
            $pronosticos = $engine->pronosticarFuturo(12, $resultado);

        } catch (\Exception $e) {
            // Si hay error (ej. sin datos), guardamos el mensaje pero NO retornamos
            // todavía, para permitir que se cargue la sección de Metas.
            $error = $e->getMessage();
        }
        
        // ---------------------------------------------------------
        // 2. NUEVA LÓGICA PARA EL MÓDULO DE METAS
        // ---------------------------------------------------------
        
        // A. Determinar el año a visualizar (último año registrado o el actual)
        $anio = MetaEnergetica::max('anio') ?? date('Y');

        // B. Determinar Rol (Para filtrar datos)
        $user = Auth::user();
        // Asume que el usuario ID 1 es admin o tiene un campo 'role' == 'admin'
        $isAdmin = $user->role === 'admin' || $user->id === 1; 

        // C. Obtener Metas Base
        $query = MetaEnergetica::with(['responsable', 'responsableControl'])->where('anio', $anio);

        if (!$isAdmin) {
            // Si es usuario normal, filtrar solo donde está involucrado
            $query->where(function($q) use ($user) {
                $q->where('responsable_id', $user->id)
                  ->orWhere('responsable_control_id', $user->id);
            });
        }

        $metas = $query->get();

        // D. Calcular Métricas Generales
        $totalMetas = $metas->count();
        $completadas = $metas->where('cumple_si', true)->count();
        $pendientes = $totalMetas - $completadas;
        
        // Porcentaje de cumplimiento
        $porcentaje = $totalMetas > 0 ? round(($completadas / $totalMetas) * 100, 1) : 0;

        // E. Datos para Gráfica de Pastel (Estructura Chart.js)
        $chartMetasData = [
            'labels' => ['Completadas', 'Pendientes / No Realizadas'],
            'data'   => [$completadas, $pendientes],
            'colors' => ['#1cc88a', '#e74a3b'] // Verde Success, Rojo Danger
        ];

        // F. Listados Específicos
        $ultimasAgregadas = $metas->sortByDesc('created_at')->take(5);
        // Filtramos las que NO cumplen y ordenamos por fecha de cumplimiento (las más urgentes primero)
        $faltantes = $metas->where('cumple_si', false)->sortBy('fecha_cumplimiento')->values(); 
        $yaCompletadas = $metas->where('cumple_si', true)->sortByDesc('updated_at')->values();

        // G. Métricas Adicionales (Solo Admin)
        $metricasResponsables = [];
        if ($isAdmin) {
            // Agrupar metas por responsable para ver rendimiento
            $porResponsable = $metas->groupBy('responsable_id');
            foreach($porResponsable as $id => $grupo) {
                if(!$id) continue; // Saltar si no tiene responsable asignado
                
                $nombre = $grupo->first()->responsable->name ?? 'Desconocido';
                $totalUser = $grupo->count();
                $okUser = $grupo->where('cumple_si', true)->count();
                
                $metricasResponsables[] = [
                    'nombre' => $nombre,
                    'total' => $totalUser,
                    'completadas' => $okUser,
                    'pendientes' => $totalUser - $okUser,
                    'rendimiento' => $totalUser > 0 ? round(($okUser/$totalUser)*100) : 0
                ];
            }
            // Ordenar por mejor rendimiento (descendente)
            usort($metricasResponsables, function($a, $b) {
                return $b['rendimiento'] <=> $a['rendimiento'];
            });
        }

        // Pasamos TODOS los datos a la vista (Lineas Base + Metas)
        return view('admin.dashboard', compact(
            'tabla', 'pronosticos', 'error', // Variables originales
            'anio', 'isAdmin',
            'metas', 'totalMetas', 'completadas', 'pendientes', 'porcentaje', // Totales
            'chartMetasData', // Datos Gráfica
            'ultimasAgregadas', 'faltantes', 'yaCompletadas', // Listas
            'metricasResponsables' // Extra Admin
        ));
    }

    public function inventario()
    {
        return view('admin.construccion', ['titulo' => 'Inventario']);
    }

    public function consumo()
    {
        return view('admin.construccion', ['titulo' => 'Consumo']);
    }

    public function metas()
    {
        // Nota: Este método probablemente redirija al MetasController en tu rutas,
        // pero lo dejo aquí por si acaso lo usas como placeholder.
        return view('admin.construccion', ['titulo' => 'Metas']);
    }

    public function usuarios()
    {
        return view('admin.construccion', ['titulo' => 'Usuarios']);
    }

    public function informes()
    {
        return view('admin.construccion', ['titulo' => 'Informes']);
    }

    // --- MÉTODOS DE PERFIL DE USUARIO ---

    public function perfil()
    {
        return view('admin.profile');
    }
}