<div class="body-wrapper">
  <div class="body-wrapper-inner">
   <div class="container-fluid" style="padding-top: 0; margin-top: 100px;">
      <div class="card shadow-sm rounded-4 mx-auto" style="width: 800px;">
        <div class="card-body">
          <h3 class="mb-4 text-center">Create Category</h3>
          <form action="<?= base_url('index.php/category/store') ?>" method="post">
            <div class="form-group mb-3">
              <label>Title</label>
              <input type="text" name="title" class="form-control" required>
            </div>

            <div class="form-group mb-4">
              <label>Status</label><br>
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="status" id="statusSwitch" value="1" checked>
                <label class="form-check-label" for="statusSwitch">Active</label>
              </div>
            </div>

            <div class="d-flex justify-content-between">
              <a href="<?= base_url('index.php/category') ?>" class="btn btn-secondary">Back</a>
              <button class="btn btn-success">Save</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
