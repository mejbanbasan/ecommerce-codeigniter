<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Orders extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Order_model');
        $this->load->library('pdf'); // Dompdf wrapper library
    }

    // Orders list
    public function index() {
        $data['orders'] = $this->Order_model->get_all();
        $this->load->view('includes/header');
        $this->load->view('includes/sidebar');
        $this->load->view('orders_list', $data);
        $this->load->view('includes/footer');
    }

    // Download Invoice PDF
    public function download_invoice($id) {
        $order = $this->Order_model->get_order_by_id($id);

        if (!$order) {
            show_error('Order not found.');
            return;
        }

        $data['order'] = $order;

        // Load invoice template as HTML
        $html = $this->load->view('invoice_template', $data, TRUE);

        // Generate PDF
        $this->pdf->loadHtml($html);
        $this->pdf->setPaper('A4', 'portrait');
        $this->pdf->render();

        // Download
        $this->pdf->stream("invoice_{$order['order_id']}.pdf", array("Attachment" => 1));
    }
}
