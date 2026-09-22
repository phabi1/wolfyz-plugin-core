<?php

namespace Wolf\Core\Db\Expr;

use Wolf\Core\Db\DbAwareInterface;
use Wolf\Core\Db\DbAwareTrait;
class Eq implements ExprInterface, DbAwareInterface
{
    use DbAwareTrait;

    private $field;
    private $value;

    function __construct($field = null, $value = null)
    {
        $this->field = $field;
        $this->value = $value;
    }

    function build()
    {
        return $this->field . ' = ' . $this->db->escape($this->value);
    }
}