(function () {
    "use strict";

    // Bootstrap style validation feedback for forms marked with .needs-validation.
    var forms = document.querySelectorAll('.needs-validation');
    Array.prototype.slice.call(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    var registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function (e) {
            var password = registerForm.querySelector('input[name="password"]').value;
            if (password.length < 8) {
                e.preventDefault();
                alert('Password must be at least 8 characters.');
            }
        });
    }

    var reviewForm = document.getElementById('reviewForm');
    if (reviewForm) {
        reviewForm.addEventListener('submit', function (e) {
            e.preventDefault();

            var productId = reviewForm.getAttribute('data-product-id');
            var rating = reviewForm.querySelector('select[name="rating"]').value;
            var comment = reviewForm.querySelector('input[name="comment"]').value.trim();
            var message = document.getElementById('reviewMessage');

            if (!rating || !comment) {
                message.textContent = 'Please complete rating and comment.';
                message.className = 'small text-danger';
                return;
            }

            fetch('/mukiza-e-shopping/api/submit_review.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    product_id: Number(productId),
                    rating: Number(rating),
                    comment: comment
                })
            })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (!data.success) {
                        throw new Error(data.message || 'Failed to submit review.');
                    }

                    var list = document.getElementById('reviewsList');
                    var div = document.createElement('div');
                    div.className = 'border-top py-3';
                    div.innerHTML = '<p class="mb-1"><strong>' + data.review.name + '</strong> - ' + '★'.repeat(data.review.rating) + '</p>' +
                        '<p class="mb-0"></p>';
                    div.querySelector('p.mb-0').textContent = data.review.comment;
                    list.prepend(div);
                    reviewForm.reset();
                    message.textContent = data.message;
                    message.className = 'small text-success';
                })
                .catch(function (err) {
                    message.textContent = err.message;
                    message.className = 'small text-danger';
                });
        });
    }

    var orderForm = document.getElementById('orderForm');
    if (orderForm) {
        orderForm.addEventListener('submit', function (e) {
            e.preventDefault();

            var productId = Number(orderForm.getAttribute('data-product-id'));
            var quantity = Number(orderForm.querySelector('input[name="quantity"]').value);
            var shippingAddress = orderForm.querySelector('textarea[name="shipping_address"]').value.trim();
            var message = document.getElementById('orderMessage');

            if (!quantity || quantity < 1 || !shippingAddress) {
                message.textContent = 'Enter valid quantity and shipping address.';
                message.className = 'small text-danger';
                return;
            }

            fetch('/mukiza-e-shopping/api/place_order.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity,
                    shipping_address: shippingAddress
                })
            })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (!data.success) {
                        throw new Error(data.message || 'Order request failed.');
                    }
                    message.textContent = data.message;
                    message.className = 'small text-success';
                    orderForm.reset();
                    setTimeout(function () {
                        window.location.href = '/mukiza-e-shopping/customer/profile.php';
                    }, 1000);
                })
                .catch(function (err) {
                    message.textContent = err.message;
                    message.className = 'small text-danger';
                });
        });
    }
})();
