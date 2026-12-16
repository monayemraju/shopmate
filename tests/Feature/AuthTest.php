<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\MakesShopData;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase, MakesShopData;

    private function registrationData(array $extra = []): array
    {
        return array_merge([
            'first_name' => 'New',
            'last_name' => 'Customer',
            'email' => 'new@example.com',
            'phone' => '01712345678',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => '1',
        ], $extra);
    }

    public function test_a_customer_can_register_and_the_password_is_hashed()
    {
        $this->post('/register', $this->registrationData())->assertRedirect('/');

        $user = User::where('email', 'new@example.com')->first();

        $this->assertNotNull($user);
        $this->assertNotSame('password123', $user->password);
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertSame('customer', $user->role);
        $this->assertAuthenticatedAs($user);
    }

    public function test_the_same_email_cannot_register_twice()
    {
        $this->makeUser(['email' => 'new@example.com']);

        $this->post('/register', $this->registrationData())->assertSessionHasErrors('email');
    }

    public function test_login_works_with_the_right_password()
    {
        $user = $this->makeUser();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_a_wrong_password()
    {
        $user = $this->makeUser();

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
