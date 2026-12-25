<?php

namespace Tests\Feature\Saas;

use App\Models\CustomerAccount as Account;
use Illuminate\Support\Facades\Mail;
use Modules\Management\CustomerManagement\Customer\Database\Models\Model as CustomerProfile;
use Modules\Management\UserManagement\User\Database\Models\Model as AdminUser;
use Modules\Management\OrderManagement\Order\Database\Models\Model as Order;
use Modules\Management\OrderManagement\Order\Database\Models\OrderLogModel;
use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;
use Tests\TenancyTestCase;

/** Storefront customers (Professional): sign up / in, orders as guest or signed in, tracking, My account. */
class CustomerAccountTest extends TenancyTestCase
{
    private function shop(string $slug): array
    {
        $tenant = $this->makeTenant($slug);
        $product = tenancy()->runAs($tenant, fn () => Product::create(['name' => 'Borka', 'regular_price' => 2000, 'status' => 'active']));

        return [$tenant, $product];
    }

    private function account($tenant, string $phone = '01711111111', string $password = 'secret12'): Account
    {
        return tenancy()->runAs($tenant, fn () => Account::register(['name' => 'Rina', 'phone' => $phone, 'password' => $password]));
    }

    private function place($tenant, $product, array $extra = [], ?Account $as = null)
    {
        $test = $as ? $this->actingAs($as, 'customer') : $this;

        return $test->postJson($this->shopUrl($tenant, 'checkout/place-order'), array_merge([
            'customer_name' => 'Rina', 'customer_phone' => '01711111111', 'delivery_address' => 'House 1',
            'shipping_charge' => 60, 'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ], $extra));
    }

    private function props($response): array
    {
        return $response->assertOk()->viewData('page')['props'];
    }

    public function test_a_customer_can_sign_up_and_phone_is_unique_per_shop_only(): void
    {
        [$a] = $this->shop('acc-a');
        [$b] = $this->shop('acc-b');

        $this->post($this->shopUrl($a, 'account/register'), ['name' => 'Rina', 'phone' => '+8801711111111', 'password' => 'secret12'])
            ->assertRedirect('/account');
        $this->assertAuthenticated('customer');
        $this->assertSame('01711111111', tenancy()->runAs($a, fn () => Account::first()->phone));

        $this->post($this->shopUrl($a, 'account/register'), ['name' => 'Other', 'phone' => '01711111111', 'password' => 'secret12'])
            ->assertSessionHasErrors('phone');
        $this->post($this->shopUrl($a, 'account/register'), ['name' => 'Bad', 'phone' => '12345', 'password' => 'secret12'])
            ->assertSessionHasErrors('phone');

        // the same number may have an account in another shop: shops never share customers
        $this->post($this->shopUrl($b, 'account/register'), ['name' => 'Rina', 'phone' => '01711111111', 'password' => 'secret12'])
            ->assertRedirect('/account');
        $this->assertSame(1, tenancy()->runAs($a, fn () => Account::count()));
        $this->assertSame(1, tenancy()->runAs($b, fn () => Account::count()));
    }

    public function test_login_works_with_phone_or_email_and_never_across_shops(): void
    {
        [$a] = $this->shop('acc-c');
        [$b] = $this->shop('acc-d');
        $this->account($a);
        tenancy()->runAs($a, fn () => Account::first()->update(['email' => 'Rina@Example.com']));

        $this->post($this->shopUrl($a, 'account/login'), ['login' => '01711111111', 'password' => 'wrong'])->assertSessionHasErrors('login');
        $this->assertGuest('customer');
        $this->post($this->shopUrl($b, 'account/login'), ['login' => '01711111111', 'password' => 'secret12'])->assertSessionHasErrors('login');
        $this->assertGuest('customer');

        $this->post($this->shopUrl($a, 'account/login'), ['login' => '+8801711111111', 'password' => 'secret12'])->assertRedirect('/account');
        $this->assertAuthenticated('customer');
        $this->post($this->shopUrl($a, 'account/logout'))->assertRedirect('/');
        $this->assertGuest('customer');
        $this->post($this->shopUrl($a, 'account/login'), ['login' => 'rina@example.com', 'password' => 'secret12'])->assertRedirect('/account');

        // only a path of the shop is followed after login
        $this->post($this->shopUrl($a, 'account/logout'));
        $this->post($this->shopUrl($a, 'account/login'), ['login' => '01711111111', 'password' => 'secret12', 'next' => 'https://evil.test'])->assertRedirect('/account');
    }

    public function test_account_pages_need_login_and_exist_only_on_pro_shops(): void
    {
        [$a] = $this->shop('acc-e');
        $this->get($this->shopUrl($a, 'account'))->assertRedirect('/account/login?next=%2Faccount');
        $this->get($this->shopUrl($a, 'account/orders'))->assertRedirect();

        $basic = $this->makeTenant('acc-basic', 'active', 'basic');
        $this->get($this->shopUrl($basic, 'account/login'))->assertNotFound();
        $this->get($this->shopUrl($basic, 'track'))->assertNotFound();
    }

    public function test_orders_of_a_guest_a_signed_in_buyer_and_a_new_account(): void
    {
        [$a, $p] = $this->shop('acc-f');
        $me = $this->account($a);

        // a guest order has no account
        $this->place($a, $p)->assertCreated()->assertJsonPath('account', false);
        $this->assertGuest('customer');

        // sign up while ordering: the account is made, the order is its first one, the buyer is signed in
        $this->place($a, $p, ['customer_phone' => '01822222222', 'create_account' => true, 'password' => 'newpass1'])
            ->assertCreated()->assertJsonPath('account', true);
        $this->assertAuthenticated('customer');
        $new = tenancy()->runAs($a, fn () => Account::where('phone', '01822222222')->first());
        $this->assertNotNull($new);
        $this->assertNotSame('newpass1', $new->password);
        $this->assertSame(1, tenancy()->runAs($a, fn () => Order::where('customer_account_id', $new->id)->count()));

        // a number that already has an account cannot be signed up again, and no order is created
        $this->post($this->shopUrl($a, 'account/logout'));
        $before = tenancy()->runAs($a, fn () => Order::count());
        $this->place($a, $p, ['create_account' => true, 'password' => 'newpass1'])->assertStatus(422);
        $this->place($a, $p, ['customer_phone' => '01933333333', 'create_account' => true])->assertStatus(422);   // no password
        $this->assertSame($before, tenancy()->runAs($a, fn () => Order::count()));

        // signed in: the order belongs to the account
        $this->place($a, $p, [], $me)->assertCreated()->assertJsonPath('account', true);
        $orders = tenancy()->runAs($a, fn () => Order::orderBy('id')->get());
        $this->assertNull($orders[0]->customer_account_id);
        $this->assertSame($new->id, $orders[1]->customer_account_id);
        $this->assertSame($me->id, $orders[2]->customer_account_id);
    }

    public function test_a_buyer_sees_only_their_own_orders(): void
    {
        $this->withoutVite();
        [$a, $p] = $this->shop('acc-g');
        $rina = $this->account($a);
        $karim = $this->account($a, '01744444444');
        $mine = $this->place($a, $p, [], $rina)->json('order_number');
        $his = $this->place($a, $p, ['customer_phone' => '01744444444'], $karim)->json('order_number');

        $list = $this->props($this->actingAs($rina, 'customer')->get($this->shopUrl($a, 'account/orders')));
        $this->assertSame([$mine], collect($list['orders']['data'])->pluck('number')->all());

        $this->actingAs($rina, 'customer')->get($this->shopUrl($a, "account/orders/$mine"))->assertOk();
        $this->actingAs($rina, 'customer')->get($this->shopUrl($a, "account/orders/$his"))->assertNotFound();
        $this->actingAs($rina, 'customer')->post($this->shopUrl($a, "account/orders/$his/cancel"))->assertNotFound();

        $home = $this->props($this->actingAs($rina, 'customer')->get($this->shopUrl($a, 'account')));
        $this->assertSame(1, $home['stats']['orders']);
        $this->assertSame('Rina', $home['customer']['name']);
    }

    public function test_anyone_with_the_order_number_can_track_it_but_sees_no_private_details(): void
    {
        $this->withoutVite();
        [$a, $p] = $this->shop('acc-h');
        [$b] = $this->shop('acc-i');
        $no = $this->place($a, $p, ['customer_name' => 'Rina Akter', 'delivery_address' => 'Secret street 7'])->json('order_number');

        $found = $this->props($this->get($this->shopUrl($a, "track?order=" . strtolower($no))))['order'];
        $this->assertSame($no, $found['number']);
        $this->assertSame('pending', $found['timeline'][0]['key']);
        $this->assertFalse($found['can_cancel']);                       // a visitor cannot cancel
        $this->assertSame('Rina', $found['name_to']);                    // first name only
        $this->assertNull($found['phone']);
        $this->assertNull($found['address']);
        $this->assertStringNotContainsString('Secret street', json_encode($found));
        $this->assertStringNotContainsString('01711111111', json_encode($found));

        $this->assertNull($this->props($this->get($this->shopUrl($a, 'track?order=ORD-NOPE0000-250101')))['order']);
        $this->assertNull($this->props($this->get($this->shopUrl($b, "track?order=$no")))['order']);   // another shop's visitor
    }

    public function test_cancelling_and_the_status_history(): void
    {
        $this->withoutVite();
        [$a, $p] = $this->shop('acc-j');
        $me = $this->account($a);
        $no = $this->place($a, $p, [], $me)->json('order_number');

        // the shop moves it forward: every change is kept with its time
        tenancy()->runAs($a, function () use ($no) {
            $order = Order::where('order_number', $no)->first();
            $order->update(['order_status' => 'confirmed']);
            $order->update(['order_status' => 'shipped']);
            $this->assertSame(['confirmed', 'shipped'], OrderLogModel::where('order_id', $order->id)->orderBy('id')->pluck('new_status')->all());
        });
        $view = $this->props($this->actingAs($me, 'customer')->get($this->shopUrl($a, "account/orders/$no")));
        $this->assertSame(['pending', 'confirmed', 'processing', 'shipped', 'delivered'], collect($view['order']['timeline'])->pluck('key')->all());
        $this->assertSame([true, true, true, true, false], collect($view['order']['timeline'])->pluck('done')->all());   // a skipped step still counts as passed
        $this->assertFalse($view['order']['can_cancel']);

        $this->actingAs($me, 'customer')->post($this->shopUrl($a, "account/orders/$no/cancel"))->assertSessionHasErrors('cancel');
        $this->assertSame('shipped', tenancy()->runAs($a, fn () => Order::where('order_number', $no)->value('order_status')));

        // a pending order can be cancelled by its owner, and the history says it was the customer
        $second = $this->place($a, $p, [], $me)->json('order_number');
        $this->actingAs($me, 'customer')->post($this->shopUrl($a, "account/orders/$second/cancel"))->assertRedirect();
        tenancy()->runAs($a, function () use ($second) {
            $order = Order::where('order_number', $second)->first();
            $this->assertSame('cancelled', $order->order_status);
            $log = OrderLogModel::where('order_id', $order->id)->latest('id')->first();
            $this->assertSame('customer', $log->action_source);
            $this->assertSame('cancelled', $log->new_status);
        });
    }

    public function test_profile_and_password_changes(): void
    {
        [$a] = $this->shop('acc-k');
        $me = $this->account($a);

        $this->actingAs($me, 'customer')->post($this->shopUrl($a, 'account/profile'), ['name' => 'Rina Akter', 'district' => 'Dhaka', 'address' => 'Road 5'])->assertRedirect();
        $this->assertSame('Rina Akter', tenancy()->runAs($a, fn () => Account::first()->name));

        $this->actingAs($me, 'customer')->post($this->shopUrl($a, 'account/password'), ['current_password' => 'nope', 'password' => 'brandnew1'])->assertSessionHasErrors('current_password');
        $this->actingAs($me, 'customer')->post($this->shopUrl($a, 'account/password'), ['current_password' => 'secret12', 'password' => 'brandnew1'])->assertSessionHasNoErrors();
        $this->post($this->shopUrl($a, 'account/logout'));
        $this->post($this->shopUrl($a, 'account/login'), ['login' => '01711111111', 'password' => 'brandnew1'])->assertRedirect('/account');
    }

    public function test_customers_are_users_with_the_customer_role_and_never_reach_the_admin(): void
    {
        [$a] = $this->shop('acc-l');
        $owner = $this->makeOwner($a);
        $me = $this->account($a);

        // one users row with the Customer role, plus a CRM profile for the admin Customers list
        $row = tenancy()->runAs($a, fn () => AdminUser::withoutGlobalScopes()->where('phone', '01711111111')->first());
        $this->assertSame('Customer', tenancy()->runAs($a, fn () => $row->role()->withoutGlobalScopes()->first()->name));
        $this->assertSame($me->id, tenancy()->runAs($a, fn () => CustomerProfile::where('user_id', $me->id)->first()->user_id));
        $this->assertNotSame('secret12', $row->password);

        // the admin user model does not see customers (list, admin login, API tokens)
        $this->assertNull(tenancy()->runAs($a, fn () => AdminUser::find($me->id)));
        $this->assertSame(1, tenancy()->runAs($a, fn () => AdminUser::count()));   // the owner only
        $this->assertNotNull(tenancy()->runAs($a, fn () => AdminUser::find($owner->id)));
        $this->postJson($this->shopUrl($a, 'api/v1/login'), ['email' => '01711111111', 'password' => 'secret12'])->assertStatus(404);

        // the role is not offered in the admin role list
        $this->assertSame(0, tenancy()->runAs($a, fn () => \Modules\Management\UserManagement\Role\Database\Models\Model::where('serial_no', 9999)->count()));
    }

    public function test_the_admin_customers_list_follows_the_orders(): void
    {
        [$a, $p] = $this->shop('acc-m');
        $me = $this->account($a);
        $one = $this->place($a, $p, [], $me)->json('order_number');
        $this->place($a, $p, [], $me);

        $profile = fn () => tenancy()->runAs($a, fn () => CustomerProfile::where('user_id', $me->id)->first());
        $this->assertSame(2, (int) $profile()->total_orders);
        $this->assertEquals(2 * 2060, (float) $profile()->total_spent);

        tenancy()->runAs($a, fn () => Order::where('order_number', $one)->first()->update(['order_status' => 'cancelled']));
        $this->assertSame(1, (int) $profile()->total_orders);
    }

    public function test_forgot_password_sends_a_single_use_link_to_the_account_email(): void
    {
        $this->withoutVite();
        Mail::fake();
        [$a] = $this->shop('acc-n');
        $me = $this->account($a);
        tenancy()->runAs($a, fn () => Account::find($me->id)->update(['email' => 'rina@example.com']));

        // the same answer whoever asks: nothing tells a stranger whether an account exists
        $this->post($this->shopUrl($a, 'account/forgot'), ['login' => '01799999999'])->assertSessionHas('sent', true);
        Mail::assertNothingSent();

        $sent = null;
        \Illuminate\Support\Facades\Mail::shouldReceive('html')->andReturnUsing(function ($html) use (&$sent) { $sent = $html; });
        $this->post($this->shopUrl($a, 'account/forgot'), ['login' => 'rina@example.com'])->assertSessionHas('sent', true);
        $this->assertNotNull($sent);
        preg_match('#href="([^"]+)"#', $sent, $m);
        $link = html_entity_decode($m[1]);

        $this->assertTrue($this->props($this->get($link))['valid']);
        $this->post($link, ['password' => 'x'])->assertSessionHasErrors('password');                 // too short
        $this->post($link, ['password' => 'brandnew1'])->assertRedirect('/account');
        $this->assertAuthenticated('customer');

        // used once: the same link no longer works, and a tampered one never did
        $this->assertFalse($this->props($this->get($link))['valid']);
        $this->post($link, ['password' => 'another12'])->assertSessionHasErrors('password');
        $this->get(preg_replace('/signature=[a-f0-9]+/', 'signature=00', $link))->assertForbidden();

        $this->post($this->shopUrl($a, 'account/logout'));
        $this->post($this->shopUrl($a, 'account/login'), ['login' => '01711111111', 'password' => 'brandnew1'])->assertRedirect('/account');
    }

    public function test_wishlist_is_per_customer_and_per_shop(): void
    {
        [$a, $pa] = $this->shop('acc-o');
        [$b, $pb] = $this->shop('acc-p');
        $me = $this->account($a);
        $inactive = tenancy()->runAs($a, fn () => Product::create(['name' => 'Hidden', 'regular_price' => 100, 'status' => 'inactive']));

        // the wishlist is for signed-in customers only: a visitor gets nothing and is sent to the login page
        $this->postJson($this->shopUrl($a, 'account/wishlist/toggle'), ['product_id' => $pa->id, 'on' => true])->assertStatus(401);
        $this->postJson($this->shopUrl($a, 'account/wishlist/sync'), ['ids' => [$pa->id]])->assertStatus(401);
        $this->getJson($this->shopUrl($a, "wishlist/items?ids={$pa->id}"))->assertStatus(401);
        $this->get($this->shopUrl($a, 'wishlist'))->assertRedirect('/account/login?next=%2Fwishlist');
        $this->assertSame(0, \Modules\Management\CustomerManagement\Wishlist\Database\Models\Model::withoutGlobalScopes()->count());

        // products of another shop or not on sale are ignored
        $this->actingAs($me, 'customer')->postJson($this->shopUrl($a, 'account/wishlist/sync'), ['ids' => [$pa->id, $pb->id, $inactive->id]])
            ->assertOk()->assertJsonPath('ids', [$pa->id]);
        $this->postJson($this->shopUrl($a, 'account/wishlist/toggle'), ['product_id' => $pa->id, 'on' => false])->assertOk()->assertJsonPath('ids', []);
        $this->postJson($this->shopUrl($a, 'account/wishlist/toggle'), ['product_id' => $pa->id, 'on' => true])->assertOk()->assertJsonPath('ids', [$pa->id]);

        // the cards for the wishlist page: only this shop's products on sale
        $items = $this->getJson($this->shopUrl($a, "wishlist/items?ids={$pa->id},{$pb->id},{$inactive->id}"))->assertOk()->json('items');
        $this->assertSame([$pa->id], array_column($items, 'id'));
        $this->assertSame(1, \Modules\Management\CustomerManagement\Wishlist\Database\Models\Model::withoutGlobalScopes()->where('tenant_id', $a->id)->count());
    }

    public function test_blocking_a_customer_in_the_admin_blocks_their_login(): void
    {
        [$a] = $this->shop('acc-q');
        $me = $this->account($a);
        tenancy()->runAs($a, fn () => CustomerProfile::where('user_id', $me->id)->first()->update(['status' => 'inactive']));

        $this->post($this->shopUrl($a, 'account/login'), ['login' => '01711111111', 'password' => 'secret12'])->assertSessionHasErrors('login');
        $this->assertGuest('customer');

        tenancy()->runAs($a, fn () => CustomerProfile::where('user_id', $me->id)->first()->update(['status' => 'active']));
        $this->post($this->shopUrl($a, 'account/login'), ['login' => '01711111111', 'password' => 'secret12'])->assertRedirect('/account');
    }
}
