<?php

namespace Wolf\Core\Migration;

interface MigrationInterface
{
    public function up();

    public function down();
}