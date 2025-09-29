

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's dizsplayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function index()
	{
        $this->load->view('includes/header');
		$this->load->view('includes/sidebar');
        $this->load->view('dashboard_view'); 
		$this->load->view('includes/footer');
		
       
	}
	public function orders() {
    $this->load->model('Order_model');
    $data['orders'] = $this->Order_model->get_all();
    $this->load->view('admin/orders_list', $data);
}



}
