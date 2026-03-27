<?php

namespace Wolf\Core\Db;

use Wolf\Core\Db\Expr\ExprInterface;

class Db
{
    private $_handler;

    private $_expr;

    public function __construct($handler)
    {
        $this->_handler = $handler;
    }
    public function createQuery()
    {
        return new Query($this->_handler);
    }

    public function expr()
    {
        if (!$this->_expr) {
            $this->_expr = new Expr();
            $this->_expr->setDb($this);
        }
        return $this->_expr;
    }
    public function quote($value)
    {
        return $this->_handler->prepare('%s', $value);
    }

    public function rows($sql)
    {
        if ($sql instanceof Query) {
            $sql = $sql->build();
        }
        return $this->_handler->get_results($sql);
    }

    public function row($sql)
    {
        if ($sql instanceof Query) {
            $sql = $sql->build();
        }
        return $this->_handler->get_row($sql);
    }

    public function value($sql)
    {
        if ($sql instanceof Query) {
            $sql = $sql->build();
        }
        return $this->_handler->get_var($sql);
    }

    public function insert($table, $data)
    {
        $this->_handler->insert($this->_handler->prefix . $table, $data);
        return $this->_handler->insert_id;
    }

    public function update($table, $data, array $where)
    {
        return $this->_handler->update($this->_handler->prefix . $table, $data, $where);
    }

    public function delete($table, array $where)
    {
        return $this->_handler->delete($this->_handler->prefix . $table, $where);
    }

}