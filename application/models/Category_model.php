<?php
class Category_model extends CI_Model {

    // ✅ Admin panel ke liye (sab categories chahe status off/on ho)
    public function get_all() {
        return $this->db->get('category')->result();
    }

    // ✅ Home page ke liye (sirf active wali)
    public function get_all_active() {
        return $this->db->where('status', 1)->get('category')->result();
    }

    public function get($id) {
        return $this->db->get_where('category', ['id' => $id])->row();
    }

    public function insert($data) {
        return $this->db->insert('category', $data);
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update('category', $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete('category');
    }

    public function create($data) {
        return $this->db->insert('category', $data);
    }
}
