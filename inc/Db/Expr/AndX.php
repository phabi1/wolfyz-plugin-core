<?php

namespace Wolf\Core\Db\Expr;

class AndX extends Composite
{
    public function getOperator()
    {
        return 'AND';
    }
}