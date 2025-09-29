<div class="body-wrapper">
  <div class="body-wrapper-inner">
     <div class="container-fluid" style="padding-top: 0; margin-top: 100px;">

      <!-- Header -->
      <div class="card card-body text-center">
        <h4>Orders</h4>
      </div>

      <!-- Orders Table -->
      <div class="card card-body mt-3">
        <div style="overflow-x: auto;">
          <table class="table table-bordered text-center align-middle">
              <thead>
                  <tr>
                      <th>ID</th>
                      <th>Order ID</th>
                      <th>Customer</th>
                      <th>Email</th>
                      <th>Amount</th>
                      <th>Status</th>
                      <th>Date</th>
                      <th>Action</th>
                  </tr>
              </thead>
              <tbody>
                  <?php if(!empty($orders)): ?>
                      <?php foreach($orders as $o): ?>
                          <tr>
                              <td><?= $o['id'] ?></td>
                              <td><?= $o['order_id'] ?></td>
                              <td><?= $o['customer_name'] ?></td>
                              <td><?= $o['customer_email'] ?></td>
                              <td>₹<?= $o['amount'] ?></td>
                              <td>
                                  <span class="badge bg-primary"><?= ucfirst($o['status']) ?></span>
                              </td>
                              <td style="white-space: nowrap;"><?= date("d M Y, H:i", strtotime($o['created_at'])) ?></td>
                              <td>
                                  <a href="<?= base_url('OrderDetail/index/'.$o['id']) ?>" 
                                     class="btn btn-primary btn-sm" style="min-width: 70px;">View</a>
                              </td>
                          </tr>
                      <?php endforeach; ?>
                  <?php else: ?>
                      <tr>
                          <td colspan="8" class="text-center text-muted">No orders found.</td>
                      </tr>
                  <?php endif; ?>
              </tbody>
          </table>
        </div>
      </div>
  </div>
</div>
