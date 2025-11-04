<?php

return [
    'desk' => [
        'client_id' => env('ZOHO_DESK_CLIENT_ID'),
        'client_secret' => env('ZOHO_DESK_CLIENT_SECRET'),
        'refresh_token' => env('ZOHO_DESK_REFRESH_TOKEN'),
        'org_id' => env('ZOHO_DESK_ORG_ID'),
        'department_id' => env('ZOHO_DESK_DEPARTMENT_ID'),
        'api_domain' => env('ZOHO_DESK_API_DOMAIN', 'https://desk.zoho.com'),
        'api_version' => 'v1',
        'portal_name' => env('ZOHO_DESK_PORTAL_NAME', 'dreva'), 
    ],
    
    'salesiq' => [
        'widget_code' => env('ZOHO_SALESIQ_WIDGET_CODE'),
        'access_key' => env('ZOHO_SALESIQ_ACCESS_KEY'),
        'secret_key' => env('ZOHO_SALESIQ_SECRET_KEY'),
        'enabled' => env('ZOHO_SALESIQ_ENABLED', true),
    ],
    
    'routing' => [
        'max_tickets_per_agent' => env('MAX_TICKETS_PER_AGENT', 3),
        'departments' => [
            'it' => 'IT Department',
            'consultant' => 'Consultants',
            'support' => 'Support Agents',
        ],
    ],
];