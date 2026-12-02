<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SipDesaApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_citizen_can_login_and_fetch_services_and_submissions(): void
    {
        $login = $this->postJson('/api/login', [
            'identifier' => 'warga@desa.id',
            'password' => 'password123',
        ]);

        $login->assertOk()
            ->assertJsonPath('user.role', 'warga')
            ->assertJsonStructure(['user', 'token']);

        $token = $login->json('token');

        $this->withToken($token)
            ->getJson('/api/layanan')
            ->assertOk()
            ->assertJsonCount(4, 'data');

        $this->withToken($token)
            ->getJson('/api/pengajuan')
            ->assertOk()
            ->assertJsonStructure(['data']);
    }

    public function test_citizen_can_register_and_complete_submission_lifecycle(): void
    {
        Storage::fake('public');

        $register = $this->postJson('/api/register', [
            'nik' => '3374011408959999',
            'name' => 'Budi Test',
            'email' => 'budi.test@desa.id',
            'alamat' => 'RT 01 / RW 02, Desa Sukamaju',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $register->assertCreated()
            ->assertJsonPath('user.role', 'warga');

        $wargaToken = $register->json('token');

        $create = $this->withToken($wargaToken)->post('/api/pengajuan', [
            'service_id' => 'LYN-01',
            'applicant_name' => 'Budi Test',
            'nik' => '3374011408959999',
            'alamat' => 'RT 01 / RW 02, Desa Sukamaju',
            'keperluan' => 'Pendaftaran kerja',
            'files' => [
                [
                    'key' => 'Scan KTP',
                    'file' => UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf'),
                ],
            ],
        ]);

        $create->assertCreated()
            ->assertJsonPath('data.status', 'Diajukan');

        $submissionId = $create->json('data.id');

        $petugasToken = $this->postJson('/api/login', [
            'identifier' => 'petugas@desa.id',
            'password' => 'password123',
        ])->json('token');

        $this->withToken($petugasToken)
            ->postJson("/api/pengajuan/{$submissionId}/kembalikan", [
                'catatan' => 'KTP kurang jelas',
                'target_key' => 'Scan KTP',
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'Perlu Perbaikan');

        $this->withToken($wargaToken)
            ->post("/api/pengajuan/{$submissionId}/revisi", [
                'file_key' => 'Scan KTP',
                'file' => UploadedFile::fake()->create('ktp_baru.pdf', 120, 'application/pdf'),
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'Diajukan');

        $this->withToken($petugasToken)
            ->postJson("/api/pengajuan/{$submissionId}/verifikasi")
            ->assertOk()
            ->assertJsonPath('data.status', 'Terverifikasi');

        $kadesToken = $this->postJson('/api/login', [
            'identifier' => 'kades@desa.id',
            'password' => 'password123',
        ])->json('token');

        $this->withToken($kadesToken)
            ->postJson("/api/pengajuan/{$submissionId}/sahkan")
            ->assertOk()
            ->assertJsonPath('data.status', 'Selesai');

        $this->withToken($kadesToken)
            ->getJson('/api/laporan')
            ->assertOk()
            ->assertJsonCount(4, 'chart');
    }
}
