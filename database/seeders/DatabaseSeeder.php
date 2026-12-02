<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceRequirement;
use App\Models\Submission;
use App\Models\SubmissionFile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        $users = [
            [
                'id' => 1,
                'role' => 'warga',
                'role_label' => 'Warga',
                'name' => "Fa'iq Damar",
                'initials' => 'FD',
                'email' => 'warga@desa.id',
                'nik' => '3374011408950004',
                'masked_nik' => '3374 •••• •••• 0004',
                'alamat' => 'RT 03 / RW 05, Dusun Krajan, Desa Sukamaju',
                'rt_scope' => 'RT 03 / RW 05',
                'password' => $password,
            ],
            [
                'id' => 11,
                'role' => 'ketua_rt',
                'role_label' => 'Ketua RT 03',
                'name' => 'Bapak Sutikno',
                'initials' => 'ST',
                'email' => 'rt03@desa.id',
                'nik' => '3374011005750003',
                'masked_nik' => '3374 •••• •••• 0003',
                'alamat' => 'RT 03 / RW 05, Dusun Krajan, Desa Sukamaju',
                'rt_scope' => 'RT 03 / RW 05',
                'password' => $password,
            ],
            [
                'id' => 2,
                'role' => 'petugas',
                'role_label' => 'Petugas Desa',
                'name' => 'Rina Kurnia',
                'initials' => 'RK',
                'email' => 'petugas@desa.id',
                'nik' => '3374012205910002',
                'masked_nik' => '3374 •••• •••• 0002',
                'alamat' => 'Kantor Balai Desa Sukamaju',
                'rt_scope' => null,
                'password' => $password,
            ],
            [
                'id' => 3,
                'role' => 'kepala_desa',
                'role_label' => 'Kepala Desa',
                'name' => 'H. Hendra Wijaya',
                'initials' => 'KD',
                'email' => 'kades@desa.id',
                'nik' => '3374010304780001',
                'masked_nik' => '3374 •••• •••• 0001',
                'alamat' => 'Desa Sukamaju, Kecamatan Sukamaju',
                'rt_scope' => null,
                'password' => $password,
            ],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(['id' => $u['id']], $u);
        }

        // Sync PostgreSQL sequence for users.id after explicit IDs
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("SELECT setval(pg_get_serial_sequence('users', 'id'), COALESCE((SELECT MAX(id) FROM users), 1))");
        }

        $services = [
            [
                'id' => 'LYN-01',
                'kode' => 'LYN-01',
                'slug' => 'domisili',
                'name' => 'Surat Keterangan Domisili',
                'short_name' => 'Domisili',
                'letter_title' => 'SURAT KETERANGAN DOMISILI',
                'letter_code' => '470',
                'description' => 'Keterangan tempat tinggal untuk keperluan administrasi dan pendaftaran.',
                'updated_at_label' => '12 Okt',
                'active' => true,
                'requirements' => [
                    ['req_key' => 'req-1', 'label' => 'Scan KTP', 'required' => true],
                    ['req_key' => 'req-2', 'label' => 'Scan KK', 'required' => true],
                    ['req_key' => 'req-3', 'label' => 'Pengantar RT/RW', 'required' => true],
                ],
            ],
            [
                'id' => 'LYN-02',
                'kode' => 'LYN-02',
                'slug' => 'sktm',
                'name' => 'Surat Keterangan Tidak Mampu (SKTM)',
                'short_name' => 'SKTM',
                'letter_title' => 'SURAT KETERANGAN TIDAK MAMPU',
                'letter_code' => '401',
                'description' => 'Keterangan kondisi ekonomi untuk bantuan pendidikan dan kesehatan.',
                'updated_at_label' => '08 Okt',
                'active' => true,
                'requirements' => [
                    ['req_key' => 'req-4', 'label' => 'Scan KTP', 'required' => true],
                    ['req_key' => 'req-5', 'label' => 'Scan KK', 'required' => true],
                    ['req_key' => 'req-6', 'label' => 'Foto rumah', 'required' => true],
                ],
            ],
            [
                'id' => 'LYN-03',
                'kode' => 'LYN-03',
                'slug' => 'ktp-kk',
                'name' => 'Surat Pengantar KTP / KK',
                'short_name' => 'Pengantar KTP / KK',
                'letter_title' => 'SURAT PENGANTAR KTP / KK',
                'letter_code' => '474',
                'description' => 'Pengantar pembuatan atau perubahan KTP dan Kartu Keluarga di kecamatan.',
                'updated_at_label' => '02 Okt',
                'active' => true,
                'requirements' => [
                    ['req_key' => 'req-7', 'label' => 'KTP lama', 'required' => true],
                    ['req_key' => 'req-8', 'label' => 'Scan KK', 'required' => true],
                    ['req_key' => 'req-9', 'label' => 'Pas foto 3x4', 'required' => true],
                ],
            ],
            [
                'id' => 'LYN-04',
                'kode' => 'LYN-04',
                'slug' => 'sku',
                'name' => 'Surat Keterangan Usaha (SKU)',
                'short_name' => 'SKU',
                'letter_title' => 'SURAT KETERANGAN USAHA',
                'letter_code' => '503',
                'description' => 'Bukti usaha mikro untuk pengajuan modal, izin, dan rekening usaha.',
                'updated_at_label' => '25 Sep',
                'active' => true,
                'requirements' => [
                    ['req_key' => 'req-10', 'label' => 'Scan KTP', 'required' => true],
                    ['req_key' => 'req-11', 'label' => 'Foto usaha', 'required' => true],
                    ['req_key' => 'req-12', 'label' => 'Pengantar RT/RW', 'required' => true],
                ],
            ],
        ];

        foreach ($services as $svc) {
            $reqs = $svc['requirements'];
            unset($svc['requirements']);

            Service::updateOrCreate(['id' => $svc['id']], $svc);
            ServiceRequirement::where('service_id', $svc['id'])->delete();

            foreach ($reqs as $idx => $req) {
                ServiceRequirement::create([
                    'req_key' => $req['req_key'],
                    'service_id' => $svc['id'],
                    'label' => $req['label'],
                    'required' => $req['required'],
                    'sort_order' => $idx,
                ]);
            }
        }

        $submissions = [
            [
                'id' => 'REG-2026-011',
                'user_id' => 1,
                'rt_scope' => 'RT 03 / RW 05',
                'rt_status' => 'Menunggu RT',
                'rt_note' => '',
                'service_id' => 'LYN-01',
                'service_name' => 'Surat Keterangan Domisili',
                'service_short' => 'Domisili',
                'applicant_name' => 'Rudi Hartono',
                'nik' => '3374 •••• •••• 0812',
                'alamat' => 'RT 03 / RW 05, Dusun Krajan, Desa Sukamaju',
                'keperluan' => 'Permohonan pengantar RT untuk pengurusan domisili kerja.',
                'date_label' => '30 Nov 2026',
                'short_date' => '30 Nov',
                'letter_number' => '470/014/XI/2026',
                'status' => 'Menunggu RT',
                'note' => '',
                'downloaded' => false,
                'files' => [
                    ['key' => 'Scan KTP', 'file_name' => 'ktp_rudi.pdf', 'size' => '380 KB', 'mime_type' => 'application/pdf'],
                    ['key' => 'Scan KK', 'file_name' => 'kk_rudi.pdf', 'size' => '520 KB', 'mime_type' => 'application/pdf'],
                ],
            ],
            [
                'id' => 'REG-2026-004',
                'user_id' => 1,
                'rt_scope' => 'RT 03 / RW 05',
                'rt_status' => 'Disetujui RT',
                'rt_note' => 'Warga aktif RT 03 / RW 05, berkas sesuai.',
                'service_id' => 'LYN-01',
                'service_name' => 'Surat Keterangan Domisili',
                'service_short' => 'Domisili',
                'applicant_name' => "Fa'iq Damar",
                'nik' => '3374 •••• •••• 0004',
                'alamat' => 'RT 03 / RW 05, Dusun Krajan, Desa Sukamaju',
                'keperluan' => 'Melengkapi persyaratan pendaftaran sekolah anak.',
                'date_label' => '30 Nov 2026',
                'short_date' => '30 Nov',
                'letter_number' => '470/012/XI/2026',
                'status' => 'Diajukan',
                'note' => '',
                'downloaded' => false,
                'files' => [
                    ['key' => 'Scan KTP', 'file_name' => 'ktp_faiq.pdf', 'size' => '420 KB', 'mime_type' => 'application/pdf'],
                    ['key' => 'Scan KK', 'file_name' => 'kk_faiq.pdf', 'size' => '680 KB', 'mime_type' => 'application/pdf'],
                    ['key' => 'Pengantar RT/RW', 'file_name' => 'pengantar_rt.jpg', 'size' => '510 KB', 'mime_type' => 'image/jpeg'],
                ],
            ],
            [
                'id' => 'REG-2026-005',
                'user_id' => null,
                'rt_scope' => 'RT 02 / RW 01',
                'rt_status' => 'Disetujui RT',
                'rt_note' => '',
                'service_id' => 'LYN-02',
                'service_name' => 'Surat Keterangan Tidak Mampu (SKTM)',
                'service_short' => 'SKTM',
                'applicant_name' => 'Siti Aminah',
                'nik' => '3374 •••• •••• 0118',
                'alamat' => 'RT 02 / RW 01, Dusun Krajan, Desa Sukamaju',
                'keperluan' => 'Pengajuan beasiswa kuliah anak di perguruan tinggi negeri.',
                'date_label' => '29 Nov 2026',
                'short_date' => '29 Nov',
                'letter_number' => '401/019/XI/2026',
                'status' => 'Diajukan',
                'note' => '',
                'downloaded' => false,
                'files' => [
                    ['key' => 'Scan KTP', 'file_name' => 'ktp_siti.jpg', 'size' => '390 KB', 'mime_type' => 'image/jpeg'],
                    ['key' => 'Scan KK', 'file_name' => 'kk_siti.pdf', 'size' => '610 KB', 'mime_type' => 'application/pdf'],
                    ['key' => 'Foto rumah', 'file_name' => 'rumah_siti.jpg', 'size' => '940 KB', 'mime_type' => 'image/jpeg'],
                ],
            ],
            [
                'id' => 'REG-2026-003',
                'user_id' => 1,
                'rt_scope' => 'RT 03 / RW 05',
                'rt_status' => 'Disetujui RT',
                'rt_note' => 'Domisili valid RT 03 / RW 05.',
                'service_id' => 'LYN-03',
                'service_name' => 'Surat Pengantar KTP / KK',
                'service_short' => 'Pengantar KTP / KK',
                'applicant_name' => "Fa'iq Damar",
                'nik' => '3374 •••• •••• 0004',
                'alamat' => 'RT 03 / RW 05, Dusun Krajan, Desa Sukamaju',
                'keperluan' => 'Pembaruan data Kartu Keluarga karena penambahan anggota keluarga.',
                'date_label' => '24 Nov 2026',
                'short_date' => '24 Nov',
                'letter_number' => '474/008/XI/2026',
                'status' => 'Perlu Perbaikan',
                'note' => 'Scan KK buram, harap unggah ulang',
                'revision_target_key' => 'Scan KK',
                'downloaded' => false,
                'files' => [
                    ['key' => 'KTP lama', 'file_name' => 'ktp_lama_faiq.pdf', 'size' => '410 KB', 'mime_type' => 'application/pdf'],
                    ['key' => 'Scan KK', 'file_name' => 'kk_faiq_scan.jpg', 'size' => '240 KB', 'mime_type' => 'image/jpeg'],
                    ['key' => 'Pas foto 3x4', 'file_name' => 'pasfoto_faiq.jpg', 'size' => '185 KB', 'mime_type' => 'image/jpeg'],
                ],
            ],
            [
                'id' => 'REG-2026-008',
                'user_id' => null,
                'rt_scope' => 'RT 04 / RW 03',
                'rt_status' => 'Disetujui RT',
                'rt_note' => '',
                'service_id' => 'LYN-01',
                'service_name' => 'Surat Keterangan Domisili',
                'service_short' => 'Domisili',
                'applicant_name' => 'Bambang Sutrisno',
                'nik' => '3374 •••• •••• 0401',
                'alamat' => 'RT 04 / RW 03, Dusun Krajan, Desa Sukamaju',
                'keperluan' => 'Pendaftaran sekolah anak dan mutasi alamat domisili.',
                'date_label' => '30 Nov 2026',
                'short_date' => '30 Nov',
                'letter_number' => '470/013/XI/2026',
                'status' => 'Terverifikasi',
                'note' => '',
                'downloaded' => false,
                'files' => [
                    ['key' => 'Scan KTP', 'file_name' => 'ktp_bambang.pdf', 'size' => '410 KB', 'mime_type' => 'application/pdf'],
                    ['key' => 'Scan KK', 'file_name' => 'kk_bambang.pdf', 'size' => '540 KB', 'mime_type' => 'application/pdf'],
                    ['key' => 'Pengantar RT/RW', 'file_name' => 'pengantar_bambang.jpg', 'size' => '380 KB', 'mime_type' => 'image/jpeg'],
                ],
            ],
            [
                'id' => 'REG-2026-002',
                'user_id' => 1,
                'rt_scope' => 'RT 03 / RW 05',
                'rt_status' => 'Disetujui RT',
                'rt_note' => 'Usaha aktif di RT 03 / RW 05.',
                'service_id' => 'LYN-04',
                'service_name' => 'Surat Keterangan Usaha (SKU)',
                'service_short' => 'SKU',
                'applicant_name' => "Fa'iq Damar",
                'nik' => '3374 •••• •••• 0004',
                'alamat' => 'RT 03 / RW 05, Dusun Krajan, Desa Sukamaju',
                'keperluan' => 'Pengajuan modal usaha mikro dan rekening usaha.',
                'date_label' => '3 Nov 2026',
                'short_date' => '3 Nov 26',
                'letter_number' => '503/018/XI/2026',
                'status' => 'Selesai',
                'note' => '',
                'signed_at' => '3 Nov 2026 · 14:20 WIB',
                'signed_by' => 'H. Hendra Wijaya',
                'esign_code' => 'ESIGN-SKM-2026-002',
                'downloaded' => true,
                'files' => [
                    ['key' => 'Scan KTP', 'file_name' => 'ktp_faiq.pdf', 'size' => '420 KB', 'mime_type' => 'application/pdf'],
                    ['key' => 'Foto usaha', 'file_name' => 'toko_faiq.jpg', 'size' => '860 KB', 'mime_type' => 'image/jpeg'],
                    ['key' => 'Pengantar RT/RW', 'file_name' => 'pengantar_rt.jpg', 'size' => '510 KB', 'mime_type' => 'image/jpeg'],
                ],
            ],
            [
                'id' => 'REG-2026-001',
                'user_id' => null,
                'rt_scope' => 'RT 02 / RW 01',
                'rt_status' => 'Disetujui RT',
                'rt_note' => '',
                'service_id' => 'LYN-01',
                'service_name' => 'Surat Keterangan Domisili',
                'service_short' => 'Domisili',
                'applicant_name' => 'Siti Aminah',
                'nik' => '3374 •••• •••• 0118',
                'alamat' => 'RT 02 / RW 01, Dusun Krajan, Desa Sukamaju',
                'keperluan' => 'Kelengkapan administrasi perbankan.',
                'date_label' => '29 Okt 2026',
                'short_date' => '29 Okt 26',
                'letter_number' => '470/009/X/2026',
                'status' => 'Selesai',
                'note' => '',
                'signed_at' => '29 Okt 2026 · 10:15 WIB',
                'signed_by' => 'H. Hendra Wijaya',
                'esign_code' => 'ESIGN-SKM-2026-001',
                'downloaded' => true,
                'files' => [],
            ],
        ];

        foreach ($submissions as $sub) {
            $files = $sub['files'];
            unset($sub['files']);

            Submission::updateOrCreate(['id' => $sub['id']], $sub);
            SubmissionFile::where('submission_id', $sub['id'])->delete();

            foreach ($files as $f) {
                SubmissionFile::create([
                    'submission_id' => $sub['id'],
                    'key' => $f['key'],
                    'file_name' => $f['file_name'],
                    'size' => $f['size'],
                    'mime_type' => $f['mime_type'],
                ]);
            }
        }
    }
}
