

<?php $__env->startSection('content'); ?>

<section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 250px; display: flex; align-items: center;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h1 class="text-white mb-3" style="font-family: 'Playfair Display', serif; font-size: 3.5rem; font-weight: 700;">Shopping Cart</h1>
                <p class="text-white-50 fs-5">
                    <a href="/" class="text-white-50" style="text-decoration: none;">Home</a>
                    <span class="mx-2">›</span>
                    <span class="text-white">Cart</span>
                </p>
            </div>
        </div>
    </div>
</section>

<div class="py-5" style="background: #f8f9fa; min-height: 500px;">
    <div class="container">
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if(count($cartItems) > 0): ?>
            <div class="row g-4">
                <!-- Cart Items -->
                <div class="col-lg-8">
                    <div class="card" style="border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.1); border-radius: 12px;">
                        <div class="card-header" style="background: #667eea; color: white; border-radius: 12px 12px 0 0;">
                            <h5 class="mb-0">Your Order Items (<?php echo e(count($cartItems)); ?>)</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr style="background: #f8f9fa; border-bottom: 2px solid #eee;">
                                            <th style="padding: 15px;">Product</th>
                                            <th style="padding: 15px; text-align: center;">Price</th>
                                            <th style="padding: 15px; text-align: center;">Quantity</th>
                                            <th style="padding: 15px; text-align: center;">Total</th>
                                            <th style="padding: 15px; text-align: center;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr style="border-bottom: 1px solid #eee;">
                                                <td style="padding: 15px; vertical-align: middle;">
                                                    <div class="d-flex gap-3 align-items-center">
                                                        <?php
                                                            $imgSrc = $item->image_path
                                                                ? asset('storage/' . $item->image_path)
                                                                : asset('img/menu/1.jpg');
                                                        ?>
                                                        <img src="<?php echo e($imgSrc); ?>" alt="<?php echo e($item->name); ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                                        <div>
                                                            <h6 class="mb-1"><?php echo e($item->name); ?></h6>
                                                            <small style="color: #999;"><?php echo e(optional($item->category)->name ?? 'Menu'); ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td style="padding: 15px; text-align: center; vertical-align: middle;">
                                                    <strong>$<?php echo e(number_format($item->price, 2)); ?></strong>
                                                </td>
                                                <td style="padding: 15px; text-align: center; vertical-align: middle;">
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <button type="button" class="btn btn-sm qty-change" data-item-id="<?php echo e($item->id); ?>" data-quantity="<?php echo e($item->quantity - 1); ?>" style="background: #f0f0f0; border: none; width: 30px; height: 30px; padding: 0;">
                                                            <i class="fas fa-minus"></i>
                                                        </button>
                                                        <input type="number" class="form-control qty-input" value="<?php echo e($item->quantity); ?>" min="1" style="width: 50px; text-align: center;" data-item-id="<?php echo e($item->id); ?>">
                                                        <button type="button" class="btn btn-sm qty-change" data-item-id="<?php echo e($item->id); ?>" data-quantity="<?php echo e($item->quantity + 1); ?>" style="background: #f0f0f0; border: none; width: 30px; height: 30px; padding: 0;">
                                                            <i class="fas fa-plus"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                                <td style="padding: 15px; text-align: center; vertical-align: middle;">
                                                    <strong style="color: #667eea;">$<?php echo e(number_format($item->total, 2)); ?></strong>
                                                </td>
                                                <td style="padding: 15px; text-align: center; vertical-align: middle;">
                                                    <form action="<?php echo e(route('cart.remove', $item->id)); ?>" method="POST" style="display: inline;">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('DELETE'); ?>
                                                        <button type="submit" class="btn btn-sm btn-danger" style="border-radius: 6px;">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="card" style="border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.1); border-radius: 12px; position: sticky; top: 20px;">
                        <div class="card-header" style="background: #667eea; color: white; border-radius: 12px 12px 0 0;">
                            <h5 class="mb-0">Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal:</span>
                                    <span>$<?php echo e(number_format($grandTotal, 2)); ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Shipping:</span>
                                    <span class="text-success">FREE</span>
                                </div>
                                <div class="d-flex justify-content-between mb-3" style="border-bottom: 2px solid #eee; padding-bottom: 10px;">
                                    <span>Tax (10%):</span>
                                    <span>$<?php echo e(number_format($grandTotal * 0.1, 2)); ?></span>
                                </div>
                                <div class="d-flex justify-content-between" style="font-size: 1.3rem; font-weight: 700;">
                                    <span>Grand Total:</span>
                                    <span style="color: #667eea;">$<?php echo e(number_format($grandTotal * 1.1, 2)); ?></span>
                                </div>
                            </div>

                            <a href="<?php echo e(route('checkout')); ?>" class="btn btn-lg w-100 mb-2" style="background: #667eea; color: white; border: none; border-radius: 8px; font-weight: 600; text-decoration: none;">
                                <i class="fas fa-credit-card me-2"></i> Proceed to Checkout
                            </a>

                            <a href="/" class="btn btn-lg w-100 mb-2" style="background: #f0f0f0; color: #667eea; border: none; border-radius: 8px; font-weight: 600; text-decoration: none;">
                                <i class="fas fa-arrow-left me-2"></i> Continue Shopping
                            </a>

                            <form action="<?php echo e(route('cart.clear')); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn btn-lg w-100" style="background: #fff; color: #f44336; border: 1px solid #f44336; border-radius: 8px; font-weight: 600;">
                                    <i class="fas fa-trash me-2"></i> Clear Cart
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <div style="font-size: 80px; color: #ddd; margin-bottom: 20px;">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h3 style="color: #666;">Your cart is empty</h3>
                <p style="color: #999; margin-bottom: 30px;">Browse our delicious menu and add items to your cart.</p>
                <a href="/" class="btn btn-lg" style="background: #667eea; color: white; border: none; border-radius: 8px; padding: 12px 40px; text-decoration: none; font-weight: 600;">
                    <i class="fas fa-arrow-left me-2"></i> Back to Menu
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<div id="cart-data" data-update-url-base="<?php echo e(url('/cart/update')); ?>"></div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var cartData = document.getElementById('cart-data');
        var updateUrlBase = cartData ? cartData.dataset.updateUrlBase : '';
        var csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '<?php echo e(csrf_token()); ?>';

        function performUpdate(itemId, quantity) {
            quantity = parseInt(quantity, 10);
            if (quantity <= 0) {
                if (confirm('Remove this item from cart?')) {
                    var removeForm = document.querySelector('form[action*="/cart/remove/' + itemId + '"]');
                    if (removeForm) {
                        removeForm.submit();
                    }
                }
                return;
            }

            fetch(updateUrlBase + '/' + itemId, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ quantity: quantity })
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                if (data.success) {
                    window.location.reload();
                } else {
                    alert(data.message || 'Could not update cart.');
                }
            })
            .catch(function(error) {
                console.error('Update cart error:', error);
            });
        }

        document.querySelectorAll('.qty-change').forEach(function(button) {
            button.addEventListener('click', function() {
                performUpdate(this.dataset.itemId, this.dataset.quantity);
            });
        });

        document.querySelectorAll('.qty-input').forEach(function(input) {
            input.addEventListener('change', function() {
                performUpdate(this.dataset.itemId, this.value);
            });
        });
    });
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HP\Documents\Codex\2026-07-14\i-ah\sarab-php\sarab-laravel\resources\views/cart/index.blade.php ENDPATH**/ ?>