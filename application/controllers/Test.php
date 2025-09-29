<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once(APPPATH.'third_party/stripe-php/init.php');

class Test extends CI_Controller {
    public function index() {
        $secretKey = $this->config->item('stripe_secret_key');
        \Stripe\Stripe::setApiKey($secretKey);

        echo "Stripe config se load ho gaya!";
    }
}
