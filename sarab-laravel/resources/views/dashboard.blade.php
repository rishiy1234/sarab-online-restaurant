@extends('layouts.master')

@section('content')
<section style="background: var(--light); min-height: 80vh; padding: 60px 0;">
    <div class="container">

        {{-- ========================================================
             WELCOME HEADER
             ======================================================== --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 p-4" style="border-radius: 16px; background: linear-gradient(135deg, var(--primary), var(--secondary)); box-shadow: var(--shadow);">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:58px; height:58px; border-radius:50%; background:rgba(255,255,255,.2); display:flex; align-items:center; justify-content:center; color:#fff; font-size:1.5rem; font-weight:700; border:2px solid rgba(255,255,255,.4);">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div>
                                <h2 class="mb-1 text-white" style="font-family:'Playfair Display',serif; font-weight:700;">Welcome, {{ Auth::user()->name }}!</h2>
                                <p class="mb-0 text-white-50 small">
                                    @if($isAdmin)
                                        <i class="fas fa-shield-alt me-1"></i> Admin &mdash; Full inventory access
                                    @else
                                        Manage your account details below
                                    @endif
                                </p>
                            </div>
                        </div>
                        @if($isAdmin)
                            <span class="badge text-dark px-3 py-2" style="background:#fff; border-radius:20px; font-weight:600; font-size:.82rem;"><i class="fas fa-crown me-1 text-warning"></i> Administrator</span>
                        @else
                            <span class="badge text-dark px-3 py-2" style="background:#fff; border-radius:20px; font-weight:600; font-size:.82rem;"><i class="fas fa-calendar-alt me-1 text-warning"></i> Since {{ Auth::user()->created_at->format('M Y') }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- ========================================================
             ADMIN TABS (only shown to admin)
             ======================================================== --}}
        @if($isAdmin)
            <ul class="nav nav-tabs mb-4 border-0 gap-2" id="adminTabs" role="tablist" style="border-bottom:2px solid #eee !important;">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-semibold px-4 py-2" id="inventory-tab" data-bs-toggle="tab" data-bs-target="#inventoryPanel" type="button" style="border-radius:8px 8px 0 0; color:var(--primary); border-color:#eee #eee #fff;">
                        <i class="fas fa-boxes me-2"></i>Inventory
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold px-4 py-2" id="orders-tab-btn" data-bs-toggle="tab" data-bs-target="#ordersPanel" type="button" style="border-radius:8px 8px 0 0;">
                        <i class="fas fa-receipt me-2"></i>Orders
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold px-4 py-2" id="profile-tab-btn" data-bs-toggle="tab" data-bs-target="#profilePanel" type="button" style="border-radius:8px 8px 0 0;">
                        <i class="fas fa-user-edit me-2"></i>My Profile
                    </button>
                </li>
            </ul>
        @endif

        {{-- ========================================================
             TAB CONTENT WRAPPER
             ======================================================== --}}
        <div class="tab-content" id="adminTabsContent">

            {{-- ===================================================
                 TAB 1: INVENTORY (Admin only)
                 =================================================== --}}
            <div class="tab-pane fade {{ $isAdmin ? 'show active' : '' }}" id="inventoryPanel" role="tabpanel">
                @if($isAdmin)
                <div class="row g-4">

                    {{-- Add New Item Card --}}
                    <div class="col-lg-5">
                        <div class="card border-0 shadow-sm h-100" style="border-radius:16px; box-shadow:var(--shadow) !important;">
                            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                                <h4 style="font-family:'Playfair Display',serif; font-weight:700;"><i class="fas fa-plus-circle me-2 text-danger"></i>Add New Menu Item</h4>
                                <p class="text-muted small mb-0">Fill in the details to add a new item to the menu.</p>
                            </div>
                            <div class="card-body p-4">
                                @if(session('inventory_success'))
                                    <div class="alert border-0 mb-3 small" style="background:rgba(45,106,79,.1); color:var(--green); border-radius:8px;">
                                        <i class="fas fa-check-circle me-1"></i> {{ session('inventory_success') }}
                                    </div>
                                @endif
                                @if($errors->any())
                                    <div class="alert border-0 mb-3 small" style="background:rgba(232,40,26,.1); color:var(--primary); border-radius:8px;">
                                        <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('menu-items.store') }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="form-label small fw-semibold">Item Name <span class="text-danger">*</span></label>
                                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="e.g. Spicy Chicken Burger" style="border-radius:8px;">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small fw-semibold">Category <span class="text-danger">*</span></label>
                                            <select name="category_id" class="form-select" required style="border-radius:8px;">
                                                <option value="">-- Select Category --</option>
                                                @foreach($categories as $cat)
                                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small fw-semibold">Description</label>
                                            <textarea name="description" class="form-control" rows="2" placeholder="Short description..." style="border-radius:8px; resize:none;">{{ old('description') }}</textarea>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label small fw-semibold">Price ($) <span class="text-danger">*</span></label>
                                            <input type="number" name="price" step="0.01" min="0" class="form-control" value="{{ old('price') }}" required placeholder="12.99" style="border-radius:8px;">
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label small fw-semibold">Old Price ($)</label>
                                            <input type="number" name="compare_at_price" step="0.01" min="0" class="form-control" value="{{ old('compare_at_price') }}" placeholder="16.99" style="border-radius:8px;">
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label small fw-semibold">Calories</label>
                                            <input type="number" name="calories" min="0" class="form-control" value="{{ old('calories') }}" placeholder="620" style="border-radius:8px;">
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label small fw-semibold">Prep. Time (mins)</label>
                                            <input type="number" name="preparation_minutes" min="0" class="form-control" value="{{ old('preparation_minutes') }}" placeholder="12" style="border-radius:8px;">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small fw-semibold">Item Image</label>
                                            <input type="file" name="image" class="form-control" accept="image/*" style="border-radius:8px;">
                                        </div>
                                        <div class="col-12">
                                            <div class="d-flex flex-wrap gap-3">
                                                <div class="form-check">
                                                    <input type="checkbox" name="is_featured" value="1" class="form-check-input" id="is_featured" {{ old('is_featured') ? 'checked' : '' }}>
                                                    <label class="form-check-label small" for="is_featured"><i class="fas fa-star text-warning me-1"></i>Featured</label>
                                                </div>
                                                <div class="form-check">
                                                    <input type="checkbox" name="is_vegetarian" value="1" class="form-check-input" id="is_veg" {{ old('is_vegetarian') ? 'checked' : '' }}>
                                                    <label class="form-check-label small" for="is_veg"><i class="fas fa-leaf text-success me-1"></i>Vegetarian</label>
                                                </div>
                                                <div class="form-check">
                                                    <input type="checkbox" name="is_spicy" value="1" class="form-check-input" id="is_spicy" {{ old('is_spicy') ? 'checked' : '' }}>
                                                    <label class="form-check-label small" for="is_spicy"><i class="fas fa-pepper-hot text-danger me-1"></i>Spicy</label>
                                                </div>
                                                <div class="form-check">
                                                    <input type="checkbox" name="is_available" value="1" class="form-check-input" id="is_avail" checked>
                                                    <label class="form-check-label small" for="is_avail"><i class="fas fa-check-circle text-primary me-1"></i>Available</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 mt-2">
                                            <button type="submit" class="btn text-white w-100" style="background:linear-gradient(135deg,var(--primary),#c01e12); border:none; padding:11px; border-radius:8px; font-weight:600;">
                                                <i class="fas fa-plus me-2"></i>Add to Menu
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- Inventory Table --}}
                    <div class="col-lg-7">
                        <div class="card border-0 shadow-sm" style="border-radius:16px; box-shadow:var(--shadow) !important;">
                            <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex align-items-center justify-content-between">
                                <div>
                                    <h4 style="font-family:'Playfair Display',serif; font-weight:700;"><i class="fas fa-clipboard-list me-2 text-warning"></i>Menu Inventory</h4>
                                    <p class="text-muted small mb-0">{{ $menuItems->count() }} items total</p>
                                </div>
                            </div>
                            <div class="card-body p-3">
                                <div style="max-height:600px; overflow-y:auto;">
                                    @forelse($menuItems as $item)
                                        <div class="card border-0 mb-2 p-3 d-flex flex-row align-items-center gap-3" style="border-radius:10px; background:#f9f9f9; transition:0.2s;">
                                            {{-- Item Image --}}
                                            <div style="width:52px; height:52px; border-radius:8px; overflow:hidden; flex-shrink:0; background:#eee;">
                                                @if($item->image_path)
                                                    <img src="{{ asset('storage/'.$item->image_path) }}" style="width:100%; height:100%; object-fit:cover;" alt="{{ $item->name }}">
                                                @else
                                                    <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:#ccc;font-size:1.4rem;"><i class="fas fa-utensils"></i></div>
                                                @endif
                                            </div>
                                            {{-- Item Details --}}
                                            <div class="flex-grow-1 min-w-0">
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <span class="fw-semibold text-dark" style="font-size:.9rem;">{{ $item->name }}</span>
                                                    @if($item->is_featured)<span class="badge" style="background:rgba(246,166,35,.15);color:#c67d0a;font-size:.65rem;"><i class="fas fa-star me-1"></i>Featured</span>@endif
                                                    @if(!$item->is_available)<span class="badge" style="background:rgba(232,40,26,.1);color:var(--primary);font-size:.65rem;">Unavailable</span>@endif
                                                </div>
                                                <div class="d-flex align-items-center gap-3">
                                                    <span class="badge" style="background:rgba(232,40,26,.1);color:var(--primary);font-size:.7rem;">{{ optional($item->category)->name ?? 'Uncategorized' }}</span>
                                                    <span style="font-weight:700;color:var(--primary);font-size:.9rem;">${{ number_format($item->price, 2) }}</span>
                                                    @if($item->compare_at_price)<span style="text-decoration:line-through;color:#bbb;font-size:.78rem;">${{ number_format($item->compare_at_price, 2) }}</span>@endif
                                                </div>
                                            </div>
                                            {{-- Actions --}}
                                            <div class="d-flex gap-1 flex-shrink-0">
                                                <button type="button" class="btn btn-sm btn-outline-secondary edit-item-button" style="border-radius:6px; padding:4px 8px; font-size:.8rem;" data-item='@json($item)'>
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form method="POST" action="{{ route('menu-items.destroy', $item) }}" onsubmit="return confirm('Delete {{ addslashes($item->name) }}?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius:6px; padding:4px 8px; font-size:.8rem;">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center py-5 text-muted">
                                            <div style="font-size:3rem; margin-bottom:12px;"><i class="fas fa-box-open"></i></div>
                                            <p class="mb-0">No menu items yet. Add your first item!</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            {{-- ===================================================
                 ORDERS TAB (Admin only)
                 =================================================== --}}
            <div class="tab-pane fade" id="ordersPanel" role="tabpanel">
                @if($isAdmin)
                <div class="card border-0 shadow-sm" style="border-radius:16px; box-shadow:var(--shadow) !important;">
                    <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                        <h4 style="font-family:'Playfair Display',serif; font-weight:700;"><i class="fas fa-receipt me-2 text-primary"></i>Recent Orders</h4>
                        <p class="text-muted small mb-0">{{ $orders->count() }} most recent orders</p>
                    </div>
                    <div class="card-body p-3">
                        @if(session('inventory_success'))
                            <div class="alert border-0 mb-3 small" style="background:rgba(45,106,79,.1); color:var(--green); border-radius:8px;">
                                <i class="fas fa-check-circle me-1"></i> {{ session('inventory_success') }}
                            </div>
                        @endif
                        <div class="table-responsive" style="max-height:600px; overflow-y:auto;">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr style="background:#f9f9f9;">
                                        <th class="small">Order #</th>
                                        <th class="small">Customer</th>
                                        <th class="small">Type</th>
                                        <th class="small">Items</th>
                                        <th class="small">Total</th>
                                        <th class="small">Payment</th>
                                        <th class="small">Status</th>
                                        <th class="small"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($orders as $order)
                                        <tr>
                                            <td class="small"><a href="{{ route('orders.show', $order) }}">{{ $order->order_number }}</a></td>
                                            <td class="small">{{ $order->customer_name }}</td>
                                            <td class="small">{{ ucfirst($order->fulfillment_type) }}</td>
                                            <td class="small">{{ $order->items->count() }}</td>
                                            <td class="small fw-semibold">${{ number_format($order->grand_total, 2) }}</td>
                                            <td class="small">
                                                <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($order->payment_status) }}</span>
                                            </td>
                                            <td class="small">
                                                <form method="POST" action="{{ route('orders.update-status', $order) }}" class="d-flex align-items-center gap-1">
                                                    @csrf @method('PUT')
                                                    <select name="status" class="form-select form-select-sm" style="width:auto; border-radius:6px;" onchange="this.form.submit()">
                                                        @foreach(\App\Models\Order::STATUSES as $s)
                                                            <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                                        @endforeach
                                                    </select>
                                                </form>
                                            </td>
                                            <td class="small"><a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-secondary" style="border-radius:6px;"><i class="fas fa-eye"></i></a></td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="8" class="text-center text-muted py-4">No orders yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            {{-- ===================================================
                 TAB 2 / DEFAULT PROFILE PANEL
                 =================================================== --}}
            <div class="tab-pane fade {{ !$isAdmin ? 'show active' : '' }}" id="profilePanel" role="tabpanel">
                <div class="row g-4">
                    {{-- Profile Info --}}
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm" style="border-radius:16px; box-shadow:var(--shadow) !important;">
                            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                                <h4 style="font-family:'Playfair Display',serif; font-weight:700;"><i class="fas fa-user-edit me-2 text-danger"></i>Profile Information</h4>
                                <p class="text-muted small mb-0">Update your account name and email address.</p>
                            </div>
                            <div class="card-body p-4 p-md-5">
                                @if(session('status') === 'profile-updated')
                                    <div class="alert border-0 mb-4 small" style="background:rgba(45,106,79,.1); color:var(--green); border-radius:8px;">
                                        <i class="fas fa-check-circle me-1"></i> Profile updated successfully!
                                    </div>
                                @endif
                                <form method="POST" action="{{ route('profile.update') }}">
                                    @csrf @method('patch')
                                    <div class="mb-4">
                                        <label for="profile_name" class="form-label fw-semibold" style="font-size:.9rem;">Full Name</label>
                                        <input type="text" id="profile_name" class="form-control form-control-lg" name="name" value="{{ old('name', Auth::user()->name) }}" required style="border-radius:8px; border-color:#eee; font-size:.95rem; padding:12px 16px;">
                                    </div>
                                    <div class="mb-4">
                                        <label for="profile_email" class="form-label fw-semibold" style="font-size:.9rem;">Email Address</label>
                                        <input type="email" id="profile_email" class="form-control form-control-lg" name="email" value="{{ old('email', Auth::user()->email) }}" required style="border-radius:8px; border-color:#eee; font-size:.95rem; padding:12px 16px;">
                                    </div>
                                    <button type="submit" class="btn text-white w-100" style="background:linear-gradient(135deg,var(--primary),#c01e12); box-shadow:0 4px 15px rgba(232,40,26,.3); border:none; padding:12px; border-radius:8px; font-weight:600;">
                                        <i class="fas fa-save me-2"></i>Save Changes
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- Change Password --}}
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm" style="border-radius:16px; box-shadow:var(--shadow) !important;">
                            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                                <h4 style="font-family:'Playfair Display',serif; font-weight:700;"><i class="fas fa-key me-2 text-warning"></i>Change Password</h4>
                                <p class="text-muted small mb-0">Keep your account secure with a strong password.</p>
                            </div>
                            <div class="card-body p-4 p-md-5">
                                @if(session('status') === 'password-updated')
                                    <div class="alert border-0 mb-4 small" style="background:rgba(45,106,79,.1); color:var(--green); border-radius:8px;">
                                        <i class="fas fa-check-circle me-1"></i> Password updated!
                                    </div>
                                @endif
                                @if($errors->updatePassword->any())
                                    <div class="alert border-0 mb-4 small" style="background:rgba(232,40,26,.1); color:var(--primary); border-radius:8px;">
                                        <ul class="mb-0 ps-3">@foreach($errors->updatePassword->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                                    </div>
                                @endif
                                <form method="POST" action="{{ route('password.update') }}">
                                    @csrf @method('put')
                                    <div class="mb-4">
                                        <label for="current_pw" class="form-label fw-semibold" style="font-size:.9rem;">Current Password</label>
                                        <input type="password" id="current_pw" class="form-control form-control-lg" name="current_password" required placeholder="••••••••" style="border-radius:8px; border-color:#eee; font-size:.95rem; padding:12px 16px;">
                                    </div>
                                    <div class="mb-4">
                                        <label for="new_pw" class="form-label fw-semibold" style="font-size:.9rem;">New Password</label>
                                        <input type="password" id="new_pw" class="form-control form-control-lg" name="password" required placeholder="••••••••" style="border-radius:8px; border-color:#eee; font-size:.95rem; padding:12px 16px;">
                                    </div>
                                    <div class="mb-4">
                                        <label for="confirm_pw" class="form-label fw-semibold" style="font-size:.9rem;">Confirm New Password</label>
                                        <input type="password" id="confirm_pw" class="form-control form-control-lg" name="password_confirmation" required placeholder="••••••••" style="border-radius:8px; border-color:#eee; font-size:.95rem; padding:12px 16px;">
                                    </div>
                                    <button type="submit" class="btn text-white w-100" style="background:linear-gradient(135deg,var(--secondary),#d97706); box-shadow:0 4px 15px rgba(246,166,35,.3); border:none; padding:12px; border-radius:8px; font-weight:600;">
                                        <i class="fas fa-lock me-2"></i>Update Password
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>{{-- end tab-content --}}
    </div>
</section>

{{-- ================================================================
     EDIT ITEM MODAL
     ================================================================ --}}
<div class="modal fade" id="editItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0" style="border-radius:16px; overflow:hidden;">
            <div class="modal-header border-0 px-4 pt-4 pb-0" style="background:linear-gradient(135deg,var(--primary),var(--secondary));">
                <h5 class="modal-title text-white fw-bold" style="font-family:'Playfair Display',serif;"><i class="fas fa-edit me-2"></i>Edit Menu Item</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form method="POST" id="editItemForm" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Item Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="edit_name" class="form-control" required style="border-radius:8px;">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Category <span class="text-danger">*</span></label>
                            <select name="category_id" id="edit_category_id" class="form-select" required style="border-radius:8px;">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Description</label>
                            <textarea name="description" id="edit_description" class="form-control" rows="2" style="border-radius:8px; resize:none;"></textarea>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Price ($) <span class="text-danger">*</span></label>
                            <input type="number" name="price" id="edit_price" step="0.01" min="0" class="form-control" required style="border-radius:8px;">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Old Price ($)</label>
                            <input type="number" name="compare_at_price" id="edit_compare_price" step="0.01" min="0" class="form-control" style="border-radius:8px;">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Calories</label>
                            <input type="number" name="calories" id="edit_calories" min="0" class="form-control" style="border-radius:8px;">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Prep. Time (mins)</label>
                            <input type="number" name="preparation_minutes" id="edit_prep" min="0" class="form-control" style="border-radius:8px;">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Replace Image (optional)</label>
                            <input type="file" name="image" class="form-control" accept="image/*" style="border-radius:8px;">
                        </div>
                        <div class="col-12">
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check">
                                    <input type="checkbox" name="is_featured" value="1" class="form-check-input" id="edit_featured">
                                    <label class="form-check-label small" for="edit_featured"><i class="fas fa-star text-warning me-1"></i>Featured</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" name="is_vegetarian" value="1" class="form-check-input" id="edit_veg">
                                    <label class="form-check-label small" for="edit_veg"><i class="fas fa-leaf text-success me-1"></i>Vegetarian</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" name="is_spicy" value="1" class="form-check-input" id="edit_spicy">
                                    <label class="form-check-label small" for="edit_spicy"><i class="fas fa-pepper-hot text-danger me-1"></i>Spicy</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" name="is_available" value="1" class="form-check-input" id="edit_avail">
                                    <label class="form-check-label small" for="edit_avail"><i class="fas fa-check-circle text-primary me-1"></i>Available</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mt-2">
                            <button type="submit" class="btn text-white w-100" style="background:linear-gradient(135deg,var(--primary),#c01e12); border:none; padding:11px; border-radius:8px; font-weight:600;">
                                <i class="fas fa-save me-2"></i>Save Changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div id="dashboard-data" data-show-inventory-tab="{{ session('inventory_success') && $isAdmin ? '1' : '0' }}"></div>
<div id="dashboard-data" data-show-inventory-tab="{{ session('inventory_success') && $isAdmin ? '1' : '0' }}"></div>

<script>
function openEditModal(item) {
    const baseUrl = '{{ url("/admin/menu-items") }}/';
    document.getElementById('editItemForm').action = baseUrl + item.id;
    document.getElementById('edit_name').value = item.name || '';
    document.getElementById('edit_description').value = item.description || '';
    document.getElementById('edit_price').value = item.price || '';
    document.getElementById('edit_compare_price').value = item.compare_at_price || '';
    document.getElementById('edit_calories').value = item.calories || '';
    document.getElementById('edit_prep').value = item.preparation_minutes || '';
    document.getElementById('edit_category_id').value = item.category_id || '';
    document.getElementById('edit_featured').checked = item.is_featured == 1;
    document.getElementById('edit_veg').checked = item.is_vegetarian == 1;
    document.getElementById('edit_spicy').checked = item.is_spicy == 1;
    document.getElementById('edit_avail').checked = item.is_available == 1;
    var modal = new bootstrap.Modal(document.getElementById('editItemModal'));
    modal.show();
}

window.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.edit-item-button').forEach(function(button) {
        button.addEventListener('click', function() {
            var itemJson = this.getAttribute('data-item');
            if (!itemJson) {
                return;
            }
            var item = JSON.parse(itemJson);
            openEditModal(item);
        });
    });

    var dashboardData = document.getElementById('dashboard-data');
    var showInventoryTab = dashboardData && dashboardData.dataset.showInventoryTab === '1';
    if (showInventoryTab) {
        var inventoryTab = document.getElementById('inventory-tab');
        if (inventoryTab) {
            var tab = new bootstrap.Tab(inventoryTab);
            tab.show();
        }
    }
});
</script>
@endsection
