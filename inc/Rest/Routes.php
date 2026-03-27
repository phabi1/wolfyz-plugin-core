<?php

namespace Wolf\Core\Rest;

class Routes
{
    const ROUTE_ITEMS = 1;
    const ROUTE_ITEM = 2;
    const ROUTE_CREATE = 4;
    const ROUTE_UPDATE = 8;
    const ROUTE_DELETE = 16;
    const ROUTE_BULK_CREATE = 32;
    const ROUTE_BULK_UPDATE = 64;
    const ROUTE_BULK_DELETE = 128;
    const ROUTE_ALL = 255;
    
    public function createRoutes($ns, $base, $controller, $options = [])
    {
        $options += [
            'actions' => self::ROUTE_ALL
        ];

        if ($options['actions'] & self::ROUTE_ITEMS) {
            register_rest_route($ns, '/' . $base, [
                'methods' => 'GET',
                'callback' => [$controller, 'items'],
                'permission_callback' => [$controller, 'permissionsCheck']
            ]);
        }

        if ($options['actions'] & self::ROUTE_ITEM) {
            register_rest_route($ns, '/' . $base . '/(?P<id>[\d]+)', [
                'methods' => 'GET',
                'callback' => [$controller, 'item'],
                'permission_callback' => [$controller, 'permissionsCheck']
            ]);
        }

        if ($options['actions'] & self::ROUTE_CREATE) {
            register_rest_route($ns, '/' . $base, [
                'methods' => 'POST',
                'callback' => [$controller, 'create'],
                'permission_callback' => [$controller, 'permissionsCheck']
            ]);
        }

        if ($options['actions'] & self::ROUTE_UPDATE) {
            register_rest_route($ns, '/' . $base . '/(?P<id>[\d]+)', [
                'methods' => 'PUT',
                'callback' => [$controller, 'update'],
                'permission_callback' => [$controller, 'permissionsCheck']
            ]);
        }

        if ($options['actions'] & self::ROUTE_DELETE) {
            register_rest_route($ns, '/' . $base . '/(?P<id>[\d]+)', [
                'methods' => 'DELETE',
                'callback' => [$controller, 'delete'],
                'permission_callback' => [$controller, 'permissionsCheck']
            ]);
        }

        if ($options['actions'] & self::ROUTE_BULK_CREATE) {
            register_rest_route($ns, '/' . $base . '/bulk', [
                'methods' => 'POST',
                'callback' => [$controller, 'bulkCreate'],
                'permission_callback' => [$controller, 'permissionsCheck']
            ]);
        }

        if ($options['actions'] & self::ROUTE_BULK_UPDATE) {
            register_rest_route($ns, '/' . $base . '/bulk', [
                'methods' => 'PUT',
                'callback' => [$controller, 'bulkUpdate'],
                'permission_callback' => [$controller, 'permissionsCheck']
            ]);
        }

        if ($options['actions'] & self::ROUTE_BULK_DELETE) {
            register_rest_route($ns, '/' . $base . '/bulk', [
                'methods' => 'DELETE',
                'callback' => [$controller, 'bulkDelete'],
                'permission_callback' => [$controller, 'permissionsCheck']
            ]);
        }
    }
}