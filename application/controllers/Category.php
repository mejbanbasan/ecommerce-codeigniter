<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category extends CI_Controller {

  public function __construct() {
    parent::__construct();
    $this->load->model('Category_model');
  }

  // List all categories
  public function index() {
    $data['categories'] = $this->Category_model->get_all();
    $this->load->view('includes/header');
    $this->load->view('includes/sidebar');
    $this->load->view('category_list', $data);
    $this->load->view('includes/footer');
  }

  // Show create form
  public function create() {
    $this->load->view('includes/header');
    $this->load->view('includes/sidebar');
    $this->load->view('category_create');
    $this->load->view('includes/footer');
  }

  // Store new category
  public function store() {
    $title = $this->input->post('title');
   $status = $this->input->post('status') ?? 0;  // default to 0


    $data = [
      'title' => $title,
      'status' => $status
    ];

    $this->Category_model->insert($data);
    redirect('category');
  }

  // Show edit form
  public function edit($id) {
    $data['category'] = $this->Category_model->get($id);
    $this->load->view('includes/header');
    $this->load->view('includes/sidebar');
    $this->load->view('category_edit', $data);
    $this->load->view('includes/footer');
  }

  // Update existing category
  public function update($id) {
    $title = $this->input->post('title');
    $status = $this->input->post('status');

    $data = [
      'title' => $title,
      'status' => $status
    ];

    $this->Category_model->update($id, $data);
    redirect('category');
  }

  // Delete category
  public function delete($id) {
    $this->Category_model->delete($id);
    redirect('category');
  }
}

