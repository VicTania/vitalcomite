<?php

return [
    /*
    |--------------------------------------------------------------------------
    | VitalComité Configuration
    |--------------------------------------------------------------------------
    |
    | Configuración del sistema de gestión para comités de propietarios
    |
    */

    'version' => '1.0.0',

    /*
    |--------------------------------------------------------------------------
    | Configuración de Asambleas
    |--------------------------------------------------------------------------
    */
    'asambleas' => [
        'quorum_minimo_porcentaje' => 50, // Porcentaje mínimo para validez
        'notificacion_dias_previos' => 15, // Días de notificación previa
        'tipos_permitidos' => [
            'ordinaria',
            'extraordinaria',
            'constitutiva',
            'urgente'
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Configuración de Directivos
    |--------------------------------------------------------------------------
    */
    'directivos' => [
        'periodo_maximo_meses' => 24, // Máximo periodo en meses
        'reeleccion_permitida' => true,
        'cargos_requeridos' => [
            'presidente',
            'secretario',
            'tesorero'
        ],
        'cargos_opcionales' => [
            'vicepresidente',
            'vocal_1',
            'vocal_2',
            'vocal_3',
            'sindico'
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Configuración de Propietarios
    |--------------------------------------------------------------------------
    */
    'propietarios' => [
        'requiere_rfc' => false,
        'validar_email_unico' => true,
        'notificaciones_automaticas' => true,
        'campos_opcionales' => [
            'telefono',
            'correo',
            'notas'
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Configuración de Lotes
    |--------------------------------------------------------------------------
    */
    'lotes' => [
        'numeracion_automatica' => true,
        'prefijo_clave' => 'LT-',
        'superficie_requerida' => true,
        'direccion_interna_requerida' => false,
        'historial_traspasos' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Configuración de UI
    |--------------------------------------------------------------------------
    */
    'ui' => [
        'tema_colores' => [
            'primario' => '#059669',   // Verde esmeralda
            'secundario' => '#0ea5e9', // Azul cielo
            'exito' => '#10b981',      // Verde
            'advertencia' => '#f59e0b', // Ámbar
            'peligro' => '#ef4444',    // Rojo
        ],
        'iconos' => [
            'propietario' => 'heroicon-o-user',
            'lote' => 'heroicon-o-home',
            'asamblea' => 'heroicon-o-users',
            'directivo' => 'heroicon-o-user-group',
            'acuerdo' => 'heroicon-o-document-check',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Configuración de Reportes
    |--------------------------------------------------------------------------
    */
    'reportes' => [
        'formatos_disponibles' => ['pdf', 'excel'],
        'logo_comite_path' => 'storage/logos/comite.png',
        'firma_presidente_requerida' => true,
        'incluir_qr_validacion' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Configuración de Notificaciones
    |--------------------------------------------------------------------------
    */
    'notificaciones' => [
        'email_habilitado' => true,
        'sms_habilitado' => false,
        'whatsapp_habilitado' => false,
        'recordatorios_asambleas' => [
            'dias_previos' => [15, 7, 1],
            'incluir_agenda' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Validaciones
    |--------------------------------------------------------------------------
    */
    'validaciones' => [
        'rfc_mexicano' => true,
        'telefono_formato' => 'mx', // mx, internacional, libre
        'superficie_minima_m2' => 50,
        'superficie_maxima_m2' => 10000,
    ],
];