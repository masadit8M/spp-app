<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Daily_reset extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Load required models
        $this->load->model(array('kredit/Kredit_model', 'debit/Debit_model', 'Transaction_history_model'));
    }

    /**
     * Perform daily reset - can be called via cron job
     * This method will:
     * 1. Save current day's totals to transaction history
     * 2. Reset all transactions to zero (optional)
     */
    public function execute() {
        // Check if this is a legitimate request (cron job or admin)
        if (!$this->input->is_cli_request() && !$this->session->userdata('logged')) {
            show_error('Unauthorized access', 403);
            return;
        }

        $today = date('Y-m-d');
        
        // Get current totals for all branches
        $debit_langsep = $this->Debit_model->total_by_branch('Cabang Raya Langsep');
        $debit_citandui = $this->Debit_model->total_by_branch('Cabang Citandui');
        $kredit_langsep = $this->Kredit_model->total_by_branch('Cabang Raya Langsep');
        $kredit_citandui = $this->Kredit_model->total_by_branch('Cabang Citandui');
        
        // Calculate totals
        $total_penerimaan = $debit_langsep + $debit_citandui;
        $total_pengeluaran = $kredit_langsep + $kredit_citandui;
        
        // Save to transaction history
        $history_data = array(
            'total_penerimaan' => $total_penerimaan,
            'total_pengeluaran' => $total_pengeluaran,
            'total_penerimaan_citandui' => $debit_citandui,
            'total_pengeluaran_citandui' => $kredit_citandui,
            'total_penerimaan_raya_langsep' => $debit_langsep,
            'total_pengeluaran_raya_langsep' => $kredit_langsep
        );
        
        $result = $this->Transaction_history_model->save_daily_summary($today, $history_data);
        
        if ($result) {
            // If it's the first day of a month, archive previous month's transactions
            if (date('j') == '1') {
                $this->Transaction_history_model->archive_previous_month();
            }
            // Optional: Reset all transactions to zero
            // Uncomment the following lines if you want to clear all transactions after saving history
            
            /*
            // Reset all transactions to zero
            $this->db->query("UPDATE debit SET debit_value = 0");
            $this->db->query("UPDATE kredit SET kredit_value = 0");
            */
            
            $response = array(
                'status' => 'success',
                'message' => 'Daily reset completed successfully',
                'date' => $today,
                'totals_saved' => $history_data
            );
        } else {
            $response = array(
                'status' => 'error',
                'message' => 'Failed to save daily summary',
                'date' => $today
            );
        }
        
        // Output response
        if ($this->input->is_cli_request()) {
            // CLI output for cron job
            echo "Daily Reset Result: " . json_encode($response, JSON_PRETTY_PRINT) . "\n";
        } else {
            // Web output
            header('Content-Type: application/json');
            echo json_encode($response, JSON_PRETTY_PRINT);
        }
    }

    /**
     * Manual trigger for daily reset (admin only)
     */
    public function manual() {
        if (!$this->session->userdata('logged')) {
            redirect('manage/auth/login');
        }
        
        $this->execute();
    }

    /**
     * View transaction history
     */
    public function history() {
        if (!$this->session->userdata('logged')) {
            redirect('manage/auth/login');
        }
        
        $data['transaction_history'] = $this->Transaction_history_model->get_history(50); // Last 50 days
        $data['title'] = 'Transaction History';
        $data['main'] = 'daily_reset/history';
        $this->load->view('manage/layout', $data);
    }
}
