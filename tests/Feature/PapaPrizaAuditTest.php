<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PapaPrizaAuditTest extends TestCase
{
    use RefreshDatabase;

    protected string $adminEmail = 'admin@papapriza.local';

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.admin_email' => $this->adminEmail]);
    }

    /**
     * Create an administrator user.
     */
    protected function createAdmin(): User
    {
        return User::create([
            'name' => 'System Administrator',
            'email' => $this->adminEmail,
            'password' => Hash::make('admin12345'),
        ]);
    }

    /**
     * Create a standard customer user.
     */
    protected function createCustomer(string $email = 'customer@example.com'): User
    {
        return User::create([
            'name' => 'Customer Juan',
            'email' => $email,
            'password' => Hash::make('password123'),
        ]);
    }

    /**
     * Test 1: Guest is redirected from /admin/orders and /admin/users to admin.login.
     */
    public function test_guest_is_redirected_from_admin_orders_and_admin_users(): void
    {
        $responseOrders = $this->get('/admin/orders');
        $responseOrders->assertRedirect(route('admin.login'));

        $responseOrderStatus = $this->get('/my-orders/status');
        $responseOrderStatus->assertRedirect(route('customer.login'));

        $responseUsers = $this->get('/admin/users');
        $responseUsers->assertRedirect(route('admin.login'));

        $responseLogs = $this->get('/admin/logs');
        $responseLogs->assertRedirect(route('admin.login'));
    }

    /**
     * Test 2: Logged-in customer gets 403 on /admin/orders, /admin/logs, and /admin/users.
     */
    public function test_logged_in_customer_gets_403_on_admin_pages(): void
    {
        $customer = $this->createCustomer();

        $responseOrders = $this->actingAs($customer)->get('/admin/orders');
        $responseOrders->assertStatus(403);

        $responseLogs = $this->actingAs($customer)->get('/admin/logs');
        $responseLogs->assertStatus(403);

        $responseUsers = $this->actingAs($customer)->get('/admin/users');
        $responseUsers->assertStatus(403);
    }

    /**
     * Test 3: Admin gets 200 on /admin/orders, /admin/logs, and /admin/users.
     */
    public function test_admin_gets_200_on_admin_pages(): void
    {
        $admin = $this->createAdmin();

        $responseOrders = $this->actingAs($admin)->get('/admin/orders');
        $responseOrders->assertStatus(200);

        $responseLogs = $this->actingAs($admin)->get('/admin/logs');
        $responseLogs->assertStatus(200);

        $responseUsers = $this->actingAs($admin)->get('/admin/users');
        $responseUsers->assertStatus(200);
    }

    /**
     * Test 4: Guest cannot POST /orders (gets redirected to customer.login). Customer can place order.
     */
    public function test_guest_cannot_post_orders_and_customer_can(): void
    {
        $orderData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'address' => '123 Baker Street',
            'pizza_name' => 'All Meat Pizza',
            'message' => 'Please include extra napkins.',
        ];

        // Guest attempt
        $guestResponse = $this->post('/orders', $orderData);
        $guestResponse->assertRedirect(route('customer.login'));
        $this->assertDatabaseMissing('orders', ['email' => 'john@example.com']);

        // Authenticated customer attempt
        $customer = $this->createCustomer('john@example.com');
        $customerResponse = $this->actingAs($customer)->postJson('/orders', $orderData);
        $customerResponse->assertStatus(201);
        $this->assertDatabaseHas('orders', [
            'user_id' => $customer->id,
            'pizza_name' => 'All Meat Pizza',
            'customer_name' => 'John Doe',
        ]);
    }

    /**
     * Test 5: Admin can create, update, and delete a user, and each action creates an activity log row.
     */
    public function test_admin_can_crud_user_and_actions_are_logged(): void
    {
        $admin = $this->createAdmin();

        // 1. Create User
        $createResponse = $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Maria Santos',
            'email' => 'maria@example.com',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);
        $createResponse->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['email' => 'maria@example.com']);

        $user = User::where('email', 'maria@example.com')->first();
        $this->assertNotNull($user);

        // Verify creation log
        $this->assertDatabaseHas('activity_logs', [
            'module' => 'Users',
            'action' => 'created',
            'description' => "Admin created user account {$user->name} ({$user->email}).",
        ]);

        // 2. Update User
        $updateResponse = $this->actingAs($admin)->put("/admin/users/{$user->id}", [
            'name' => 'Maria Clara Santos',
            'email' => 'maria.clara@example.com',
            'password' => '',
            'password_confirmation' => '',
        ]);
        $updateResponse->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Maria Clara Santos',
            'email' => 'maria.clara@example.com',
        ]);

        // Verify update log
        $this->assertDatabaseHas('activity_logs', [
            'module' => 'Users',
            'action' => 'updated',
            'description' => "Admin updated user account Maria Clara Santos (maria.clara@example.com).",
        ]);

        // 3. Delete User
        $deleteResponse = $this->actingAs($admin)->delete("/admin/users/{$user->id}");
        $deleteResponse->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $user->id]);

        // Verify delete log
        $this->assertDatabaseHas('activity_logs', [
            'module' => 'Users',
            'action' => 'deleted',
            'description' => "Admin deleted user account Maria Clara Santos (maria.clara@example.com).",
        ]);
    }

    /**
     * Test 6: Admin cannot delete their own account.
     */
    public function test_admin_cannot_delete_their_own_account(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->delete("/admin/users/{$admin->id}");
        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('error');

        // Admin still exists in database
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    /**
     * Test 7: Customer cannot register with the admin email.
     */
    public function test_customer_cannot_register_with_admin_email(): void
    {
        $response = $this->post('/customer/register', [
            'name' => 'Imposter Admin',
            'email' => $this->adminEmail,
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseMissing('users', ['name' => 'Imposter Admin']);
    }

    public function test_admin_order_list_paginates_and_reports_full_filtered_counts(): void
    {
        $admin = $this->createAdmin();
        $customer = $this->createCustomer();

        for ($index = 0; $index < 27; $index++) {
            $this->createOrder($customer, 'Pending');
        }

        $response = $this->actingAs($admin)->get(route('admin.orders'));

        $response->assertOk()
            ->assertViewHas('orders', function ($orders): bool {
                return $orders->total() === 27
                    && $orders->count() === 25;
            })
            ->assertViewHas('pendingOrders', 27)
            ->assertSee('Total Orders: 27');
    }

    public function test_admin_can_advance_orders_only_to_the_next_workflow_status(): void
    {
        $admin = $this->createAdmin();
        $customer = $this->createCustomer();
        $order = $this->createOrder($customer, 'Pending');

        $this->actingAs($admin)
            ->post(route('admin.orders.updateStatus', $order), ['status' => 'Completed'])
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'Pending']);

        $this->post(route('admin.orders.updateStatus', $order), ['status' => 'Preparing'])
            ->assertRedirect(route('admin.orders'));

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'Preparing']);
    }

    public function test_admin_actionable_count_includes_only_non_deleted_pending_orders(): void
    {
        $admin = $this->createAdmin();
        $customer = $this->createCustomer();

        $this->createOrder($customer, 'Pending');
        $this->createOrder($customer, 'Cancelled');
        $deletedPendingOrder = $this->createOrder($customer, 'Pending');
        $deletedPendingOrder->delete();

        $this->actingAs($admin)
            ->getJson(route('admin.orders.actionable-count'))
            ->assertOk()
            ->assertExactJson(['count' => 1]);
    }

    public function test_customer_status_snapshot_is_owner_scoped_and_excludes_terminal_or_deleted_orders_from_queue(): void
    {
        $customer = $this->createCustomer();
        $otherCustomer = $this->createCustomer('other@example.com');

        $otherOrder = $this->createOrder($otherCustomer, 'Pending');
        $pendingOrder = $this->createOrder($customer, 'Pending');
        $cookingOrder = $this->createOrder($customer, 'Cooking');
        $cancelledOrder = $this->createOrder($customer, 'Cancelled');
        $completedOrder = $this->createOrder($customer, 'Completed');
        $deletedOrder = $this->createOrder($customer, 'Preparing');
        $deletedOrder->delete();

        $response = $this->actingAs($customer)->getJson(route('customer.orders.status'));

        $response->assertOk()
            ->assertJsonFragment([
                'id' => $pendingOrder->id,
                'status' => 'Pending',
                'queue_position' => 2,
            ])
            ->assertJsonFragment([
                'id' => $cookingOrder->id,
                'status' => 'Cooking',
                'queue_position' => 3,
            ])
            ->assertJsonFragment([
                'id' => $cancelledOrder->id,
                'status' => 'Cancelled',
                'queue_position' => null,
            ])
            ->assertJsonFragment([
                'id' => $completedOrder->id,
                'status' => 'Completed',
                'queue_position' => null,
            ])
            ->assertJsonMissing(['id' => $deletedOrder->id])
            ->assertJsonMissing(['id' => $otherOrder->id]);
    }

    public function test_contact_form_does_not_claim_that_a_message_was_sent_or_saved(): void
    {
        $response = $this->post(route('contact.submit'), [
            'name' => 'Demo Customer',
            'email' => 'demo@example.com',
            'message' => 'Please tell me about your menu.',
        ]);

        $response->assertRedirect(route('contact.show'))
            ->assertSessionHas('contact_demo_disclosure', true);
    }

    public function test_beverage_orders_use_catalog_prices_instead_of_client_submitted_prices(): void
    {
        $customer = $this->createCustomer();
        $approvedPrices = [
            'Bottled Water' => 15,
            'Juice' => 20,
            'Soft Drinks' => 25,
        ];

        foreach ($approvedPrices as $beverage => $approvedPrice) {
            $this->actingAs($customer)
                ->postJson('/orders', [
                    'name' => $customer->name,
                    'email' => $customer->email,
                    'address' => 'Demo delivery address',
                    'pizza_name' => $beverage,
                    'pizza_price' => '0.01',
                ])
                ->assertCreated();

            $order = Order::query()->where('pizza_name', $beverage)->latest('id')->firstOrFail();
            $this->assertSame($approvedPrice, (int) $order->pizza_price);
        }
    }

    private function createOrder(User $customer, string $status): Order
    {
        return Order::create([
            'user_id' => $customer->id,
            'customer_name' => $customer->name,
            'email' => $customer->email,
            'address' => 'Demo delivery address',
            'pizza_name' => 'All Meat Pizza',
            'pizza_price' => 349,
            'message' => null,
            'status' => $status,
        ]);
    }
}
