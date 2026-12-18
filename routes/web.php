<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SeccionController;
use App\Http\Controllers\AsistenciaController;


/*
|--------------------------------------------------------------------------
| Rutas Públicas
|--------------------------------------------------------------------------
*/

// Vista pública de incidencias para padres (sin login requerido)
Route::get('/incidencias/padre/{token}',
    [\App\Http\Controllers\IncidenciaController::class, 'vistaPublicaPadre']
)->name('incidencias.padre');
 
// ── RUTAS AUTENTICADAS — dentro del grupo middleware(['auth','check.status']) ──
Route::resource('incidencias', \App\Http\Controllers\IncidenciaController::class);
 
// Toggle visibilidad padre
Route::post('/incidencias/{incidencia}/toggle-visibilidad',
    [\App\Http\Controllers\IncidenciaController::class, 'toggleVisibilidad']
)->name('incidencias.toggle.visibilidad');
 
// Buscar alumno por QR para el formulario de incidencias (AJAX)
Route::post('/incidencias/buscar-por-qr',
    [\App\Http\Controllers\IncidenciaController::class, 'buscarPorQr']
)->name('incidencias.buscar.qr');
 

/*
|--------------------------------------------------------------------------
| Rutas Autenticadas
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'check.status'])->group(function () {

    // Redirección raíz
    Route::get('/', fn() => redirect()->route('dashboard'));

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Perfil (Breeze)
    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/perfil', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/perfil', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |----------------------------------------------------------------------
    | ASISTENCIA
    |----------------------------------------------------------------------
    */

    Route::prefix('asistencia')->name('asistencia.')->group(function () {
    // Vista principal con escáner QR
    Route::get('/registrar',  [\App\Http\Controllers\AsistenciaController::class, 'registrar'])->name('registrar');
    // Guardar asistencia individual por QR (llamado por AJAX desde el escáner)
    Route::post('/guardar',   [\App\Http\Controllers\AsistenciaController::class, 'guardar'])->name('guardar');
    // Marcar todos presentes (botón masivo)
    Route::post('/todos-presentes', [\App\Http\Controllers\AsistenciaController::class, 'marcarTodosPresentes'])->name('todos.presentes');
    // Asistencia manual
    Route::get('/manual',         [\App\Http\Controllers\AsistenciaController::class, 'manual'])->name('manual');
    Route::post('/manual',        [\App\Http\Controllers\AsistenciaController::class, 'guardarManual'])->name('guardar.manual');
    // Ver listado de asistencias con filtros
    Route::get('/ver',            [\App\Http\Controllers\AsistenciaController::class, 'ver'])->name('ver');
    // Editar estado de una asistencia
    Route::put('/{id}',           [\App\Http\Controllers\AsistenciaController::class, 'actualizar'])->name('actualizar');
    // Justificar falta
    Route::post('/{id}/justificar', [\App\Http\Controllers\AsistenciaController::class, 'justificar'])->name('justificar');
    // Resumen mensual por sección (grilla)
    Route::get('/resumen-mensual', [\App\Http\Controllers\AsistenciaController::class, 'resumenMensual'])->name('resumen.mensual');
    // URL que procesa el QR escaneado (requiere login del docente)
    // Esta URL es la que va codificada dentro del QR de asistencia
    Route::get('/scan/{qr_codigo}', [\App\Http\Controllers\AsistenciaController::class, 'scanQr'])->name('scan');
    
    Route::post('/cerrar', [\App\Http\Controllers\AsistenciaController::class, 'cerrarAsistencia'])
    ->name('cerrar');

});
    /*
    |----------------------------------------------------------------------
    | INCIDENCIAS (requiere login)
    |----------------------------------------------------------------------
    */
    Route::resource('incidencias', \App\Http\Controllers\IncidenciaController::class);

    /*
    |----------------------------------------------------------------------
    | ALUMNOS
    |----------------------------------------------------------------------
    */
    Route::resource('alumnos', \App\Http\Controllers\AlumnoController::class);
    Route::get('/alumnos/{id}/qr',           [\App\Http\Controllers\AlumnoController::class, 'verQr'])->name('alumnos.qr');
    Route::get('/alumnos/{alumno}/carnet-pdf', [\App\Http\Controllers\AlumnoController::class, 'carnetPdf'])->name('alumnos.carnet.pdf');
    Route::post('/alumnos/{id}/regenerar-qr',[\App\Http\Controllers\AlumnoController::class, 'regenerarQr'])->name('alumnos.regenerar.qr');
    Route::get('/alumnos/importar',          [\App\Http\Controllers\AlumnoController::class, 'importarForm'])->name('alumnos.importar.form');
    Route::post('/alumnos/importar',         [\App\Http\Controllers\AlumnoController::class, 'importar'])->name('alumnos.importar');
    Route::get('/alumnos-plantilla',               [\App\Http\Controllers\AlumnoController::class, 'descargarPlantilla'])->name('alumnos.importar.plantilla');
    Route::get('/alumnos/{alumno}/volante-pdf',     [\App\Http\Controllers\AlumnoController::class, 'volantePdf'])->name('alumnos.volante.pdf');
    Route::get('/debug-qr/{alumno}', function(\App\Models\Alumno $alumno) {
    return app(\App\Http\Controllers\AlumnoController::class)->debugQr($alumno);  
});
    
    
    /*
    |----------------------------------------------------------------------
    | APODERADOS Y MATRÍCULAS
    |----------------------------------------------------------------------
    */
    Route::resource('apoderados', \App\Http\Controllers\ApoderadoController::class);
    Route::resource('matriculas',  \App\Http\Controllers\MatriculaController::class);

    /*
    |----------------------------------------------------------------------
    | ACADÉMICO
    |----------------------------------------------------------------------
    */
    Route::resource('grados',      \App\Http\Controllers\GradoController::class);
    Route::resource('secciones', SeccionController::class)
    ->parameters(['secciones' => 'seccion']);





    Route::get('/secciones/{id}/alumnos', [\App\Http\Controllers\SeccionController::class, 'alumnos'])->name('secciones.alumnos');
    Route::resource('horarios',    \App\Http\Controllers\HorarioController::class);
    Route::resource('comunicados', \App\Http\Controllers\ComunicadoController::class);
    // Toggle activo/inactivo
    Route::post('/comunicados/{comunicado}/toggle-activo',
        [\App\Http\Controllers\ComunicadoController::class, 'toggleActivo']
    )->name('comunicados.toggle.activo');
    
    /*
    |----------------------------------------------------------------------
    | REPORTES
    |----------------------------------------------------------------------
    */
    Route::prefix('reportes')->name('reportes.')->group(function () {
        Route::get('/',                        [\App\Http\Controllers\ReporteController::class, 'index'])->name('index');
        Route::get('/asistencia-diaria',       [\App\Http\Controllers\ReporteController::class, 'asistenciaDiaria'])->name('asistencia.diaria');
        Route::get('/asistencia-diaria/pdf',   [\App\Http\Controllers\ReporteController::class, 'asistenciaDiariaPdf'])->name('asistencia.diaria.pdf');
        Route::get('/asistencia-diaria/excel', [\App\Http\Controllers\ReporteController::class, 'asistenciaDiariaExcel'])->name('asistencia.diaria.excel');

        Route::get('/asistencia-alumno',       [\App\Http\Controllers\ReporteController::class, 'asistenciaAlumno'])->name('asistencia.alumno');
        Route::get('/asistencia-alumno/pdf',   [\App\Http\Controllers\ReporteController::class, 'asistenciaAlumnoPdf'])->name('asistencia.alumno.pdf');
        Route::get('/asistencia-alumno/excel', [\App\Http\Controllers\ReporteController::class, 'asistenciaAlumnoExcel'])->name('asistencia.alumno.excel');

        Route::get('/asistencia-seccion-mensual',       [\App\Http\Controllers\ReporteController::class, 'asistenciaSeccionMensual'])->name('asistencia.seccion.mensual');
        Route::get('/asistencia-seccion-mensual/pdf',   [\App\Http\Controllers\ReporteController::class, 'asistenciaSeccionMensualPdf'])->name('asistencia.seccion.mensual.pdf');
        Route::get('/asistencia-seccion-mensual/excel', [\App\Http\Controllers\ReporteController::class, 'asistenciaSeccionMensualExcel'])->name('asistencia.seccion.mensual.excel');

        Route::get('/asistencia-periodo',       [\App\Http\Controllers\ReporteController::class, 'asistenciaPeriodo'])->name('asistencia.periodo');
        Route::get('/asistencia-periodo/pdf',   [\App\Http\Controllers\ReporteController::class, 'asistenciaPeriodoPdf'])->name('asistencia.periodo.pdf');
        Route::get('/asistencia-periodo/excel', [\App\Http\Controllers\ReporteController::class, 'asistenciaPeriodoExcel'])->name('asistencia.periodo.excel');

        Route::get('/faltas-frecuentes',       [\App\Http\Controllers\ReporteController::class, 'faltasFrecuentes'])->name('faltas.frecuentes');
        Route::get('/faltas-frecuentes/pdf',   [\App\Http\Controllers\ReporteController::class, 'faltasFrecuentesPdf'])->name('faltas.frecuentes.pdf');
        Route::get('/faltas-frecuentes/excel', [\App\Http\Controllers\ReporteController::class, 'faltasFrecuentesExcel'])->name('faltas.frecuentes.excel');

        Route::get('/asistencia-docente',       [\App\Http\Controllers\ReporteController::class, 'asistenciaDocente'])->name('asistencia.docente');
        Route::get('/asistencia-docente/pdf',   [\App\Http\Controllers\ReporteController::class, 'asistenciaDocentePdf'])->name('asistencia.docente.pdf');
        Route::get('/asistencia-docente/excel', [\App\Http\Controllers\ReporteController::class, 'asistenciaDocenteExcel'])->name('asistencia.docente.excel');

        Route::get('/incidencias-alumno',       [\App\Http\Controllers\ReporteController::class, 'incidenciasAlumno'])->name('incidencias.alumno');
        Route::get('/incidencias-alumno/pdf',   [\App\Http\Controllers\ReporteController::class, 'incidenciasAlumnoPdf'])->name('incidencias.alumno.pdf');
        Route::get('/incidencias-alumno/excel', [\App\Http\Controllers\ReporteController::class, 'incidenciasAlumnoExcel'])->name('incidencias.alumno.excel');

        Route::get('/incidencias-seccion',       [\App\Http\Controllers\ReporteController::class, 'incidenciasSeccion'])->name('incidencias.seccion');
        Route::get('/incidencias-seccion/pdf',   [\App\Http\Controllers\ReporteController::class, 'incidenciasSeccionPdf'])->name('incidencias.seccion.pdf');
        Route::get('/incidencias-seccion/excel', [\App\Http\Controllers\ReporteController::class, 'incidenciasSeccionExcel'])->name('incidencias.seccion.excel');

        Route::get('/incidencias-estadistica',       [\App\Http\Controllers\ReporteController::class, 'incidenciasEstadistica'])->name('incidencias.estadistica');
        Route::get('/incidencias-estadistica/pdf',   [\App\Http\Controllers\ReporteController::class, 'incidenciasEstadisticaPdf'])->name('incidencias.estadistica.pdf');
        Route::get('/incidencias-estadistica/excel', [\App\Http\Controllers\ReporteController::class, 'incidenciasEstadisticaExcel'])->name('incidencias.estadistica.excel');

        Route::get('/incidencias-ranking',       [\App\Http\Controllers\ReporteController::class, 'incidenciasRanking'])->name('incidencias.ranking');
        Route::get('/incidencias-ranking/pdf',   [\App\Http\Controllers\ReporteController::class, 'incidenciasRankingPdf'])->name('incidencias.ranking.pdf');
        Route::get('/incidencias-ranking/excel', [\App\Http\Controllers\ReporteController::class, 'incidenciasRankingExcel'])->name('incidencias.ranking.excel');

        Route::get('/estadistica-general',       [\App\Http\Controllers\ReporteController::class, 'estadisticaGeneral'])->name('estadistica.general');
        Route::get('/estadistica-general/pdf',   [\App\Http\Controllers\ReporteController::class, 'estadisticaGeneralPdf'])->name('estadistica.general.pdf');
        Route::get('/estadistica-general/excel', [\App\Http\Controllers\ReporteController::class, 'estadisticaGeneralExcel'])->name('estadistica.general.excel');

        Route::get('/comparativo-asistencia',       [\App\Http\Controllers\ReporteController::class, 'comparativoAsistencia'])->name('comparativo.asistencia');
        Route::get('/comparativo-asistencia/pdf',   [\App\Http\Controllers\ReporteController::class, 'comparativoAsistenciaPdf'])->name('comparativo.asistencia.pdf');
        Route::get('/comparativo-asistencia/excel', [\App\Http\Controllers\ReporteController::class, 'comparativoAsistenciaExcel'])->name('comparativo.asistencia.excel');
    });

    /*
    |----------------------------------------------------------------------
    | GESTIÓN (Solo Admin)
    |----------------------------------------------------------------------
    */
    Route::middleware('admin.only')->group(function () {
        Route::resource('docentes', \App\Http\Controllers\DocenteController::class);
        Route::resource('usuarios', \App\Http\Controllers\UsuarioController::class);
        Route::post('/usuarios/{usuario}/reset-password',
            [\App\Http\Controllers\UsuarioController::class, 'resetPassword']
        )->name('usuarios.reset.password');
        Route::post('/usuarios/{usuario}/toggle-estado',
            [\App\Http\Controllers\UsuarioController::class, 'toggleEstado']
        )->name('usuarios.toggle.estado');
        Route::resource('anios-lectivos', \App\Http\Controllers\AnioLectivoController::class);
        Route::post('/anios-lectivos/{aniosLectivo}/activar', [\App\Http\Controllers\AnioLectivoController::class, 'activar'])
            ->name('anios-lectivos.activar');
        Route::post('/anios-lectivos/{aniosLectivo}/cerrar', [\App\Http\Controllers\AnioLectivoController::class, 'cerrar'])
            ->name('anios-lectivos.cerrar');
        Route::get('/configuracion',     [\App\Http\Controllers\ConfiguracionController::class, 'edit'])->name('configuracion.edit');
        Route::post('/configuracion',    [\App\Http\Controllers\ConfiguracionController::class, 'update'])->name('configuracion.update');
    });

        Route::get('/perfil',
        [\App\Http\Controllers\ProfileController::class, 'edit']
    )->name('profile.edit');
    
    Route::patch('/perfil',
        [\App\Http\Controllers\ProfileController::class, 'update']
    )->name('profile.update');
    
    Route::post('/perfil/cambiar-password',
        [\App\Http\Controllers\ProfileController::class, 'cambiarPassword']
    )->name('profile.password');
    
    Route::delete('/perfil',
        [\App\Http\Controllers\ProfileController::class, 'destroy']
    )->name('profile.destroy');

});

// Rutas de autenticación de Breeze
require __DIR__.'/auth.php';