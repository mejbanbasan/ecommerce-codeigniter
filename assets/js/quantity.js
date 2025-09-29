document.addEventListener("DOMContentLoaded", function() {
  const cartItems = document.querySelectorAll(".cart-item");

  cartItems.forEach(item => {
    const minusBtn = item.querySelector(".minus-btn");
    const plusBtn = item.querySelector(".plus-btn");
    const qtyInput = item.querySelector(".qty-input");
    const itemTotal = item.querySelector(".item-total");
    const price = parseFloat(item.dataset.price);

   function updateTotals() {
  let qty = parseInt(qtyInput.value);
  if (isNaN(qty) || qty < 1) qty = 1;
  qtyInput.value = qty;

  // Item total rounded to nearest integer
  const total = Math.round(price * qty);
  itemTotal.textContent = "₹" + total.toLocaleString();

  // Subtotal
  let subtotal = 0;
  document.querySelectorAll(".cart-item").forEach(ci => {
    const ciPrice = parseFloat(ci.dataset.price);
    const ciQty = parseInt(ci.querySelector(".qty-input").value);
    subtotal += Math.round(ciPrice * ciQty); // rounding here
  });
  document.getElementById("cart-subtotal").textContent = "₹" + subtotal.toLocaleString();
}


    minusBtn.addEventListener("click", function() {
      let qty = parseInt(qtyInput.value);
      if (qty > 1) qty--;
      qtyInput.value = qty;
      updateTotals();
    });

    plusBtn.addEventListener("click", function() {
      let qty = parseInt(qtyInput.value);
      qty++;
      qtyInput.value = qty;
      updateTotals();
    });
  });
});


$(document).ready(function(){

  console.log("Quantity.js loaded!"); // Debugging ke liye

  // Plus
  $(document).on("click", "#plus-btn", function(){
    let val = parseInt($("#quantity").val()) || 1;
    $("#quantity").val(val + 1);
  });

  // Minus
  $(document).on("click", "#minus-btn", function(){
    let val = parseInt($("#quantity").val()) || 1;
    if(val > 1){
      $("#quantity").val(val - 1);
    } else {
      $("#quantity").val(1);
    }
  });

  // Add to Cart
  $(document).on("click", "#addToCartBtn", function(){
    var productId = $(this).data("id");
    var qty = parseInt($("#quantity").val()) || 1;

    $.ajax({
      url: base_url + "cart/add/" + productId,
      type: "POST",
      data: { quantity: qty },
      dataType: "json",
      success: function(response){
        if(response.status === "success"){
          $("#cartMessage").text(response.message).fadeIn();
          setTimeout(function(){ $("#cartMessage").fadeOut(); }, 2000);
        }
      }
    });
  });

});

document.addEventListener("DOMContentLoaded", function () {
  console.log("Flash message script running..."); // Debug ke liye
  var msg = document.getElementById("qtyMessage");
  if (msg) {
    setTimeout(function () {
      msg.style.display = "none";
      console.log("Flash message hidden"); // Debug ke liye
    }, 2000); // 2 sec baad gayab
  }
});

