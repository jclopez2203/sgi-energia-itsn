<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MetaEnergetica;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class MetasController extends Controller
{
    public function index(Request $request)
    {
        // 1. Gestión de Años
        // Determinar año actual real
        $anioActualReal = date('Y') >= 2025 ? date('Y') : 2025;
        $anio = (int) $request->get('anio', $anioActualReal);
        
        // A. Obtener años que YA tienen registros en la BD (Histórico real)
        $aniosEnBD = MetaEnergetica::select('anio')
                            ->distinct()
                            ->pluck('anio')
                            ->toArray();

        // B. Construir la lista de años disponibles
        // Regla: Mantener años con datos + Año Actual + Año Siguiente (Futuro inmediato)
        // Esto elimina implícitamente cualquier año "pasado y vacío" porque simplemente no lo agregamos.
        $listaBase = array_merge($aniosEnBD, [$anioActualReal, $anioActualReal + 1]);

        // C. Asegurar que el año seleccionado esté en la lista (para mantener consistencia visual en el select)
        if (!in_array($anio, $listaBase)) {
            $listaBase[] = $anio;
        }

        // D. Limpiar duplicados y ordenar descendente
        $aniosDisponibles = array_unique($listaBase);
        rsort($aniosDisponibles);

        // 2. Obtener Metas del año seleccionado
        $metas = MetaEnergetica::with(['responsable', 'responsableControl'])
                ->where('anio', $anio)
                ->orderBy('id', 'desc')
                ->get();

        // 3. Usuarios para los selectores (Responsables)
        $usuarios = User::orderBy('name')->get();

        return view('admin.metas.index', compact('metas', 'anio', 'aniosDisponibles', 'usuarios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'anio' => 'required|integer',
            'uso_energia' => 'required|string',
            'control_operacional' => 'required|string',
        ]);

        // Manejo de checkboxes
        $data = $request->all();
        $data['cumple_si'] = $request->has('cumple_si');
        $data['cumple_no'] = $request->has('cumple_no');

        MetaEnergetica::create($data);

        return redirect()->route('metas.index', ['anio' => $request->anio])
            ->with('success', 'Acción registrada correctamente.');
    }

    public function update(Request $request, $id)
    {
        $meta = MetaEnergetica::findOrFail($id);
        
        $data = $request->all();
        $data['cumple_si'] = $request->has('cumple_si');
        $data['cumple_no'] = $request->has('cumple_no');

        $meta->update($data);

        return redirect()->route('metas.index', ['anio' => $meta->anio])
            ->with('success', 'Acción actualizada correctamente.');
    }

    public function destroy($id)
    {
        $meta = MetaEnergetica::findOrFail($id);
        $anio = $meta->anio;
        $meta->delete();

        return redirect()->route('metas.index', ['anio' => $anio])
            ->with('success', 'Registro eliminado.');
    }

    // Función para clonar metas
    public function duplicarAnio(Request $request)
    {
        $anioOrigen = $request->anio_origen;
        $anioNuevo = $request->anio_nuevo;

        // Validación simple para evitar duplicados masivos si ya existen
        $existe = MetaEnergetica::where('anio', $anioNuevo)->exists();
        if($existe){
             return redirect()->route('metas.index', ['anio' => $anioNuevo])
                ->with('error', "El año $anioNuevo ya tiene registros. No se puede sobrescribir automáticamente.");
        }

        $metasOrigen = MetaEnergetica::where('anio', $anioOrigen)->get();
        
        if($metasOrigen->isEmpty()) {
            return redirect()->route('metas.index', ['anio' => $anioOrigen])
                ->with('error', "No hay acciones en el año $anioOrigen para copiar.");
        }
        
        foreach($metasOrigen as $meta) {
            $nueva = $meta->replicate();
            $nueva->anio = $anioNuevo;
            // Limpiamos campos de cumplimiento para el nuevo año
            $nueva->cumple_si = false;
            $nueva->cumple_no = false;
            $nueva->evidencia = null;
            $nueva->save();
        }

        return redirect()->route('metas.index', ['anio' => $anioNuevo])
            ->with('success', "Acciones copiadas del $anioOrigen al $anioNuevo.");
    }
}