<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Perpustakaan\Models\Buku;
use Tests\TestCase;

class BukuAccessTest extends TestCase
{
    use RefreshDatabase;

    private function dataBuku(array $ubah = []): array
    {
        return array_merge([
            'kode_buku' => 'BK-100',
            'judul' => 'Buku Uji',
            'penulis' => 'Penulis Uji',
            'kategori' => 'Uji',
            'stok' => 1,
        ], $ubah);
    }

    public function test_petugas_bisa_menambah_buku(): void
    {
        $petugas = User::factory()->create(['role' => User::ROLE_PETUGAS]);

        $response = $this->actingAs($petugas)
            ->postJson('/buku', $this->dataBuku());

        $response->assertCreated();
        $this->assertDatabaseHas('bukus', ['kode_buku' => 'BK-100']);
    }

    public function test_petugas_tidak_bisa_mengubah_dan_menghapus(): void
    {
        $petugas = User::factory()->create(['role' => User::ROLE_PETUGAS]);
        $buku = Buku::create($this->dataBuku());

        $this->actingAs($petugas)
            ->putJson('/buku/'.$buku->id, $this->dataBuku(['judul' => 'Diubah']))
            ->assertForbidden();

        $this->actingAs($petugas)
            ->deleteJson('/buku/'.$buku->id)
            ->assertForbidden();

        $this->assertDatabaseHas('bukus', ['judul' => 'Buku Uji']);
    }

    public function test_admin_bisa_mengubah_dan_menghapus(): void
    {
        $admin = User::factory()->admin()->create();
        $buku = Buku::create($this->dataBuku());

        $this->actingAs($admin)
            ->putJson('/buku/'.$buku->id, $this->dataBuku(['judul' => 'Diubah Admin']))
            ->assertOk();

        $this->assertDatabaseHas('bukus', ['judul' => 'Diubah Admin']);

        $this->actingAs($admin)
            ->deleteJson('/buku/'.$buku->id)
            ->assertOk();

        $this->assertDatabaseMissing('bukus', ['id' => $buku->id]);
    }

    public function test_tamu_tidak_bisa_mengakses_data_buku(): void
    {
        $this->get('/buku')->assertRedirect('/login');
        $this->getJson('/buku/data')->assertUnauthorized();
    }
}
