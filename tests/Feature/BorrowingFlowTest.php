<?php

namespace Tests\Feature;

use App\Models\Borrowing;
use App\Models\Tool;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BorrowingFlowTest extends TestCase
{
    use RefreshDatabase;

    private function makeTool(string $code, int $quantity, ?int $available = null): Tool
    {
        return Tool::create([
            'name' => 'Alat '.$code,
            'code' => $code,
            'category' => 'Uji',
            'condition' => 'baik',
            'location' => 'Lab Uji',
            'quantity' => $quantity,
            'quantity_available' => $available ?? $quantity,
            'description' => null,
        ]);
    }

    public function test_multi_item_borrowing_flow(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'username' => 'admin-uji']);
        $user = User::factory()->create(['role' => 'peminjam', 'username' => 'budi']);
        $toolA = $this->makeTool('UJI-001', 3);
        $toolB = $this->makeTool('UJI-002', 2);

        $this->actingAs($user)->post(route('borrowings.store'), [
            'borrower_name' => 'Budi',
            'due_at' => now()->addDays(3)->toDateString(),
            'notes' => 'Uji peminjaman',
            'items' => [
                ['tool_id' => $toolA->id, 'quantity' => 2],
                ['tool_id' => $toolB->id, 'quantity' => 1],
            ],
        ])->assertRedirect(route('borrowings.index'));

        $borrowing = Borrowing::with('items')->first();
        $this->assertNotNull($borrowing);
        $this->assertSame('diajukan', $borrowing->status);
        $this->assertCount(2, $borrowing->items);
        $this->assertSame(3, $toolA->fresh()->quantity_available);
        $this->assertDatabaseHas('notifications', ['notifiable_id' => $admin->id]);

        $this->actingAs($user)->get(route('borrowings.index'))
            ->assertOk()
            ->assertSee('Menunggu Persetujuan')
            ->assertDontSee('SETUJUI')
            ->assertDontSee('KEMBALIKAN');

        $this->actingAs($user)->patch(route('borrowings.approve', $borrowing))->assertForbidden();

        $this->actingAs($admin)->patch(route('borrowings.approve', $borrowing))->assertRedirect();
        $borrowing->refresh();
        $this->assertSame('disetujui', $borrowing->status);
        $this->assertSame(1, $toolA->fresh()->quantity_available);
        $this->assertSame(1, $toolB->fresh()->quantity_available);
        $this->assertNotNull($borrowing->borrowed_at);
        $this->assertDatabaseHas('notifications', ['notifiable_id' => $user->id]);

        $this->actingAs($user)->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Peminjaman Disetujui');

        $this->actingAs($admin)->patch(route('borrowings.return', $borrowing))->assertRedirect();
        $borrowing->refresh();
        $this->assertSame('dikembalikan', $borrowing->status);
        $this->assertSame(3, $toolA->fresh()->quantity_available);
        $this->assertSame(2, $toolB->fresh()->quantity_available);
        $this->assertNotNull($borrowing->returned_at);
    }

    public function test_authenticated_pages_render_for_admin_and_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'username' => 'admin-render']);
        $user = User::factory()->create(['role' => 'peminjam', 'username' => 'user-render']);
        $tool = $this->makeTool('UJI-006', 2);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Selamat Datang, user-render');
        $this->actingAs($user)->get(route('tools.index'))->assertOk();
        $this->actingAs($user)->get(route('tools.show', $tool))->assertOk();
        $this->actingAs($user)->get(route('borrowings.create'))
            ->assertOk()
            ->assertSee('Daftar Alat');
        $this->actingAs($user)->get(route('notifications.index'))->assertOk();
        $this->actingAs($user)->get(route('tools.create'))->assertForbidden();

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Selamat Datang, admin-render');
        $this->actingAs($admin)->get(route('tools.create'))->assertOk();
        $this->actingAs($admin)->get(route('tools.show', $tool))->assertOk();
        $this->actingAs($admin)->get(route('borrowings.index'))
            ->assertOk()
            ->assertSee('Kelola Peminjaman');
        $this->actingAs($admin)->get(route('borrowings.create'))->assertOk();
    }

    public function test_user_cannot_request_unavailable_tool(): void
    {
        $user = User::factory()->create(['role' => 'peminjam']);
        $tool = $this->makeTool('UJI-003', 1, 0);

        $this->actingAs($user)->post(route('borrowings.store'), [
            'borrower_name' => 'Budi',
            'items' => [['tool_id' => $tool->id, 'quantity' => 1]],
        ])->assertSessionHasErrors('items');

        $this->assertDatabaseCount('borrowings', 0);
    }

    public function test_user_only_sees_their_own_borrowings(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $userA = User::factory()->create(['role' => 'peminjam', 'username' => 'user-a']);
        $userB = User::factory()->create(['role' => 'peminjam', 'username' => 'user-b']);
        $toolA = $this->makeTool('UJI-004', 2);
        $toolB = $this->makeTool('UJI-005', 2);

        foreach ([[$userA, 'Peminjam A', $toolA], [$userB, 'Peminjam B', $toolB]] as [$user, $name, $tool]) {
            $borrowing = Borrowing::create([
                'tool_id' => $tool->id,
                'user_id' => $user->id,
                'borrower_name' => $name,
                'borrowed_at' => now(),
                'status' => 'diajukan',
            ]);

            $borrowing->items()->create([
                'tool_id' => $tool->id,
                'quantity' => 1,
            ]);
        }

        $this->actingAs($userA)->get(route('borrowings.index'))
            ->assertOk()
            ->assertSee('Alat UJI-004')
            ->assertDontSee('Alat UJI-005');

        $this->actingAs($admin)->get(route('borrowings.index'))
            ->assertOk()
            ->assertSee('Peminjam A')
            ->assertSee('Peminjam B')
            ->assertSee('Alat UJI-004')
            ->assertSee('Alat UJI-005');
    }
}
