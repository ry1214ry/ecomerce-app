@extends('layouts.main')
@section('title', 'Products')

@section('content')
<!-- Toast Notification -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1055">
  <div id="addToCartToast" class="toast align-items-center text-white bg-success border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">✅ Product added to cart successfully!</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>

<style>
  .card-hover-effect {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .card-hover-effect:hover {
    transform: scale(1.03);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
  }

  .btn-outline-danger,
  .btn-outline-success {
    transition: background-color 0.2s ease, color 0.2s ease;
  }

  .btn-outline-danger:hover {
    background-color: #dc3545;
    color: white;
  }

  .btn-outline-success:hover {
    background-color: #198754;
    color: white;
  }

  .btn-warning:hover {
    background-color: #e0a800;
    color: white;
  }
</style>


<section class="py-5 mb-5">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="bootstrap-tabs product-tabs">
          <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active" id="nav-all" role="tabpanel" aria-labelledby="nav-all-tab">
              <div id="productGrid" class="product-grid row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-4">
                @foreach($products as $product)
                <div class="col">
                  <div class="card h-100 card-hover-effect position-relative overflow-hidden border-0 rounded-4 shadow-sm">
                    <figure class="m-0 p-3 d-flex justify-content-center align-items-center" style="height: 200px; background: #f8f9fa;">
                      <img src="{{ asset('storage/' . $product->image) }}" loading="lazy" class="img-fluid" alt="{{ $product->name }}" style="max-height: 180px; object-fit: contain;">
                    </figure>
                    <div class="card-body d-flex flex-column">
                      <h5 class="card-title text-truncate" title="{{ $product->name }}">{{ $product->name }}</h5>
                      <div class="mb-2 d-flex justify-content-between align-items-center">
                        <small class="text-muted">{{ $product->stock }} In Stock</small>
                        <div class="d-flex align-items-center">
                          <i class="fa fa-star text-warning me-1"></i>
                          <span class="fw-semibold text-warning">4.5</span>
                        </div>
                      </div>
                      <h6 class="text-primary fw-bold mb-3">${{ number_format($product->price, 2) }}</h6>
                      <div class="d-flex justify-content-between align-items-center mt-auto">
                        <div class="input-group input-group-sm" style="width: 120px;">
                          <button class="btn btn-outline-danger qty-minus" type="button">−</button>
                          <input type="number" class="form-control text-center qty-input" value="1" min="1" style="font-size: 0.75rem;">
                          <button class="btn btn-outline-success qty-plus" type="button">+</button>
                        </div>
                        <button
                          class="btn btn-warning btn-sm add-to-cart"
                          data-id="{{ $product->id }}"
                          data-name="{{ $product->name }}"
                          data-price="{{ number_format($product->price, 2, '.', '') }}"
                          data-image="{{ asset('storage/' . $product->image) }}">
                          🛒 Add to Cart
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')


<script>
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.add-to-cart').forEach(function(button) {
      button.addEventListener('click', function() {
        const card = button.closest('.card');
        const qtyInput = card.querySelector('.qty-input');
        const qty = parseInt(qtyInput.value);

        const data = {
          id: this.dataset.id,
          name: this.dataset.name,
          price: this.dataset.price,
          image: this.dataset.image,
          qty: qty,
          _token: '{{ csrf_token() }}'
        };

        fetch('{{ route("cart.add") }}', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': data._token
            },
            body: JSON.stringify(data)
          })
          .then(res => res.json())
          .then(res => {
            if (res.status === 'success') {
              loadCartCount();
              new bootstrap.Toast(document.getElementById('addToCartToast')).show();
            }
          });
      });
    });

    function loadCartCount() {
      fetch('{{ route("cart.get") }}')
        .then(res => res.json())
        .then(cart => {
          const count = Object.values(cart).reduce((total, item) => total + item.qty, 0);
          const badge = document.getElementById('cart-count');
          if (count > 0) {
            badge.textContent = count;
            badge.style.display = 'inline-block';
          } else {
            badge.style.display = 'none';
          }
        });
    }

    loadCartCount();
  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.qty-plus').forEach(btn => {
      btn.addEventListener('click', function() {
        const input = this.closest('.input-group').querySelector('.qty-input');
        input.value = parseInt(input.value) + 1;
      });
    });

    document.querySelectorAll('.qty-minus').forEach(btn => {
      btn.addEventListener('click', function() {
        const input = this.closest('.input-group').querySelector('.qty-input');
        if (parseInt(input.value) > 1) input.value = parseInt(input.value) - 1;
      });
    });
  });
</script>
@endpush