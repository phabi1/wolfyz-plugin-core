<?php

namespace Wolf\Core\Db\Expr;

class OrX extends Composite
{
    public function getOperator()
    {
        return 'OR';
    }
}