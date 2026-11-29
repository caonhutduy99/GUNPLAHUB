<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_place_an_order_and_admin_can_deliver_it(): void
    {
        $this->seed(DatabaseSeeder::class);
        $product = Product::where('stock_quantity', '>', 0)->where('status', 'Còn hàng')->firstOrFail();
        $customer = User::where('email', 'khach1@gunplahub.test')->firstOrFail();
        $admin = User::where('email', 'admin@gunplahub.test')->firstOrFail();

        foreach (['home', 'products.index', 'contact', 'login', 'register', 'password.request'] as $page) {
            $this->get(route($page))->assertOk();
        }
        $this->get(route('products.show', $product))->assertOk();
        $this->post(route('login'), ['email' => $customer->email, 'password' => 'khach123'])->assertRedirect();
        $this->assertAuthenticatedAs($customer);
        $this->post(route('cart.add'), ['sku' => $product->sku, 'quantity' => 1])->assertSessionHasNoErrors();
        foreach (['profile.show', 'wishlist.index', 'cart.index', 'checkout.create', 'orders.index'] as $page) {
            $this->get(route($page))->assertOk();
        }
        $this->post(route('checkout.store'), [
            'receiver_name' => $customer->full_name, 'receiver_phone' => '0912345678',
            'shipping_address' => '123 Nguyễn Trãi, Thành phố Hồ Chí Minh', 'payment_method' => 'COD',
        ])->assertSessionHasNoErrors();
        $order = $customer->orders()->latest('id')->firstOrFail();
        $this->get(route('orders.show', $order))->assertOk();
        $this->actingAs($admin);
        foreach (['dashboard', 'products.index', 'products.create', 'orders.index', 'categories.index', 'brands.index', 'vouchers.index', 'vouchers.create', 'customers.index', 'contacts.index', 'audit.index', 'reports.revenue', 'reports.inventory'] as $page) {
            $this->get(route('admin.'.$page))->assertOk();
        }
        $this->get(route('admin.categories.create'))->assertRedirect(route('admin.categories.index'));
        $this->get(route('admin.brands.create'))->assertRedirect(route('admin.brands.index'));
        $this->get(route('admin.products.edit', $product))->assertOk();
        $this->get(route('admin.customers.show', $customer))->assertOk();
        $this->get(route('admin.orders.show', $order))->assertOk();
        foreach (['confirm', 'to_pickup', 'picked_up', 'start_shipping', 'delivered'] as $action) {
            $this->post(route('admin.orders.transition', $order), ['action' => $action])->assertSessionHasNoErrors()->assertSessionHas('success');
        }
        $this->assertSame(Order::DELIVERED, $order->fresh()->status);
        $this->get(route('admin.orders.invoice', $order))->assertOk();
        $this->get(route('admin.reports.revenue', [
            'period' => 'month', 'from' => now()->subYears(40)->toDateString(),
        ]))->assertOk()->assertViewHas('totalOrders', 1);
        $this->get(route('admin.reports.revenue', ['from' => ['invalid']]))->assertOk();
        foreach (['revenue', 'inventory'] as $report) {
            $response = $this->get(route('admin.reports.'.$report.'.export'))->assertOk();
            $this->assertStringStartsWith("\xEF\xBB\xBFsep=;", $response->streamedContent());
        }
        $this->actingAs($customer)->get(route('orders.invoice', $order))->assertOk();
    }
}
