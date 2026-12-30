<?php

namespace Database\Seeders;

use App\Models\ComplianceDocument;
use App\Models\User;
use Illuminate\Database\Seeder;

class ComplianceDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sheUser = User::query()->where('email', 'andi.rahmat@sanoh.co.id')->firstOrFail();

        $documents = [
            [
                'doc_group' => ComplianceDocument::GROUP_PERIZINAN,
                'doc_code' => 'RINTEK-TPS-B3',
                'title' => 'Rincian Teknis (Rintek) Penyimpanan Limbah B3',
                'registration_number' => 'SK.503/118/DLH-TPSB3/2025',
                'issuer' => 'Dinas Lingkungan Hidup (DLH)',
                'issue_date' => '2025-02-10',
                'valid_until_date' => null,
                'valid_until_label' => 'Terintegrasi Persetujuan Lingkungan',
                'status' => ComplianceDocument::STATUS_AKTIF,
                'summary' => 'Memuat ketentuan teknis bangunan TPS Limbah B3: lantai kedap air dengan kemiringan 1% menuju bak penampung (sump pit), sistem ventilasi, simbol & label B3 sesuai PermenLHK No. 6 Tahun 2021, serta daftar kode limbah yang diizinkan (A102d, A106d, A108d, B105d, B107d, B110d).',
                'file_path' => null,
                'uploaded_by' => $sheUser->id,
            ],
            [
                'doc_group' => ComplianceDocument::GROUP_PERIZINAN,
                'doc_code' => 'PERTEK-LINGKUNGAN',
                'title' => 'Persetujuan Lingkungan (UKL-UPL / AMDAL)',
                'registration_number' => '660.1/042/PKPLH-KLHK/2024',
                'issuer' => 'Kementerian Lingkungan Hidup dan Kehutanan',
                'issue_date' => '2024-06-18',
                'valid_until_date' => null,
                'valid_until_label' => 'Selama Kegiatan Beroperasi',
                'status' => ComplianceDocument::STATUS_AKTIF,
                'summary' => 'Dokumen persetujuan kelayakan lingkungan hidup yang mencakup matriks pengelolaan dan pemantauan lingkungan (RKL-RPL) untuk fasilitas penyimpanan sementara limbah B3, emisi udara, dan air limbah.',
                'file_path' => null,
                'uploaded_by' => $sheUser->id,
            ],
            [
                'doc_group' => ComplianceDocument::GROUP_PERIZINAN,
                'doc_code' => 'FESTRONIK-KLHK',
                'title' => 'Akun & Manifest Elektronik Limbah B3 (Festronik)',
                'registration_number' => 'REG-FESTRONIK-3604-8821',
                'issuer' => 'Direktorat Jenderal PSLB3 — KLHK',
                'issue_date' => '2024-01-15',
                'valid_until_date' => null,
                'valid_until_label' => 'Pelaporan Triwulan SIRAJA',
                'status' => ComplianceDocument::STATUS_AKTIF,
                'summary' => 'Sistem pelacakan pengangkutan dan penyerahan limbah B3 secara elektronik dari penghasil (TPS B3) ke pengangkut berizin dan pengolah/pemanfaat akhir yang memiliki izin resmi KLHK.',
                'file_path' => null,
                'uploaded_by' => $sheUser->id,
            ],
            [
                'doc_group' => ComplianceDocument::GROUP_PERIZINAN,
                'doc_code' => 'KONTRAK-3RD-PARTY',
                'title' => 'Perjanjian Kerjasama Pengangkut & Pengolah B3',
                'registration_number' => 'PKS/ENV-B3/2025/09',
                'issuer' => 'PT Pengelola Limbah Nusantara (Berizin KLHK)',
                'issue_date' => '2025-09-01',
                'valid_until_date' => '2027-12-31',
                'valid_until_label' => '31 Desember 2027',
                'status' => ComplianceDocument::STATUS_AKTIF,
                'summary' => 'Kontrak pengangkutan rutin setiap 60–80 hari menggunakan armada truk tangki/box tertutup berizin Kementerian Perhubungan dan rekomendasi pengangkutan B3 KLHK.',
                'file_path' => null,
                'uploaded_by' => $sheUser->id,
            ],
            [
                'doc_group' => ComplianceDocument::GROUP_ISO,
                'doc_code' => 'ISO 14001:2015',
                'title' => 'Sistem Manajemen Lingkungan (Environmental Management System)',
                'registration_number' => 'CERT-EMS-ID-884120',
                'issuer' => 'Badan Sertifikasi Internasional (TUV / BSI)',
                'issue_date' => '2025-11-15',
                'valid_until_date' => '2028-11-14',
                'valid_until_label' => '14 November 2028',
                'status' => ComplianceDocument::STATUS_AKTIF,
                'summary' => 'Standar internasional yang memastikan organisasi mengidentifikasi aspek lingkungan (Klausul 6.1.2), mematuhi kewajiban penaatan regulasi B3 (Klausul 6.1.3), mengendalikan operasional penyimpanan B3 (Klausul 8.1), serta memiliki kesiapsiagaan tanggap darurat tumpahan lingkungan (Klausul 8.2).',
                'file_path' => null,
                'uploaded_by' => $sheUser->id,
            ],
            [
                'doc_group' => ComplianceDocument::GROUP_ISO,
                'doc_code' => 'ISO 45001:2018',
                'title' => 'Sistem Manajemen Keselamatan dan Kesehatan Kerja (K3)',
                'registration_number' => 'CERT-OHS-ID-992041',
                'issuer' => 'Badan Sertifikasi Internasional (TUV / BSI)',
                'issue_date' => '2025-11-15',
                'valid_until_date' => '2028-11-14',
                'valid_until_label' => '14 November 2028',
                'status' => ComplianceDocument::STATUS_AKTIF,
                'summary' => 'Standar manajemen K3 untuk pencegahan cedera dan penyakit akibat kerja (PAK) bagi petugas gudang B3. Mencakup Identifikasi Bahaya & Penilaian Risiko (HIRADC) bahan korosif/beracun, penyediaan MSDS, pemeriksaan kesehatan berkala, serta inspeksi Eye Wash & Safety Shower.',
                'file_path' => null,
                'uploaded_by' => $sheUser->id,
            ],
            [
                'doc_group' => ComplianceDocument::GROUP_ISO,
                'doc_code' => 'SOP-ISO-B3-04',
                'title' => 'Prosedur Terdokumentasi Pengendalian Bahan & Limbah B3',
                'registration_number' => 'DOC-IMS-HSE-004 Rev.03',
                'issuer' => 'Dokumen Internal Sistem Manajemen Terintegrasi',
                'issue_date' => '2026-01-10',
                'valid_until_date' => null,
                'valid_until_label' => 'Audit Internal Semester II',
                'status' => ComplianceDocument::STATUS_AKTIF,
                'summary' => 'Prosedur operasional baku yang menggabungkan persyaratan ISO 14001 & ISO 45001 terkait penerimaan bahan kimia, ketersediaan MSDS di area kerja, aturan segregasi penyimpanan, penggunaan APD wajib, dan pencatatan neraca limbah B3.',
                'file_path' => null,
                'uploaded_by' => $sheUser->id,
            ],
        ];

        foreach ($documents as $document) {
            ComplianceDocument::query()->updateOrCreate(
                ['doc_code' => $document['doc_code']],
                $document
            );
        }
    }
}
