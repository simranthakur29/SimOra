/**
 * SimOra Frontend Interactions
 */
document.addEventListener('DOMContentLoaded', () => {
  // Mobile sidebar toggle
  const toggleBtn = document.getElementById('simSidebarToggle');
  const sidebar = document.getElementById('simSidebar');
  if (toggleBtn && sidebar) {
    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('open');
    });
  }

  // AJAX Add to Cart
  document.querySelectorAll('.js-add-to-cart').forEach((btn) => {
    btn.addEventListener('click', async (e) => {
      e.preventDefault();
      const productId = btn.dataset.productId;
      const qtyInput = document.getElementById('productQty');
      const quantity = qtyInput ? parseInt(qtyInput.value, 10) || 1 : 1;
      const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

      try {
        const res = await fetch('/cart/add', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrf,
          },
          body: new URLSearchParams({ product_id: productId, quantity }),
        });
        const data = await res.json();
        if (data.success) {
          const badge = document.getElementById('cartBadgeCount');
          if (badge) badge.textContent = data.cart_count;
          if (window.Swal) {
            Swal.fire({
              toast: true,
              position: 'top-end',
              icon: 'success',
              title: data.message || 'Added to cart',
              showConfirmButton: false,
              timer: 2000,
            });
          }
        } else if (window.Swal) {
          Swal.fire({ icon: 'error', title: 'Oops', text: data.message || 'Could not add item.' });
        }
      } catch (err) {
        console.error(err);
      }
    });
  });

  // AJAX Wishlist Toggle
  document.querySelectorAll('.js-toggle-wishlist').forEach((btn) => {
    btn.addEventListener('click', async (e) => {
      e.preventDefault();
      const productId = btn.dataset.productId;
      const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
      try {
        const res = await fetch('/wishlist/toggle', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrf,
          },
          body: new URLSearchParams({ product_id: productId }),
        });
        const data = await res.json();
        if (data.redirect) {
          window.location.href = data.redirect;
          return;
        }
        if (data.success) {
          btn.classList.toggle('active', data.in_wishlist);
          const icon = btn.querySelector('i');
          if (icon) {
            icon.className = data.in_wishlist ? 'fa-solid fa-heart' : 'fa-regular fa-heart';
          }
        }
      } catch (err) {
        console.error(err);
      }
    });
  });
});
