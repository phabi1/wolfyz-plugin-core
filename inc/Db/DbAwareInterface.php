<?php

namespace Wolf\Core\Db;

interface DbAwareInterface
{
    public function setDb(Db $db);
}