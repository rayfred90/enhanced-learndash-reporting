<?php

/**
 * Advanced Query Builder for LER plugin (inspired by Users Insights approach)
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/query
 */
class LER_Query_Builder {

    public $args;
    public $filters;
    public $query;
    public $query_select = '';
    public $query_joins = '';
    public $query_where = ' WHERE 1=1';
    public $query_having = ' HAVING 1=1';
    public $query_order = '';
    public $join_tables = array();
    public $loaded_join_tables = array();
    
    protected $db_map = null;

    /**
     * @param array  $args    Query arguments
     * @param array $filters  Filters to apply
     */
    public function __construct($args = array(), $filters = null) {
        $this->args = $args;
        $this->filters = $filters;
        $this->db_map = LER_Db_Map::init();
    }

    /**
     * Build the main query
     */
    public function build_query($default_fields = null) {
        global $wpdb;

        $this->set_query_select($default_fields);
        $this->set_filters();
        $this->set_query_order();
        
        $this->query .= $this->query_select;
        $this->query .= $this->get_query_joins();
        $this->set_conditions();
        $this->query .= $this->query_order;

        // Set limit
        if (isset($this->args['number']) && $this->args['number']) {
            if (isset($this->args['offset'])) {
                $this->query .= $wpdb->prepare(" LIMIT %d, %d", $this->args['offset'], $this->args['number']);
            } else {
                $this->query .= $wpdb->prepare(" LIMIT %d", $this->args['number']);
            }
        }
    }

    /**
     * Build SELECT clause dynamically
     */
    protected function set_query_select($default_fields = null) {
        global $wpdb;
        
        if (!empty($default_fields)) {
            $fields = $default_fields;
        } else {
            $fields = $this->get_default_fields();
        }
        
        // Add order by field
        $order_field = $this->get_order_by_field();
        if ($order_field && !in_array($order_field->id, $fields)) {
            $fields[] = $order_field->id;
        }

        // Add filter fields
        if (!empty($this->filters)) {
            $filter_fields = array();
            
            // Handle both array and object filters
            foreach ($this->filters as $filter) {
                if (is_object($filter) && isset($filter->by)) {
                    $filter_fields[] = $filter->by;
                } elseif (is_array($filter) && isset($filter['by'])) {
                    $filter_fields[] = $filter['by'];
                }
            }
            
            // Filter out non-scalar values that could cause illegal offset type errors
            $filter_fields = array_filter($filter_fields, function($field) {
                if (!is_scalar($field)) {
                    error_log('LER Query Builder: Invalid filter field type: ' . gettype($field));
                    return false;
                }
                return true;
            });
            $fields = array_unique(array_merge($fields, $filter_fields));
        }
        
        $selects = array($this->get_ref('ID'));
        
        foreach ($fields as $field) {
            // Additional validation before passing to db_map
            if (!is_scalar($field)) {
                error_log('LER Query Builder: Skipping invalid field type in foreach: ' . gettype($field));
                continue;
            }
            
            $db_field = $this->get_db_field($field);

            if ($db_field != null) {
                if ($db_field->has_select()) {
                    if ($db_field->has_custom_select()) {
                        $select = $this->get_custom_select($field);
                    } else {
                        $select = $this->get_transformed_ref($field);
                    }
                    
                    if (!empty($select)) {
                        $selects[] = $db_field->should_set_alias() ? sprintf("%s AS `%s`", $select, $field) : $select;
                    }
                }
                
                $db_table = $db_field->get_table();
                if ($db_table != 'main' && !isset($this->join_tables[$db_table])) {
                    $this->join_tables[] = $db_table;
                }
            }
        }

        $selects = array_values(array_unique($selects));
        $this->query_select = 'SELECT SQL_CALC_FOUND_ROWS ' . implode(', ', $selects) . ' FROM ' . $wpdb->users;
    }

    /**
     * Get default fields to load
     */
    protected function get_default_fields() {
        return array(
            'ID', 'username', 'email', 'name', 'registered',
            'courses_enrolled', 'courses_completed', 'completion_rate',
            'last_login', 'total_time_spent', 'avg_quiz_score'
        );
    }

