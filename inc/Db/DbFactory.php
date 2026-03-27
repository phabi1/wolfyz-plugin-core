<?php

namespace Wolf\Core\Db;

use \Wolf\Core\Db\Db as Client;

class DbFactory
{
    public static function create()
    {
        global $wpdb;
        $instance = new Client($wpdb);
        return $instance;
    }
}