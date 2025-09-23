<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_set extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('logged') == NULL) {
            header("Location:" . site_url('manage/auth/login') . "?location=" . urlencode($_SERVER['REQUEST_URI']));
        }
        $this->load->model(array('users/Users_model', 'holiday/Holiday_model'));
        $this->load->model(array('student/Student_model', 'kredit/Kredit_model', 'debit/Debit_model', 'bulan/Bulan_model', 'setting/Setting_model', 'information/Information_model', 'bebas/Bebas_model', 'bebas/Bebas_pay_model', 'Transaction_history_model'));
        $this->load->library('user_agent');
    }

    public function index() {
        $id = $this->session->userdata('uid'); 
        $data['user'] = count($this->Users_model->get());
        $data['student'] = count($this->Student_model->get(array('status'=>1)));
        $data['kredit'] = $this->Kredit_model->get(array('date'=> date('Y-m-d')));
        $data['information'] = $this->Information_model->get(array('information_publish'=>1));
        $data['debit'] = $this->Debit_model->get(array('date'=> date('Y-m-d')));
        $data['bulan_day'] = $this->Bulan_model->get_total(array('status'=>1, 'date'=> date('Y-m-d')));
        $data['bebas_day'] = $this->Bebas_pay_model->get(array('date'=> date('Y-m-d')));

        $data['total_kredit'] = 0;
        foreach ($data['kredit'] as $row) {
            $data['total_kredit'] += $row['kredit_value'];
        }

        $data['total_debit'] = 0;
        foreach ($data['debit'] as $row) {
            $data['total_debit'] += $row['debit_value'];
        }

        $data['total_bulan'] = 0;
        foreach ($data['bulan_day'] as $row) {
            $data['total_bulan'] += $row['bulan_bill'];
        }

        $data['total_bebas'] = 0;
        foreach ($data['bebas_day'] as $row) {
            $data['total_bebas'] += $row['bebas_pay_bill'];
        }

        // Branch balances and totals
        $branchLangsep = 'Cabang Raya Langsep';
        $branchCitandui = 'Cabang Citandui';
        $data['total_debit_langsep'] = $this->Debit_model->total_by_branch($branchLangsep);
        $data['total_debit_citandui'] = $this->Debit_model->total_by_branch($branchCitandui);
        $data['total_kredit_langsep'] = $this->Kredit_model->total_by_branch($branchLangsep);
        $data['total_kredit_citandui'] = $this->Kredit_model->total_by_branch($branchCitandui);

        $data['saldo_langsep'] = $data['total_debit_langsep'] - $data['total_kredit_langsep'];
        $data['saldo_citandui'] = $data['total_debit_citandui'] - $data['total_kredit_citandui'];

        $data['total_penerimaan_all'] = $data['total_debit_langsep'] + $data['total_debit_citandui'];
        $data['total_pengeluaran_all'] = $data['total_kredit_langsep'] + $data['total_kredit_citandui'];

        // Daily Reset Logic - Check if reset is needed
        $this->check_and_perform_daily_reset();

        // Get detailed transaction history for display
        $data['transaction_history'] = $this->Transaction_history_model->get_detailed_history(5); // Last 5 days

        $this->load->library('form_validation');
        if ($this->input->post('add', TRUE)) {
            $this->form_validation->set_rules('date', 'Tanggal', 'required');
            $this->form_validation->set_rules('info', 'Info', 'required');
            $this->form_validation->set_error_delimiters('<div class="alert alert-danger">', '</div>');

            if ($_POST AND $this->form_validation->run() == TRUE) {
                list($tahun, $bulan, $tanggal) = explode('-', $this->input->post('date', TRUE));

                $params['year'] = $tahun;
                $params['date'] = $this->input->post('date');
                $params['info'] = $this->input->post('info');

                $ret = $this->Holiday_model->add($params);

                $this->session->set_flashdata('success', 'Tambah Agenda berhasil');
                redirect('manage');
            }
        }elseif ($this->input->post('del', TRUE)) {
            $this->form_validation->set_rules('id', 'ID', 'required');
            $this->form_validation->set_error_delimiters('<div class="alert alert-danger">', '</div>');

            if ($_POST AND $this->form_validation->run() == TRUE) {
                $id = $this->input->post('id', TRUE);
                $this->Holiday_model->delete($id);

                $this->session->set_flashdata('success', 'Hapus Agenda berhasil');
                redirect('manage');
            }
        }
        $data['setting_logo'] = $this->Setting_model->get(array('id' => 6));
        $data['holiday'] = $this->Holiday_model->get();
        $data['title'] = 'Dashboard';
        $data['main'] = 'dashboard/dashboard';
        $this->load->view('manage/layout', $data);
    }

    public function get() {
        $events = $this->Holiday_model->get();
        foreach ($events as $i => $row) {
            $data[$i] = array(
                'id' => $row['id'],
                'title' => strip_tags($row['info']),
                'start' => $row['date'],
                'end' => $row['date'],
                'year' => $row['year'],
                    //'url' => event_url($row)
            );
        }
        echo json_encode($data, TRUE);
    }

    /**
     * Check and perform daily reset if needed
     */
    private function check_and_perform_daily_reset() {
        $today = date('Y-m-d');
        
        // Check if we need to save today's data
        if ($this->Transaction_history_model->is_reset_needed()) {
            // Get today's totals
            $today_debit_langsep = $this->Debit_model->total_by_branch('Cabang Raya Langsep');
            $today_debit_citandui = $this->Debit_model->total_by_branch('Cabang Citandui');
            $today_kredit_langsep = $this->Kredit_model->total_by_branch('Cabang Raya Langsep');
            $today_kredit_citandui = $this->Kredit_model->total_by_branch('Cabang Citandui');
            
            // Calculate totals
            $today_total_penerimaan = $today_debit_langsep + $today_debit_citandui;
            $today_total_pengeluaran = $today_kredit_langsep + $today_kredit_citandui;
            
            // Save to transaction history
            $history_data = array(
                'total_penerimaan' => $today_total_penerimaan,
                'total_pengeluaran' => $today_total_pengeluaran,
                'total_penerimaan_citandui' => $today_debit_citandui,
                'total_pengeluaran_citandui' => $today_kredit_citandui,
                'total_penerimaan_raya_langsep' => $today_debit_langsep,
                'total_pengeluaran_raya_langsep' => $today_kredit_langsep
            );
            
            $this->Transaction_history_model->save_daily_summary($today, $history_data);
            
            // Note: We're saving current day's data so users can see today's transactions in history
            // The daily reset at 11:59 PM will handle saving the final totals for the day
        }
    }

}
