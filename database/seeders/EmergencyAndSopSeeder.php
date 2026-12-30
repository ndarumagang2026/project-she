<?php

namespace Database\Seeders;

use App\Models\EmergencyContact;
use App\Models\SpillSop;
use Illuminate\Database\Seeder;

class EmergencyAndSopSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contacts = [
            [
                'role_title' => 'Komandan Tanggap Darurat (ERT) & SHE Sanoh',
                'organization' => 'Posko SHE-HRGA PT Sanoh Indonesia (Andi Rahmat, S.T.)',
                'phone_number' => '0812-8800-1133',
                'extension_info' => 'Ext. 911',
                'priority_label' => 'Utama Internal',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'role_title' => 'Pemadam Kebakaran & Penyelamatan (Damkar)',
                'organization' => 'Dinas Pemadam Kebakaran Kota',
                'phone_number' => '113',
                'extension_info' => 'Bebas Pulsa 24 Jam',
                'priority_label' => 'Darurat Nasional',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'role_title' => 'Ambulans & Gawat Darurat Medis',
                'organization' => 'PSC 119 / IGD RS Rujukan Kimia',
                'phone_number' => '119',
                'extension_info' => '(0254) 200-118',
                'priority_label' => 'Medis',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'role_title' => 'Posko Pengaduan & Darurat Limbah B3',
                'organization' => 'Ditjen PSLB3 — KLHK / DLH Daerah',
                'phone_number' => '021-8580101',
                'extension_info' => 'Hotline Lingkungan',
                'priority_label' => 'Regulator',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'role_title' => 'Sentra Informasi Keracunan (SIKer)',
                'organization' => 'BPOM RI — Penanganan Paparan Bahan Kimia',
                'phone_number' => '1500-533',
                'extension_info' => 'Konsultasi Antidotum',
                'priority_label' => 'Toksikologi',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'role_title' => 'Kepolisian & Keamanan Kawasan',
                'organization' => 'Polsek Kawasan Industri / Call Center Polri',
                'phone_number' => '110',
                'extension_info' => 'Ext. 112 Security',
                'priority_label' => 'Keamanan',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($contacts as $contact) {
            EmergencyContact::query()->updateOrCreate(
                ['sort_order' => $contact['sort_order']],
                $contact
            );
        }

        $sops = [
            [
                'step_number' => 1,
                'title' => 'Amankan Area & Evakuasi',
                'description' => 'Hentikan aktivitas sekitar, pasang garis pembatas (safety line / cone), evakuasi personel yang tidak berkepentingan ke arah berlawanan arah angin (upwind), dan matikan sumber api/listrik jika bahan mudah terbakar.',
                'is_active' => true,
            ],
            [
                'step_number' => 2,
                'title' => 'Identifikasi Bahan & Pakai APD',
                'description' => 'Periksa label kemasan dan dokumen MSDS bahan yang tumpah. Gunakan APD lengkap sesuai MSDS (Respirator Acid/Organic Gas, Chemical Goggles, Sarung Tangan Neoprene/Nitrile, Apron & Boot tahan kimia).',
                'is_active' => true,
            ],
            [
                'step_number' => 3,
                'title' => 'Hentikan Sumber Kebocoran',
                'description' => 'Jika aman dilakukan, tegakkan drum yang terguling, tutup keran/katup yang bocor, atau pindahkan isi kemasan yang retak ke dalam Overpack Drum (drum penyelamat) menggunakan pompa transfer tahan kimia.',
                'is_active' => true,
            ],
            [
                'step_number' => 4,
                'title' => 'Lokalisir & Netralisir Tumpahan',
                'description' => 'Bendung aliran tumpahan menggunakan Absorbent Sock/Boom agar tidak masuk ke saluran drainase. Untuk tumpahan asam (H2SO4), taburkan penetral Soda Ash (Na2CO3) perlahan dari tepi luar ke tengah hingga pH netral (6–8).',
                'is_active' => true,
            ],
            [
                'step_number' => 5,
                'title' => 'Penyerapan & Pengemasan Limbah',
                'description' => 'Serap sisa cairan menggunakan Chemical Absorbent Pad atau pasir kering. Sapu menggunakan sekop plastik non-percikan, lalu masukkan seluruh material bekas pembersihan ke kantong/drum limbah B3 (Kode B110d) dan tempel label B3.',
                'is_active' => true,
            ],
            [
                'step_number' => 6,
                'title' => 'Dekontaminasi & Pelaporan',
                'description' => 'Lakukan dekontaminasi APD dan cuci tangan/tubuh di area bilas. Isi ulang kotak Spill Kit yang terpakai, lalu lengkapi berita acara insiden pada menu Pelaporan Tumpahan.',
                'is_active' => true,
            ],
        ];

        foreach ($sops as $sop) {
            SpillSop::query()->updateOrCreate(
                ['step_number' => $sop['step_number']],
                $sop
            );
        }
    }
}
