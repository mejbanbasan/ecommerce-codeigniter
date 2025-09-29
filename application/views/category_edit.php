<div class="body-wrapper">
  <div class="body-wrapper-inner">
    <div class="container-fluid d-flex justify-content-center align-items-center" style="min-height: 80vh;">
      <div class="card shadow-sm rounded-4 w-100" style="max-width: 800px; background-color: #ffffff;">
        <div class="card-body">
          <h3 class="mb-4">Edit Category</h3>
          <form action="<?= base_url('index.php/category/update/'.$category->id) ?>" method="post">
            <div class="form-group mb-3">
              <label><strong>Title</strong></label>
              <input type="text" name="title" class="form-control" value="<?= $category->title ?>" required>
            </div>

            <!-- Switch Button for Status -->
            <div class="form-group mb-4">
              <label class="form-check-label d-block mb-2"><strong>Status</strong></label>
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="status" value="1"
                  id="statusSwitch" <?= $category->status == 1 ? 'checked' : '' ?>>
                <label class="form-check-label" for="statusSwitch">
                  <?= $category->status == 1 ? 'Active' : 'Inactive' ?>
                </label>
              </div>
            </div>

            <div class="d-flex justify-content-between">
              <button class="btn btn-primary">Update</button>
              <a href="<?= base_url('index.php/category') ?>" class="btn btn-secondary">Back</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
