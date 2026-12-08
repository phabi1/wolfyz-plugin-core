<?php

namespace Wolf\Core\Db\Handler;

class WordpressHandler
{
    private $_lastQuery;

    private $_db;

    /** Table prefix of the site ($table_prefix of wp-config.php). */
    public $prefix;

    public function __construct($db)
    {
        $this->_db = $db;
        $this->prefix = $db->prefix;
    }

    public function escape($value)
    {
        if (is_int($value) || is_float($value)) {
            return $value;
        } else if (is_bool($value)) {
            return $value ? 1 : 0;
        }
        return '"' . addcslashes($value, "\0\n\r\\\"'\x1a") . '"';
    }

    public function fetchAll($sql)
    {
        $this->_lastQuery = $sql;
        $res = $this->_db->get_results($sql);
        return $res;
    }

    public function fetchRow($sql)
    {
        $this->_lastQuery = $sql;
        $res = $this->_db->get_row($sql);
        return $res;
    }

    public function fetchValue($sql)
    {
        $this->_lastQuery = $sql;
        $row = $this->_db->get_var($sql);
        return $row;
    }

    public function execute($sql)
    {
        $this->_lastQuery = $sql;
        return $this->_db->query($sql);
    }

    public function insertId()
    {
        return $this->_db->insert_id;
    }

    public function lastError()
    {
        return $this->_db->last_error;
    }

    public function lastQuery()
    {
        return $this->_lastQuery ?? null;
    }
}