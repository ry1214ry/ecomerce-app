
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasCart" aria-labelledby="offcanvasCartLabel">
  <div class="offcanvas-header">
    <h5 id="offcanvasCartLabel">My Cart</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <div id="cart-items-list">
    </div>
    <div class="mt-4">
      <strong>Total:</strong> $<span id="cart-total">0.00</span>
    </div>
    <div class="d-flex justify-content-between">
      <div class="mt-3 text-end">
       <a href="{{ route('checkout') }}" class="btn btn-info btn-sm">Check Out</a>
      </div>
      <div class="mt-3 text-end">
        <button id="clear-cart-btn" class="btn btn-danger btn-sm">Clear Cart</button>
      </div>
    </div>
  </div>
</div>


<script>
  document.addEventListener('DOMContentLoaded', function() {
    const offcanvasCart = document.getElementById('offcanvasCart');
    const cartItemsList = document.getElementById('cart-items-list');
    const cartTotal = document.getElementById('cart-total');
    const clearCartBtn = document.getElementById('clear-cart-btn');

    // Load cart when offcanvas opens
    offcanvasCart.addEventListener('show.bs.offcanvas', function() {
      loadCartItems();
    });

    // Function to load and display cart
    function loadCartItems() {
      fetch('{{ route("cart.get") }}')
        .then(res => res.json())
        .then(cart => {
          cartItemsList.innerHTML = '';
          let total = 0;

          Object.values(cart).forEach(item => {
            const subtotal = item.qty * item.price;
            total += subtotal;

            const itemHtml = `
              <div class="d-flex mb-3">
                <img src="${item.image}" style="width: 50px; height: 50px; object-fit: cover;" class="me-2">
                <div>
                  <strong>${item.name}</strong><br>
                  <small>Qty: ${item.qty}</small><br>
                  <small>Price: $${item.price}</small>
                </div>
                <div class="ms-auto">
                  <strong>$${(subtotal).toFixed(2)}</strong>
                </div>
              </div>
            `;
            cartItemsList.insertAdjacentHTML('beforeend', itemHtml);
          });

          cartTotal.textContent = total.toFixed(2);
        });
    }

    // Handle "Clear Cart" button click
    clearCartBtn.addEventListener('click', function() {
      fetch('{{ route("cart.clear") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          }
        })
        .then(res => res.json())
        .then(res => {
          if (res.status === 'success') {
            cartItemsList.innerHTML = '';
            cartTotal.textContent = '0.00';

            const cartBadge = document.getElementById('cart-count');
            if (cartBadge) cartBadge.style.display = 'none';
          }
        });
    });
  });
</script>



<script>
  document.addEventListener('DOMContentLoaded', function() {

    const offcanvasCart = document.getElementById('offcanvasCart');
    const cartItemsList = document.getElementById('cart-items-list');
    const cartTotal = document.getElementById('cart-total');

    // Load cart items when offcanvas is about to be shown
    offcanvasCart.addEventListener('show.bs.offcanvas', function() {
      fetch('{{ route("cart.get") }}')
        .then(res => res.json())
        .then(cart => {
          cartItemsList.innerHTML = ''; // Clear previous
          let total = 0;

          Object.values(cart).forEach(item => {
            const subtotal = item.qty * item.price;
            total += subtotal;

            const itemHtml = `
              <div class="d-flex mb-3">
                <img src="${item.image}" style="width: 50px; height: 50px; object-fit: cover;" class="me-2">
                <div>
                  <strong>${item.name}</strong><br>
                  <small>Qty: ${item.qty}</small><br>
                  <small>Price: $${item.price}</small>
                </div>
                <div class="ms-auto">
                  <strong>$${(subtotal).toFixed(2)}</strong>
                </div>
              </div>
            `;
            cartItemsList.insertAdjacentHTML('beforeend', itemHtml);
          });

          cartTotal.textContent = total.toFixed(2);
        });
    });

  });
</script>