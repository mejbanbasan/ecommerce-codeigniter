<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_model extends CI_Model {
    protected $table = 'orders';

public function create_pending($session_id, $data = []) {
    $insert = [
        'order_id'          => $this->generate_order_id(), // 👈 unique order id
        'session_id'        => $session_id,
        'amount'            => isset($data['amount']) ? ($data['amount'] / 100) : 0,
        'currency'          => strtoupper($data['currency'] ?? 'INR'),
        'status'            => 'pending',
        'customer_email'    => $data['customer_email'] ?? null,
        'customer_name'     => $data['customer_name'] ?? null,
        'customer_phone'    => $data['customer_phone'] ?? null,
        'address_line1'     => $data['address_line1'] ?? null,
        'address_line2'     => $data['address_line2'] ?? null,
        'city'              => $data['city'] ?? null,
        'state'             => $data['state'] ?? null,
        'zip'               => $data['zip'] ?? null,
        'items'             => isset($data['items']) ? json_encode(array_values($data['items'])) : null,
        'created_at'        => date('Y-m-d H:i:s')
    ];

    $this->db->insert($this->table, $insert);
    return $this->db->insert_id();
}


    public function mark_paid($session_id, $payment_intent_id = null, $amount = null, $currency = null) {
        $update = [
            'status'            => 'Success',
            'payment_intent_id' => $payment_intent_id,
            'updated_at'        => date('Y-m-d H:i:s')
        ];
        if ($amount !== null) {
            $update['amount'] = $amount / 100; // rupees
        }
        if ($currency !== null) {
            $update['currency'] = strtoupper($currency); // uppercase if provided
        }
        $this->db->where('session_id', $session_id);
        return $this->db->update($this->table, $update);
    }

    public function get_by_session($session_id) {
        $order = $this->db->get_where($this->table, ['session_id' => $session_id])->row_array();
        if ($order && isset($order['currency'])) {
            $order['currency'] = strtoupper($order['currency']); // ensure uppercase on fetch
        }
        return $order;
    }
    private function generate_order_id() {
    do {
        // Format: ORD + YYYYMMDD + 6 digit random number
        $order_id = 'ORD' . date('Ymd') . mt_rand(100000, 999999);
        $exists = $this->db->get_where($this->table, ['order_id' => $order_id])->row();
    } while ($exists);

    return $order_id;
}


    // Get all orders
 public function get_all() {
    return $this->db->order_by('id', 'DESC')->get('orders')->result_array();
    
}

public function get_order_by_id($id) {
    return $this->db->where('id', $id)->get('orders')->row_array();
}

}
