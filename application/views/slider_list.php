<div class="body-wrapper">
  <div class="body-wrapper-inner">
    <div class="container-fluid" style="padding-top: 0; margin-top: 100px;">

      <!-- Header with Create Button -->
      <div class="card card-body">
        <div class="row align-items-center">
          <div class="col-12">
            <div class="d-sm-flex align-items-center justify-space-between">
              <h4 class="fw-semibold fs-4 mb-4 mb-md-0 card-title">Slider List</h4>
              <nav aria-label="breadcrumb" class="ms-auto">
                <a target="_self"
                   class="btn btn-primary"
                   href="<?= base_url('index.php/slider/create'); ?>">
                  + Create
                </a>
              </nav>
            </div>
          </div>
        </div>
      </div>

      <!-- Slider Table -->
      <div class="card card-body mt-3">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>#</th>
              <th>Title</th>
              <th>Image</th>
              <th>Status</th>
              <th style="width:90px;">Actions</th>

            </tr>
          </thead>
          <tbody>
            <?php $i = 1; foreach($sliders as $s): ?>
            <tr>
              <td><?= $i++ ?></td>
              <td><?= $s->title ?></td>
              <td>
                <?php if(!empty($s->image)): ?>
                  <img src="<?= base_url('uploads/'.$s->image) ?>" width="40">
                <?php endif; ?>
              </td>
              <td>
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" <?= $s->status == 1 ? 'checked' : '' ?> disabled>
                </div>
              </td>
              <td style="vertical-align: middle;">
                <div style="display:flex;gap:6px;align-items:center;">
                  <?php
                    $url = base_url('index.php/slider/');
                    echo '<a href="'.$url.'edit/'.$s->id.'" style="padding:2px 8px;background:#00a1ff;color:#fff;border-radius:4px;text-decoration:none;font-size:12px;">Edit</a>';
                    echo '<a href="'.$url.'delete/'.$s->id.'" onclick="return confirm(\'Delete this slider?\')" style="padding:2px 8px;background:#00a1ff;color:#fff;border-radius:4px;text-decoration:none;font-size:12px;">Delete</a>';
                  ?>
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
