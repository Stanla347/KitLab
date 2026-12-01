<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\Pinjam;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AdminStatisticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_statistics_are_aggregated_for_the_selected_period(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $mostPopularKit = $this->createKit('Sensor paling populer');
        $otherKit = $this->createKit('Kit lainnya');
        $oldKit = $this->createKit('Kit periode lama');

        $this->createLoan($admin, $mostPopularKit, 2, now()->subDays(2));
        $this->createLoan($admin, $mostPopularKit, 3, now()->subDay());
        $this->createLoan($admin, $otherKit, 1, now()->subDay(), 'dikembalikan');
        $this->createLoan($admin, $oldKit, 7, now()->subDays(45));

        $response = $this->actingAs($admin)->get('/admin/pinjam?periode=7');

        $response->assertOk();

        $this->assertSame([
            'totalUnit' => 6,
            'totalTransaksi' => 3,
            'sedangDipinjam' => 3,
            'sudahDikembalikan' => 1,
        ], $response->viewData('statistik'));

        $datasets = $response->viewData('grafikDatasets');
        $this->assertSame('Sensor paling populer', $datasets[0]['label']);
        $this->assertSame(5, array_sum($datasets[0]['data']));
    }

    public function test_catalog_and_admin_inventory_are_paginated(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        foreach (range(1, 11) as $number) {
            $this->createKit('Kit '.$number);
        }

        $this->get('/katalog?page=2')
            ->assertOk()
            ->assertViewHas('daftarAlat', function ($daftarAlat): bool {
                return $daftarAlat->perPage() === 9
                    && $daftarAlat->currentPage() === 2
                    && $daftarAlat->count() === 2;
            });

        $this->actingAs($admin)->get('/admin/alat?page=2')
            ->assertOk()
            ->assertViewHas('daftarAlat', function ($daftarAlat): bool {
                return $daftarAlat->perPage() === 10
                    && $daftarAlat->currentPage() === 2
                    && $daftarAlat->count() === 1;
            });
    }

    private function createKit(string $name): Alat
    {
        return Alat::create([
            'nama_alat' => $name,
            'harga_sewa' => 1000,
            'stok_tersedia' => 10,
        ]);
    }

    private function createLoan(User $user, Alat $kit, int $quantity, Carbon $createdAt, string $status = 'dipinjam'): Pinjam
    {
        $pinjaman = Pinjam::create([
            'user_id' => $user->id,
            'alat_id' => $kit->id,
            'jumlah' => $quantity,
            'durasi_hari' => 1,
            'total_biaya' => $quantity * 1000,
            'status' => $status,
        ]);

        $pinjaman->created_at = $createdAt;
        $pinjaman->updated_at = $createdAt;
        $pinjaman->save();

        return $pinjaman;
    }
}
