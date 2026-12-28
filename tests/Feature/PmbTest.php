<?php

namespace Tests\Feature;

use App\Models\Gelombang;
use App\Models\Pendaftar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PmbTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['pmb.admin_email' => 'admin@contoh.test', 'pmb.admin_password' => 'rahasia-panjang-1']);
        $this->seed();
        Storage::fake('local');
        Carbon::setTestNow('2027-01-20 10:00:00');
    }

    private function isian(array $ubah = []): array
    {
        return $ubah + [
            'nama_lengkap' => 'Siswa Uji', 'nisn' => '0012345678', 'nik' => '3524000000000001',
            'jenis_kelamin' => 'P', 'tempat_lahir' => 'Lamongan', 'tanggal_lahir' => '2011-05-01',
            'alamat' => 'Desa Contoh', 'asal_sekolah' => 'MTs Contoh', 'nama_ayah' => 'Ayah',
            'nama_ibu' => 'Ibu', 'wa_ortu' => '081234567890', 'keterampilan' => 'Multimedia',
        ];
    }

    private function buatUser(string $email): User
    {
        return User::create(['name' => 'Uji', 'email' => $email, 'password' => bcrypt('password123')]);
    }

    public function test_halaman_publik_terbuka(): void
    {
        $this->get('/')->assertOk()->assertSee('Rp2.605.000')->assertSee('Gelombang 1 sedang dibuka');
        $this->get('/daftar')->assertOk();
        $this->get('/masuk')->assertOk();
    }

    public function test_alur_daftar_sampai_diterima(): void
    {
        $this->post('/daftar', ['name' => 'Siswa', 'email' => 'S@contoh.test', 'password' => 'password123', 'password_confirmation' => 'password123'])
            ->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertOk();
        $this->get('/formulir')->assertOk();
        $this->post('/formulir', $this->isian())->assertRedirect('/dashboard')->assertSessionHasNoErrors();

        $this->post('/kirim')->assertSessionHasErrors('kirim');

        foreach (config('pmb.berkas') as $jenis => [, $wajib]) {
            if ($wajib) {
                $file = UploadedFile::fake()->image("$jenis.jpg");
                $this->post('/berkas', ['jenis' => $jenis, 'file' => $file])->assertSessionHasNoErrors();
            }
        }
        $this->post('/kirim')->assertSessionHasNoErrors();
        $p = Pendaftar::first();
        $this->assertSame('dikirim', $p->status);
        $this->assertSame('Gelombang 1', $p->gelombang->nama);
        $this->get('/bukti')->assertOk()->assertSee($p->nomor);
        $this->get('/dashboard')->assertOk();
        $this->post('/formulir', $this->isian())->assertForbidden();
        $this->get('/admin')->assertForbidden();

        $this->actingAs(User::where('is_admin', true)->first());
        $this->get('/admin')->assertOk()->assertSee('Siswa Uji');
        $this->get("/admin/pendaftar/{$p->id}")->assertOk();
        $this->get('/admin/gelombang')->assertOk();
        $this->post("/admin/pendaftar/{$p->id}", ['status' => 'perbaikan'])->assertSessionHasErrors('catatan');
        $this->post("/admin/pendaftar/{$p->id}", ['status' => 'diterima'])->assertSessionHasNoErrors();
        $this->assertSame('diterima', $p->fresh()->status);
        $this->assertStringContainsString('0012345678', $this->get('/admin/ekspor')->assertOk()->streamedContent());
    }

    public function test_berkas_orang_lain_tidak_bisa_dibuka(): void
    {
        $a = $this->buatUser('a@contoh.test');
        $this->actingAs($a)->post('/formulir', $this->isian());
        $this->post('/berkas', ['jenis' => 'kk', 'file' => UploadedFile::fake()->image('kk.jpg')]);
        $id = Pendaftar::first()->berkas()->first()->id;

        $this->get("/berkas/$id")->assertOk();
        $this->actingAs($this->buatUser('b@contoh.test'))->get("/berkas/$id")->assertForbidden();
    }

    public function test_tidak_bisa_kirim_sebelum_gelombang_dibuka(): void
    {
        Carbon::setTestNow('2027-01-13 10:00:00');
        $this->assertNull(Gelombang::aktif());
    }

    public function test_tidak_bisa_mendaftarkan_diri_sebagai_admin(): void
    {
        $this->post('/daftar', ['name' => 'X', 'email' => 'x@contoh.test', 'password' => 'password123', 'password_confirmation' => 'password123', 'is_admin' => 1]);
        $this->assertFalse(User::where('email', 'x@contoh.test')->first()->is_admin);
    }
}
