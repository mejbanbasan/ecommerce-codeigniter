<div class="body-wrapper">
  <div class="body-wrapper-inner">
    <div class="container-fluid" style="padding-top: 0; margin-top: 100px;">

      <!-- Header with Back Button -->
<!-- Header with Back + Download Button -->
<div class="card card-body mb-3">
  <div class="d-flex justify-content-between align-items-center">
    <h3 class="mb-0">Order Details</h3>
    <div class="d-flex">
      <a class="btn btn-primary me-2" 
         href="<?= base_url('orders/download_invoice/'.$order['id']); ?>">
        <i class="bi bi-download"></i> Download Invoice
      </a>
    </div>
  </div>
</div>



      <!-- Order Details Table -->
      <div class="card card-body">
        <?php if(!empty($order)): ?>
          <table class="table table-bordered text-center align-middle">
            <tr><th>ID</th><td><?= $order['id'] ?></td></tr>
            <tr><th>Order ID</th><td><?= $order['order_id'] ?></td></tr>
            <tr><th>Customer</th><td><?= $order['customer_name'] ?></td></tr>
            <tr><th>Email</th><td><?= $order['customer_email'] ?></td></tr>
            <tr><th>Phone</th><td><?= $order['customer_phone'] ?></td></tr>
            <tr><th>Address</th>
                <td><?= $order['address_line1'].' '.$order['address_line2'] ?></td>
            </tr>
            <tr><th>City</th><td><?= $order['city'] ?></td></tr>
            <tr><th>State</th><td><?= $order['state'] ?></td></tr>
            <tr><th>Zip</th><td><?= $order['zip'] ?></td></tr>
            <tr><th>Amount</th><td>₹<?= $order['amount'] ?></td></tr>
            <tr><th>Status</th><td><span class="badge bg-primary"><?= ucfirst($order['status']) ?></span></td></tr>
            <tr><th>Currency</th><td><?= $order['currency'] ?></td></tr>
            <tr><th>Items</th>
              <td>
                <?php 
                $items = json_decode($order['items'], true);
                if(!empty($items)):
                  foreach($items as $item): ?>
                    <div style="border:1px solid #ddd; padding:8px; margin-bottom:5px; text-align:left;">
                      <strong>Name:</strong> <?= $item['name'] ?><br>
                      <strong>Qty:</strong> <?= $item['qty'] ?><br>
                      <strong>Price:</strong> ₹<?= $item['price'] ?><br>
                      <?php if(!empty($item['image'])): ?>
                        <img src="<?= base_url('uploads/'.$item['image']) ?>" alt="<?= $item['name'] ?>" style="height:50px;">
                      <?php endif; ?>
                    </div>
                  <?php endforeach;
                else:
                  echo "No items found.";
                endif;
                ?>
              </td>
            </tr>
          </table>
           <!-- Back Button below table -->
<!-- Back Button below table, right aligned, bigger -->
<div class="d-flex justify-content-end mt-3">
    <a class="btn btn-secondary px-4 py-2" href="<?= base_url('orders'); ?>">Back</a>
</div>

        <?php else: ?>
          <p class="text-danger text-center">Order not found.</p>
        <?php endif; ?>
      </div>

    </div>
  </div>
</div>
