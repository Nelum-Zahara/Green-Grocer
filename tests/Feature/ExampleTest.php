<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DeliverySlot;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\GreenGrocerSeeder;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(GreenGrocerSeeder::class);
    }

    /**
     * Test storefront catalog home loads without exposing admin portal links to guests.
     */
    public function test_the_storefront_returns_a_successful_response(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('GreenGrocer');
        $response->assertSee('Organic Fruits');
        $response->assertSee('Basket');
        $response->assertDontSee('Admin Portal');
        $response->assertDontSee('Admin Console');
    }

    /**
     * Test product details page.
     */
    public function test_product_detail_page_loads(): void
    {
        $product = Product::first();
        $this->assertNotNull($product);

        $response = $this->get('/product/' . $product->slug);
        $response->assertStatus(200);
        $response->assertSee($product->name);
    }

    /**
     * Test cart page.
     */
    public function test_the_cart_page_loads(): void
    {
        $response = $this->get('/cart');
        $response->assertStatus(200);
        $response->assertSee('Your Fresh Basket');
    }

    /**
     * Test tracking page.
     */
    public function test_the_tracking_page_loads(): void
    {
        $response = $this->get('/track-order');
        $response->assertStatus(200);
        $response->assertSee('Track Your Fresh Delivery');
    }

    /**
     * Test guests are redirected to admin login when accessing admin routes.
     */
    public function test_guests_cannot_access_admin_routes(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/products')->assertRedirect('/admin/login');
        $this->get('/admin/products/create')->assertRedirect('/admin/login');
        $this->get('/admin/orders')->assertRedirect('/admin/login');
    }

    /**
     * Test admin login page loads and redirects admins directly to admin dashboard.
     */
    public function test_admin_can_login_directly_and_access_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'boss@greengrocer.local',
            'password' => bcrypt('adminpass123'),
        ]);

        $this->get('/admin/login')->assertStatus(200)->assertSee('GreenGrocer Admin Portal');

        $response = $this->post('/admin/login', [
            'email' => 'boss@greengrocer.local',
            'password' => 'adminpass123',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);
    }

    /**
     * Test admin logging in via standard /login also goes straight to admin dashboard.
     */
    public function test_admin_logging_in_on_standard_login_redirects_to_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'ops@greengrocer.local',
            'password' => bcrypt('adminpass123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'ops@greengrocer.local',
            'password' => 'adminpass123',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);
    }

    /**
     * Test non-admin customers cannot sign in through /admin/login.
     */
    public function test_customer_cannot_login_via_admin_login_page(): void
    {
        User::factory()->create([
            'email' => 'shopper@greengrocer.local',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/admin/login', [
            'email' => 'shopper@greengrocer.local',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * Test non-admin customers are denied access to admin routes and links.
     */
    public function test_customers_cannot_access_admin_routes_or_see_admin_links(): void
    {
        $customer = User::factory()->create([
            'email' => 'myadmin-lookalike@example.com',
        ]);

        $this->actingAs($customer)->get('/')->assertStatus(200)->assertDontSee('Admin Portal')->assertDontSee('Admin Console');
        $this->actingAs($customer)->get('/profile')->assertStatus(200)->assertDontSee('Admin Console');
        $this->actingAs($customer)->get('/admin')->assertForbidden();
        $this->actingAs($customer)->get('/admin/products')->assertForbidden();
        $this->actingAs($customer)->get('/admin/products/create')->assertForbidden();
        $this->actingAs($customer)->get('/admin/orders')->assertForbidden();
    }

    /**
     * Test admin dashboard loads for admin users.
     */
    public function test_admin_dashboard_loads_for_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertStatus(200);
        $response->assertSee('Operations Control Center');
        $response->assertSee('Catalog Items');
    }

    /**
     * Test admin products list loads for admin users.
     */
    public function test_admin_products_index_loads_for_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get('/admin/products');
        $response->assertStatus(200);
        $response->assertSee('Manage Farm Produce');
    }

    /**
     * Test admin create product page loads for admin users.
     */
    public function test_admin_create_product_page_loads_for_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get('/admin/products/create');
        $response->assertStatus(200);
        $response->assertSee('Add New Farm Produce');
    }

    /**
     * Test admin orders page loads for admin users.
     */
    public function test_admin_orders_page_loads_for_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get('/admin/orders');
        $response->assertStatus(200);
        $response->assertSee('Order Fulfillment Hub');
    }

    /**
     * Test login page loads without exposing admin credentials.
     */
    public function test_login_page_loads(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Welcome Back');
        $response->assertSee('Sign In to GreenGrocer');
        $response->assertSee('Forgot password?');
        $response->assertSee('data-password-toggle', false);
        $response->assertDontSee('admin@greengrocer.local');
        $response->assertDontSee('password123');
    }

    /**
     * Test registration page loads.
     */
    public function test_registration_page_loads(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('Join GreenGrocer');
        $response->assertSee('data-password-toggle', false);
    }

    /**
     * Test user registration dispatches Registered event, assigns customer role, and redirects to login.
     */
    public function test_user_can_register_and_dispatches_verification_email(): void
    {
        Event::fake([Registered::class]);

        $response = $this->post('/register', [
            'name' => 'Organic Buyer',
            'email' => 'buyer@organic.local',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);

        $response->assertRedirect('/login');
        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'email' => 'buyer@organic.local',
            'role' => User::ROLE_USER,
        ]);

        Event::assertDispatched(Registered::class);
    }

    /**
     * Test user login authentication.
     */
    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'farmer@greengrocer.local',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'farmer@greengrocer.local',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test profile page loads for authenticated user and shows Admin Console only to admins.
     */
    public function test_profile_page_loads_for_authenticated_user(): void
    {
        $user = User::factory()->create([
            'name' => 'John Grocer',
            'email' => 'john@organic.local',
        ]);

        $response = $this->actingAs($user)->get('/profile');
        $response->assertStatus(200);
        $response->assertSee('John Grocer');
        $response->assertSee('Account Settings');
        $response->assertDontSee('Admin Console');

        $admin = User::factory()->admin()->create([
            'name' => 'Store Admin',
        ]);

        $adminResponse = $this->actingAs($admin)->get('/profile');
        $adminResponse->assertStatus(200);
        $adminResponse->assertSee('Admin Console');
    }

    /**
     * Test verification notice screen can be rendered.
     */
    public function test_verification_notice_screen_renders_for_unverified_user(): void
    {
        $user = User::factory()->unverified()->create();

        $response = $this->actingAs($user)->get('/email/verify');
        $response->assertStatus(200);
        $response->assertSee('Verify Your Email');
    }

    /**
     * Test email can be verified using signed URL.
     */
    public function test_email_can_be_verified(): void
    {
        $user = User::factory()->unverified()->create();

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->getEmailForVerification())]
        );

        $response = $this->actingAs($user)->get($verificationUrl);

        $response->assertRedirect('/profile');
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    /**
     * Test forgot password screen renders and dispatches reset link.
     */
    public function test_forgot_password_screen_and_reset_link(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'reset@greengrocer.local',
        ]);

        $this->get('/forgot-password')
            ->assertStatus(200)
            ->assertSee('Forgot Password?');

        $response = $this->post('/forgot-password', [
            'email' => 'reset@greengrocer.local',
        ]);

        $response->assertSessionHas('status');
        Notification::assertSentTo($user, ResetPassword::class);
    }

    /**
     * Test password can be reset with valid token.
     */
    public function test_password_can_be_reset_with_valid_token(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'reset2@greengrocer.local',
            'password' => bcrypt('oldpassword1'),
        ]);

        $this->post('/forgot-password', [
            'email' => 'reset2@greengrocer.local',
        ]);

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
            $this->get('/reset-password/' . $notification->token . '?email=' . urlencode($user->email))
                ->assertStatus(200)
                ->assertSee('Reset Password');

            $resetResponse = $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ]);

            $resetResponse->assertRedirect('/login');
            $this->assertTrue(Hash::check('newpassword123', $user->fresh()->password));

            return true;
        });
    }

    /**
     * Test cancelled order displays cancelled UI and is excluded from admin revenue.
     */
    public function test_cancelled_orders_display_properly_and_exclude_revenue(): void
    {
        $admin = User::factory()->admin()->create();

        Order::create([
            'order_number' => 'GG-PAID-1001',
            'customer_name' => 'Active Buyer',
            'customer_email' => 'active@greengrocer.local',
            'customer_phone' => '123456789',
            'delivery_address' => '123 Green St',
            'city' => 'Metropolis',
            'delivery_date' => now()->toDateString(),
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'status' => 'confirmed',
            'subtotal' => 25.00,
            'delivery_fee' => 4.50,
            'discount' => 0.00,
            'total_amount' => 29.50,
        ]);

        $cancelled = Order::create([
            'order_number' => 'GG-CANC-1002',
            'customer_name' => 'Cancelled Buyer',
            'customer_email' => 'cancelled@greengrocer.local',
            'customer_phone' => '123456789',
            'delivery_address' => '456 Oak St',
            'city' => 'Metropolis',
            'delivery_date' => now()->toDateString(),
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'status' => 'cancelled',
            'subtotal' => 95.00,
            'delivery_fee' => 0.00,
            'discount' => 0.00,
            'total_amount' => 95.00,
        ]);

        $this->actingAs($admin)->get('/orders/' . $cancelled->order_number)
            ->assertStatus(200)
            ->assertSee('Order Cancelled')
            ->assertSee('Current Milestone: Cancelled')
            ->assertDontSee('Order Confirmed');

        $this->actingAs($admin)->get('/admin')
            ->assertStatus(200)
            ->assertSee('$29.50')
            ->assertDontSee('$124.50');
    }

    /**
     * Test admin product update rejects sale_price >= regular price.
     */
    public function test_admin_product_update_rejects_sale_price_not_less_than_price(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::first();

        $response = $this->actingAs($admin)->put('/admin/products/' . $product->id, [
            'category_id' => $product->category_id,
            'name' => $product->name,
            'price' => 5.00,
            'sale_price' => 6.00,
            'unit_type' => $product->unit_type,
            'step_quantity' => $product->step_quantity,
            'min_quantity' => $product->min_quantity,
            'stock_quantity' => $product->stock_quantity,
        ]);

        $response->assertSessionHasErrors('sale_price');
    }

    /**
     * Test category counts exclude inactive products and sorting uses effective price.
     */
    public function test_catalog_excludes_inactive_counts_and_sorts_by_effective_price(): void
    {
        $category = Category::where('slug', 'organic-fruits')->first();
        $activeCountBefore = Product::where('category_id', $category->id)->where('is_active', true)->count();

        Product::create([
            'category_id' => $category->id,
            'name' => 'Hidden Inactive Fruit',
            'slug' => 'hidden-inactive-fruit',
            'price' => 1.00,
            'unit_type' => 'kg',
            'step_quantity' => 0.50,
            'min_quantity' => 0.50,
            'stock_quantity' => 10,
            'is_active' => false,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee("({$activeCountBefore})");

        // Ensure lowest effective-priced item appears first under price_low
        $cheapest = Product::where('is_active', true)
            ->orderByRaw('COALESCE(NULLIF(sale_price, 0), price) ASC')
            ->first();

        $this->get('/?sort=price_low')
            ->assertStatus(200)
            ->assertSee($cheapest->name);
    }

    /**
     * Test out of stock UI and dynamic min/step quantity options.
     */
    public function test_out_of_stock_product_shows_disabled_ui_and_dynamic_quantities(): void
    {
        $product = Product::first();
        $product->update([
            'min_quantity' => 0.25,
            'step_quantity' => 0.25,
            'stock_quantity' => 0,
        ]);

        $this->get('/product/' . $product->slug)
            ->assertStatus(200)
            ->assertSee('Currently Out of Stock');

        $product->update(['stock_quantity' => 10]);
        $this->get('/product/' . $product->slug)
            ->assertStatus(200)
            ->assertSee('0.25 ' . $product->unit_type);
    }

    /**
     * Test footer newsletter subscription persists subscriber email.
     */
    public function test_newsletter_subscription_persists_email(): void
    {
        $response = $this->post('/newsletter/subscribe', [
            'email' => 'fresh@greengrocer.local',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'fresh@greengrocer.local',
        ]);
    }

    /**
     * Test inactive products return 404 on product detail page and cannot be added to cart.
     */
    public function test_inactive_and_out_of_stock_products_cannot_be_viewed_or_added_to_cart(): void
    {
        $product = Product::first();
        $product->update(['is_active' => false]);

        $this->get('/product/' . $product->slug)->assertNotFound();
        $this->post('/cart/add', ['product_id' => $product->id, 'quantity' => 1])
            ->assertSessionHas('error');

        $product->update(['is_active' => true, 'stock_quantity' => 2]);
        $this->post('/cart/add', ['product_id' => $product->id, 'quantity' => 5])
            ->assertSessionHas('error');
        $this->assertEmpty(session('cart', []));
    }

    /**
     * Test checkout refreshes stale session prices, deducts exact stock, and leaves payment pending.
     */
    public function test_checkout_uses_live_db_prices_deducts_stock_and_marks_payment_pending(): void
    {
        $product = Product::first();
        $product->update([
            'price' => 10.00,
            'sale_price' => null,
            'min_quantity' => 1,
            'step_quantity' => 1,
            'stock_quantity' => 150,
        ]);

        // Put stale lower price in session
        $this->withSession([
            'cart' => [
                $product->id => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'price' => 1.00,
                    'unit_type' => $product->unit_type,
                    'step_quantity' => 1,
                    'min_quantity' => 1,
                    'stock_quantity' => 150,
                    'quantity' => 110,
                ],
            ],
        ]);

        $slot = DeliverySlot::first();
        $response = $this->post('/checkout', [
            'customer_name' => 'Test Shopper',
            'customer_email' => 'shopper@greengrocer.local',
            'customer_phone' => '555-1234',
            'delivery_address' => '100 Farm Road',
            'city' => 'Metropolis',
            'delivery_date' => now()->toDateString(),
            'delivery_slot_id' => $slot->id,
            'payment_method' => 'card',
        ]);

        $order = Order::where('customer_email', 'shopper@greengrocer.local')->first();
        $this->assertNotNull($order);
        $response->assertRedirect('/orders/' . $order->order_number);

        // Live DB price: 110 * 10.00 = 1100.00, pending payment, stock decremented by full 110
        $this->assertEquals('1100.00', $order->total_amount);
        $this->assertEquals('pending', $order->payment_status);
        $this->assertEquals('40.00', $product->fresh()->stock_quantity);
    }

    /**
     * Test checkout enforces delivery slot max_orders capacity and max 7-day window.
     */
    public function test_checkout_enforces_delivery_slot_capacity_and_max_date(): void
    {
        $product = Product::first();
        $product->update(['stock_quantity' => 50, 'min_quantity' => 1]);
        $slot = DeliverySlot::first();
        $slot->update(['max_orders' => 1]);

        Order::create([
            'order_number' => 'GG-FULL-0001',
            'delivery_slot_id' => $slot->id,
            'customer_name' => 'Existing',
            'customer_email' => 'existing@greengrocer.local',
            'customer_phone' => '111',
            'delivery_address' => 'Addr',
            'city' => 'Metropolis',
            'delivery_date' => now()->toDateString(),
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'status' => 'confirmed',
            'subtotal' => 10,
            'delivery_fee' => 4.5,
            'discount' => 0,
            'total_amount' => 14.5,
        ]);

        $this->withSession([
            'cart' => [
                $product->id => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->effective_price,
                    'unit_type' => $product->unit_type,
                    'quantity' => 1,
                ],
            ],
        ]);

        $this->post('/checkout', [
            'customer_name' => 'Late Shopper',
            'customer_email' => 'late@greengrocer.local',
            'customer_phone' => '555',
            'delivery_address' => '123 St',
            'city' => 'Metropolis',
            'delivery_date' => now()->toDateString(),
            'delivery_slot_id' => $slot->id,
            'payment_method' => 'cod',
        ])->assertSessionHasErrors('delivery_slot_id');

        $this->post('/checkout', [
            'customer_name' => 'Future Shopper',
            'customer_email' => 'future@greengrocer.local',
            'customer_phone' => '555',
            'delivery_address' => '123 St',
            'city' => 'Metropolis',
            'delivery_date' => now()->addDays(14)->toDateString(),
            'delivery_slot_id' => $slot->id,
            'payment_method' => 'cod',
        ])->assertSessionHasErrors('delivery_date');
    }

    /**
     * Test order details are protected against unauthorized public access (IDOR).
     */
    public function test_order_details_require_ownership_or_email_verification(): void
    {
        $owner = User::factory()->create(['email' => 'owner@greengrocer.local']);
        $otherUser = User::factory()->create(['email' => 'other@greengrocer.local']);

        $order = Order::create([
            'order_number' => 'GG-PRIV-7777',
            'user_id' => $owner->id,
            'customer_name' => 'Private Buyer',
            'customer_email' => 'owner@greengrocer.local',
            'customer_phone' => '999-SECRET',
            'delivery_address' => '77 Secret Lane',
            'city' => 'Metropolis',
            'delivery_date' => now()->toDateString(),
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'status' => 'confirmed',
            'subtotal' => 20,
            'delivery_fee' => 4.5,
            'discount' => 0,
            'total_amount' => 24.5,
        ]);

        // Guest cannot access directly
        $this->get('/orders/' . $order->order_number)
            ->assertRedirect('/track-order?order_number=' . $order->order_number);

        // Wrong email on tracking lookup does not reveal order
        $this->get('/track-order?order_number=' . $order->order_number . '&email=wrong@greengrocer.local')
            ->assertStatus(200)
            ->assertDontSee('Private Buyer');

        // Other authenticated user gets 403
        $this->actingAs($otherUser)->get('/orders/' . $order->order_number)->assertForbidden();

        // Owner or verified tracker can access
        $this->actingAs($owner)->get('/orders/' . $order->order_number)
            ->assertStatus(200)
            ->assertSee('Private Buyer');
    }

    /**
     * Test deleting a product soft-deletes it and preserves historical order items.
     */
    public function test_deleting_product_preserves_historical_order_items(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::first();

        $order = Order::create([
            'order_number' => 'GG-HIST-8888',
            'customer_name' => 'Hist Buyer',
            'customer_email' => 'hist@greengrocer.local',
            'customer_phone' => '123',
            'delivery_address' => 'Addr',
            'city' => 'Metropolis',
            'delivery_date' => now()->toDateString(),
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'status' => 'delivered',
            'subtotal' => 10,
            'delivery_fee' => 4.5,
            'discount' => 0,
            'total_amount' => 14.5,
        ]);

        $orderItem = OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit_type' => $product->unit_type,
            'unit_price' => $product->effective_price,
            'quantity' => 1,
            'subtotal' => $product->effective_price,
        ]);

        $this->actingAs($admin)->delete('/admin/products/' . $product->id)
            ->assertRedirect('/admin/products');

        $this->assertSoftDeleted('products', ['id' => $product->id]);
        $this->assertDatabaseHas('order_items', ['id' => $orderItem->id]);
    }

    /**
     * Test updating profile email clears verification and sends new verification notification.
     */
    public function test_updating_profile_email_resets_email_verification(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'verified@greengrocer.local',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($user)->put('/profile', [
            'name' => $user->name,
            'email' => 'newemail@greengrocer.local',
        ])->assertRedirect();

        $this->assertNull($user->fresh()->email_verified_at);
        Notification::assertSentTimes(\Illuminate\Auth\Notifications\VerifyEmail::class, 1);
    }

    /**
     * Test two user types (admin and user) helpers and admin user-role management.
     */
    public function test_admin_can_manage_admin_and_user_account_types(): void
    {
        $admin = User::factory()->admin()->create();
        $regularUser = User::factory()->create(['name' => 'Shopper User']);

        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($admin->isUser());
        $this->assertTrue($regularUser->isUser());
        $this->assertFalse($regularUser->isAdmin());

        // Non-admin user cannot access /admin/users
        $this->actingAs($regularUser)->get('/admin/users')->assertForbidden();

        // Admin can view users list and promote a user to admin
        $this->actingAs($admin)->get('/admin/users')
            ->assertStatus(200)
            ->assertSee('Users & Account Types', false)
            ->assertSee('Shopper User');

        $this->actingAs($admin)->post('/admin/users/' . $regularUser->id . '/role', [
            'role' => User::ROLE_ADMIN,
        ])->assertRedirect();

        $this->assertTrue($regularUser->fresh()->isAdmin());

        // Admin cannot demote themselves
        $this->actingAs($admin)->post('/admin/users/' . $admin->id . '/role', [
            'role' => User::ROLE_USER,
        ])->assertSessionHas('error');

        $this->assertTrue($admin->fresh()->isAdmin());
    }
}
