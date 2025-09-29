<div class="body-wrapper">
  <div class="body-wrapper-inner">
  <div class="container-fluid" style="padding-top: 0; margin-top: 100px;">

      <!-- Page Header -->
      <div class="card card-body mb-3">
        <h4 class="fw-semibold fs-4 mb-0 card-title">Website Master Settings</h4>
      </div>

      <!-- Form Card -->
      <div class="card card-body shadow-sm">
        <?= form_open('setting'); ?>

        <div class="form-group mb-3">
          <label><strong>Website Name</strong></label>
          <input type="text" name="website_name" class="form-control"
                 value="<?= isset($settings->website_name) ? $settings->website_name : '' ?>">
        </div>

        <div class="form-group mb-3">
          <label><strong>Email</strong></label>
          <input type="email" name="email" class="form-control"
                 value="<?= isset($settings->email) ? $settings->email : '' ?>">
        </div>

        <div class="form-group mb-3">
          <label><strong>Contact Number</strong></label>
          <input type="text" name="contact_number" class="form-control"
                 value="<?= isset($settings->contact_number) ? $settings->contact_number : '' ?>">
        </div>

        <div class="form-group mb-3">
          <label><strong>Twitter Link</strong></label>
          <input type="text" name="twitter_link" class="form-control"
                 value="<?= isset($settings->twitter_link) ? $settings->twitter_link : '' ?>">
        </div>

        <div class="form-group mb-3">
          <label><strong>Instagram ID</strong></label>
          <input type="text" name="instagram_id" class="form-control"
                 value="<?= isset($settings->instagram_id) ? $settings->instagram_id : '' ?>">
        </div>

        <div class="form-group mb-4">
          <label><strong>Facebook Link</strong></label>
          <input type="text" name="facebook_link" class="form-control"
                 value="<?= isset($settings->facebook_link) ? $settings->facebook_link : '' ?>">
        </div>

        <div class="d-flex justify-content-end gap-2">
          <button type="submit" class="btn btn-primary">Save</button>
          <a href="<?= site_url('dashboard'); ?>" class="btn btn-secondary">Cancel</a>
        </div>

        <?= form_close(); ?>
      </div>

    </div>
  </div>
</div>
