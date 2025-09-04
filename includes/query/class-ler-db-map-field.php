<?php

/**
 * Database Field Class for LER plugin (inspired by Users Insights)
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/query
 */
class LER_Db_Map_Field {

    public $id;
    protected $map;

    public function __construct($id, $map) {
        $this->id = $id;
        $this->map = $map;
    }

    public function get_ref() {
        return isset($this->map['db_ref']) ? $this->map['db_ref'] : '';
    }

    public function get_table() {
        return isset($this->map['db_table']) ? $this->map['db_table'] : '';
    }

    public function has_select() {
        return !isset($this->map['no_select']) || !$this->map['no_select'];
    }

    public function has_custom_select() {
        return isset($this->map['custom_select']) && $this->map['custom_select'];
    }

    public function should_set_alias() {
        return isset($this->map['set_alias']) && $this->map['set_alias'];
    }

    public function converts_null_to_zero() {
        return isset($this->map['null_to_zero']) && $this->map['null_to_zero'];
    }

    public function nulls_are_last() {
        return isset($this->map['nulls_last']) && $this->map['nulls_last'];
    }

    public function get_cast_type() {
        return isset($this->map['cast']) ? $this->map['cast'] : null;
    }

    public function stores_empty_string() {
        return isset($this->map['stores_empty_str']) && $this->map['stores_empty_str'];
    }

    public function is_comparable_to_empty_string() {
        return !in_array($this->get_cast_type(), array('DATETIME', 'DATE', 'TIME'));
    }

    public function is_utc() {
        return isset($this->map['utc']) && $this->map['utc'];
    }
}
