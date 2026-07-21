

<?php $__env->startSection('content'); ?>
<section class="py-5" style="background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%); min-height: 250px; display: flex; align-items: center;">
    <div class="container text-white">
        <div class="row">
            <div class="col-lg-8">
                <h1 class="mb-3" style="font-family: 'Playfair Display', serif; font-size: 3.5rem; font-weight: 700;">Order Confirmed</h1>
                <p class="fs-5">Your home delivery order is on its way. Sit back and relax.</p>
            </div>
        </div>
    </div>
</section>

<div class="py-5" style="background: #f8f9fa; min-height: 500px;">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-8">
                <div class="card p-4" style="border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08);">
                    <div class="card-body">
                        <h4 class="mb-4">Delivery Summary</h4>
                        <div class="mb-4 text-muted">Your order will arrive in approximately <strong><?php echo e($deliveryEstimate); ?> minutes.</strong></div>

                        <div class="list-group mb-4">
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

                        <div class="p-4 bg-white rounded-3" style="border: 1px solid #e6e6e6;">
                            <p class="mb-1"><strong>Delivery status:</strong> Assigned to a driver</p>
                            <p class="mb-0">Please keep your phone nearby and be ready to receive your order.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card p-4" style="border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08);">
                    <h5 class="mb-3">Next Steps</h5>
                    <p class="text-muted">Your order will arrive shortly. You can track it from the main menu.</p>
                    <a href="/" class="btn btn-primary w-100" style="border-radius: 8px;">Back to Menu</a>
                    <a href="<?php echo e(route('cart.index')); ?>" class="btn btn-outline-secondary w-100 mt-3" style="border-radius: 8px;">View Cart</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HP\Documents\Codex\2026-07-14\i-ah\sarab-php\sarab-laravel\resources\views/cart/delivery.blade.php ENDPATH**/ ?>