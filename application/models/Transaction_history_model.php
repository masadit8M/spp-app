<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_history_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Ensure archive tables exist using the same structure as live tables.
     */
    private function ensure_archive_tables() {
        $debit_table = $this->db->dbprefix('debit');
        $kredit_table = $this->db->dbprefix('kredit');
        $debit_archive_table = $this->db->dbprefix('debit_archive');
        $kredit_archive_table = $this->db->dbprefix('kredit_archive');

        $this->db->query("CREATE TABLE IF NOT EXISTS {$debit_archive_table} LIKE {$debit_table}");
        $this->db->query("CREATE TABLE IF NOT EXISTS {$kredit_archive_table} LIKE {$kredit_table}");
    }

    /**
     * Archive last month's debit and kredit rows into *_archive tables
     * and remove them from the live tables. Safe to run multiple times.
     */
    public function archive_previous_month() {
        // Make sure archive tables exist
        $this->ensure_archive_tables();

        // Determine previous month range
        $first_day_prev = date('Y-m-01', strtotime('first day of previous month'));
        $last_day_prev  = date('Y-m-t', strtotime('last day of previous month'));

        // Table names with prefix
        $debit_table = $this->db->dbprefix('debit');
        $kredit_table = $this->db->dbprefix('kredit');
        $debit_archive_table = $this->db->dbprefix('debit_archive');
        $kredit_archive_table = $this->db->dbprefix('kredit_archive');

        // Move debit rows
        $this->db->query(
            "INSERT INTO {$debit_archive_table} SELECT * FROM {$debit_table} WHERE DATE(debit_date) BETWEEN ? AND ?",
            array($first_day_prev, $last_day_prev)
        );
        // Move kredit rows
        $this->db->query(
            "INSERT INTO {$kredit_archive_table} SELECT * FROM {$kredit_table} WHERE DATE(kredit_date) BETWEEN ? AND ?",
            array($first_day_prev, $last_day_prev)
        );

        // Delete moved rows from live tables
        $this->db->query("DELETE FROM {$debit_table}  WHERE DATE(debit_date)  BETWEEN ? AND ?", array($first_day_prev, $last_day_prev));
        $this->db->query("DELETE FROM {$kredit_table} WHERE DATE(kredit_date) BETWEEN ? AND ?", array($first_day_prev, $last_day_prev));
    }

    // Save daily transaction summary
    public function save_daily_summary($date, $data) {
        $history_data = array(
            'transaction_date' => $date,
            'total_penerimaan' => $data['total_penerimaan'],
            'total_pengeluaran' => $data['total_pengeluaran'],
            'total_penerimaan_citandui' => $data['total_penerimaan_citandui'],
            'total_pengeluaran_citandui' => $data['total_pengeluaran_citandui'],
            'total_penerimaan_raya_langsep' => $data['total_penerimaan_raya_langsep'],
            'total_pengeluaran_raya_langsep' => $data['total_pengeluaran_raya_langsep']
        );

        // Check if record exists for this date
        $existing = $this->db->where('transaction_date', $date)->get('transaction_history')->row();
        
        if ($existing) {
            // Update existing record
            $this->db->where('transaction_date', $date);
            return $this->db->update('transaction_history', $history_data);
        } else {
            // Insert new record
            return $this->db->insert('transaction_history', $history_data);
        }
    }

    // Get transaction history with detailed transactions
    public function get_detailed_history($limit = 10) {
        $this->db->order_by('transaction_date', 'DESC');
        $this->db->limit($limit);
        $history = $this->db->get('transaction_history')->result();
        
        // For each history record, get detailed transactions
        foreach ($history as $record) {
            $record->penerimaan_details = $this->get_penerimaan_by_date($record->transaction_date);
            $record->pengeluaran_details = $this->get_pengeluaran_by_date($record->transaction_date);
        }
        
        return $history;
    }

    // Get detailed penerimaan transactions for a specific date
    public function get_penerimaan_by_date($date) {
        // Ensure archive tables exist and use prefixed names
        $this->ensure_archive_tables();
        $debit_table = $this->db->dbprefix('debit');
        $debit_archive_table = $this->db->dbprefix('debit_archive');

        $sql = "
            SELECT debit_id, debit_date, debit_branch, debit_desc, debit_value, debit_attachment FROM {$debit_table}
            WHERE DATE(debit_date) = ?
            UNION ALL
            SELECT debit_id, debit_date, debit_branch, debit_desc, debit_value, debit_attachment FROM {$debit_archive_table}
            WHERE DATE(debit_date) = ?
            ORDER BY debit_date ASC, debit_id ASC
        ";
        return $this->db->query($sql, array($date, $date))->result();
    }

    // Get detailed pengeluaran transactions for a specific date
    public function get_pengeluaran_by_date($date) {
        // Ensure archive tables exist and use prefixed names
        $this->ensure_archive_tables();
        $kredit_table = $this->db->dbprefix('kredit');
        $kredit_archive_table = $this->db->dbprefix('kredit_archive');

        $sql = "
            SELECT kredit_id, kredit_date, kredit_branch, kredit_desc, kredit_value, kredit_attachment FROM {$kredit_table}
            WHERE DATE(kredit_date) = ?
            UNION ALL
            SELECT kredit_id, kredit_date, kredit_branch, kredit_desc, kredit_value, kredit_attachment FROM {$kredit_archive_table}
            WHERE DATE(kredit_date) = ?
            ORDER BY kredit_date ASC, kredit_id ASC
        ";
        return $this->db->query($sql, array($date, $date))->result();
    }

    // Get transaction history (original method for backward compatibility)
    public function get_history($limit = 10) {
        $this->db->order_by('transaction_date', 'DESC');
        $this->db->limit($limit);
        return $this->db->get('transaction_history')->result();
    }

    // Get transaction history by date range
    public function get_history_by_date_range($start_date, $end_date) {
        $this->db->where('transaction_date >=', $start_date);
        $this->db->where('transaction_date <=', $end_date);
        $this->db->order_by('transaction_date', 'DESC');
        return $this->db->get('transaction_history')->result();
    }

    // Check if daily reset is needed
    public function is_reset_needed() {
        $today = date('Y-m-d');
        $yesterday = date('Y-m-d', strtotime('-1 day'));
        
        // Check if we have data for today
        $today_data = $this->db->where('transaction_date', $today)->get('transaction_history')->row();
        
        if (!$today_data) {
            return true; // Reset needed
        }
        
        return false;
    }
}
