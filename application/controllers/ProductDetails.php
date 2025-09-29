<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ProductDetails extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Product_details_model');
        $this->load->model('Setting_model');
        $this->load->model('Product_model');
        $this->load->library('session');
        $this->load->helper('url');
    }

    // Product details page
public function view($id) {
    // Product data
    $data['product'] = $this->Product_details_model->get_product($id);

    if (empty($data['product'])) {
        show_404();
    }

    // Admin settings
    $data['setting'] = $this->Setting_model->get_settings(1);

    // ✅ Quantity ka default value hamesha bhejo
    $data['quantity'] = $this->input->post('quantity') ?? 1;

    $this->load->view('front/product_details_view', $data);
}


    // ✅ Add to cart
    public function add_to_cart($id) {
        $productData = $this->Product_model->get_product($id);

        if (!$productData) {
            $this->session->set_flashdata('error', 'Product not found!');
            redirect('productdetails/view/'.$id);
        }

        // Quantity check
        $qty = $this->input->post('quantity');
        if (!$qty || $qty < 1) {
            $qty = 1;
        }

      $product = [
    'id'    => $productData['id'],
    'name'  => $productData['product_name'],
    'price' => $productData['price'],
    'image' => $productData['image'],
    'qty'   => $qty
];


        $cart = $this->session->userdata('cart') ?? [];

        if (isset($cart[$id])) {
            $cart[$id]['qty'] += $qty;
        } else {
            $cart[$id] = $product;
        }

        $this->session->set_userdata('cart', $cart);

        $this->session->set_flashdata('success', 'Product added to cart successfully!');
        redirect('productdetails/view/'.$id);
    }
}
