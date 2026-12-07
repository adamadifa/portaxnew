<?php

namespace Tests\Feature;

use App\Models\Cabang;
use App\Models\Regional;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CabangTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected Regional $regional;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->regional = Regional::create([
            'kode_regional' => 'R01',
            'nama_regional' => 'JAWA BARAT',
        ]);
    }

    public function test_cabang_index_page_can_be_rendered(): void
    {
        Cabang::create([
            'kode_cabang' => 'TSM',
            'nama_cabang' => 'Tasikmalaya',
            'alamat_cabang' => 'Jl. Perintis Kemerdekaan No. 160',
            'telepon_cabang' => '081234567890',
            'lokasi_cabang' => '-7.3664, 108.2145',
            'radius_cabang' => 100,
            'kode_regional' => $this->regional->kode_regional,
            'kode_pt' => 'CRG',
            'nama_pt' => 'PT. CAHAYA RIANG GALUNGGUNG',
            'domain' => 'cahayarianggalunggung.portax.site',
            'urutan' => 1,
            'color_marker' => '#3b82f6',
            'status_aktif_cabang' => '1',
        ]);

        $response = $this
            ->actingAs($this->user)
            ->get(route('cabang.index'));

        $response->assertOk()
            ->assertSee('Data Cabang Operasional')
            ->assertSee('TSM')
            ->assertSee('TASIKMALAYA');
    }

    public function test_new_cabang_can_be_created(): void
    {
        $response = $this
            ->actingAs($this->user)
            ->post(route('cabang.store'), [
                'kode_cabang' => 'bdg',
                'nama_cabang' => 'Bandung',
                'alamat_cabang' => 'Komplek Kurdi Regency Blok C No 11',
                'telepon_cabang' => '08221234567',
                'lokasi_cabang' => '-6.9534, 107.5343',
                'radius_cabang' => 200,
                'kode_regional' => $this->regional->kode_regional,
                'kode_pt' => 'ipp',
                'nama_pt' => 'PT. INTIRASA PANGAN PERSADA',
                'domain' => 'intirasapanganpersada.portax.site',
                'urutan' => 2,
                'color_marker' => '#000000',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('cabang.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('cabang', [
            'kode_cabang' => 'BDG',
            'nama_cabang' => 'Bandung',
            'kode_pt' => 'IPP',
            'kode_regional' => 'R01',
        ]);
    }

    public function test_cabang_can_be_updated(): void
    {
        $cabang = Cabang::create([
            'kode_cabang' => 'BGR',
            'nama_cabang' => 'Bogor',
            'alamat_cabang' => 'Jl Anyar No 7',
            'telepon_cabang' => '08123456789',
            'lokasi_cabang' => '-6.5154, 106.8644',
            'radius_cabang' => 200,
            'kode_regional' => $this->regional->kode_regional,
            'kode_pt' => 'ABD',
            'nama_pt' => 'PT. ASIA BOGOR DISTRIBUSI',
            'domain' => 'asiabogordistribusi.portax.site',
            'urutan' => 3,
            'color_marker' => '#000000',
            'status_aktif_cabang' => '1',
        ]);

        $response = $this
            ->actingAs($this->user)
            ->put(route('cabang.update', $cabang), [
                'nama_cabang' => 'Bogor Raya',
                'alamat_cabang' => 'Jl Anyar No 7 Revisi',
                'telepon_cabang' => '08999999999',
                'lokasi_cabang' => '-6.5154, 106.8644',
                'radius_cabang' => 250,
                'kode_regional' => $this->regional->kode_regional,
                'kode_pt' => 'abd',
                'nama_pt' => 'PT. ASIA BOGOR DISTRIBUSI',
                'domain' => 'asiabogordistribusi.portax.site',
                'urutan' => 3,
                'color_marker' => '#3b82f6',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('cabang.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('cabang', [
            'kode_cabang' => 'BGR',
            'nama_cabang' => 'Bogor Raya',
            'alamat_cabang' => 'Jl Anyar No 7 Revisi',
            'radius_cabang' => 250,
        ]);
    }

    public function test_cabang_can_be_deleted(): void
    {
        $cabang = Cabang::create([
            'kode_cabang' => 'DEL',
            'nama_cabang' => 'Cabang Dihapus',
            'alamat_cabang' => 'Alamat cabang',
            'telepon_cabang' => '0812345678',
            'lokasi_cabang' => '-6.0, 106.0',
            'radius_cabang' => 100,
            'kode_regional' => $this->regional->kode_regional,
            'kode_pt' => 'DEL',
            'nama_pt' => 'PT. DELETED',
            'urutan' => 99,
            'status_aktif_cabang' => '1',
        ]);

        $response = $this
            ->actingAs($this->user)
            ->delete(route('cabang.destroy', $cabang));

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('cabang.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('cabang', [
            'kode_cabang' => 'DEL',
        ]);
    }
}
