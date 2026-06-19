<?php
/**
 * DataGov Pro - Sistema de Gobierno de Datos Corporativo
 * Configuración Principal de la Aplicación
 * 
 * @version 1.0.0
 * @author DataGov Team
 */

// Definir constantes del sistema
define('APP_NAME', 'DataGov Pro');
define('APP_VERSION', '1.0.0');
define('APP_ROOT', dirname(__DIR__));
define('PUBLIC_PATH', APP_ROOT . '/public');
define('STORAGE_PATH', APP_ROOT . '/storage');
define('LOGS_PATH', STORAGE_PATH . '/logs');
define('CACHE_PATH', STORAGE_PATH . '/cache');
define('UPLOADS_PATH', PUBLIC_PATH . '/uploads');

// Configuración de entorno
define('ENVIRONMENT', 'development'); // development, production
define('DEBUG_MODE', ENVIRONMENT === 'development');
define('BASE_URL', 'http://localhost/datagov-pro/public');

// Configuración de zona horaria
date_default_timezone_set('America/Mexico_City');

// Roles del sistema
define('ROLES', [
    'ADMIN' => 1,
    'DATA_GOVERNANCE_MANAGER' => 2,
    'DATA_OWNER' => 3,
    'DATA_STEWARD' => 4,
    'DATA_CUSTODIAN' => 5,
    'DATA_QUALITY_ANALYST' => 6,
    'DATA_ENGINEER' => 7,
    'DATA_ARCHITECT' => 8,
    'BUSINESS_ANALYST' => 9,
    'AUDITOR' => 10,
    'CONSULTANT' => 11
]);

// Estados de aprobación
define('APPROVAL_STATUS', [
    'DRAFT' => 'draft',
    'PENDING_REVIEW' => 'pending_review',
    'APPROVED' => 'approved',
    'REJECTED' => 'rejected',
    'ARCHIVED' => 'archived'
]);

// Tipos de clasificación de datos
define('DATA_CLASSIFICATION', [
    'PUBLIC' => 'public',
    'INTERNAL' => 'internal',
    'CONFIDENTIAL' => 'confidential',
    'RESTRICTED' => 'restricted',
    'HIGHLY_RESTRICTED' => 'highly_restricted'
]);

// Tipos de sensibilidad
define('DATA_SENSITIVITY', [
    'LOW' => 'low',
    'MEDIUM' => 'medium',
    'HIGH' => 'high',
    'CRITICAL' => 'critical'
]);

// Tipos de datos personales (PII)
define('PII_TYPES', [
    'NAME' => 'name',
    'EMAIL' => 'email',
    'PHONE' => 'phone',
    'ADDRESS' => 'address',
    'ID_NUMBER' => 'id_number',
    'FINANCIAL' => 'financial',
    'HEALTH' => 'health',
    'BIOMETRIC' => 'biometric',
    'LOCATION' => 'location',
    'OTHER' => 'other'
]);

// Frecuencias de actualización
define('UPDATE_FREQUENCIES', [
    'REAL_TIME' => 'real_time',
    'HOURLY' => 'hourly',
    'DAILY' => 'daily',
    'WEEKLY' => 'weekly',
    'MONTHLY' => 'monthly',
    'QUARTERLY' => 'quarterly',
    'ANNUALLY' => 'annually',
    'ON_DEMAND' => 'on_demand'
]);

// Severidad de reglas de calidad
define('RULE_SEVERITY', [
    'LOW' => 'low',
    'MEDIUM' => 'medium',
    'HIGH' => 'high',
    'CRITICAL' => 'critical'
]);

// Tipos de migración
define('MIGRATION_STAGES', [
    'PLANNING' => 'planning',
    'EXTRACTION' => 'extraction',
    'TRANSFORMATION' => 'transformation',
    'CLEANSING' => 'cleansing',
    'VALIDATION' => 'validation',
    'LOADING' => 'loading',
    'RECONCILIATION' => 'reconciliation',
    'TESTING' => 'testing',
    'APPROVAL' => 'approval',
    'DEPLOYMENT' => 'deployment'
]);

// Configuración de base de datos
return [
    'database' => [
        'driver' => 'mysql',
        'host' => getenv('DB_HOST') ?: 'localhost',
        'port' => getenv('DB_PORT') ?: '3306',
        'database' => getenv('DB_DATABASE') ?: 'datagov_pro',
        'username' => getenv('DB_USERNAME') ?: 'root',
        'password' => getenv('DB_PASSWORD') ?: '',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix' => 'dg_'
    ],
    
    'session' => [
        'lifetime' => 120,
        'expire_on_close' => false,
        'encrypt' => true,
        'files' => STORAGE_PATH . '/sessions',
        'connection' => null,
        'table' => 'dg_sessions',
        'store' => null,
        'lottery' => [2, 100],
        'cookie' => 'datagov_session',
        'path' => '/',
        'domain' => null,
        'secure' => false,
        'http_only' => true,
        'same_site' => 'lax'
    ],
    
    'cache' => [
        'default' => 'file',
        'stores' => [
            'file' => [
                'driver' => 'file',
                'path' => CACHE_PATH
            ],
            'database' => [
                'driver' => 'database',
                'table' => 'dg_cache',
                'connection' => null
            ],
            'redis' => [
                'driver' => 'redis',
                'connection' => 'default'
            ]
        ],
        'prefix' => 'datagov_cache_'
    ],
    
    'logging' => [
        'default' => 'stack',
        'channels' => [
            'stack' => [
                'driver' => 'stack',
                'channels' => ['single'],
                'ignore_exceptions' => false
            ],
            'single' => [
                'driver' => 'single',
                'path' => LOGS_PATH . '/app.log',
                'level' => 'debug'
            ],
            'audit' => [
                'driver' => 'single',
                'path' => LOGS_PATH . '/audit.log',
                'level' => 'info'
            ],
            'error' => [
                'driver' => 'single',
                'path' => LOGS_PATH . '/error.log',
                'level' => 'error'
            ]
        ]
    ],
    
    'view' => [
        'paths' => [APP_ROOT . '/app/views'],
        'compiled' => STORAGE_PATH . '/views',
        'cache' => !DEBUG_MODE
    ],
    
    'cors' => [
        'allowed_origins' => ['*'],
        'allowed_methods' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
        'allowed_headers' => ['Content-Type', 'Authorization', 'X-Requested-With'],
        'exposed_headers' => [],
        'max_age' => 3600,
        'supports_credentials' => true
    ],
    
    'upload' => [
        'max_size' => 10 * 1024 * 1024, // 10MB
        'allowed_extensions' => [
            'excel' => ['xlsx', 'xls', 'csv'],
            'document' => ['pdf', 'doc', 'docx', 'txt'],
            'image' => ['jpg', 'jpeg', 'png', 'gif', 'svg'],
            'data' => ['json', 'xml']
        ],
        'path' => UPLOADS_PATH
    ],
    
    'pagination' => [
        'per_page' => 25,
        'max_per_page' => 100
    ],
    
    'security' => [
        'hash_cost' => 12,
        'token_lifetime' => 3600,
        'refresh_token_lifetime' => 604800,
        'max_login_attempts' => 5,
        'lockout_time' => 300
    ]
];
