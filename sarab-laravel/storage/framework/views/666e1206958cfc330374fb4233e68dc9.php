<?php $__env->startSection('content'); ?>
<section class="auth-section d-flex align-items-center justify-content-center" style="background: url('<?php echo e(asset('img/banner-img.jpg')); ?>') no-repeat center center/cover; min-height: 85vh; padding: 60px 0; position: relative;">
    <!-- Dark glass overlay -->
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.65); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); z-index: 1;"></div>
    
    <div class="container" style="position: relative; z-index: 2;">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-lg text-white" style="border-radius: 20px; background: rgba(26, 26, 26, 0.8); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.1);">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--secondary)); box-shadow: 0 4px 15px rgba(232, 40, 26, 0.45);">
                                <i class="fas fa-utensils text-white" style="font-size: 1.5rem;"></i>
                            </div>
                            <h3 class="mb-1 text-white" style="font-family: 'Playfair Display', serif; font-weight: 900; letter-spacing: 0.5px;">Sarab Restaurant</h3>
                            <p class="text-white-50 small mb-0">Enter your credentials to log in</p>
                        </div>

                        <!-- Session Status -->
                        <?php if(session('status')): ?>
                            <div class="alert alert-success border-0 mb-4 text-center small" role="alert" style="background: rgba(45, 106, 79, 0.2); color: #8ce9c5; border-radius: 8px;">
                                <?php echo e(session('status')); ?>

                            </div>
                        <?php endif; ?>

                        <!-- Validation Errors -->
                        <?php if($errors->any()): ?>
                            <div class="alert alert-danger border-0 mb-4 small" style="background: rgba(232, 40, 26, 0.2); color: #ff9b94; border-radius: 8px;">
                                <ul class="mb-0 ps-3">
                                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><?php echo e($error); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="<?php echo e(route('login')); ?>">
                            <?php echo csrf_field(); ?>

                            <!-- Email Address -->
                            <div class="mb-4">
                                <label for="email" class="form-label text-white-50 small" style="font-weight: 500;"><i class="fas fa-envelope me-2" style="color: var(--secondary);"></i>Email Address</label>
                                <input type="email" id="email" class="form-control form-control-lg text-white border-0" name="email" value="<?php echo e(old('email')); ?>" required autofocus placeholder="name@example.com" style="background: rgba(255, 255, 255, 0.08); border-radius: 10px; font-size: 0.95rem; padding: 12px 16px; transition: 0.3s;">
                            </div>

                            <!-- Password -->
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label for="password" class="form-label mb-0 text-white-50 small" style="font-weight: 500;"><i class="fas fa-lock me-2" style="color: var(--secondary);"></i>Password</label>
                                    <?php if(Route::has('password.request')): ?>
                                        <a class="small text-decoration-none" href="<?php echo e(route('password.request')); ?>" style="color: var(--secondary); font-weight: 500;">Forgot Password?</a>
                                    <?php endif; ?>
                                </div>
                                <input type="password" id="password" class="form-control form-control-lg text-white border-0" name="password" required placeholder="••••••••" style="background: rgba(255, 255, 255, 0.08); border-radius: 10px; font-size: 0.95rem; padding: 12px 16px; transition: 0.3s;">
                            </div>

                            <!-- Remember Me -->
                            <div class="mb-4 form-check">
                                <input id="remember_me" type="checkbox" class="form-check-input" name="remember" style="background-color: rgba(255, 255, 255, 0.08); border-color: rgba(255, 255, 255, 0.2); cursor: pointer;">
                                <label class="form-check-label text-white-50 small" for="remember_me" style="cursor: pointer; user-select: none;">Keep me signed in</label>
                            </div>

                            <button type="submit" class="btn btn-lg w-100 text-white nav-cta" style="background: linear-gradient(135deg, var(--primary), #c01e12); box-shadow: 0 4px 15px rgba(232, 40, 26, 0.4); border: none; padding: 12px 24px; border-radius: 10px; font-weight: 600; font-size: 1rem; transition: 0.3s;">
                                <i class="fas fa-sign-in-alt me-2"></i>Log In
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <p class="text-white-50 mb-0 small">Don't have an account? <a href="<?php echo e(route('register')); ?>" style="color: var(--secondary); font-weight: 600; text-decoration: none;">Create One Here</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .auth-section input:focus {
        background: rgba(255, 255, 255, 0.12) !important;
        box-shadow: 0 0 0 0.25rem rgba(246, 166, 35, 0.25) !important;
        color: #fff !important;
    }
    .auth-section input::placeholder {
        color: rgba(255, 255, 255, 0.4) !important;
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HP\Documents\Codex\2026-07-14\i-ah\sarab-php\sarab-laravel\resources\views/auth/login.blade.php ENDPATH**/ ?>