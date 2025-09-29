<div class="body-wrapper">
  <div class="body-wrapper-inner">
 <div class="container-fluid" style="padding-top: 0; margin-top: 100px;">

      <!-- Header -->
      <div class="card card-body">
        <div class="row align-items-center">
          <div class="col-12">
            <div class="d-sm-flex align-items-center justify-space-between">
              <h4 class="fw-semibold fs-4 mb-4 mb-md-0 card-title">Discount List</h4>
              <nav aria-label="breadcrumb" class="ms-auto">
                <a class="btn btn-primary" href="<?= base_url('index.php/discount/create'); ?>">
                  + Create
                </a>
              </nav>
            </div>
          </div>
        </div>
      </div>

      <!-- Table -->
      <div class="card card-body mt-3">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Type</th>
              <th>Code</th>
              <th>Limit</th>
              <th>Expiry</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php $i=1; foreach($discounts as $d): ?>
            <tr>
              <td><?= $i++ ?></td>
              <td><?= $d->name ?></td>
              <td><?= ucfirst($d->type) ?></td>
              <td><?= $d->discount_code ?></td>
              <td><?= $d->limit ?></td>
              <td><?= $d->expiry_date ?></td>
              <td style="vertical-align: middle;">
                <div style="display:flex;gap:6px;align-items:center;">
                  <a href="<?= base_url('index.php/discount/edit/'.$d->id) ?>" style="padding:2px 8px;background:#00a1ff;color:#fff;border-radius:4px;font-size:12px;text-decoration:none;">Edit</a>
                  <a href="<?= base_url('index.php/discount/delete/'.$d->id) ?>" onclick="return confirm('Delete this discount?')" style="padding:2px 8px;background:#00a1ff;color:#fff;border-radius:4px;font-size:12px;text-decoration:none;">Delete</a>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>
