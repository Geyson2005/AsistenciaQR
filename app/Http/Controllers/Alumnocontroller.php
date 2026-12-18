<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\AnioLectivo;
use App\Models\Asistencia;
use App\Models\Grado;
use App\Models\Incidencia;
use App\Models\Matricula;
use App\Models\Seccion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlumnoController extends Controller
{
    public function index(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $grados     = Grado::orderBy('nivel')->orderBy('orden')->get();
        $secciones  = Seccion::with('grado')
            ->where('anio_lectivo_id', $anioActivo?->id)
            ->get();

        $query = Alumno::query()->with([
            'matriculas' => fn($q) => $q->where('anio_lectivo_id', $anioActivo?->id)
                ->where('estado', 'activo')
                ->with('seccion.grado'),
        ]);

        if ($request->filled('status'))     $query->where('status', $request->status);
        if ($request->filled('seccion_id')) {
            $query->whereHas('matriculas', fn($q) => $q
                ->where('seccion_id', $request->seccion_id)
                ->where('anio_lectivo_id', $anioActivo?->id)
                ->where('estado', 'activo')
            );
        }
        if ($request->filled('buscar')) {
            $b = $request->buscar;
            $query->where(fn($q) => $q
                ->where('nombres', 'like', "%$b%")
                ->orWhere('apellidos', 'like', "%$b%")
                ->orWhere('codigo_alumno', 'like', "%$b%")
                ->orWhere('dni', 'like', "%$b%")
            );
        }

        $alumnos = $query->orderBy('apellidos')->get();
        return view('alumnos.index', compact('alumnos', 'grados', 'secciones', 'anioActivo'));
    }

    public function create()
    {
        $codigoSugerido = Alumno::generarCodigo();

        $anios = AnioLectivo::all();
        $secciones = Seccion::with('grado')->get();

        return view('alumnos.create', compact(
            'codigoSugerido',
            'anios',
            'secciones'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dni'              => 'nullable|string|size:8|unique:alumnos,dni|regex:/^[0-9]+$/',
            'nombres'          => 'required|string|max:100',
            'apellidos'        => 'required|string|max:100',
            'fecha_nacimiento' => 'nullable|date|before:today',
            'genero'           => 'required|in:M,F',
            'direccion'        => 'nullable|string|max:500',
            'telefono_casa'    => 'nullable|string|max:15',
            'foto'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'           => 'required|in:active,inactive',
        ]);

        $data = $request->only([
            'dni','nombres','apellidos','fecha_nacimiento',
            'genero','direccion','telefono_casa','status',
        ]);
        $data['codigo_alumno'] = Alumno::generarCodigo();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('alumnos/fotos', 'public');
        }

        $alumno = Alumno::create($data);
        // El Observer genera el QR automáticamente

        return redirect()->route('alumnos.show', $alumno)
            ->with('success', 'Alumno registrado correctamente. QR generado automáticamente.');
    }

    public function show(Alumno $alumno)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();

        $matriculaActual = Matricula::with('seccion.grado', 'anioLectivo')
            ->where('alumno_id', $alumno->id)
            ->where('anio_lectivo_id', $anioActivo?->id)
            ->where('estado', 'activo')
            ->first();

        $historialMatriculas = Matricula::with('seccion.grado', 'anioLectivo')
            ->where('alumno_id', $alumno->id)
            ->orderByDesc('created_at')->get();

        // Cargar QR explícitamente
        $alumno->load('qr');
        $qr = $alumno->qr;

        $ultimasAsistencias = Asistencia::with('seccion.grado', 'docente')
            ->where('alumno_id', $alumno->id)
            ->when($anioActivo, fn($q) => $q->where('anio_lectivo_id', $anioActivo->id))
            ->orderByDesc('fecha')->take(10)->get();

        $ultimasIncidencias = Incidencia::with('docente')
            ->where('alumno_id', $alumno->id)
            ->when($anioActivo, fn($q) => $q->where('anio_lectivo_id', $anioActivo->id))
            ->orderByDesc('fecha_incidencia')->take(5)->get();

        $apoderados = $alumno->apoderados()->orderByDesc('es_principal')->get();

        $mesActual     = Carbon::now()->month;
        $anioActualNum = Carbon::now()->year;

        $estadAsistencia = [
            'presente'    => Asistencia::where('alumno_id', $alumno->id)->whereYear('fecha', $anioActualNum)->whereMonth('fecha', $mesActual)->where('estado', 'presente')->count(),
            'tardanza'    => Asistencia::where('alumno_id', $alumno->id)->whereYear('fecha', $anioActualNum)->whereMonth('fecha', $mesActual)->where('estado', 'tardanza')->count(),
            'falta'       => Asistencia::where('alumno_id', $alumno->id)->whereYear('fecha', $anioActualNum)->whereMonth('fecha', $mesActual)->where('estado', 'falta')->count(),
            'justificado' => Asistencia::where('alumno_id', $alumno->id)->whereYear('fecha', $anioActualNum)->whereMonth('fecha', $mesActual)->where('estado', 'justificado')->count(),
        ];
        $totalDias = array_sum($estadAsistencia);
        $estadAsistencia['pct'] = $totalDias > 0
            ? round((($estadAsistencia['presente'] + $estadAsistencia['tardanza']) / $totalDias) * 100, 1)
            : 0;

        return view('alumnos.show', compact(
            'alumno','matriculaActual','historialMatriculas',
            'qr','ultimasAsistencias','ultimasIncidencias',
            'apoderados','estadAsistencia','anioActivo'
        ));
    }

    public function edit(Alumno $alumno)
    {
        return view('alumnos.edit', compact('alumno'));
    }

    public function update(Request $request, Alumno $alumno)
    {
        $request->validate([
            'dni'              => 'nullable|string|size:8|regex:/^[0-9]+$/|unique:alumnos,dni,' . $alumno->id,
            'nombres'          => 'required|string|max:100',
            'apellidos'        => 'required|string|max:100',
            'fecha_nacimiento' => 'nullable|date|before:today',
            'genero'           => 'required|in:M,F',
            'direccion'        => 'nullable|string|max:500',
            'telefono_casa'    => 'nullable|string|max:15',
            'foto'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'           => 'required|in:active,inactive',
        ]);

        $data = $request->only([
            'dni','nombres','apellidos','fecha_nacimiento',
            'genero','direccion','telefono_casa','status',
        ]);

        if ($request->hasFile('foto')) {
            if ($alumno->foto && Storage::disk('public')->exists($alumno->foto)) {
                Storage::disk('public')->delete($alumno->foto);
            }
            $data['foto'] = $request->file('foto')->store('alumnos/fotos', 'public');
        }

        if ($request->boolean('eliminar_foto') && $alumno->foto) {
            Storage::disk('public')->delete($alumno->foto);
            $data['foto'] = null;
        }

        $alumno->update($data);
        return redirect()->route('alumnos.show', $alumno)
            ->with('success', 'Datos del alumno actualizados correctamente.');
    }

    public function destroy(Alumno $alumno)
    {
        $alumno->update(['status' => $alumno->status === 'active' ? 'inactive' : 'active']);
        $estado = $alumno->status === 'active' ? 'activado' : 'desactivado';
        return redirect()->route('alumnos.index')
            ->with('success', "Alumno $estado correctamente.");
    }

    public function verQr(Alumno $alumno)
    {
        $alumno->load('qr');
        $qr = $alumno->qr;

        if (!$qr) {
            app(\App\Services\QrService::class)->generarQrAlumno($alumno);
            $alumno->refresh();
            $alumno->load('qr');
            $qr = $alumno->qr;
        }

        return view('alumnos.qr', compact('alumno', 'qr'));
    }

    public function regenerarQr(Alumno $alumno)
    {
        app(\App\Services\QrService::class)->generarQrAlumno($alumno, regenerar: true);
        return redirect()->route('alumnos.qr', $alumno)
            ->with('success', 'QR regenerado correctamente.');
    }

    /**
     * Convierte un archivo de storage a base64.
     * Funciona en XAMPP Windows y Linux.
     */
    private function archivoABase64(?string $relativePath, string $mime = 'image/png'): ?string
    {
        if (empty($relativePath)) return null;

        // Normalizar: sin barras al inicio, separador del SO
        $clean = ltrim(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $relativePath), DIRECTORY_SEPARATOR);

        // Ruta absoluta: storage/app/public/ + path relativo
        $ruta = storage_path('app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . $clean);

        if (file_exists($ruta) && is_readable($ruta)) {
            return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($ruta));
        }

        return null;
    }

    /**
     * Genera el PDF del carnet QR.
     */
    public function carnetPdf(Alumno $alumno)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $config     = \App\Models\Configuracion::obtener();

        $matriculaActual = Matricula::with('seccion.grado', 'anioLectivo')
            ->where('alumno_id', $alumno->id)
            ->where('anio_lectivo_id', $anioActivo?->id)
            ->where('estado', 'activo')
            ->first();

        // Cargar QR — si no existe generarlo
        $alumno->load('qr');
        $qr = $alumno->qr;

        if (!$qr || !$qr->qr_asistencia_path) {
            app(\App\Services\QrService::class)->generarQrAlumno($alumno);
            $alumno->refresh();
            $alumno->load('qr');
            $qr = $alumno->qr;
        }

        // Convertir imágenes a base64 en el controller (no en la vista)
        $qrBase64   = $this->archivoABase64($qr?->qr_asistencia_path);
        $fotoBase64 = $this->archivoABase64($alumno->foto, 'image/jpeg');
        $logoBase64 = null;
        if ($config->logo_path) {
            $ext        = strtolower(pathinfo($config->logo_path, PATHINFO_EXTENSION));
            $mimeMap    = ['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp'];
            $logoBase64 = $this->archivoABase64($config->logo_path, $mimeMap[$ext] ?? 'image/png');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('alumnos.carnet_pdf', compact(
            'alumno', 'matriculaActual', 'qr', 'config',
            'anioActivo', 'qrBase64', 'fotoBase64', 'logoBase64'
        ))->setPaper('a5', 'portrait');

        return $pdf->stream("carnet_qr_{$alumno->codigo_alumno}.pdf");
    }

    /**
     * Genera el PDF del volante para padres.
     */
    public function volantePdf(Alumno $alumno)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $config     = \App\Models\Configuracion::obtener();

        $matriculaActual = Matricula::with('seccion.grado', 'anioLectivo')
            ->where('alumno_id', $alumno->id)
            ->where('anio_lectivo_id', $anioActivo?->id)
            ->where('estado', 'activo')
            ->first();

        $alumno->load('qr');
        $qr = $alumno->qr;

        if (!$qr || !$qr->qr_incidencias_path) {
            app(\App\Services\QrService::class)->generarQrAlumno($alumno);
            $alumno->refresh();
            $alumno->load('qr');
            $qr = $alumno->qr;
        }

        $qrBase64   = $this->archivoABase64($qr?->qr_incidencias_path);
        $fotoBase64 = $this->archivoABase64($alumno->foto, 'image/jpeg');
        $logoBase64 = null;
        if ($config->logo_path) {
            $ext        = strtolower(pathinfo($config->logo_path, PATHINFO_EXTENSION));
            $mimeMap    = ['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp'];
            $logoBase64 = $this->archivoABase64($config->logo_path, $mimeMap[$ext] ?? 'image/png');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('alumnos.volante_pdf', compact(
            'alumno', 'matriculaActual', 'qr', 'config',
            'anioActivo', 'qrBase64', 'fotoBase64', 'logoBase64'
        ))->setPaper('a5', 'portrait');

        return $pdf->stream("volante_padre_{$alumno->codigo_alumno}.pdf");
    }

    public function importarForm()
    {
        return view('alumnos.importar');
    }

    public function importar(Request $request)
    {
        $request->validate([
            'archivo' => 'required|file|mimes:xlsx,xls|max:5120',
        ]);

        try {
            $import = new \App\Imports\AlumnosImport();
            \Maatwebsite\Excel\Facades\Excel::import($import, $request->file('archivo'));
            $resultados = $import->getResultados();
            return redirect()->route('alumnos.index')
                ->with('success', "Importación completada: {$resultados['creados']} alumnos creados, {$resultados['errores']} errores.");
        } catch (\Exception $e) {
            return back()->with('error', 'Error al importar: ' . $e->getMessage());
        }
    }

    public function descargarPlantilla()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\PlantillaAlumnosExport(),
            'plantilla_importar_alumnos.xlsx'
        );
    }

    // Método de diagnóstico — ELIMINAR en producción
    public function debugQr(Alumno $alumno)
    {
        $alumno->load('qr');
        $qr = $alumno->qr;

        $clean = $qr?->qr_asistencia_path
            ? ltrim(str_replace(['\\','/'], DIRECTORY_SEPARATOR, $qr->qr_asistencia_path), DIRECTORY_SEPARATOR)
            : null;

        $ruta = $clean
            ? storage_path('app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . $clean)
            : null;

        return response()->json([
            'alumno_id'          => $alumno->id,
            'codigo_alumno'      => $alumno->codigo_alumno,
            'qr_asistencia_db'   => $qr?->qr_asistencia_path,
            'clean_path'         => $clean,
            'ruta_absoluta'      => $ruta,
            'existe'             => $ruta ? (file_exists($ruta) ? 'SI ✅' : 'NO ❌') : 'N/A',
            'is_readable'        => $ruta ? (is_readable($ruta) ? 'SI ✅' : 'NO ❌') : 'N/A',
            'storage_base'       => storage_path('app' . DIRECTORY_SEPARATOR . 'public'),
            'DIRECTORY_SEPARATOR'=> DIRECTORY_SEPARATOR,
        ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }
}