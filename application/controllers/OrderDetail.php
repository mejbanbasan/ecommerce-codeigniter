<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class OrderDetail extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('OrderDetail_model');
        $this->load->helper('url');
    }

    // Show single order details
    public function index($id) {
        $order = $this->OrderDetail_model->get_order_by_id($id);

        if ($order) {

                   $this->load->view('includes/header');
		$this->load->view('includes/sidebar');
        $this->load->view('OrderDetail_view', ['order' => $order]);
        $this->load->view('includes/footer');
        } else {
            show_404(); // agar order na mile to 404
        }
    }
}
