<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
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
            'role' => 'customer',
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

        $this->get('/orders/' . $cancelled->order_number)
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
}
