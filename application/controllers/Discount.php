<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Discount extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Discount_model');
    }

    public function index() {
        $data['discounts'] = $this->Discount_model->get_all();
        $this->load->view('includes/header');
		$this->load->view('includes/sidebar');
        $this->load->view('discount_list', $data);
        $this->load->view('includes/footer');
    }

    public function create() {
        if ($this->input->post()) {
            $formData = [
                'name' => $this->input->post('name'),
                'type' => $this->input->post('type'),
                'discount_code' => $this->input->post('discount_code'),
                'limit' => $this->input->post('limit'),
                'expiry_date' => $this->input->post('expiry_date')
            ];
            $this->Discount_model->insert($formData);
            redirect('discount');
        }
        $this->load->view('includes/header');
		$this->load->view('includes/sidebar');
        $this->load->view('discount_form');
        $this->load->view('includes/footer');
    }

    public function edit($id) {
        $data['discount'] = $this->Discount_model->get($id);

        if ($this->input->post()) {
            $formData = [
                'name' => $this->input->post('name'),
                'type' => $this->input->post('type'),
                'discount_code' => $this->input->post('discount_code'),
                'limit' => $this->input->post('limit'),
                'expiry_date' => $this->input->post('expiry_date')
            ];
            $this->Discount_model->update($id, $formData);
            redirect('discount');
        }
        $this->load->view('includes/header');
		$this->load->view('includes/sidebar');
        $this->load->view('discount_form', $data);
        $this->load->view('includes/footer');
    }

    public function delete($id) {
        $this->Discount_model->delete($id);
        redirect('discount');
    }
}
