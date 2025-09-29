<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Checkout extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper(['url','security']);
        $this->load->config('stripe');
        $this->load->model('Order_model');

        // Stripe SDK
        require_once(APPPATH.'third_party/stripe-php/init.php');
        \Stripe\Stripe::setApiKey($this->config->item('stripe_secret_key'));
    }

    // Checkout page
    public function index() {
        $cart = $this->session->userdata('cart') ?? [];
        if (empty($cart)) {
            $this->session->set_flashdata('error','Cart is empty.');
            redirect('cart');
            return;
        }

        $grand_total = 0;
        foreach ($cart as $item) {
            $grand_total += ($item['price'] * $item['qty']);
        }

        $data['grand_total'] = $grand_total;
        $data['publishable_key'] = $this->config->item('stripe_publishable_key');
        $this->load->view('front/checkout_view', $data);
    }

    // AJAX: create Stripe Checkout Session
    public function create_session() {
        $post = $this->input->post();
        $required = ['name','email','phone','address_line1','city','state','zip'];
        foreach($required as $f) {
            if (empty($post[$f])) {
                echo json_encode(['error'=>"Please fill $f"]); exit;
            }
        }

        $name  = $post['name'];
        $email = $post['email'];

        $cart = $this->session->userdata('cart') ?? [];
        if (empty($cart)) { echo json_encode(['error'=>'Cart empty']); exit; }

        $line_items = [];
        $total_amount = 0;
        foreach ($cart as $item) {
            $unit_amount = intval(round($item['price'] * 100)); // paise for Stripe
            $line_items[] = [
                'price_data'=>[
                    'currency'=>'inr',
                    'product_data'=>['name'=>$item['name']],
                    'unit_amount'=>$unit_amount
                ],
                'quantity'=>intval($item['qty'])
            ];
            $total_amount += $unit_amount * intval($item['qty']);
        }

        try {
            $session = \Stripe\Checkout\Session::create([
                'payment_method_types'=>['card'],
                'line_items'=>$line_items,
                'mode'=>'payment',
                'customer_email'=>$email,
                'metadata'=>[
                    'customer_name'=>$name
                ],
                // ✅ Direct redirect to your website/app after success
                'success_url'=>base_url('checkout/success').'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url'=>base_url('checkout/cancel'),
            ]);

            // Save order (DB me rupees me amount jayega)
            $order_data = [
                'amount'=>$total_amount, // paise (model me divide hoga)
                'currency'=>'inr',
                'customer_email'=>$email,
                'customer_name'=>$name,
                'customer_phone'=>$post['phone'],
                'address_line1'=>$post['address_line1'],
                'address_line2'=>$post['address_line2'] ?? null,
                'city'=>$post['city'],
                'state'=>$post['state'],
                'zip'=>$post['zip'],
                'items'=>$cart
            ];
            $this->Order_model->create_pending($session->id, $order_data);

            echo json_encode(['id'=>$session->id]);
            exit;
        } catch (\Stripe\Exception\ApiErrorException $e) {
            echo json_encode(['error'=>$e->getMessage()]);
            exit;
        }
    }

    // Success (no view, just redirect)
    public function success() {
        $session_id = $this->input->get('session_id', true);
        if (!$session_id) {
            redirect('front/home'); // fallback
            return;
        }

        try {
            $session = \Stripe\Checkout\Session::retrieve($session_id);
            $payment_intent_id = $session->payment_intent ?? null;

            if ($payment_intent_id) {
                $pi = \Stripe\PaymentIntent::retrieve($payment_intent_id);
                if (isset($pi->status) && $pi->status === 'succeeded') {
                    $this->Order_model->mark_paid($session_id, $payment_intent_id, intval($pi->amount_received));
                }
            }

            // Clear cart
            $this->session->unset_userdata('cart');

            // ✅ Redirect to your app/website directly
            redirect('front/home');  // 👈 is URL ko apni app ke hisaab se change kar lo
        } catch (\Exception $e) {
            redirect('front/home');
        }
    }

    public function cancel() {
        // Agar cancel ho jaye to simple cart page ya home pe bhej do
        redirect('cart');
    }
}
