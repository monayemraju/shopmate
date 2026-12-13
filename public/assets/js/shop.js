// প্রতিটা পেজে লাগে এমন ছোট ছোট ফাংশন

var csrf = document.querySelector('meta[name="csrf-token"]').content;

function showToast(message, type) {
  type = type || 'success';

  var box = document.getElementById('toastBox');
  if (!box) {
    box = document.createElement('div');
    box.id = 'toastBox';
    box.className = 'toast-container position-fixed bottom-0 end-0 p-3';
    document.body.appendChild(box);
  }

  var el = document.createElement('div');
  el.className = 'toast align-items-center text-bg-' + type + ' border-0';
  el.innerHTML = '<div class="d-flex">' +
    '<div class="toast-body">' + message + '</div>' +
    '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>' +
    '</div>';
  box.appendChild(el);

  var toast = new bootstrap.Toast(el, { delay: 2200 });
  toast.show();
  el.addEventListener('hidden.bs.toast', function () { el.remove(); });
}

// সার্ভারে ডেটা পাঠিয়ে JSON উত্তর আনে
function postJson(url, data) {
  return fetch(url, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-CSRF-TOKEN': csrf
    },
    body: JSON.stringify(data)
  }).then(function (res) {
    return res.json().then(function (body) {
      if (!res.ok) {
        throw new Error(body.message || 'Something went wrong');
      }
      return body;
    });
  });
}

function setBadge(selector, count) {
  document.querySelectorAll(selector).forEach(function (el) {
    el.textContent = count;
    el.classList.toggle('d-none', count === 0);
  });
}

function addToCart(id, qty, size, color) {
  return postJson('/cart/add', { product_id: id, qty: qty || 1, size: size, color: color })
    .then(function (data) {
      setBadge('.cart-count', data.count);
      showToast('<i class="bi bi-check-circle me-1"></i> ' + data.message);
      return true;
    })
    .catch(function (err) {
      showToast(err.message, 'danger');
      return false;
    });
}

function toggleWishlist(id, btn) {
  postJson('/wishlist/toggle', { product_id: id })
    .then(function (data) {
      // উইশলিস্ট পেজে হার্ট চাপলে কার্ডটা সরিয়ে দিতে পেজ আবার লোড হবে
      if (document.getElementById('wishlistGrid')) {
        location.reload();
        return;
      }

      setBadge('.wish-count', data.count);

      if (btn) {
        btn.classList.toggle('is-active', data.added);
        btn.innerHTML = data.added ? '<i class="bi bi-heart-fill"></i>' : '<i class="bi bi-heart"></i>';
      }

      showToast(data.message, data.added ? 'success' : 'secondary');
    })
    .catch(function (err) {
      showToast(err.message, 'danger');
    });
}
