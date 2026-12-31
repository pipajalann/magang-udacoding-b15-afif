<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use App\Models\LoanItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SipinjamWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'department' => 'Operasional',
            'is_active' => true,
        ]);
    }

    private function createBorrower(): User
    {
        return User::factory()->create([
            'role' => User::ROLE_PEMINJAM,
            'department' => 'Web Development',
            'is_active' => true,
        ]);
    }

    private function createSampleItems(): array
    {
        $category = Category::create([
            'name' => 'Laptop & Komputer',
            'slug' => 'laptop-komputer',
        ]);

        $laptop = Item::create([
            'category_id' => $category->id,
            'code' => Item::generateCode(),
            'name' => 'MacBook Pro M3',
            'condition' => 'baik',
            'stock' => 3,
        ]);

        $projector = Item::create([
            'category_id' => $category->id,
            'code' => Item::generateCode(),
            'name' => 'Proyektor Epson',
            'condition' => 'baik',
            'stock' => 2,
        ]);

        return [$category, $laptop, $projector];
    }

    public function test_rbac_blocks_borrower_from_admin_panel(): void
    {
        $borrower = $this->createBorrower();

        $this->actingAs($borrower)
            ->get(route('admin.dashboard'))
            ->assertStatus(403);

        $this->actingAs($borrower)
            ->get(route('borrower.catalog'))
            ->assertOk();
    }

    public function test_admin_can_create_item_with_auto_generated_code(): void
    {
        $admin = $this->createAdmin();
        $category = Category::create(['name' => 'Kamera', 'slug' => 'kamera']);

        $this->actingAs($admin)
            ->post(route('admin.items.store'), [
                'category_id' => $category->id,
                'name' => 'Sony A7 IV',
                'condition' => 'baik',
                'stock' => 2,
                'description' => 'Kamera utama',
            ])
            ->assertRedirect(route('admin.items.index'));

        $this->assertDatabaseHas('items', [
            'name' => 'Sony A7 IV',
            'code' => 'INV-0001',
            'stock' => 2,
        ]);
    }

    public function test_borrower_cannot_request_more_than_available_stock(): void
    {
        $borrower = $this->createBorrower();
        [, $laptop] = $this->createSampleItems();

        $this->actingAs($borrower)
            ->post(route('borrower.loans.store'), [
                'loan_date' => now()->toDateString(),
                'planned_return_date' => now()->addDays(2)->toDateString(),
                'purpose' => 'Workshop Laravel Batch 15',
                'items' => [
                    ['item_id' => $laptop->id, 'quantity' => 2],
                    ['item_id' => $laptop->id, 'quantity' => 2], // total 4 > stok 3
                ],
            ])
            ->assertSessionHasErrors('items');

        $this->assertDatabaseCount('loans', 0);
    }

    public function test_full_loan_approve_return_updates_stock_and_blocks_delete_while_borrowed(): void
    {
        $admin = $this->createAdmin();
        $borrower = $this->createBorrower();
        [, $laptop, $projector] = $this->createSampleItems();

        // 1. Peminjam mengajukan 2 barang sekaligus
        $this->actingAs($borrower)
            ->post(route('borrower.loans.store'), [
                'loan_date' => now()->toDateString(),
                'planned_return_date' => now()->addDays(3)->toDateString(),
                'purpose' => 'Demo project magang di ruang kelas',
                'items' => [
                    ['item_id' => $laptop->id, 'quantity' => 2],
                    ['item_id' => $projector->id, 'quantity' => 1],
                ],
            ])
            ->assertRedirect();

        $loan = Loan::with('loanItems')->firstOrFail();
        $this->assertSame(Loan::STATUS_MENUNGGU, $loan->status);
        $this->assertSame(3, $laptop->fresh()->stock); // belum berkurang saat menunggu

        // 2. Admin menyetujui -> stok berkurang secara atomik
        $this->actingAs($admin)
            ->post(route('admin.loans.approve', $loan), [
                'admin_note' => 'Disetujui untuk demo.',
            ])
            ->assertRedirect(route('admin.loans.show', $loan));

        $this->assertSame(Loan::STATUS_DIPINJAM, $loan->fresh()->status);
        $this->assertSame(1, $laptop->fresh()->stock);
        $this->assertSame(1, $projector->fresh()->stock);

        // 3. Barang yang sedang dipinjam TIDAK BOLEH dihapus
        $this->actingAs($admin)
            ->delete(route('admin.items.destroy', $laptop))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('items', ['id' => $laptop->id]);

        // 4. Admin mencatat pengembalian + kondisi barang -> stok bertambah kembali
        $conditions = [];
        foreach ($loan->loanItems as $li) {
            $conditions[$li->id] = $li->item_id === $projector->id ? 'rusak_ringan' : 'baik';
        }

        $this->actingAs($admin)
            ->post(route('admin.loans.return', $loan), [
                'returned_at' => now()->toDateString(),
                'return_note' => 'Kembali lengkap.',
                'conditions' => $conditions,
            ])
            ->assertRedirect(route('admin.loans.show', $loan));

        $this->assertSame(Loan::STATUS_DIKEMBALIKAN, $loan->fresh()->status);
        $this->assertSame(3, $laptop->fresh()->stock);
        $this->assertSame(2, $projector->fresh()->stock);
        $this->assertSame('rusak_ringan', $projector->fresh()->condition);
    }

    public function test_overdue_status_detected_automatically_with_red_badge(): void
    {
        $admin = $this->createAdmin();
        $borrower = $this->createBorrower();
        [, $laptop] = $this->createSampleItems();

        $loan = Loan::create([
            'loan_code' => Loan::generateLoanCode(),
            'user_id' => $borrower->id,
            'approved_by' => $admin->id,
            'loan_date' => now()->subDays(7)->toDateString(),
            'planned_return_date' => now()->subDays(3)->toDateString(),
            'status' => Loan::STATUS_DIPINJAM,
            'purpose' => 'Kegiatan luar kantor',
        ]);

        LoanItem::create([
            'loan_id' => $loan->id,
            'item_id' => $laptop->id,
            'quantity' => 1,
        ]);

        $this->assertTrue($loan->is_overdue);
        $this->assertSame(3, $loan->late_days);
        $this->assertSame('Terlambat', $loan->display_status);
        $this->assertSame('badge-danger', $loan->status_badge_class);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Terlambat +3 hari')
            ->assertSee('badge-danger');
    }

    public function test_reports_export_valid_pdf_and_excel(): void
    {
        $admin = $this->createAdmin();
        $borrower = $this->createBorrower();
        [, $laptop] = $this->createSampleItems();

        $loan = Loan::create([
            'loan_code' => Loan::generateLoanCode(),
            'user_id' => $borrower->id,
            'approved_by' => $admin->id,
            'loan_date' => now()->subDays(2)->toDateString(),
            'planned_return_date' => now()->addDays(2)->toDateString(),
            'status' => Loan::STATUS_DIPINJAM,
            'purpose' => 'Pelatihan internal',
        ]);

        LoanItem::create([
            'loan_id' => $loan->id,
            'item_id' => $laptop->id,
            'quantity' => 1,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reports.index', [
                'start_date' => now()->subDays(5)->toDateString(),
                'end_date' => now()->toDateString(),
            ]))
            ->assertOk()
            ->assertSee($loan->loan_code);

        $pdfResponse = $this->actingAs($admin)
            ->get(route('admin.reports.pdf'));

        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $pdfResponse->getContent());

        $excelResponse = $this->actingAs($admin)
            ->get(route('admin.reports.excel'));

        $excelResponse->assertOk();
        $this->assertStringContainsString(
            'spreadsheetml.sheet',
            (string) $excelResponse->headers->get('content-type')
        );
    }
}
