<?php
namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class LoginControllerTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Test successful login.
     *
     * @return void
     */
    public function test_successful_login()
{
    // Use a known, pre-seeded customer
    $customer = Customer::where('custEmail', 'john.doe@gmail.com')->first();

    // Ensure customer exists (assert that the customer is found)
    $this->assertNotNull($customer);

    // Prepare the login data
    $loginData = [
        'custEmail' => 'john.doe@gmail.com',
        'password' => 'secretPassword123',
    ];

    // Simulate a POST request to login
    $response = $this->post(route('login.submit'), $loginData);

    // Check if the response redirects to the home page
    $response->assertRedirect(route('home'));

    // Verify the customer ID in the session
    $this->assertEquals($customer->id, session('customer'));
}
}
