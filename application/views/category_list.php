<div class="body-wrapper">
  <div class="body-wrapper-inner">
     <div class="container-fluid" style="padding-top: 0; margin-top: 100px;">

      <!-- Header with Create Button -->
      <div class="card card-body">
        <div class="row align-items-center">
          <div class="col-12">
            <div class="d-sm-flex align-items-center justify-space-between">
              <h4 class="fw-semibold fs-4 mb-4 mb-md-0 card-title">Category List</h4>
              <nav aria-label="breadcrumb" class="ms-auto">
                <a target="_self"
                   class="btn btn-primary"
                   href="<?= base_url('index.php/category/create'); ?>">
                  + Create
                </a>
              </nav>
            </div>
          </div>
        </div>
      </div>
      <div class="card card-body mt-3">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>#</th>
              <th style="width: 400px;">Title</th>
              <th style="width: 300px;">Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php $i = 1; foreach($categories as $c): ?>
            <tr>
              <td><?= $i++ ?></td>
              <td><?= $c->title ?></td>
              <td>
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" <?= $c->status == 1 ? 'checked' : '' ?> disabled>
                  <label class="form-check-label">
                    <?= $c->status == 1 ? '' : '' ?>
                  </label>
                </div>
              </td>
              <td style="vertical-align: middle;">
          <div style="display:flex;gap:6px;align-items:center;">
        <?php
      $url = base_url('index.php/category/');
      echo '<a href="'.$url.'edit/'.$c->id.'" style="padding:2px 8px;background:#00a1ff;color:#fff;border-radius:4px;text-decoration:none;font-size:12px;">Edit</a>';
      echo '<a href="'.$url.'delete/'.$c->id.'" onclick="return confirm(\'Delete this category?\')" style="padding:2px 8px;background:#00a1ff;color:#fff;border-radius:4px;text-decoration:none;font-size:12px;">Delete</a>';
        ?>
   </div>
</td>
       </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>



<!-- Optional: AJAX Script for Toggle -->
<script>
  document.querySelectorAll('.status-toggle').forEach(function(switchBtn) {
    switchBtn.addEventListener('change', function() {
      const id = this.getAttribute('data-id');
      const status = this.checked ? 1 : 0;

      fetch(`<?= base_url('index.php/category/toggle_status/') ?>${id}`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `status=${status}`
      })
      .then(response => response.text())
      .then(data => {
        this.nextElementSibling.innerText = status ? 'Active' : 'Inactive';
      });
    });
  });
</script>
