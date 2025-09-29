<?php
class Discount_model extends CI_Model {

    public function get_all() {
        return $this->db->get('discounts')->result();
    }

    public function get($id) {
        return $this->db->where('id', $id)->get('discounts')->row();
    }

    public function insert($data) {
        return $this->db->insert('discounts', $data);
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update('discounts', $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete('discounts');
    }
}
