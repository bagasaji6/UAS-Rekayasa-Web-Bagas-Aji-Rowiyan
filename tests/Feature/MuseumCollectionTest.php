<?php

namespace Tests\Feature;

use App\Models\Koleksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MuseumCollectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_user_can_access_home_and_collection_detail(): void
    {
        $koleksi = Koleksi::factory()->create();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Jejak Budaya Nusantara');

        $this->get(route('koleksi.show', $koleksi))
            ->assertOk()
            ->assertSee($koleksi->deskripsi);
    }

    public function test_admin_pages_require_login(): void
    {
        $this->get(route('koleksi.index'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_login_with_username_and_password(): void
    {
        $user = User::factory()->create([
            'username' => 'museumadmin',
            'password' => 'rahasia123',
        ]);

        $this->post(route('login.submit'), [
            'username' => $user->username,
            'password' => 'rahasia123',
        ])->assertRedirect(route('koleksi.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_collection_validation_is_enforced(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('koleksi.store'), [])
            ->assertSessionHasErrors([
                'gambar',
                'nama_koleksi',
                'tahun',
                'kategori',
                'lokasi_penyimpanan',
                'asal_koleksi',
                'deskripsi',
            ]);
    }

    public function test_admin_can_create_update_and_delete_collection(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $payload = [
            'gambar' => UploadedFile::fake()->image('koleksi.jpg'),
            'nama_koleksi' => 'Gending Sriwijaya',
            'tahun' => 1950,
            'kategori' => 'Musik Tradisional',
            'lokasi_penyimpanan' => 'Galeri Musik - A2',
            'asal_koleksi' => 'Palembang',
            'deskripsi' => 'Dokumen lagu tradisional dari Sumatera Selatan.',
        ];

        $this->actingAs($user)
            ->post(route('koleksi.store'), $payload)
            ->assertRedirect(route('koleksi.index'));

        $koleksi = Koleksi::firstOrFail();
        $this->assertSame($payload['nama_koleksi'], $koleksi->nama_koleksi);
        Storage::disk('public')->assertExists($koleksi->gambar);
        $this->get(route('media.file', ['path' => $koleksi->gambar]))
            ->assertOk();

        $this->actingAs($user)
            ->put(route('koleksi.update', $koleksi), [
                'nama_koleksi' => 'Gending Sriwijaya Versi Baru',
                'tahun' => 1951,
                'kategori' => $payload['kategori'],
                'lokasi_penyimpanan' => $payload['lokasi_penyimpanan'],
                'asal_koleksi' => $payload['asal_koleksi'],
                'deskripsi' => $payload['deskripsi'],
            ])
            ->assertRedirect(route('koleksi.index'));

        $this->assertSame('Gending Sriwijaya Versi Baru', $koleksi->fresh()->nama_koleksi);

        $this->actingAs($user)
            ->delete(route('koleksi.destroy', $koleksi))
            ->assertRedirect(route('koleksi.index'));

        $this->assertDatabaseMissing('koleksis', ['id_koleksi' => $koleksi->id_koleksi]);
    }

    public function test_admin_can_export_collection_pdf(): void
    {
        $user = User::factory()->create();
        Koleksi::factory()->create();

        $this->actingAs($user)
            ->get(route('koleksi.export-pdf'))
            ->assertOk()
            ->assertHeader('content-disposition', 'attachment; filename=laporan-koleksi-museum.pdf');
    }
}