    /**
     * Custom select statements for complex fields
     */
    protected function get_custom_select($field) {
        global $wpdb;
        
        switch ($field) {
            case 'courses_enrolled':
                return "COUNT(DISTINCT ca.course_id)";
                
            case 'courses_completed':
                return "COUNT(DISTINCT CASE WHEN ca.status = 'completed' THEN ca.course_id END)";
                
            case 'completion_rate':
                return "CASE WHEN COUNT(DISTINCT ca.course_id) > 0 THEN ROUND((COUNT(DISTINCT CASE WHEN ca.status = 'completed' THEN ca.course_id END) / COUNT(DISTINCT ca.course_id)) * 100, 1) ELSE 0 END";
                
            case 'avg_quiz_score':
                return "AVG(qa.percentage)";
                
            case 'total_time_spent':
                return "SUM(ca.time_spent_minutes)";
                
            case 'last_course_access':
                return "MAX(ca.last_access_date)";
                
            default:
                return apply_filters('ler_custom_select', '', $field);
        }
    }

    /**
     * Build JOIN clauses
     */
    protected function get_query_joins() {
        global $wpdb;
        
        foreach ($this->join_tables as $table) {
            if (!in_array($table, $this->loaded_join_tables)) {
                switch ($table) {
                    case 'course_analytics':
                        $this->query_joins .= " LEFT JOIN {$wpdb->prefix}ler_course_analytics ca ON {$wpdb->users}.ID = ca.user_id";
                        break;
                        
                    case 'quiz_analytics':
                        $this->query_joins .= " LEFT JOIN {$wpdb->prefix}ler_quiz_analytics qa ON {$wpdb->users}.ID = qa.user_id";
                        break;
                        
                    case 'user_sessions':
                        $this->query_joins .= " LEFT JOIN {$wpdb->prefix}ler_user_sessions us ON {$wpdb->users}.ID = us.user_id";
                        break;
                        
                    case 'last_login_meta':
                        $this->query_joins .= $wpdb->prepare(" LEFT JOIN {$wpdb->usermeta} llm ON {$wpdb->users}.ID = llm.user_id AND llm.meta_key = %s", 'last_login');
                        break;
                        
                    case 'learndash_activity':
                        $this->query_joins .= " LEFT JOIN {$wpdb->prefix}learndash_user_activity lda ON {$wpdb->users}.ID = lda.user_id";
                        break;
                        
                    default:
                        $this->query_joins .= apply_filters('ler_query_join_table', '', $table);
                        break;
                }
                
                $this->loaded_join_tables[] = $table;
            }
        }
        
        return $this->query_joins;
    }

    /**
     * Apply filters to query
     */
    protected function set_filters() {
        if (!empty($this->filters)) {
            $this->apply_filters();
        }
    }

    /**
     * Apply individual filters
     */
    protected function apply_filters() {
        if (!empty($this->filters)) {
            foreach ($this->filters as $filter) {
                // Validate filter structure
                if (!is_object($filter) && !is_array($filter)) {
                    error_log('LER Query Builder: Invalid filter type: ' . gettype($filter));
                    continue;
                }
                
                // Get the 'by' field safely
                $filter_by = null;
                if (is_object($filter) && isset($filter->by)) {
                    $filter_by = $filter->by;
                } elseif (is_array($filter) && isset($filter['by'])) {
                    $filter_by = $filter['by'];
                }
                
                if (!$filter_by || !is_scalar($filter_by)) {
                    error_log('LER Query Builder: Invalid or missing filter by field');
                    continue;
                }
                
                $db_field = $this->get_db_field($filter_by);
                
                // Get operator safely
                $operator = null;
                if (is_object($filter) && isset($filter->operator)) {
                    $operator = $filter->operator;
                } elseif (is_array($filter) && isset($filter['operator'])) {
                    $operator = $filter['operator'];
                }
                
                // Get condition safely
                $condition = null;
                if (is_object($filter) && isset($filter->condition)) {
                    $condition = $filter->condition;
                } elseif (is_array($filter) && isset($filter['condition'])) {
                    $condition = $filter['condition'];
                }
                
                $condition_is_set = isset($condition) || in_array($operator, array('isnull', 'notnull', 'isset', 'notset'));

                if ($db_field !== null && $condition_is_set) {
                    if ($this->filter_contains_function_col($filter)) {
                        $clause = &$this->query_having;
                    } else {
                        $clause = &$this->query_where;
                    }
                    
                    switch ($operator) {
                        case 'is':
                        case 'not':
                            $this->add_text_match_filter($filter, $clause);
                            break;
                        case 'contains':
                        case 'starts':
                        case 'ends':
                        case 'notcontains':
                            $this->add_text_search_filter($filter, $clause);
                            break;
                        case 'equals':
                        case 'bigger':
                        case 'smaller':
                            // Get filter type safely
                            $filter_type = null;
                            if (is_object($filter) && isset($filter->type)) {
                                $filter_type = $filter->type;
                            } elseif (is_array($filter) && isset($filter['type'])) {
                                $filter_type = $filter['type'];
                            }
                            
                            if ($filter_type == 'date') {
                                $this->add_date_filter($filter, $clause);
                            } else {
                                $this->add_number_filter($filter, $clause);
                            }
                            break;
                        case 'isnull':
                        case 'notnull':
                            $this->add_null_filter($filter, $clause);
                            break;
                    }
                }
            }
        }
    }

