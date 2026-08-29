<?php

namespace Wolf\Core\Db\Expr;

class MoreThan extends Than
{
    protected function getOperator(bool $equals): string
    {
        return $equals ? '>=' : '>';
    }
}