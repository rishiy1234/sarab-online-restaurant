

<?php $__env->startSection('content'); ?>
<section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 250px; display: flex; align-items: center;">
    <div class="container text-white">
        <div class="row">
            <div class="col-lg-8">
                <h1 class="mb-3" style="font-family: 'Playfair Display', serif; font-size: 3.5rem; font-weight: 700;">Checkout Options</h1>
                <p class="fs-5">Choose how you'd like to receive your order.</p>
            </div>
        </div>
    </div>
</section>

<div class="py-5" style="background: #f8f9fa; min-height: 500px;">
    <div class="container">
        <div class="row mb-4 justify-content-center">
            <div class="col-lg-10">
                <?php if(session('error')): ?>
                    <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
                <?php endif; ?>
                <div class="card p-4" style="border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08);">
                    <h4 class="mb-3">Order Summary</h4>
                    <?php if($isEmpty): ?>
                        <div class="alert alert-warning mb-0">
                            Your cart is empty. Add items first, then choose a checkout option.
                        </div>
                    <?php else: ?>
                        <div class="list-group">
                            <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?php echo e($item->name); ?></strong>
                                        <div class="text-muted">Qty: <?php echo e($item->quantity); ?></div>
                                    </div>
                                    <span>$<?php echo e(number_format($item->total, 2)); ?></span>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-lg-5">
                <div class="card p-4" style="border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08);">
                    <div class="card-body text-center">
                        <h3 class="mb-3">Home Delivery</h3>
                        <p class="text-muted">Get your order delivered to your address. We'll bring it to you soon.</p>
                        <a href="<?php echo e($isEmpty ? '#' : route('checkout.delivery')); ?>" class="btn btn-lg w-100 btn-primary<?php echo e($isEmpty ? ' disabled' : ''); ?>" style="border-radius: 8px;" <?php echo e($isEmpty ? 'aria-disabled="true" tabindex="-1"' : ''); ?>>Continue to Delivery Details</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card p-4" style="border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08);">
                    <div class="card-body text-center">
                        <h3 class="mb-3">Take Away</h3>
                        <p class="text-muted">Pick up your order from the counter. We'll have it ready for you.</p>
                        <a href="<?php echo e($isEmpty ? '#' : route('checkout.takeaway')); ?>" class="btn btn-lg w-100 btn-light text-primary<?php echo e($isEmpty ? ' disabled' : ''); ?>" style="border-radius: 8px;" <?php echo e($isEmpty ? 'aria-disabled="true" tabindex="-1"' : ''); ?>>Pick Up at Counter</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="<?php echo e(route('cart.index')); ?>" class="btn btn-outline-secondary btn-lg" style="border-radius: 8px;">Back to Cart</a>
            <a href="/" class="btn btn-outline-primary btn-lg" style="border-radius: 8px;">Back to Menu</a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\projects\sarab-laravel\resources\views/cart/checkout.blade.php ENDPATH**/ ?>