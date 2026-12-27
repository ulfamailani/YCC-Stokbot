<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'staf', bool $active = true, ?string $email = null): User
    {
        return User::create(['name' => ucfirst($role), 'email' => $email ?? $role.'@uji.test', 'password' => 'password123', 'role' => $role, 'active' => $active]);
    }

    public function test_tamu_diarahkan_ke_halaman_masuk(): void
    {
        $this->get('/')->assertRedirect('/masuk');
        $this->get('/stok')->assertRedirect('/masuk');
    }

    public function test_login_berhasil_dan_gagal(): void
    {
        $this->user('admin');
        $this->post('/masuk', ['email' => 'admin@uji.test', 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->post('/masuk', ['email' => 'admin@uji.test', 'password' => 'password123'])->assertRedirect('/');
        $this->assertAuthenticated();
    }

    public function test_akun_nonaktif_tidak_bisa_masuk(): void
    {
        $this->user('staf', false);
        $this->post('/masuk', ['email' => 'staf@uji.test', 'password' => 'password123'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_staf_tidak_boleh_membuka_menu_admin(): void
    {
        $this->actingAs($this->user('staf'));
        $this->get('/laporan')->assertForbidden();
        $this->get('/kelola/pengguna')->assertForbidden();
        $this->get('/stok')->assertOk();
    }

    public function test_admin_boleh_membuka_menu_admin(): void
    {
        $this->actingAs($this->user('admin'));
        $this->get('/laporan')->assertOk();
        $this->get('/kelola/pengguna')->assertOk();
    }

    public function test_admin_mengubah_pengguna_dan_mereset_password(): void
    {
        $this->actingAs($this->user('admin'));
        $staf = $this->user('staf');

        $this->put("/kelola/pengguna/{$staf->id}", ['name' => 'Staf Baru', 'email' => 'staf@uji.test', 'role' => 'staf', 'password' => 'rahasia-baru-1'])->assertSessionHas('ok');

        $staf->refresh();
        $this->assertSame('Staf Baru', $staf->name);
        $this->assertTrue(password_verify('rahasia-baru-1', $staf->password));
    }

    public function test_password_kosong_tidak_mengubah_password_lama(): void
    {
        $this->actingAs($this->user('admin'));
        $staf = $this->user('staf');
        $lama = $staf->password;

        $this->put("/kelola/pengguna/{$staf->id}", ['name' => 'Staf', 'email' => 'staf@uji.test', 'role' => 'staf', 'password' => ''])->assertSessionHas('ok');

        $this->assertSame($lama, $staf->fresh()->password);
    }

    public function test_admin_terakhir_tidak_boleh_diturunkan_atau_dinonaktifkan(): void
    {
        $admin = $this->user('admin');
        $this->actingAs($admin);

        $this->put("/kelola/pengguna/{$admin->id}", ['name' => 'Admin', 'email' => $admin->email, 'role' => 'staf'])->assertSessionHas('err');
        $this->assertSame('admin', $admin->fresh()->role);

        $this->patch("/kelola/pengguna/{$admin->id}/toggle")->assertSessionHas('err');
        $this->assertTrue($admin->fresh()->active);
    }
}
