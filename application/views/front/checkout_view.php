  <head>
<link rel="stylesheet" href="<?= base_url('assets/css/front/normalize.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/front/vendor.css') ?>">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/front/style.css') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&family=Open+Sans:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
</head>

<div class="container py-5">
  <h2 class="mb-5 text-center fw-bold text-primary">Checkout</h2>

  <div class="row">
    <div class="col-lg-8 offset-lg-2">

      <!-- Order Summary -->
      <div class="card shadow-sm border-0 mb-4 rounded-4">
        <div class="card-body">
          <h5 class="mb-3 fw-semibold border-bottom pb-2">Order Summary</h5>
          <div class="d-flex justify-content-between fs-5">
            <span>Subtotal</span>
            <strong>₹<?= number_format($grand_total, 2) ?></strong>
          </div>
        </div>
      </div>

      <!-- Customer & Shipping Details -->
      <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
          <h5 class="mb-4 fw-semibold border-bottom pb-2">Your Details</h5>

          <form id="session-form">
            <div class="row g-3">
              <div class="col-md-6">
                <label for="name" class="form-label fw-medium">Full Name</label>
                <input type="text" id="name" name="name" class="form-control form-control-lg rounded-3" required>
              </div>
              <div class="col-md-6">
                <label for="email" class="form-label fw-medium">Email</label>
                <input type="email" id="email" name="email" class="form-control form-control-lg rounded-3" required>
              </div>
              <div class="col-md-6">
                <label for="phone" class="form-label fw-medium">Phone Number</label>
                <input type="text" id="phone" name="phone" class="form-control form-control-lg rounded-3" required>
              </div>
              <div class="col-md-6">
                <label for="zip" class="form-label fw-medium">ZIP / Postal Code</label>
                <input type="text" id="zip" name="zip" class="form-control form-control-lg rounded-3" required>
              </div>
              <div class="col-md-6">
                <label for="address_line1" class="form-label fw-medium">Address Line 1</label>
                <input type="text" id="address_line1" name="address_line1" class="form-control form-control-lg rounded-3" required>
              </div>
              <div class="col-md-6">
                <label for="address_line2" class="form-label fw-medium">Address Line 2</label>
                <input type="text" id="address_line2" name="address_line2" class="form-control form-control-lg rounded-3">
              </div>
              <div class="col-md-6">
                <label for="city" class="form-label fw-medium">City</label>
                <input type="text" id="city" name="city" class="form-control form-control-lg rounded-3" required>
              </div>
              <div class="col-md-6">
                <label for="state" class="form-label fw-medium">State</label>
                <input type="text" id="state" name="state" class="form-control form-control-lg rounded-3" required>
              </div>
            </div>

            <div class="mt-4">
              <button id="checkout-btn" class="btn btn-primary w-100 btn-lg rounded-3 fw-bold">Proceed to Pay</button>
            </div>
          </form>

          <div id="toast" class="position-fixed top-50 start-50 translate-middle bg-warning text-dark px-4 py-2 rounded fw-semibold" style="display:none; z-index:9999;"></div>
        </div>
      </div>

    </div>
  </div>
</div>

<script src="https://js.stripe.com/v3/"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
  const stripe = Stripe("<?= $publishable_key ?>");
  const btn = document.getElementById('checkout-btn');
  const form = document.getElementById('session-form');
  const toast = document.getElementById('toast');

  function showToast(msg) {
    toast.innerText = msg;
    toast.style.display = 'block';
    setTimeout(()=> toast.style.display='none', 2000);
  }

  form.addEventListener('submit', async function(e) {
    e.preventDefault();
    btn.disabled = true;

    const formData = new FormData(form);
    for (let pair of formData.entries()) {
      if (!pair[1].trim()) {
        showToast('Please fill all required fields');
        btn.disabled = false;
        return;
      }
    }

    try {
      const res = await fetch("<?= base_url('checkout/create_session') ?>", {
        method: 'POST',
        body: formData
      });
      const data = await res.json();
      if (data.error) {
        showToast(data.error);
        btn.disabled = false;
        return;
      }

      const result = await stripe.redirectToCheckout({ sessionId: data.id });
      if (result.error) {
        showToast(result.error.message || 'Redirect failed');
        btn.disabled = false;
      }
    } catch(err) {
      showToast('Request failed');
      btn.disabled = false;
    }
  });
});
</script>
