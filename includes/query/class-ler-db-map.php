<?php

/**
 * Database Field Mapping for LER plugin (inspired by Users Insights)
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/query
 */
class LER_Db_Map {

    protected $db_map = array(
        // User fields
        'ID' => array('db_ref' => 'ID', 'db_table' => 'main'),
        'username' => array('db_ref' => 'user_login', 'db_table' => 'main'),
        'email' => array('db_ref' => 'user_email', 'db_table' => 'main'),
        'name' => array('db_ref' => 'display_name', 'db_table' => 'main'),
        'registered' => array('db_ref' => 'user_registered', 'db_table' => 'main', 'cast' => 'DATETIME'),
        
        // Course analytics fields
        'courses_enrolled' => array('db_ref' => 'courses_enrolled', 'db_table' => 'course_analytics', 'custom_select' => true, 'set_alias' => true),
        'courses_completed' => array('db_ref' => 'courses_completed', 'db_table' => 'course_analytics', 'custom_select' => true, 'set_alias' => true),
        'completion_rate' => array('db_ref' => 'completion_rate', 'db_table' => 'course_analytics', 'custom_select' => true, 'set_alias' => true),
        'total_time_spent' => array('db_ref' => 'total_time_spent', 'db_table' => 'course_analytics', 'custom_select' => true, 'set_alias' => true, 'cast' => 'DECIMAL'),
        'avg_quiz_score' => array('db_ref' => 'avg_quiz_score', 'db_table' => 'quiz_analytics', 'custom_select' => true, 'set_alias' => true, 'cast' => 'DECIMAL'),
        'last_course_access' => array('db_ref' => 'last_course_access', 'db_table' => 'course_analytics', 'custom_select' => true, 'set_alias' => true, 'cast' => 'DATETIME'),
        
        // Session and activity fields
        'last_login' => array('db_ref' => 'meta_value', 'db_table' => 'last_login_meta', 'cast' => 'DATETIME'),
        'session_count' => array('db_ref' => 'session_count', 'db_table' => 'user_sessions', 'custom_select' => true, 'null_to_zero' => true),
        'avg_session_duration' => array('db_ref' => 'avg_session_duration', 'db_table' => 'user_sessions', 'custom_select' => true, 'cast' => 'DECIMAL'),
        
        // LearnDash activity fields
        'learndash_points' => array('db_ref' => 'learndash_points', 'db_table' => 'learndash_activity', 'custom_select' => true, 'null_to_zero' => true),
        'lessons_completed' => array('db_ref' => 'lessons_completed', 'db_table' => 'learndash_activity', 'custom_select' => true, 'null_to_zero' => true),
        'topics_completed' => array('db_ref' => 'topics_completed', 'db_table' => 'learndash_activity', 'custom_select' => true, 'null_to_zero' => true),
    );
    
    protected $fields = array();

    protected function __construct() {
        $this->db_map = apply_filters('ler_db_map', $this->db_map);
        $this->build_db_ref();

        foreach ($this->db_map as $key => $map) {
            $this->fields[$key] = new LER_Db_Map_Field($key, $map);
        }
    }

    public static function init() {
        return new LER_Db_Map();
    }

    public function has_field($field_id) {
        // Validate that field_id is a scalar value (string, int, float, bool)
        if (!is_scalar($field_id)) {
            error_log('LER DB Map Error: Invalid field_id type provided: ' . gettype($field_id));
            return false;
        }
        
        return isset($this->fields[$field_id]);
    }

    public function get_field($field_id) {
        // Validate that field_id is a scalar value
        if (!is_scalar($field_id)) {
            error_log('LER DB Map Error: Invalid field_id type provided to get_field: ' . gettype($field_id));
            return null;
        }
        
        if ($this->has_field($field_id)) {
            return $this->fields[$field_id];
        }
        return null;
    }

    /**
     * Build database references for each field
     */
    protected function build_db_ref() {
        global $wpdb;

        foreach ($this->db_map as $key => &$map) {
            if (isset($map['db_ref']) && isset($map['db_table'])) {
                $table = $map['db_table'];
                $ref = $map['db_ref'];

                // Set if the select should set an alias
                if (!isset($map['set_alias'])) {
                    $map['set_alias'] = $key != $ref;
                }

                if (!isset($map['no_ref'])) {
                    if ($table == 'main') {
                        $map['db_ref'] = $wpdb->users . '.' . $ref;
                    } elseif (!empty($table)) {
                        // Map table aliases
                        $table_aliases = array(
                            'course_analytics' => 'ca',
                            'quiz_analytics' => 'qa',
                            'user_sessions' => 'us',
                            'last_login_meta' => 'llm',
                            'learndash_activity' => 'lda'
                        );
                        
                        $alias = isset($table_aliases[$table]) ? $table_aliases[$table] : $table;
                        $map['db_ref'] = $alias . '.' . $ref;
                    }
                }
            }
        }
    }
}
