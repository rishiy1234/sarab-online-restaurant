      <div id="topbar">
         <div class="container">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
               <div class="top-contact d-flex flex-wrap">
                  <span><i class="fas fa-phone-alt"></i>+1 (800) 123-4567</span>
                  <span><i class="fas fa-envelope"></i>hello@sarabfood.com</span>
                  <span><i class="fas fa-map-marker-alt"></i>42 Flavor Street, NY</span>
               </div>
               <div class="d-flex align-items-center gap-3">
                  <span class="ttag"><i class="fas fa-fire me-1"></i>Free Delivery Today!</span>
                  <div class="tsoc">
                     <a href="#"><i class="fab fa-facebook-f"></i></a>
                     <a href="#"><i class="fab fa-instagram"></i></a>
                     <a href="#"><i class="fab fa-tiktok"></i></a>
                     <a href="#"><i class="fab fa-youtube"></i></a>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- ============================================================
         NAVBAR
         ============================================================ -->
      <nav class="navbar navbar-expand-lg" id="nav">
         <div class="container">
            <a class="navbar-brand" href="<?php echo e(url('/')); ?>">
               <div class="blogo">
                  <div class="bico"><i class="fas fa-utensils"></i></div>
                  <div>
                     <div class="bname">Sar<span>ab</span></div>
                     <div class="bsub">Fast Food & Restaurant</div>
                  </div>
               </div>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
            <i class="fas fa-bars" style="color:var(--primary);font-size:1.35rem;"></i>
            </button>
            <div class="collapse navbar-collapse" id="navmenu">
               <ul class="navbar-nav mx-auto">
                  <li class="nav-item"><a class="nav-link active" href="<?php echo e(url('/#hero')); ?>">Home</a></li>
                  <li class="nav-item"><a class="nav-link" href="<?php echo e(url('/#about')); ?>">About</a></li>
                  <li class="nav-item"><a class="nav-link" href="<?php echo e(url('/#menu')); ?>">Menu</a></li>
                  <li class="nav-item"><a class="nav-link" href="<?php echo e(url('/#chefs')); ?>">Chefs</a></li>
                  <li class="nav-item"><a class="nav-link" href="<?php echo e(url('/#reservation')); ?>">Reservation</a></li>
                  <li class="nav-item"><a class="nav-link" href="<?php echo e(url('/#testimonials')); ?>">Reviews</a></li>
                  <li class="nav-item"><a class="nav-link" href="<?php echo e(url('/#contact-section')); ?>">Contact</a></li>
               </ul>
               <div class="d-flex align-items-center gap-1">
                  <!-- FIX 1: Search button -->
                  <button id="navSearchBtn" title="Search"><i class="fas fa-search"></i></button>
                  <a href="<?php echo e(url('/#menu')); ?>" class="nav-link nav-cta"><i class="fas fa-shopping-bag me-1"></i>Order Now</a>
                  <a href="<?php echo e(route('cart.index')); ?>" class="nav-link position-relative" title="Cart">
                     <i class="fas fa-shopping-cart"></i>
                     <?php ($cartCount = collect(session('cart', []))->sum()); ?>
                     <?php if($cartCount > 0): ?>
                        <span class="badge rounded-pill bg-danger position-absolute" style="top:-4px; right:-8px; font-size:.6rem;"><?php echo e($cartCount); ?></span>
                     <?php endif; ?>
                  </a>
                  <?php if(auth()->guard()->check()): ?>
                     <a href="<?php echo e(route('orders.index')); ?>" class="nav-link" title="My Orders"><i class="fas fa-receipt"></i></a>
                     <a href="<?php echo e(route('dashboard')); ?>" class="nav-link nav-cta" style="background: linear-gradient(135deg, var(--secondary), #d97706);"><i class="fas fa-user-shield me-1"></i>Dashboard</a>
                     <form method="POST" action="<?php echo e(route('logout')); ?>" class="d-inline m-0">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="nav-link nav-cta" style="background: linear-gradient(135deg, #4b5563, #1f2937); box-shadow: 0 4px 15px rgba(0,0,0,0.15); border: none; cursor: pointer;"><i class="fas fa-sign-out-alt me-1"></i>Logout</button>
                     </form>
                  <?php else: ?>
                     <a href="<?php echo e(route('login')); ?>" class="nav-link nav-cta"><i class="fas fa-sign-in-alt me-1"></i>Login</a>
                     <a href="<?php echo e(route('register')); ?>" class="nav-link nav-cta" style="background: linear-gradient(135deg, var(--secondary), #d97706); box-shadow: 0 4px 15px rgba(246, 166, 35, 0.3);"><i class="fas fa-user-plus me-1"></i>Sign Up</a>
                  <?php endif; ?>
               </div>
            </div>
         </div>
      </nav>
      <!-- ============================================================
         FIX 1 � SEARCH OVERLAY POPUP
         ============================================================ -->
      <div id="searchOv">
         <button class="sovclose" id="searchClose"><i class="fas fa-times"></i></button>
         <div class="sovbox">
            <h4>What are you craving today?</h4>
            <div class="sovinput">
               <input type="text" id="searchInput" placeholder="Search burgers, pizza, chicken..." autocomplete="off"/>
               <button><i class="fas fa-search"></i></button>
            </div>
            <!-- Categories inside search box -->
            <div class="sovcats">
               <div class="sovcat active" data-cat="all">
                  <img src="img/menu/1.jpg" alt=""/>All Items
               </div>
               <div class="sovcat" data-cat="burgers">
                  <img src="img/menu/1.jpg" alt=""/>Burgers
               </div>
               <div class="sovcat" data-cat="pizza">
                  <img src="img/menu/2.jpg" alt=""/>Pizza
               </div>
               <div class="sovcat" data-cat="chicken">
                  <img src="img/menu/3.jpg" alt=""/>Chicken
               </div>
               <div class="sovcat" data-cat="wraps">
                  <img src="img/menu/4.jpg" alt=""/>Wraps
               </div>
               <div class="sovcat" data-cat="pasta">
                  <img src="img/menu/5.jpg" alt=""/>Pasta
               </div>
               <div class="sovcat" data-cat="desserts">
                  <img src="img/menu/6.jpg" alt=""/>Desserts
               </div>
            </div>
            <div class="sovtrend">
               <p><i class="fas fa-fire me-1" style="color:var(--secondary);"></i>Trending Searches</p>
               <span class="ttag">Smash Burger</span>
               <span class="ttag">Nashville Chicken</span>
               <span class="ttag">Truffle Pizza</span>
               <span class="ttag">Lava Cake</span>
               <span class="ttag">Loaded Fries</span>
               <span class="ttag">Mango Shake</span>
            </div>
         </div>
      </div>
      <!-- ============================================================
         HERO
<?php /**PATH C:\projects\sarab-laravel\resources\views/layouts/navbar.blade.php ENDPATH**/ ?>