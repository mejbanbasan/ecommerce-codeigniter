<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class OrderDetail_model extends CI_Model {

    public function get_order_by_id($id) {
        return $this->db->get_where('orders', ['id' => $id])->row_array();
    }

}
