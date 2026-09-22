<?php

namespace Wolf\Core;

class Cache {

    public function clear()
    {
        array_map('unlink', glob(WOLF_CACHE_DIR . '/*'));
        
    }
}