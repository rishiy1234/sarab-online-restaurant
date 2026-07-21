# What changed & how to run it

## Summary
Orders now actually get saved to the database (they were only ever a PHP
session before), and checkout is wired up to real Stripe Checkout payments.

New/changed files:
- `app/Models/Order.php`, `OrderItem.php`, `Payment.php` — new models on top
  of tables that already existed in your migrations but were unused.
- `app/Http/Controllers/CheckoutController.php` — creates the Order +
  OrderItems from the cart, opens a Stripe Checkout Session, and confirms
  payment on redirect back.
- `app/Http/Controllers/StripeWebhookController.php` — the reliable,
  server-to-server way payment gets confirmed (works even if the customer
  closes the tab after paying).
- `app/Http/Controllers/OrderController.php` — "My Orders" for customers,
  plus an admin status-update endpoint.
- `resources/views/cart/takeaway.blade.php` / `delivery.blade.php` — now
  real forms (name/phone/address) instead of pages that just cleared the
  cart with no record of what happened.
- `resources/views/cart/confirmation.blade.php`, `resources/views/orders/*`
  — new.
- Dashboard now has an **Orders** tab (admin) to see every order and change
  its status.
- Cart icon with a live item-count badge added to the navbar.

## 1. Install the Stripe SDK
```
composer require stripe/stripe-php
```
(It's already listed in `composer.json`; this just downloads it. `vendor/`
and `node_modules/` were stripped from this zip to keep the download small —
run `composer install` and `npm install` as usual.)

## 2. Add your Stripe keys
Get test keys from https://dashboard.stripe.com/test/apikeys and put them in
`.env` (placeholders are already there as a reminder):
```
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
```

## 3. Run the migration
The `orders`, `order_items`, `payments` tables already exist in your
migrations — just make sure they're migrated:
```
php artisan migrate
```

## 4. Webhook (recommended, for reliable payment confirmation)
Locally, using the Stripe CLI:
```
stripe listen --forward-to localhost:8000/stripe/webhook
```
It will print a `whsec_...` value — put that in `STRIPE_WEBHOOK_SECRET` in
`.env`. In production, add the same webhook URL in the Stripe Dashboard
(Developers → Webhooks) and subscribe to `checkout.session.completed`.

## 5. Test it
Add items to the cart → Checkout → Delivery or Takeaway → fill in details →
pay with Stripe's test card `4242 4242 4242 4242`, any future expiry, any
CVC. You'll land on a confirmation page, and the order will show up under
"My Orders" and in the admin dashboard's Orders tab.

## Notes / things you may want next
- Currency is USD to match the existing UI (all `$` symbols). Say the word
  if you'd rather switch to INR — the schema already supports it.
- Delivery fee is a flat $4.99 and tax is a flat 10%, both hardcoded in
  `CheckoutController` — swap in real logic when you have it.
- `checkout_response.html` (a stray, empty leftover file) was removed.
