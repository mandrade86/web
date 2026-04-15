<?php

declare(strict_types=1);

return [
    'name' => 'Lares Inmobiliaria CMS',
    'env' => getenv('APP_ENV') ?: 'production',
    'debug' => filter_var(getenv('APP_DEBUG') ?: 'false', FILTER_VALIDATE_BOOLEAN),
    'url' => rtrim(getenv('APP_URL') ?: '', '/') ?: '',
    'timezone' => 'America/Tegucigalpa',
    'session_name' => 'lares_cms_session',
    'upload_max_mb' => 12,
    'allowed_image_mimes' => ['image/jpeg', 'image/png', 'image/webp', 'image/gif'],
    'allowed_doc_mimes' => ['application/pdf'],
];
