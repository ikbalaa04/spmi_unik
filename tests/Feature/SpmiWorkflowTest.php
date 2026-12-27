<?php

namespace Tests\Feature;

use App\Berkas;
use App\Element;
use App\Indikator;
use App\Jenjang;
use App\L1;
use App\L2;
use App\L3;
use App\L4;
use App\SiteSetting;
use App\Prodi;
use App\Target;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SpmiWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private $prodi;
    private $jenjang;
    private $criterion;
    private $indicator;
    private $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->jenjang = Jenjang::create(['name' => 'Sarjana', 'kode' => 'S1']);
        $this->prodi = Prodi::create([
            'name' => 'Ekonomi Syariah', 'kode' => 'EKOSY-S1', 'jenjang_id' => $this->jenjang->id,
        ]);
        $this->criterion = L1::create(['name' => 'A. Kondisi Eksternal', 'jenjang_id' => $this->jenjang->id]);
        $this->indicator = Indikator::create(['dec' => 'Dokumen kurikulum', 'jenjang_id' => $this->jenjang->id]);
        $this->admin = $this->createUser('Admin');
    }

    public function testPenilaianOpensWithPartialTargetsAndNoElementsForACriterion()
    {
        $otherCriterion = L1::create(['name' => 'B. Profil Program Studi', 'jenjang_id' => $this->jenjang->id]);
        Target::create(['prodi_id' => $this->prodi->id, 'l1_id' => $this->criterion->id, 'value' => 4]);

        $this->actingAs($this->admin)->get('/prodi/EKOSY-S1')->assertOk()
            ->assertSee('Ekonomi Syariah')->assertSee('data: [4,null]', false);
        $this->get('/prodi/EKOSY-S1/' . rawurlencode($this->criterion->name))->assertOk()
            ->assertSee('Belum ada elemen penilaian');
        $this->get('/prodi/EKOSY-S1/' . rawurlencode($otherCriterion->name))->assertOk()
            ->assertSee('belum ditetapkan');

        $this->post('/element/store', [
            'prodi_id' => $this->prodi->id, 'l1_id' => [$this->criterion->id],
            'bobot' => 1, 'ind_id' => $this->indicator->id,
        ])->assertRedirect('/element/EKOSY-S1');

        $this->get('/element/EKOSY-S1')->assertOk();
        $this->get('/prodi/EKOSY-S1')->assertOk()->assertSee('Dokumen kurikulum');
        $this->get('/diagram/EKOSY-S1')->assertOk();
        $this->get('/prodi/PRODI-TIDAK-ADA')->assertNotFound();
    }

    public function testTargetCreationKeepsExistingTargetValuesAndCanBeRepeated()
    {
        $otherJenjang = Jenjang::create(['name' => 'Pascasarjana', 'kode' => 'S2']);
        L1::create(['name' => 'Kriteria untuk S2', 'jenjang_id' => $otherJenjang->id]);
        $otherCriterion = L1::create(['name' => 'B. Profil', 'jenjang_id' => $this->jenjang->id]);
        Target::create(['prodi_id' => $this->prodi->id, 'l1_id' => $this->criterion->id, 'value' => 8]);

        $this->actingAs($this->admin)->get('/target/create-target/EKOSY-S1')->assertStatus(405);
        $this->post('/target/create-target/EKOSY-S1')->assertRedirect('/target/EKOSY-S1');
        $this->post('/target/create-target/EKOSY-S1')->assertRedirect('/target/EKOSY-S1');
        $this->assertSame(2, Target::count());
        $this->assertDatabaseHas('targets', ['l1_id' => $this->criterion->id, 'value' => 8]);
        $this->assertDatabaseHas('targets', ['l1_id' => $otherCriterion->id, 'value' => 0]);
        $this->get('/target/EKOSY-S1')->assertOk();
    }

    public function testEvidenceChangesRecalculateScoresAndProtectFiles()
    {
        Storage::fake('local');
        $element = Element::create([
            'prodi_id' => $this->prodi->id, 'l1_id' => $this->criterion->id,
            'l2_id' => 0, 'l3_id' => 0, 'l4_id' => 0, 'indikator_id' => $this->indicator->id,
            'bobot' => 1, 'min_akreditasi' => 3,
        ]);
        $this->actingAs($this->admin);
        foreach ([2, 4] as $score) {
            $this->post('/element/store-berkas', [
                'element_id' => $element->id, 'file_name' => 'Bukti kurikulum',
                'score' => $score, 'file' => $this->pdf(),
            ])->assertRedirect('/element/EKOSY-S1');
        }

        $evidence = $element->berkas()->orderBy('id')->get();
        $this->assertNotSame($evidence[0]->file, $evidence[1]->file);
        $fileRoute = route('berkas.file', $evidence[0]);
        $this->get($fileRoute)->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->get('/document/' . $evidence[0]->file)->assertNotFound();
        $this->get('/berkas/' . $evidence[0]->id)->assertOk();
        $this->get('/berkas/edit/' . $evidence[0]->id)->assertOk();
        $this->get('/element/syarat-akreditasi/' . $element->id)->assertOk();
        $this->put('/element/put-unggul/' . $element->id, ['min' => 2])->assertRedirect('/element/EKOSY-S1');
        $this->assertDatabaseHas('elements', ['id' => $element->id, 'status_unggul' => 'Y']);
        $this->assertDatabaseHas('elements', [
            'id' => $element->id, 'count_berkas' => 2, 'score_hitung' => 3, 'status_akreditasi' => 'Y',
        ]);

        $this->put('/element/bobot/put/' . $element->id, ['bobot' => 0.5])->assertRedirect();
        $this->put('/berkas/put/' . $evidence[0]->id, [
            'file_name' => $evidence[0]->file_name, 'score' => 0,
        ])->assertRedirect();
        $this->assertDatabaseHas('elements', [
            'id' => $element->id, 'count_berkas' => 2, 'score_hitung' => 1, 'status_akreditasi' => 'N',
        ]);
        $this->delete('/berkas/hapus/' . $evidence[0]->id)->assertRedirect();
        Storage::disk('local')->assertMissing('document/' . $evidence[0]->file);
        $this->assertDatabaseHas('elements', [
            'id' => $element->id, 'count_berkas' => 1, 'score_berkas' => 4, 'score_hitung' => 2,
        ]);
        $this->delete('/berkas/hapus/' . $evidence[1]->id)->assertRedirect();
        $this->assertDatabaseHas('elements', [
            'id' => $element->id, 'count_berkas' => 0, 'score_berkas' => 0, 'score_hitung' => 0,
        ]);

        $this->post('/element/store-berkas', [
            'element_id' => $element->id, 'file_name' => 'Bukti', 'score' => 4,
            'file' => UploadedFile::fake()->create('dokumen.txt', 1, 'text/plain'),
        ])->assertSessionHasErrors('file');
        $this->assertSame(0, Berkas::count());
    }

    public function testAdminCanManageInstitutionAndPublicTableListsBothAccreditations()
    {
        $data = [
            'nama_institusi' => 'Universitas Contoh',
            'peringkat' => 'Unggul', 'nomor_sk' => '42/SK/2026',
            'tanggal_akreditasi' => '2026-12-01',
            'sertifikat_url' => 'https://example.edu/sertifikat.pdf',
        ];

        $this->actingAs($this->admin)->get('/pengaturan/akreditasi')->assertOk()
            ->assertSee('Tambah Akreditasi Institusi');
        $this->post('/pengaturan/akreditasi/institusi', $data)->assertRedirect('/pengaturan/akreditasi');
        $this->post('/pengaturan/akreditasi/institusi', $data)->assertSessionHasErrors('nama_institusi');
        $this->post('/pengaturan/akreditasi', [
            'prodi_id' => $this->prodi->id, 'fakultas' => 'Ekonomi', 'nomor_sk' => '42/PRODI/2026',
        ] + $data)->assertRedirect('/pengaturan/akreditasi');

        $this->get('/akreditasi')->assertOk()->assertSee('Universitas Contoh')->assertSee('Ekonomi Syariah')->assertSee('42/PRODI/2026');
        $this->get('/pengaturan/akreditasi')->assertOk()->assertSee('Universitas Contoh');
        $this->put('/pengaturan/akreditasi/institusi', ['peringkat' => 'Baik Sekali'] + $data)->assertRedirect();
        $this->get('/akreditasi')->assertOk()->assertSee('Baik Sekali');
        $this->delete('/pengaturan/akreditasi/institusi')->assertRedirect();
        $this->get('/akreditasi')->assertOk()->assertDontSee('Universitas Contoh')->assertSee('Ekonomi Syariah');
    }

    public function testRoleAndProgramAccessAreEnforced()
    {
        $student = $this->createUser('Mahasiswa', $this->prodi->kode);
        $other = Prodi::create([
            'name' => 'Program Lain', 'kode' => 'LAIN-S1', 'jenjang_id' => $this->jenjang->id,
        ]);
        $evidence = Berkas::create([
            'prodi_id' => $other->id, 'file_name' => 'Bukti', 'file' => 'bukti.pdf', 'score' => 1,
        ]);

        $this->get(route('berkas.file', $evidence))->assertRedirect('/login');
        $this->actingAs($student)->get('/users')->assertForbidden();
        $this->get('/pengaturan/akreditasi')->assertForbidden();
        $this->get('/prodi/EKOSY-S1')->assertOk();
        $this->get('/prodi/LAIN-S1')->assertForbidden();
        $this->get(route('berkas.file', $evidence))->assertForbidden();
        $this->post('/target/create-target/EKOSY-S1')->assertForbidden();
    }

    public function testMainPagesRenderWithConfiguredProgramsAndCriteria()
    {
        foreach (['/', '/login', '/diagram', '/tabel/EKOSY-S1', '/single-search', '/multiple-search', '/akreditasi'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->actingAs($this->admin);
        foreach ([
            '/dashboard', '/profil', '/kriteria/S1', '/sub-kriteria/l2', '/sub-kriteria/l2/S1',
            '/sub-kriteria/l3', '/sub-kriteria/l3/S1', '/sub-kriteria/l4', '/sub-kriteria/l4/S1',
            '/indikator/S1', '/element/tambah?prodi=EKOSY-S1', '/berkas/cari', '/jenjang-pendidkan',
            '/program-studi', '/pengaturan/identitas-situs', '/users', '/target',
            '/data/mahasiswa/EKOSY-S1', '/data/mahasiswa/tambah/EKOSY-S1',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function testLoginProfileAndLogout()
    {
        $this->post('/proses', ['email' => $this->admin->email, 'password' => 'different'])
            ->assertRedirect('/login');
        $this->assertGuest();
        $this->post('/proses', ['email' => $this->admin->email, 'password' => 'password-example'])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->admin);

        $this->put('/profil', ['name' => 'Admin SPMI', 'email' => $this->admin->email])
            ->assertRedirect('/profil');
        $this->assertSame('Admin SPMI', $this->admin->fresh()->name);
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function testSearchAndDropdownsHandleOptionalFilters()
    {
        Berkas::create([
            'prodi_id' => $this->prodi->id, 'l1_id' => $this->criterion->id,
            'file_name' => 'Bukti EKOSY', 'file' => 'bukti.pdf', 'score' => 1,
        ]);

        $this->post('/single-search/hasil', ['filename' => 'EKOSY'])->assertOk()->assertSee('Bukti EKOSY');
        $this->post('/multi-search/hasil', [
            'prodi_id' => $this->prodi->id, 'l1_id' => [$this->criterion->id], 'l2_id' => null,
        ])->assertOk()->assertSee('Bukti EKOSY');
        $this->post('/multi-search/hasil', [])->assertSessionHasErrors('prodi_id');

        $this->post('/dropdownlist/getPro', ['jenjang_id' => $this->jenjang->id])
            ->assertOk()->assertSee('Ekonomi Syariah');
        $this->post('/dropdownlist/getl1', ['jenjang_id' => [$this->jenjang->id]])
            ->assertOk()->assertSee($this->criterion->name);

        $this->actingAs($this->admin);
        $this->post('/berkas/hasil', ['jenjang_id' => $this->jenjang->id, 'prodi_id' => $this->prodi->id])
            ->assertOk()->assertSee('Bukti EKOSY');
        foreach (['getl2nu', 'getl3nu', 'getl4nu'] as $endpoint) {
            $this->post('/dropdownlist/' . $endpoint)->assertOk()->assertSee('Pilih Level');
        }
    }

    public function testAdminCanCreateAssessmentReferenceDataAndMaintainProgramAssignments()
    {
        $this->actingAs($this->admin);

        $this->post('/jenjang-pendidikan/post', ['name' => 'Diploma', 'kode' => 'D3'])->assertRedirect();
        $jenjang = Jenjang::where('kode', 'D3')->firstOrFail();
        $this->post('/program-studi/post', [
            'name' => 'Akuntansi', 'kode' => 'AKT-D3', 'jenjang_id' => $jenjang->id,
        ])->assertRedirect();
        $prodi = Prodi::where('kode', 'AKT-D3')->firstOrFail();
        $this->post('/users/store', [
            'prodi_kode' => $prodi->kode, 'name' => 'Ketua Program Akuntansi', 'role' => 'Ketua Program Studi',
            'email' => 'kaprodi@example.edu', 'password' => 'password-example',
        ])->assertRedirect('/users');
        $this->put('/program-studi/put/' . $prodi->id, [
            'name' => 'Akuntansi', 'kode' => 'AKUNTANSI-D3', 'jenjang_id' => $jenjang->id,
        ])->assertRedirect();
        $this->assertDatabaseHas('users', ['email' => 'kaprodi@example.edu', 'prodi_kode' => 'AKUNTANSI-D3']);

        $this->post('/kriteria/store', [
            'jenjang' => $jenjang->id, 'name' => 'B. Profil', 'url' => '/kriteria/D3',
        ])->assertRedirect('/kriteria/D3');
        $this->post('/indikator/store', [
            'jenjang' => $jenjang->id, 'dec' => 'Bukti baru', 'url' => '/indikator/D3',
        ])->assertRedirect('/indikator/D3');
        $indicator = Indikator::where('jenjang_id', $jenjang->id)->firstOrFail();
        $this->post('/indikator/store-score', [
            'indikator_id' => $indicator->id, 'name' => 'Memenuhi', 'value' => 4,
        ])->assertRedirect('/indikator/D3');
        $this->get('/indikator/cek-score/' . $indicator->id)->assertOk()->assertSee('Memenuhi');
    }

    public function testSubCriteriaCanBeCreatedEditedAndDisplayedAtEachLevel()
    {
        $this->actingAs($this->admin);
        $parent = $this->criterion;
        $models = [2 => L2::class, 3 => L3::class, 4 => L4::class];

        foreach ($models as $level => $model) {
            $base = '/sub-kriteria/l' . $level;
            $parentField = 'l' . ($level - 1) . '_id';
            $data = ['jenjang_id' => $this->jenjang->id, $parentField => $parent->id, 'name' => 'Level ' . $level];

            $this->post($base . '/post', $data)->assertRedirect($base . '/S1');
            $criterion = $model::where('name', $data['name'])->firstOrFail();
            $this->put($base . '/put/' . $criterion->id, ['name' => 'Diperbarui ' . $level] + $data)
                ->assertRedirect($base . '/S1');
            $this->get($base . '/S1')->assertOk()->assertSee('Diperbarui ' . $level);
            $parent = $criterion;
        }
    }

    public function testAdminCanSaveSiteIdentity()
    {
        $this->actingAs($this->admin)->put(
            '/pengaturan/identitas-situs',
            ['campus_name' => 'Universitas Uji'] + SiteSetting::defaults()
        )->assertRedirect('/pengaturan/identitas-situs');
        $this->assertDatabaseHas('site_settings', ['campus_name' => 'Universitas Uji']);
        $this->get('/pengaturan/identitas-situs')->assertOk()->assertSee('Universitas Uji');
    }

    private function createUser($role, $prodi = null)
    {
        return User::create([
            'name' => $role,
            'email' => strtolower($role) . '@example.edu',
            'role' => $role,
            'prodi_kode' => $prodi,
            'password' => Hash::make('password-example'),
        ]);
    }

    private function pdf()
    {
        return UploadedFile::fake()->createWithContent('bukti.pdf', "%PDF-1.4\n%%EOF\n");
    }
}
