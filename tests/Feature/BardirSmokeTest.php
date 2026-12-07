<?php

namespace Tests\Feature;

use App\Models\Barber;
use App\Models\Service;
use App\Models\StockProduct;
use App\Models\User;
use App\Services\CommissionService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BardirSmokeTest extends TestCase
{
    use DatabaseTransactions;

    public function test_public_pages_and_endpoints_return_ok(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('BAR');
        $this->get('/antrean/booking')->assertStatus(200)->assertSee('Booking');
        $this->get('/antrean/display')->assertStatus(200)->assertSee('LIVE QUEUE DISPLAY');

        $this->getJson('/api/queue/public')
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->getJson('/api/queue/booking')
            ->assertStatus(200)
            ->assertJsonPath('success', true);
    }

    public function test_unauthenticated_api_returns_401(): void
    {
        $this->getJson('/api/dashboard')->assertStatus(401);
        $this->getJson('/api/transactions')->assertStatus(401);
    }

    public function test_login_and_me_endpoint(): void
    {
        $owner = User::where('role', 'owner')->first();
        $this->assertNotNull($owner);

        $this->postJson('/api/auth/login', [
            'email' => $owner->email,
            'password' => 'password123',
        ])->assertStatus(200)
          ->assertJsonPath('success', true)
          ->assertJsonPath('data.email', $owner->email);

        $this->getJson('/api/auth/me')
            ->assertStatus(200)
            ->assertJsonPath('data.role', 'owner');
    }

    public function test_owner_can_access_dashboard_payroll_and_checkout(): void
    {
        $owner = User::where('role', 'owner')->first();
        $service = Service::where('is_active', 1)->first();
        $barber = Barber::where('status', 'active')->first();

        $this->assertNotNull($owner);
        $this->assertNotNull($service);
        $this->assertNotNull($barber);

        $this->actingAs($owner)
            ->getJson('/api/dashboard')
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.mode', 'full')
            ->assertJsonStructure([
                'data' => [
                    'summary' => [
                        'today_customers',
                        'today_gross_revenue',
                        'today_commission_payout',
                        'today_net_owner',
                        'payment_breakdown',
                    ],
                ],
            ]);

        $this->actingAs($owner)
            ->getJson('/api/payroll')
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->actingAs($owner)
            ->postJson('/api/transactions', [
                'payment_method' => 'qris',
                'discount_amount' => 0,
                'notes' => 'Test Laravel 12 checkout',
                'items' => [
                    ['service_id' => $service->id, 'barber_id' => $barber->id],
                ],
            ])
            ->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.payment_method', 'qris');
    }

    public function test_public_booking_and_kasir_call_flow(): void
    {
        $owner = User::where('role', 'owner')->first();
        $service = Service::where('is_active', 1)->first();

        $bookingRes = $this->postJson('/api/queue/booking', [
            'customer_name' => 'Pelanggan Test Laravel',
            'service_id' => $service?->id,
        ])->assertStatus(201)
          ->assertJsonPath('success', true);

        $queueId = $bookingRes->json('data.id');

        $this->actingAs($owner)
            ->putJson('/api/queue', [
                'id' => $queueId,
                'status' => 'serving',
            ])
            ->assertStatus(200)
            ->assertJsonPath('success', true);
    }

    public function test_stock_adjust_and_rbac(): void
    {
        $owner = User::where('role', 'owner')->first();
        $product = StockProduct::first();
        if ($product) {
            $this->actingAs($owner)
                ->putJson('/api/stock', [
                    'id' => $product->id,
                    'adjust_qty' => 2,
                    'note' => 'Restock test',
                ])
                ->assertStatus(200)
                ->assertJsonPath('success', true);
        }

        $kasir = User::where('role', 'kasir')->first();
        if ($kasir) {
            $this->actingAs($kasir)
                ->getJson('/api/users')
                ->assertStatus(403);
        }
    }

    public function test_commission_service_calculations(): void
    {
        $this->assertSame(20000.0, CommissionService::calculate(50000, 20000, null));
        $this->assertSame(25000.0, CommissionService::calculate(50000, 20000, 25000));
        $this->assertSame(70000.0, CommissionService::ownerNet(100000, 30000));
    }
}
