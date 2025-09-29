<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Product_model');
        $this->load->model('Category_model'); // <-- Add this line to load category model
        $this->load->helper(['url', 'form']);
        $this->load->library(['session', 'upload']);
    }

    public function index() {
        $data['products'] = $this->Product_model->getAll();
        $this->load->view('includes/header');
        $this->load->view('includes/sidebar');
        $this->load->view('product_list', $data);
        $this->load->view('includes/footer');
    }

    public function create() {
        $data['product'] = null;
        $data['categories'] = $this->Category_model->get_all(); // <-- Pass category list
        $this->load->view('includes/header');
        $this->load->view('includes/sidebar');
        $this->load->view('product_form', $data);
        $this->load->view('includes/footer');
    }

    public function store() {
        $data = $this->input->post();
        
        // Image Upload
        if (!empty($_FILES['image']['name'])) {
            $config['upload_path'] = './uploads/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
            $config['encrypt_name'] = TRUE;
            $this->upload->initialize($config);

            if ($this->upload->do_upload('image')) {
                $data['image'] = $this->upload->data('file_name');
            }
        }

        $data['status'] = isset($data['status']) ? 1 : 0;

        $this->Product_model->insert($data);
        redirect('product');
    }

    public function edit($id) {
        $data['product'] = $this->Product_model->getById($id);
        $data['categories'] = $this->Category_model->get_all(); // <-- Pass category list
        $this->load->view('includes/header');
        $this->load->view('includes/sidebar');
        $this->load->view('product_form', $data);
        $this->load->view('includes/footer');
    }

    public function update($id) {
        $data = $this->input->post();

        // Upload new image if exists
        if (!empty($_FILES['image']['name'])) {
            $config['upload_path'] = './uploads/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
            $config['encrypt_name'] = TRUE;
            $this->upload->initialize($config);

            if ($this->upload->do_upload('image')) {
                $data['image'] = $this->upload->data('file_name');
            }
        }

        $data['status'] = isset($data['status']) ? 1 : 0;

        $this->Product_model->update($id, $data);
        redirect('product');
    }

    public function delete($id) {
        $this->Product_model->delete($id);
        redirect('product');
    }


}
