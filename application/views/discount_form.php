<div class="body-wrapper">
  <div class="body-wrapper-inner">
 <div class="container-fluid" style="padding-top: 0; margin-top: 100px;">

      <div class="card card-body">
        <h4 class="card-title"><?= isset($discount) ? 'Edit Discount' : 'Create Discount' ?></h4>

        <form method="post">
          <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="<?= isset($discount) ? $discount->name : '' ?>" required>
          </div>

 <div class="mb-3">
  <label class="form-label fw-bold">Discount Type</label>
  <div class="d-flex align-items-center" style="gap: 20px; margin-top: 5px;">
    <label class="d-flex align-items-center" style="gap: 5px;">
      <input type="radio" name="type" value="percentage" 
        <?= isset($discount) && $discount->type == 'percentage' ? 'checked' : '' ?> required>
      <span>Percentage %</span>
    </label>
    <label class="d-flex align-items-center" style="gap: 5px;">
      <input type="radio" name="type" value="fixed" 
        <?= isset($discount) && $discount->type == 'fixed' ? 'checked' : '' ?> required>
      <span>Fixed Price</span>
    </label>
  </div>
</div>


          

          <div class="mb-3">
            <label>Discount Code</label>
            <input type="text" name="discount_code" class="form-control" value="<?= isset($discount) ? $discount->discount_code : '' ?>" required>
          </div>

          <div class="mb-3">
            <label>Limit</label>
            <input type="number" name="limit" class="form-control" value="<?= isset($discount) ? $discount->limit : '' ?>" required>
          </div>

          <div class="mb-3">
            <label>Expiry Date</label>
            <input type="date" name="expiry_date" class="form-control" value="<?= isset($discount) ? $discount->expiry_date : '' ?>" required>
          </div>

          <button type="submit" class="btn btn-primary"><?= isset($discount) ? 'Update' : 'Save' ?></button>
          <a href="<?= base_url('index.php/discount') ?>" class="btn btn-secondary">Cancel</a>
        </form>
      </div>

    </div>
  </div>
</div>