    /**
     * Set conditions and GROUP BY
     */
    protected function set_conditions() {
        global $wpdb;
        
        if ($this->query_where != " WHERE 1=1") {
            $this->query .= $this->query_where;
        }

        $this->query .= " GROUP BY {$wpdb->users}.ID";
        
        if ($this->query_having != " HAVING 1=1") {
            $this->query .= $this->query_having;
        }
    }

    /**
     * Set ORDER BY clause
     */
    protected function set_query_order() {
        global $wpdb;

        $order_by_field = $this->get_order_by_field();
        $order = $this->get_order_direction();

        if ($order_by_field) {
            $order_by = $order_by_field->get_ref();
            $cast_type = $order_by_field->get_cast_type();
            $cast_order_by = $cast_type !== null ? "CAST($order_by AS $cast_type)" : $order_by;

            $this->query_order = " ORDER BY $cast_order_by $order";
            
            if ($order_by_field->id != 'username') {
                $this->query_order .= ", {$wpdb->users}.user_login ASC";
            }
        } else {
            $this->query_order = " ORDER BY {$wpdb->users}.user_registered DESC";
        }
    }

    /**
     * Helper methods
     */
    protected function get_order_by_field() {
        if (!empty($this->args['orderby']) && $this->db_map->has_field($this->args['orderby'])) {
            return $this->get_db_field($this->args['orderby']);
        }
        return $this->get_db_field('registered');
    }

    protected function get_order_direction() {
        return isset($this->args['order']) && strtoupper($this->args['order']) == 'ASC' ? 'ASC' : 'DESC';
    }

    protected function get_db_field($field_id) {
        return $this->db_map->get_field($field_id);
    }

    protected function get_ref($field_id) {
        return $this->get_db_field($field_id)->get_ref();
    }

    protected function get_transformed_ref($field_id) {
        $db_field = $this->get_db_field($field_id);
        $ref = $db_field->get_ref();

        if ($db_field->converts_null_to_zero()) {
            $ref = "IFNULL($ref, 0)";
        }

        return $ref;
    }

    protected function filter_contains_function_col($filter) {
        $func_columns = array('courses_enrolled', 'courses_completed', 'completion_rate', 'avg_quiz_score', 'total_time_spent');
        
        $filter_by = null;
        if (is_object($filter) && isset($filter->by)) {
            $filter_by = $filter->by;
        } elseif (is_array($filter) && isset($filter['by'])) {
            $filter_by = $filter['by'];
        }
        
        return $filter_by && in_array($filter_by, $func_columns);
    }

    /**
     * Filter methods
     */
    protected function add_text_match_filter($filter, &$clause) {
        global $wpdb;
        
        $filter_by = is_object($filter) && isset($filter->by) ? $filter->by : (is_array($filter) && isset($filter['by']) ? $filter['by'] : null);
        $filter_operator = is_object($filter) && isset($filter->operator) ? $filter->operator : (is_array($filter) && isset($filter['operator']) ? $filter['operator'] : null);
        $filter_condition = is_object($filter) && isset($filter->condition) ? $filter->condition : (is_array($filter) && isset($filter['condition']) ? $filter['condition'] : null);
        
        if (!$filter_by || !$filter_operator || !isset($filter_condition)) {
            return;
        }
        
        $ref = $this->get_ref($filter_by);
        $operator = $filter_operator === 'is' ? '=' : '!=';
        $clause .= $wpdb->prepare(" AND $ref $operator %s", $filter_condition);
    }

