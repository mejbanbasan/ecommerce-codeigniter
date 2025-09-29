<div class="body-wrapper">
  <div class="body-wrapper-inner">
 <div class="container-fluid" style="padding-top: 0; margin-top: 100px;">
      <div class="card card-body">
        <h4 class="mb-4"><?= isset($product) ? 'Edit Product' : 'Add Product' ?></h4>

        <form method="POST" enctype="multipart/form-data"
              action="<?= isset($product) 
                  ? base_url('index.php/product/update/'.$product->id) 
                  : base_url('index.php/product/store') ?>">

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Product Name</label>
              <input type="text" name="product_name" class="form-control" 
                     value="<?= $product->product_name ?? '' ?>" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Category</label>
              <select name="category_id" class="form-select" required>
                <option value="">-- Select Category --</option>
                <?php foreach($categories as $cat): ?>
                  <option value="<?= $cat->id ?>" 
                    <?= isset($product) && $product->category_id == $cat->id ? 'selected' : '' ?>>
                    <?= $cat->title ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Price ₹</label>
              <input type="number" name="price" class="form-control" 
             value="<?= isset($product->price) ? number_format($product->price, 0, '', '') : '' ?>" 
             required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Discount (%)</label>
              <input type="number" name="discount" class="form-control"
                     value="<?= $product->discount ?? '' ?>">
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Description</label>
              <textarea name="description" rows="3" class="form-control"><?= $product->description ?? '' ?></textarea>
            </div>

            <div class="col-md-6">
              <label class="form-label">Image</label>
              <input type="file" name="image" class="form-control">
              <?php if (!empty($product->image)) : ?>
                <img src="<?= base_url('uploads/'.$product->image) ?>" width="100" class="mt-2 rounded border">
              <?php endif; ?>
            </div>
          </div>

          <div class="mb-3 form-check form-switch">
            <input type="checkbox" name="status" value="1" class="form-check-input" id="statusSwitch"
              <?= (isset($product) && $product->status == 1) ? 'checked' : '' ?>>
            <label class="form-check-label" for="statusSwitch">Active Status</label>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="<?= base_url('index.php/product') ?>" class="btn btn-secondary">Cancel</a>
          </div>
          
        </form>
      </div>
    </div>
  </div>
</div>
