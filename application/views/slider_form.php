<div class="body-wrapper">
  <div class="body-wrapper-inner">
     <div class="container-fluid" style="padding-top: 0; margin-top: 100px;">

      <div class="card card-body">
        <h4 class="fw-semibold fs-4 mb-4">
          <?= isset($slider) ? 'Edit Slider' : 'Add Slider'; ?>
        </h4>

        <form method="post" enctype="multipart/form-data">

          <!-- Title -->
          <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" 
                   value="<?= isset($slider) ? $slider->title : ''; ?>" required>
          </div>

          <!-- Description -->
          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4"><?= isset($slider) ? $slider->description : ''; ?></textarea>
          </div>

          <!-- Image Upload -->
          <div class="mb-3">
            <label class="form-label">Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            <?php if (isset($slider) && !empty($slider->image)): ?>
              <div class="mt-2">
                <img src="<?= base_url('uploads/'.$slider->image) ?>" width="100">
              </div>
            <?php endif; ?>
          </div>

          <!-- Status Switch -->
          <div class="mb-3 form-check form-switch">
            <input class="form-check-input" type="checkbox" name="status" value="1" 
                   <?= isset($slider) && $slider->status ? 'checked' : ''; ?>>
            <label class="form-check-label">Active</label>
          </div>

          <!-- Buttons -->
          <button type="submit" class="btn btn-primary">Save</button>
          <a href="<?= site_url('slider'); ?>" class="btn btn-secondary">Back</a>
        </form>
      </div>

    </div>
  </div>
</div>