    protected function add_text_search_filter($filter, &$clause) {
        global $wpdb;
        
        $filter_by = is_object($filter) && isset($filter->by) ? $filter->by : (is_array($filter) && isset($filter['by']) ? $filter['by'] : null);
        $filter_operator = is_object($filter) && isset($filter->operator) ? $filter->operator : (is_array($filter) && isset($filter['operator']) ? $filter['operator'] : null);
        $filter_condition = is_object($filter) && isset($filter->condition) ? $filter->condition : (is_array($filter) && isset($filter['condition']) ? $filter['condition'] : null);
        
        if (!$filter_by || !$filter_operator || !isset($filter_condition)) {
            return;
        }
        
        $ref = $this->get_ref($filter_by);
        $condition = $this->get_db_search_format($filter_operator, $filter_condition);
        
        if (in_array($filter_operator, array('contains', 'starts', 'ends'))) {
            $clause .= $wpdb->prepare(" AND $ref LIKE %s", $condition);
        } else {
            $clause .= $wpdb->prepare(" AND $ref NOT LIKE %s", $condition);
        }
    }

    protected function add_date_filter($filter, &$clause) {
        global $wpdb;
        
        $filter_by = is_object($filter) && isset($filter->by) ? $filter->by : (is_array($filter) && isset($filter['by']) ? $filter['by'] : null);
        $filter_operator = is_object($filter) && isset($filter->operator) ? $filter->operator : (is_array($filter) && isset($filter['operator']) ? $filter['operator'] : null);
        $filter_condition = is_object($filter) && isset($filter->condition) ? $filter->condition : (is_array($filter) && isset($filter['condition']) ? $filter['condition'] : null);
        
        if (!$filter_by || !$filter_operator || !isset($filter_condition)) {
            return;
        }
        
        $operators = array('equals' => '=', 'bigger' => '>', 'smaller' => '<');
        $operator = $operators[$filter_operator];
        $ref = $this->get_transformed_ref($filter_by);
        $clause .= $wpdb->prepare(" AND DATE($ref) $operator %s", $filter_condition);
    }

    protected function add_number_filter($filter, &$clause) {
        global $wpdb;
        
        $filter_by = is_object($filter) && isset($filter->by) ? $filter->by : (is_array($filter) && isset($filter['by']) ? $filter['by'] : null);
        $filter_operator = is_object($filter) && isset($filter->operator) ? $filter->operator : (is_array($filter) && isset($filter['operator']) ? $filter['operator'] : null);
        $filter_condition = is_object($filter) && isset($filter->condition) ? $filter->condition : (is_array($filter) && isset($filter['condition']) ? $filter['condition'] : null);
        
        if (!$filter_by || !$filter_operator || !isset($filter_condition)) {
            return;
        }
        
        $operators = array('equals' => '=', 'bigger' => '>', 'smaller' => '<');
        $operator = $operators[$filter_operator];
        $ref = $this->get_transformed_ref($filter_by);
        $clause .= $wpdb->prepare(" AND $ref $operator %F", $filter_condition);
    }

    protected function add_null_filter($filter, &$clause) {
        $filter_by = is_object($filter) && isset($filter->by) ? $filter->by : (is_array($filter) && isset($filter['by']) ? $filter['by'] : null);
        $filter_operator = is_object($filter) && isset($filter->operator) ? $filter->operator : (is_array($filter) && isset($filter['operator']) ? $filter['operator'] : null);
        
        if (!$filter_by || !$filter_operator) {
            return;
        }
        
        $ref = $this->get_ref($filter_by);
        $condition = $filter_operator === 'isnull' ?
            "(%s='' OR %s IS NULL)" : "%s!='' AND %s IS NOT NULL";
        $clause .= " AND " . sprintf($condition, $ref, $ref);
    }

    protected function get_db_search_format($operator, $string) {
        global $wpdb;
        $string = $wpdb->esc_like($string);
        switch ($operator) {
            case 'contains':
            case 'notcontains':
                return '%' . $string . '%';
            case 'starts':
                return $string . '%';
            case 'ends':
                return '%' . $string;
            default:
                return $string;
        }
    }
}
