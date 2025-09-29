<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cart extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->model('Setting_model'); 
        $this->load->model('Product_model'); // Product model yahan load kar diya
    }

    // Default cart page
    public function index() {
        $data['cart'] = $this->session->userdata('cart');
        if (!$data['cart']) {
            $data['cart'] = [];
        }

        // Settings
        $data['setting'] = $this->Setting_model->get_settings(1);

        $this->load->view('front/cart_view', $data);
    }

    // Add item to cart
    public function add($id) {
        $productData = $this->Product_model->get_product($id);

        if (!$productData) {
            echo json_encode(['status' => 'error', 'message' => 'Product not found!']);
            return;
        }

        // Quantity from frontend
        $qty = $this->input->post('quantity');
        if (!$qty || $qty < 1) $qty = 1;

        // Product array
        $product = [
            'id'    => $productData['id'],
            'name'  => $productData['product_name'],
            'price' => $productData['price'],
            'image' => $productData['image'],
            'qty'   => $qty
        ];

        $cart = $this->session->userdata('cart');
        if (!$cart) $cart = [];

        // Agar pehle se hai to quantity badhao
        if (isset($cart[$id])) {
            $cart[$id]['qty'] += $qty;
        } else {
            $cart[$id] = $product;
        }

        $this->session->set_userdata('cart', $cart);

        echo json_encode(['status' => 'success', 'message' => 'Successfully added to cart!']);
    }

    // Remove item
    public function remove($id) {
        $cart = $this->session->userdata('cart');
        if (isset($cart[$id])) {
            unset($cart[$id]);
            $this->session->set_userdata('cart', $cart);
        }
        redirect('cart');
    }

    // Clear cart
    public function clear() {
        $this->session->unset_userdata('cart');
        redirect('cart');
    }

    // Offcanvas / AJAX cart view
    public function view_cart() {
        $data['cart'] = $this->session->userdata('cart');
        $this->load->view('front/cart_view', $data);
    }
    public function update($id) {
        $this->session->set_flashdata('success', 'Quantity updated');

    $cart = $this->session->userdata('cart') ?? [];
    if (!isset($cart[$id])) {
        redirect('cart');
    }

    $newQty = $this->input->post('quantity');
    if ($newQty < 1) $newQty = 1;

    $cart[$id]['qty'] = $newQty;
    $this->session->set_userdata('cart', $cart);

    // ✅ Set flashdata for message
    $this->session->set_flashdata('success', 'Quantity updated');

    redirect('cart');
}

}
