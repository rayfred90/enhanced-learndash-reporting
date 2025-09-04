<?php

/**
 * TinCanny xAPI Integration Class
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/integrations
 */
class LER_TinCanny_Integration {

    /**
     * Initialize the integration
     *
     * @since    1.0.0
     */
    public function init() {
        if (!defined('UNCANNY_REPORTING_VERSION')) {
            return;
        }

        // Hook into TinCanny events
        add_action('tincan_statement_received', array($this, 'track_xapi_statement'), 10, 1);
        add_action('scorm_statement_received', array($this, 'track_scorm_statement'), 10, 1);

        // Sync existing data
        add_action('init', array($this, 'sync_existing_data'));
    }

    /**
     * Sync existing TinCanny xAPI data
     *
     * @since    1.0.0
     */
    public function sync_existing_data() {
        if (get_option('ler_tincanny_synced') && !isset($_GET['ler_sync'])) {
            return;
        }

        $this->sync_xapi_statements();
        $this->sync_scorm_data();
        
        update_option('ler_tincanny_synced', time());
    }

    /**
     * Sync xAPI statements from TinCanny tables
     *
     * @since    1.0.0
     */
    private function sync_xapi_statements() {
        global $wpdb;

        // TinCanny stores xAPI statements in custom tables
        // Check for TinCanny's xAPI statement table
        $tincanny_table = $wpdb->prefix . 'uotincan_statements';
        
        // Check if table exists
        $table_exists = $wpdb->get_var("SHOW TABLES LIKE '$tincanny_table'");
        
        if (!$table_exists) {
            // Try alternative table names
            $alt_tables = array(
                $wpdb->prefix . 'tincan_statements',
                $wpdb->prefix . 'uncanny_tincan_statements',
                $wpdb->prefix . 'uo_tincan_statements'
            );
            
            foreach ($alt_tables as $alt_table) {
                if ($wpdb->get_var("SHOW TABLES LIKE '$alt_table'")) {
                    $tincanny_table = $alt_table;
                    break;
                }
            }
        }

        if (!$wpdb->get_var("SHOW TABLES LIKE '$tincanny_table'")) {
            return; // No TinCanny table found
        }

        // Get recent xAPI statements (last 90 days)
        $statements = $wpdb->get_results($wpdb->prepare("
            SELECT * FROM $tincanny_table
            WHERE timestamp >= %s
            ORDER BY timestamp DESC
            LIMIT 5000
        ", date('Y-m-d H:i:s', strtotime('-90 days'))));

        foreach ($statements as $statement) {
            // Check if already synced
            $exists = $wpdb->get_var($wpdb->prepare("
                SELECT id FROM {$wpdb->prefix}ler_xapi_statements 
                WHERE statement_id = %s
            ", $statement->statement_id ?? $statement->id));

            if (!$exists) {
                // Parse statement data
                $statement_data = json_decode($statement->statement ?? $statement->data, true);
                
                if (!$statement_data) continue;

                // Extract key components
                $actor_id = $this->extract_actor_id($statement_data);
                $actor_name = $this->extract_actor_name($statement_data);
                $verb = $this->extract_verb($statement_data);
                $object_id = $this->extract_object_id($statement_data);
                $object_name = $this->extract_object_name($statement_data);
                $result_data = $this->extract_result($statement_data);

                $wpdb->insert(
                    $wpdb->prefix . 'ler_xapi_statements',
                    array(
                        'statement_id' => $statement->statement_id ?? $statement->id,
                        'actor_id' => $actor_id,
                        'actor_name' => $actor_name,
                        'verb' => $verb,
                        'object_id' => $object_id,
                        'object_name' => $object_name,
                        'object_type' => $this->extract_object_type($statement_data),
                        'result_score' => $result_data['score'] ?? null,
                        'result_success' => $result_data['success'] ?? null,
                        'result_completion' => $result_data['completion'] ?? null,
                        'context_data' => json_encode($this->extract_context($statement_data)),
                        'timestamp' => $statement->timestamp ?? current_time('mysql'),
                        'stored' => current_time('mysql'),
                        'authority' => $this->extract_authority($statement_data),
                        'voided' => 0
                    ),
                    array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%f', '%d', '%d', '%s', '%s', '%s', '%s', '%d')
                );

                // Track as user event if we can identify the user
                $user_id = $this->get_user_id_from_actor($actor_id);
                if ($user_id) {
                    $this->log_event($user_id, 'xapi', $verb, 'content', 0, array(
                        'statement_id' => $statement->statement_id ?? $statement->id,
                        'object_name' => $object_name,
                        'verb' => $verb,
                        'score' => $result_data['score'] ?? null
                    ));
                }
            }
        }
    }

    /**
     * Sync SCORM data
     *
     * @since    1.0.0
     */
    private function sync_scorm_data() {
        global $wpdb;

        // Check for SCORM tracking tables
        $scorm_tables = array(
            $wpdb->prefix . 'uotincan_scorm_attempts',
            $wpdb->prefix . 'tincan_scorm_attempts',
            $wpdb->prefix . 'scorm_attempts'
        );

        $scorm_table = null;
        foreach ($scorm_tables as $table) {
            if ($wpdb->get_var("SHOW TABLES LIKE '$table'")) {
                $scorm_table = $table;
                break;
            }
        }

        if (!$scorm_table) {
            return; // No SCORM table found
        }

        // Get recent SCORM attempts
        $attempts = $wpdb->get_results($wpdb->prepare("
            SELECT * FROM $scorm_table
            WHERE created_at >= %s
            ORDER BY created_at DESC
            LIMIT 1000
        ", date('Y-m-d H:i:s', strtotime('-90 days'))));

        foreach ($attempts as $attempt) {
            // Convert SCORM data to xAPI format
            $statement_id = 'scorm_' . ($attempt->id ?? uniqid());
            
            // Check if already exists
            $exists = $wpdb->get_var($wpdb->prepare("
                SELECT id FROM {$wpdb->prefix}ler_xapi_statements 
                WHERE statement_id = %s
            ", $statement_id));

            if (!$exists) {
                $user_id = $attempt->user_id ?? 0;
                $user = get_user_by('ID', $user_id);
                
                $wpdb->insert(
                    $wpdb->prefix . 'ler_xapi_statements',
                    array(
                        'statement_id' => $statement_id,
                        'actor_id' => $user ? $user->user_email : 'unknown',
                        'actor_name' => $user ? $user->display_name : 'Unknown User',
                        'verb' => $this->determine_scorm_verb($attempt),
                        'object_id' => $attempt->scorm_id ?? 'unknown',
                        'object_name' => $attempt->scorm_title ?? 'SCORM Content',
                        'object_type' => 'scorm',
                        'result_score' => $attempt->score ?? null,
                        'result_success' => isset($attempt->passed) ? ($attempt->passed ? 1 : 0) : null,
                        'result_completion' => isset($attempt->completed) ? ($attempt->completed ? 1 : 0) : null,
                        'context_data' => json_encode(array(
                            'scorm_version' => $attempt->scorm_version ?? '1.2',
                            'lesson_location' => $attempt->lesson_location ?? '',
                            'lesson_status' => $attempt->lesson_status ?? '',
                            'session_time' => $attempt->session_time ?? ''
                        )),
                        'timestamp' => $attempt->created_at ?? current_time('mysql'),
                        'stored' => current_time('mysql'),
                        'authority' => 'scorm_conversion',
                        'voided' => 0
                    ),
                    array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%f', '%d', '%d', '%s', '%s', '%s', '%s', '%d')
                );

                // Log event
                if ($user_id) {
                    $this->log_event($user_id, 'scorm', $this->determine_scorm_verb($attempt), 'content', $attempt->scorm_id ?? 0, array(
                        'scorm_title' => $attempt->scorm_title ?? 'SCORM Content',
                        'score' => $attempt->score ?? null,
                        'completed' => $attempt->completed ?? false
                    ));
                }
            }
        }
    }

    /**
     * Track xAPI statement
     *
     * @since    1.0.0
     * @param    array  $statement  xAPI statement data
     */
    public function track_xapi_statement($statement) {
        global $wpdb;

        $statement_id = $statement['id'] ?? uniqid();
        
        // Check if already exists
        $exists = $wpdb->get_var($wpdb->prepare("
            SELECT id FROM {$wpdb->prefix}ler_xapi_statements 
            WHERE statement_id = %s
        ", $statement_id));

        if (!$exists) {
            $actor_id = $this->extract_actor_id($statement);
            $actor_name = $this->extract_actor_name($statement);
            $verb = $this->extract_verb($statement);
            $object_id = $this->extract_object_id($statement);
            $object_name = $this->extract_object_name($statement);
            $result_data = $this->extract_result($statement);

            $wpdb->insert(
                $wpdb->prefix . 'ler_xapi_statements',
                array(
                    'statement_id' => $statement_id,
                    'actor_id' => $actor_id,
                    'actor_name' => $actor_name,
                    'verb' => $verb,
                    'object_id' => $object_id,
                    'object_name' => $object_name,
                    'object_type' => $this->extract_object_type($statement),
                    'result_score' => $result_data['score'] ?? null,
                    'result_success' => $result_data['success'] ?? null,
                    'result_completion' => $result_data['completion'] ?? null,
                    'context_data' => json_encode($this->extract_context($statement)),
                    'timestamp' => $statement['timestamp'] ?? current_time('mysql'),
                    'stored' => current_time('mysql'),
                    'authority' => $this->extract_authority($statement),
                    'voided' => 0
                ),
                array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%f', '%d', '%d', '%s', '%s', '%s', '%s', '%d')
            );

            // Log event
            $user_id = $this->get_user_id_from_actor($actor_id);
            if ($user_id) {
                $this->log_event($user_id, 'xapi', $verb, 'content', 0, array(
                    'statement_id' => $statement_id,
                    'object_name' => $object_name,
                    'verb' => $verb,
                    'score' => $result_data['score'] ?? null
                ));
            }
        }
    }

    /**
     * Track SCORM statement
     *
     * @since    1.0.0
     * @param    array  $statement  SCORM statement data
     */
    public function track_scorm_statement($statement) {
        // Convert SCORM to xAPI and track
        $xapi_statement = $this->convert_scorm_to_xapi($statement);
        $this->track_xapi_statement($xapi_statement);
    }

    // Helper methods for parsing xAPI statements

    private function extract_actor_id($statement) {
        if (isset($statement['actor']['mbox'])) {
            return str_replace('mailto:', '', $statement['actor']['mbox']);
        }
        if (isset($statement['actor']['account']['name'])) {
            return $statement['actor']['account']['name'];
        }
        return 'unknown';
    }

    private function extract_actor_name($statement) {
        if (isset($statement['actor']['name'])) {
            return $statement['actor']['name'];
        }
        return 'Unknown User';
    }

    private function extract_verb($statement) {
        if (isset($statement['verb']['id'])) {
            $verb_parts = explode('/', $statement['verb']['id']);
            return end($verb_parts);
        }
        return 'experienced';
    }

    private function extract_object_id($statement) {
        if (isset($statement['object']['id'])) {
            return $statement['object']['id'];
        }
        return 'unknown';
    }

    private function extract_object_name($statement) {
        if (isset($statement['object']['definition']['name']['en-US'])) {
            return $statement['object']['definition']['name']['en-US'];
        }
        if (isset($statement['object']['definition']['name'])) {
            $names = $statement['object']['definition']['name'];
            return is_array($names) ? reset($names) : $names;
        }
        return 'Unknown Content';
    }

    private function extract_object_type($statement) {
        if (isset($statement['object']['definition']['type'])) {
            $type_parts = explode('/', $statement['object']['definition']['type']);
            return end($type_parts);
        }
        return 'content';
    }

    private function extract_result($statement) {
        $result = array();
        
        if (isset($statement['result']['score']['scaled'])) {
            $result['score'] = $statement['result']['score']['scaled'] * 100;
        } elseif (isset($statement['result']['score']['raw'])) {
            $result['score'] = $statement['result']['score']['raw'];
        }
        
        if (isset($statement['result']['success'])) {
            $result['success'] = $statement['result']['success'] ? 1 : 0;
        }
        
        if (isset($statement['result']['completion'])) {
            $result['completion'] = $statement['result']['completion'] ? 1 : 0;
        }
        
        return $result;
    }

    private function extract_context($statement) {
        return $statement['context'] ?? array();
    }

    private function extract_authority($statement) {
        if (isset($statement['authority']['name'])) {
            return $statement['authority']['name'];
        }
        return 'tincanny';
    }

    private function get_user_id_from_actor($actor_id) {
        if (is_email($actor_id)) {
            $user = get_user_by('email', $actor_id);
            return $user ? $user->ID : 0;
        }
        return 0;
    }

    private function determine_scorm_verb($attempt) {
        if (isset($attempt->completed) && $attempt->completed) {
            return 'completed';
        }
        if (isset($attempt->lesson_status)) {
            switch ($attempt->lesson_status) {
                case 'completed':
                    return 'completed';
                case 'passed':
                    return 'passed';
                case 'failed':
                    return 'failed';
                default:
                    return 'experienced';
            }
        }
        return 'experienced';
    }

    private function convert_scorm_to_xapi($scorm_data) {
        // Convert SCORM data structure to xAPI format
        return array(
            'id' => 'scorm_' . uniqid(),
            'actor' => array(
                'mbox' => 'mailto:' . ($scorm_data['user_email'] ?? 'unknown@example.com'),
                'name' => $scorm_data['user_name'] ?? 'Unknown User'
            ),
            'verb' => array(
                'id' => 'http://adlnet.gov/expapi/verbs/' . ($scorm_data['verb'] ?? 'experienced')
            ),
            'object' => array(
                'id' => $scorm_data['object_id'] ?? 'unknown',
                'definition' => array(
                    'name' => array('en-US' => $scorm_data['object_name'] ?? 'SCORM Content'),
                    'type' => 'http://adlnet.gov/expapi/activities/lesson'
                )
            ),
            'result' => array(
                'score' => isset($scorm_data['score']) ? array('raw' => $scorm_data['score']) : null,
                'success' => isset($scorm_data['passed']) ? $scorm_data['passed'] : null,
                'completion' => isset($scorm_data['completed']) ? $scorm_data['completed'] : null
            ),
            'timestamp' => $scorm_data['timestamp'] ?? current_time('c')
        );
    }

    /**
     * Log an event
     *
     * @since    1.0.0
     * @param    int     $user_id       User ID
     * @param    string  $event_type    Event type
     * @param    string  $event_action  Event action
     * @param    string  $object_type   Object type
     * @param    int     $object_id     Object ID
     * @param    array   $metadata      Additional metadata
     */
    private function log_event($user_id, $event_type, $event_action, $object_type, $object_id, $metadata = array()) {
        global $wpdb;

        $wpdb->insert(
            $wpdb->prefix . 'ler_user_events',
            array(
                'user_id' => $user_id,
                'event_type' => $event_type,
                'event_action' => $event_action,
                'object_type' => $object_type,
                'object_id' => $object_id,
                'object_name' => $metadata['object_name'] ?? ($metadata['scorm_title'] ?? 'External Content'),
                'metadata' => json_encode($metadata),
                'session_id' => session_id(),
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
                'created_at' => current_time('mysql')
            ),
            array('%d', '%s', '%s', '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%s')
        );
    }
}