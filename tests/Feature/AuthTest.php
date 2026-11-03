<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\BuildsStore;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use BuildsStore, RefreshDatabase;

    private function registrationData(array $override = []): array
    {
        return array_merge([
            'name' => 'Ali Khan',
            'email' => 'ali@example.com',
            'phone' => '0300 1234567',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'terms' => '1',
        ], $override);
    }

    public function test_registration_makes_a_customer_and_logs_in(): void
    {
        $this->post(route('register'), $this->registrationData())->assertRedirect(route('home'));

        $this->assertAuthenticated();

        $user = User::where('email', 'ali@example.com')->firstOrFail();
        $this->assertSame('customer', $user->role);
        $this->assertNotSame('Password123', $user->password, 'The password must be stored hashed');
        $this->assertTrue(Hash::check('Password123', $user->password));
    }

    public function test_nobody_can_make_themselves_admin_when_registering(): void
    {
        $this->post(route('register'), $this->registrationData(['role' => 'admin']));

        $this->assertSame('customer', User::where('email', 'ali@example.com')->firstOrFail()->role);
    }

    public function test_weak_passwords_and_duplicate_emails_are_rejected(): void
    {
        $this->post(route('register'), $this->registrationData(['password' => 'abc', 'password_confirmation' => 'abc']))
            ->assertSessionHasErrors('password');

        $this->makeCustomer(['email' => 'taken@example.com']);

        $this->post(route('register'), $this->registrationData(['email' => 'taken@example.com']))
            ->assertSessionHasErrors('email');
    }

    public function test_login_works_and_a_wrong_password_fails(): void
    {
        $this->makeCustomer(['email' => 'login@example.com']);

        $this->post('/login', ['email' => 'login@example.com', 'password' => 'wrong-password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => 'login@example.com', 'password' => 'Password123'])->assertRedirect();
        $this->assertAuthenticated();
    }

    public function test_five_wrong_passwords_lock_the_login(): void
    {
        $this->makeCustomer(['email' => 'lock@example.com']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'lock@example.com', 'password' => 'wrong-password']);
        }

        // Even the right password is refused while locked
        $this->post('/login', ['email' => 'lock@example.com', 'password' => 'Password123'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertStringContainsString('Too many', session('errors')->first('email'));
    }

    public function test_the_admin_login_refuses_customers(): void
    {
        $this->makeCustomer(['email' => 'shopper@example.com']);

        $this->post(route('admin.login.store'), ['email' => 'shopper@example.com', 'password' => 'Password123'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_an_admin_can_use_the_admin_login(): void
    {
        $admin = $this->makeAdmin();

        $this->post(route('admin.login.store'), ['email' => $admin->email, 'password' => 'Password123'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_logout_only_works_with_post(): void
    {
        $this->actingAs($this->makeCustomer());

        $this->get('/logout')->assertStatus(405);
        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_private_pages_need_a_login(): void
    {
        foreach ([route('account'), route('orders.index'), route('wishlist.index')] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }
}