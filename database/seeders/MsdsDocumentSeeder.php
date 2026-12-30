<?php

namespace Database\Seeders;

use App\Models\MsdsDocument;
use App\Models\User;
use App\Models\WasteCategory;
use Illuminate\Database\Seeder;

class MsdsDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sheUser = User::query()->where('email', 'andi.rahmat@sanoh.co.id')->firstOrFail();
        $acidCategory = WasteCategory::query()->where('waste_code', 'A106d')->firstOrFail();

        MsdsDocument::query()->updateOrCreate(
            ['cas_number' => '7664-93-9'],
            [
                'waste_category_id' => $acidCategory->id,
                'chemical_name' => 'Asam Sulfat Pekat (H₂SO₄ 98%)',
                'synonyms' => 'Asam Sulfat / Oil of Vitriol / Dihydrogen Sulfate',
                'chemical_formula' => 'H₂SO₄',
                'molecular_weight' => '98,08 g/mol',
                'un_number' => 'UN 1830',
                'signal_word' => 'BAHAYA',
                'ghs_pictograms' => ['GHS05', 'GHS06'],
                'hazard_statements' => 'H314: Menyebabkan kulit terbakar parah dan kerusakan mata berat. H330: Fatal jika terhirup.',
                'composition' => 'Asam Sulfat (H₂SO₄) 95% – 98%',
                'physical_properties' => [
                    'form_color' => 'Cairan kental berminyak, tidak berwarna hingga kekuningan',
                    'odor' => 'Tidak berbau (menyengat jika dipanaskan)',
                    'ph' => '< 1,0 (Sangat Asam / Korosif Kuat)',
                    'boiling_point' => '337 °C',
                    'melting_point' => '10 °C',
                    'specific_gravity' => '1,84 g/cm³ (Lebih berat dari air)',
                    'solubility' => 'Larut sempurna dalam air (Sangat eksotermis / menghasilkan panas tinggi)',
                ],
                'first_aid_measures' => [
                    'eye_contact' => 'Segera bilas mata dengan air mengalir di Emergency Eye Wash selama minimal 15–30 menit sambil membuka kelopak mata. Segera bawa ke Dokter/IGD.',
                    'skin_contact' => 'Lepaskan pakaian/sepatu yang terkontaminasi di bawah Safety Shower. Bilas kulit dengan air mengalir deras minimal 20 menit. Jangan mengoleskan salep/minyak.',
                    'inhalation' => 'Pindahkan korban ke udara segar. Jika sulit bernapas, berikan oksigen oleh petugas medis terlatih.',
                    'ingestion' => 'JANGAN memancing muntah! Beri minum air putih 1–2 gelas jika korban sadar penuh. Segera rujuk ke Rumah Sakit.',
                ],
                'required_ppe' => [
                    'eye_face' => 'Chemical Splash Goggles + Full Face Shield (Pelindung wajah penuh)',
                    'hands' => 'Sarung tangan panjang berbahan Neoprene, Butyl Rubber, atau Viton (hindari katun/kulit)',
                    'body_feet' => 'Apron tahan asam (PVC/Tychem) dan Sepatu Boot Karet/PVC tahan kimia',
                    'respiratory' => 'Respirator dengan cartridge khusus Acid Gas (AG / Tipe E)',
                ],
                'storage_incompatibility' => 'Simpan dalam drum HDPE tebal atau tangki berlapis PTFE pada suhu sejuk & kering (15°C – 25°C), berventilasi baik. DILARANG DICAMPUR DENGAN air secara langsung (tuangkan asam ke air, bukan air ke asam), bahan basa kuat (NaOH/KOH), sianida, klorat, logam reaktif, dan bahan organik mudah terbakar.',
                'neutralizer_agent' => 'Soda Ash (Na₂CO₃) / Kapur',
                'file_path' => null,
                'is_featured' => true,
                'created_by' => $sheUser->id,
                'updated_by' => $sheUser->id,
            ]
        );
    }
}
