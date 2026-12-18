<?php
// ═══════════════════════════════════════════════════════════════════
// config/dompdf.php
// Si no existe este archivo, ejecuta:
//   php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
//
// CAMBIO IMPORTANTE: 'chroot' => null  y  'isRemoteEnabled' => false
// para que DomPDF pueda leer archivos locales con storage_path()
// ═══════════════════════════════════════════════════════════════════

return [

    /*
    |--------------------------------------------------------------------------
    | Settings
    |--------------------------------------------------------------------------
    */
    'show_warnings' => false,

    'orientation' => 'portrait',

    'defines' => [
        /**
         * IMPORTANTE: Poner en null para que DomPDF pueda leer
         * archivos del sistema de archivos local (storage_path, etc.)
         */
        'DOMPDF_CHROOT'          => null,
        'DOMPDF_LOG_OUTPUT_FILE' => storage_path('logs/dompdf.htm'),

        /**
         * Habilitar fuentes PHP — necesario para algunos renders
         */
        'DOMPDF_FONT_DIR'       => storage_path('fonts/'),
        'DOMPDF_FONT_CACHE'     => storage_path('fonts/'),
        'DOMPDF_TEMP_DIR'       => sys_get_temp_dir(),

        /**
         * DPI para imágenes — 96 es suficiente para carnet A5
         */
        'DOMPDF_DPI' => 96,

        /**
         * Habilitar PHP en plantillas (false por seguridad)
         */
        'DOMPDF_ENABLE_PHP' => false,

        /**
         * Habilitar Javascript (false — DomPDF no lo soporta bien)
         */
        'DOMPDF_ENABLE_JAVASCRIPT' => false,

        /**
         * Habilitar HTML5 parser
         */
        'DOMPDF_ENABLE_HTML5PARSER' => true,

        /**
         * FALSE — no cargar imágenes remotas por URL http://
         * Usamos rutas absolutas storage_path() en su lugar
         */
        'DOMPDF_ENABLE_REMOTE' => false,

        /**
         * Fonts
         */
        'DOMPDF_UNICODE_ENABLED' => true,
        'DOMPDF_ENABLE_FONTSUBSETTING' => true,

        /**
         * Tamaño máximo de página
         */
        'DOMPDF_PDF_BACKEND'       => 'CPDF',
        'DOMPDF_DEFAULT_MEDIA_TYPE'=> 'screen',
        'DOMPDF_DEFAULT_PAPER_SIZE'=> 'a4',
        'DOMPDF_DEFAULT_FONT'      => 'DejaVu Sans',
    ],

    'options' => [
        'font_dir'                  => storage_path('fonts/'),
        'font_cache'                => storage_path('fonts/'),
        'temp_dir'                  => sys_get_temp_dir(),
        'chroot'                    => null, // <-- NULL para permitir rutas locales
        'log_output_file'           => null,
        'default_media_type'        => 'screen',
        'default_paper_size'        => 'a4',
        'default_paper_orientation' => 'portrait',
        'default_font'              => 'DejaVu Sans',
        'dpi'                       => 96,
        'font_height_ratio'         => 1.1,
        'enable_php'                => false,
        'enable_javascript'         => false,
        'enable_remote'             => false, // <-- FALSE: no URLs http://
        'allowed_protocols'         => [
            'file://',  // <-- Permitir protocolo file:// (rutas locales)
            'data://',
        ],
        'allowed_remote_hosts'      => null,
        'debug_png'                 => false,
        'debug_keep_temp'           => false,
        'debug_css'                 => false,
        'debug_layout'              => false,
        'debug_layout_lines'        => true,
        'debug_layout_blocks'       => true,
        'debug_layout_inline'       => true,
        'debug_layout_padding_box'  => true,
        'pdf_backend'               => 'CPDF',
        'pdffont'                   => 'DejaVu Sans',
        'html5parser'               => true,
        'throw_warnings'            => false,
        'show_warnings'             => false,
        'artifactPathPrefix'        => '',
    ],

];