<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Debit_set extends CI_Controller {

	public function __construct() {
		parent::__construct(TRUE);
		if ($this->session->userdata('logged') == NULL) {
			header("Location:" . site_url('manage/auth/login') . "?location=" . urlencode($_SERVER['REQUEST_URI']));
		}
		$this->load->model(array('debit/Debit_model', 'logs/Logs_model'));
		$this->load->library('upload');
	}

    // debit view in list
	public function index($offset = NULL) {
		$this->load->library('pagination');
        // Apply Filter
        // Get $_GET variable
		$f = $this->input->get(NULL, TRUE);

		$data['f'] = $f;

		$params = array();
        // Nip
		if (isset($f['n']) && !empty($f['n']) && $f['n'] != '') {
			$params['debit_desc'] = $f['n'];
		}

		$paramsPage = $params;
		$params['limit'] = 5;
		$params['offset'] = $offset;
		$data['debit'] = $this->Debit_model->get($params);

		$config['per_page'] = 5;
		$config['uri_segment'] = 4;
		$config['base_url'] = site_url('manage/debit/index');
		$config['suffix'] = '?' . http_build_query($_GET, '', "&");
		$config['total_rows'] = count($this->Debit_model->get($paramsPage));
		$this->pagination->initialize($config);

		$data['title'] = 'Jurnal Umum Penerimaan';
		$data['main'] = 'debit/debit_list';
		$this->load->view('manage/layout', $data);
	}

	// Export list to Excel
	public function export()
	{
		// Read filters from query string
		$q = $this->input->get(NULL, TRUE);
		$params = array();
		if (isset($q['n']) && !empty($q['n']) && $q['n'] != '') {
			$params['debit_desc'] = $q['n'];
		}
		if (isset($q['branch']) && !empty($q['branch'])) {
			$params['branch'] = $q['branch'];
		}

		$data['debit'] = $this->Debit_model->get($params);

		// Stream CSV so Excel can open it directly without PHPExcel dependency
		header('Content-Type: text/csv; charset=UTF-8');
		$branchSlug = isset($q['branch']) && $q['branch'] !== '' ? str_replace(' ', '_', strtoupper($q['branch'])) . '_' : '';
		header('Content-Disposition: attachment;filename="' . $branchSlug . 'JURNAL_PENERIMAAN_' . date('dmY') . '.csv"');
		header('Pragma: no-cache');
		header('Expires: 0');

		$out = fopen('php://output', 'w');
		// UTF-8 BOM for Excel
		fwrite($out, "\xEF\xBB\xBF");
		// Header rows
		fputcsv($out, array('Jurnal Umum Penerimaan'), ';');
		fputcsv($out, array('Tanggal Unduh', pretty_date(date('Y-m-d H:i:s'), 'd F Y, H:i', false)), ';');
		fputcsv($out, array('Pengunduh', $this->session->userdata('ufullname')), ';');
		fputcsv($out, array(), ';');
		// Table header
		fputcsv($out, array('NO','TANGGAL','CABANG','KETERANGAN','PENERIMAAN','LAMPIRAN'), ';');
		$no = 1;
		foreach ($data['debit'] as $row) {
			fputcsv($out, array(
				$no,
				pretty_date($row['debit_date'], 'd/m/Y', FALSE),
				isset($row['debit_branch']) ? $row['debit_branch'] : '-',
				$row['debit_desc'],
				$row['debit_value'],
				!empty($row['debit_attachment']) ? $row['debit_attachment'] : '-'
			), ';');
			$no++;
		}
		fclose($out);
		exit();
	}


	public function add_glob(){
		if ($_POST == TRUE) {
			$debitValue = str_replace('.', '', $_POST['debit_value']);
			$debitDesc = $_POST['debit_desc'];
			$cpt = count($_POST['debit_value']);
			for ($i = 0; $i < $cpt; $i++) {
				$params['debit_date'] = $this->input->post('debit_date');
				$params['debit_branch'] = $this->input->post('debit_branch');
				$params['debit_value'] = $debitValue[$i];
				$params['debit_desc'] = $debitDesc[$i];
				
				// per-row attachment
				if (isset($_FILES['debit_attachment']) && !empty($_FILES['debit_attachment']['name'][$i])) {
					$_FILES['__single'] = array(
						'name' => $_FILES['debit_attachment']['name'][$i],
						'type' => $_FILES['debit_attachment']['type'][$i],
						'tmp_name' => $_FILES['debit_attachment']['tmp_name'][$i],
						'error' => $_FILES['debit_attachment']['error'][$i],
						'size' => $_FILES['debit_attachment']['size'][$i]
					);
					$params['debit_attachment'] = $this->upload_attachment('__single');
					unset($_FILES['__single']);
				}
				
				$params['debit_input_date'] = date('Y-m-d H:i:s');
				$params['debit_last_update'] = date('Y-m-d H:i:s');
				$params['user_user_id'] = $this->session->userdata('uid');

				$this->Debit_model->add($params);
			}
		}
		$this->session->set_flashdata('success',' Tambah Penerimaan Berhasil');
		redirect('manage/debit');
	}


    // Add debit and Update
	public function add($id = NULL) {
		$this->load->library('form_validation');
		$this->form_validation->set_rules('debit_date', 'Tanggal', 'trim|required|xss_clean');
		$this->form_validation->set_rules('debit_branch', 'Cabang', 'trim|required|xss_clean');
		$this->form_validation->set_rules('debit_value', 'Nilai', 'trim|required|xss_clean');
		$this->form_validation->set_rules('debit_desc', 'Keterangan', 'trim|required|xss_clean');
		
		$this->form_validation->set_error_delimiters('<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>', '</div>');
		$data['operation'] = is_null($id) ? 'Tambah' : 'Sunting';

		if ($_POST AND $this->form_validation->run() == TRUE) {

			if ($this->input->post('debit_id')) {
				$params['debit_id'] = $this->input->post('debit_id');
			} else {
				$params['debit_input_date'] = date('Y-m-d H:i:s');
			}

			$params['debit_date'] = $this->input->post('debit_date');
			$params['debit_branch'] = $this->input->post('debit_branch');
			$params['debit_value'] = $this->input->post('debit_value');
			$params['debit_desc'] = $this->input->post('debit_desc');
			$params['debit_last_update'] = date('Y-m-d H:i:s');

			// optional single attachment (from edit page)
			if (!empty($_FILES['debit_attachment']['name'])) {
				$params['debit_attachment'] = $this->upload_attachment('debit_attachment');
			}
			$params['user_user_id'] = $this->session->userdata('uid');

			$status = $this->Debit_model->add($params);
			$paramsupdate['debit_id'] = $status;
			$this->Debit_model->add($paramsupdate);


            // activity log
			$this->Logs_model->add(
				array(
					'log_date' => date('Y-m-d H:i:s'),
					'user_id' => $this->session->userdata('user_id'),
					'log_module' => 'Penerimaan',
					'log_action' => $data['operation'],
					'log_info' => 'ID:null;Title:' . $params['debit_desc']
				)
			);

			$this->session->set_flashdata('success', $data['operation'] . ' Penerimaan berhasil');
			redirect('manage/debit');
		} else {
			if ($this->input->post('debit_id')) {
				redirect('manage/debit/edit/' . $this->input->post('debit_id'));
			}

            // Edit mode
			if (!is_null($id)) {
				$data['debit'] = $this->Debit_model->get(array('id' => $id));
			}
			$data['title'] = $data['operation'] . ' Jurnal Penerimaan';
			$data['main'] = 'debit/debit_add';
			$this->load->view('manage/layout', $data);
		}
	}


    // Delete to database
	public function delete($id = NULL) {
		if ($_POST) {
			$this->Debit_model->delete($id);
            // activity log
			$this->load->model('logs/Logs_model');
			$this->Logs_model->add(
				array(
					'log_date' => date('Y-m-d H:i:s'),
					'user_id' => $this->session->userdata('uid'),
					'log_module' => 'Jurnal Penerimaan',
					'log_action' => 'Hapus',
					'log_info' => 'ID:' . $id . ';Title:' . $this->input->post('delName')
				)
			);
			$this->session->set_flashdata('success', 'Hapus Jurnal Penerimaan berhasil');
			redirect('manage/debit');
		} elseif (!$_POST) {
			$this->session->set_flashdata('delete', 'Delete');
			redirect('manage/debit/edit/' . $id);
		}
	}

	private function upload_attachment($fieldName) {
		$config['upload_path'] = FCPATH . 'uploads/debit/';
		if (!is_dir($config['upload_path'])) { mkdir($config['upload_path'], 0777, TRUE); }
		$config['allowed_types'] = 'gif|jpg|jpeg|png|pdf';
		$config['max_size'] = 2048; // 2MB
		$config['file_name'] = 'debit_' . date('Ymd_His') . '_' . rand(1000,9999);
		$this->upload->initialize($config);
		if (!$this->upload->do_upload($fieldName)) {
			$this->session->set_flashdata('failed', $this->upload->display_errors('', ''));
			redirect('manage/debit');
		}
		$upload_data = $this->upload->data();
		return $upload_data['file_name'];
	}

}

/* End of file Jurnal_set.php */
/* Location: ./application/modules/jurnal/controllers/Jurnal_set.php */