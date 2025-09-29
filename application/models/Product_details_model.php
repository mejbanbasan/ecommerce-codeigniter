<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_details_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_product($id) {
        return $this->db->get_where('products', ['id' => $id])->row_array();
    }
}
