<?php

namespace Tests\Feature;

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
}
