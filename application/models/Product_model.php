<?php
class Product_model extends CI_Model {

    protected $table = 'products';


    public function getAll() {
        $this->db->select('products.*, category.title as category_name');
        $this->db->from('products');
        $this->db->join('category', 'category.id = products.category_id', 'left');
        $query = $this->db->get();
        return $query->result();
    }

    public function getById($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }

    public function getCategories() {
        return $this->db->get('category')->result();
    }

 
    public function get_all_products()
    {
        $this->db->select('products.*, category.title as category_name');
        $this->db->from('products');
        $this->db->join('category', 'category.id = products.category_id', 'left');
        $this->db->where('products.status', 1);
        $query = $this->db->get();
        return $query->result_array();
    }
 public function get_product($id) {
        return $this->db->get_where('products', ['id' => $id])->row_array();
    }
}
