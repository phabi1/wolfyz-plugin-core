<?php

namespace Wolf\Core\Db;

use Wolf\Core\Db\Exception\DuplicateEntryException;
use Wolf\Core\Db\Exception\DbException;

class Db
{
    private $_handler;

    private $_expr;

    public function __construct($handler)
    {
        $this->_handler = $handler;
        $this->_handler->hide_errors();
    }

    public function getHandler()
    {
        return $this->_handler;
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

    public function beginTransaction()
    {
        $this->_handler->query('START TRANSACTION');
    }

    public function commit()
    {
        $this->_handler->query('COMMIT');
    }

    public function rollback()
    {
        $this->_handler->query('ROLLBACK');
    }

    public function rows($sql)
    {
        if ($sql instanceof Query) {
            $sql = $sql->build();
        }
        $res = $this->_handler->get_results($sql);
        if ($res === false) {
            $this->handleError();
        }
        return $res;
    }

    public function row($sql)
    {
        if ($sql instanceof Query) {
            $sql = $sql->build();
        }
        $res = $this->_handler->get_row($sql);
        if ($res === false) {
            $this->handleError();
        }
        return $res;
    }

    public function value($sql)
    {
        if ($sql instanceof Query) {
            $sql = $sql->build();
        }
        $res = $this->_handler->get_var($sql);
        if ($res === false) {
            $this->handleError();
        }
        return $res;
    }

    public function insert($table, $data)
    {
        $res = $this->_handler->insert($this->_handler->prefix . $table, $data);
        if ($res === false) {
            $this->handleError();
        }
        return $this->_handler->insert_id;
    }

    public function update($table, $data, array $where)
    {
        $res = $this->_handler->update($this->_handler->prefix . $table, $data, $where);
        if ($res === false) {
            $this->handleError();
        }
        return $res;
    }

    public function delete($table, array $where)
    {
        $res = $this->_handler->delete($this->_handler->prefix . $table, $where);
        if ($res === false) {
            $this->handleError();
        }
        return $res;
    }

    private function handleError()
    {
        $message = $this->_handler->last_error;
        if (!$message) {
            $message = 'Unknown database error.';
        }
        if (str_contains($message, 'Duplicate entry')) {
            throw new DuplicateEntryException($message, $this->_handler->last_query);
        }
        throw new DbException($message, $this->_handler->last_query);
    }

}