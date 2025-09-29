<div class="body-wrapper">
  <div class="body-wrapper-inner">
 <div class="container-fluid" style="padding-top: 0; margin-top: 100px;">

      <!-- Header with Create Button -->
      <div class="card card-body">
        <div class="row align-items-center">
          <div class="col-12">
            <div class="d-sm-flex align-items-center justify-space-between">
              <h4 class="fw-semibold fs-4 mb-4 mb-md-0 card-title">Product List</h4>
              <nav aria-label="breadcrumb" class="ms-auto">
                <a target="_self"
                   class="btn btn-primary"
                   href="<?= base_url('index.php/product/create'); ?>">
                  + Create
                </a>
              </nav>
            </div>
          </div>
        </div>
      </div>

      <!-- Product Table -->
      <div class="card card-body mt-3">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Product Name</th>
              <th>Category</th>
              <th>Price</th>
              <th>Discount</th>
              <th>Image</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($products)) : ?>
              <?php foreach ($products as $product): ?>
                <tr>
                  <td><?= htmlspecialchars($product->product_name) ?></td>
                  <td>
                    <?= !empty($product->category_name) ? htmlspecialchars($product->category_name) : "This category is not available"; ?>
                  </td>
                  <td>₹<?= number_format($product->price, 0) ?></td>

                  <td><?= htmlspecialchars($product->discount) ?>%</td>
                  <td>
                    <?php if (!empty($product->image)) : ?>
                      <img src="<?= base_url('uploads/' . $product->image) ?>" width="50">
                    <?php else: ?>
                      N/A
                    <?php endif; ?>
                  </td>
                  <td>
                    <div class="form-check form-switch">
                      <input class="form-check-input" type="checkbox" <?= ($product->status == 1) ? 'checked' : '' ?> disabled>
                    </div>
                  </td>
                  <td style="vertical-align: middle;">
                    <div style="display:flex;gap:6px;align-items:center;">
                      <?php
                        $url = base_url('index.php/product/');
                        echo '<a href="'.$url.'edit/'.$product->id.'" style="padding:2px 8px;background:#00a1ff;color:#fff;border-radius:4px;text-decoration:none;font-size:12px;">Edit</a>';
                        echo '<a href="'.$url.'delete/'.$product->id.'" onclick="return confirm(\'Are you sure?\')" style="padding:2px 8px;background:#00a1ff;color:#fff;border-radius:4px;text-decoration:none;font-size:12px;">Delete</a>';
                      ?>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else : ?>
              <tr>
                <td colspan="7" class="text-center">No products found.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>

