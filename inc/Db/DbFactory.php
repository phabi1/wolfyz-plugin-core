<?php

namespace Wolf\Core\Db;

use \Wolf\Core\Db\Db as Client;
use Wolf\Core\Db\Handler\WordpressHandler;

class DbFactory
{
    public static function create()
    {
        global $wpdb;
        $handler = new WordpressHandler($wpdb);
        $instance = new Client($handler);
        return $instance;
    }
}