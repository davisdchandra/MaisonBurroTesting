<?php
namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Database\Factories\CustomerFactory;

class AuthControllerTest extends TestCase
{
    public function testRegistrationWithExistingEmail() {
    // Define test data for registration attempt with the same email.
    $data = [
        'customerName' => 'Jordan Susanto',  // Combine first and last name into customerName
        'email' => 'jordan.susanto@gmail.com',
        'password' => 'jordansusanto123',
        'password_confirmation' => 'jordansusanto123',
    ];

    // Make post request to register endpoint.
    $response = $this->post(route('register.submit'), $data);

    $response->assertStatus(302);  // Bad request for validation error

    // Ensure only one entry exists under the same email.
    $this->assertCount(1, Customer::where('custEmail', 'jordan.susanto@gmail.com')->get());
}
}