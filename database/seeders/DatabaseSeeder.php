<?php

namespace Database\Seeders;

use App\Models\Barcode;
use App\Models\Character;
use App\Models\Faq;
use App\Models\Novel;
use App\Models\Review;
use App\Models\Scene;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@antarasahabat.test'],
            [
                'name' => 'Tim Antara Sahabat & Bukti',
                'password' => Hash::make('password'),
            ]
        );

        $novel = Novel::updateOrCreate(
            ['title' => 'Antara Sahabat dan Bukti'],
            [
                'subtitle' => 'Satu sahabat ternyata pembunuh. Telusuri TKP Gudang Olahraga, analisis titik buta CCTV, dan pindai barcode di setiap halaman untuk mengungkap pelakunya.',
                'genre' => 'Thriller Misteri Sekolah & AR',
                'synopsis' => 'Antara Sahabat dan Bukti adalah buku novel fisik interaktif berbasis Augmented Reality. Di balik tembok Gudang Olahraga sekolah yang penuh bercak darah, Irfan, Fudo, dan Galing terseret ke dalam penyelidikan mengerikan ketika satu sahabat terdekat mereka ternyata adalah pembunuhnya. Dengan memindai barcode pada tiap adegan buku, pembaca membuka animasi rekonstruksi TKP, peta blind spot CCTV, bukti chat alibi, dan petunjuk dari guru misterius Pak Bambang.',
                'prologue' => "Gembok kuningan Gudang Olahraga terbuka paksa malam itu. Di atas meja kayu yang retak, bercak merah mengering di samping garis kapur putih dan sebuah korek api tengkorak yang terjatuh di lantai.\n\nIrfan, Fudo, dan Galing saling menatap di bawah lampu gantung yang redup. Jalur koridor belakang penuh titik buta CCTV, dan salah satu dari mereka sempat terlihat online saat mengaku sedang sakit ke dokter.\n\nDari balik pintu, Pak Bambang melangkah pelan dengan kacamata hitamnya. \"Semua bukti sudah di depan mata,\" ucapnya tegas. \"Pindai tiap adegan, dan lihat sahabat mana yang sedang memakai topeng.\"",
                'ar_app_name' => 'ASB AR Reader',
                'ar_app_version' => 'v1.0.0',
                'ar_app_url' => '#aplikasi-ar',
                'total_chapters' => 5,
                'is_published' => true,
            ]
        );

        $characters = [
            [
                'name' => 'Irfan',
                'role' => 'Tokoh Utama',
                'trait_badge' => 'Observatif & Kritis',
                'description' => 'Observatif dan kritis terhadap kejanggalan di sekolah. Berani menelusuri jejak bukti meski berisiko, setia pada sahabat namun sulit percaya begitu saja, serta tenang dan penuh perhitungan saat terdesak.',
                'accent_color' => 'rose',
                'card_small_path' => 'assets/Card_Kecil_Irfan.jpeg',
                'card_large_path' => 'assets/Card_Besar_Irfan.jpeg',
                'sort_order' => 1,
            ],
            [
                'name' => 'Fudo',
                'role' => 'Tokoh Utama',
                'trait_badge' => 'Cerdas, Logis & Nekat',
                'description' => 'Cerdas, logis, dan selalu mengandalkan data serta fakta. Memiliki rasa ingin tahu tinggi dan sering kali terlalu nekat, namun selalu tenang dalam menganalisis situasi yang rumit.',
                'accent_color' => 'amber',
                'card_small_path' => 'assets/Card_Kecil_Fudo.jpeg',
                'card_large_path' => 'assets/Card_Besar_Fudo.jpeg',
                'sort_order' => 2,
            ],
            [
                'name' => 'Galing',
                'role' => 'Tokoh Utama',
                'trait_badge' => 'Berani & Loyal',
                'description' => 'Sahabat dekat yang selalu setia menemani Irfan dalam kesulitan. Berani dan loyal, selalu siap melindungi teman-temannya, serta aktif membantu mencari petunjuk dan memecahkan misteri.',
                'accent_color' => 'indigo',
                'card_small_path' => 'assets/Card_Kecil_Galing.jpeg',
                'card_large_path' => 'assets/Card_Besar_Galing.jpeg',
                'sort_order' => 3,
            ],
            [
                'name' => 'Pak Bambang',
                'role' => 'Pemeran Pembantu • Guru',
                'trait_badge' => 'Tegas, Eksentrik & Misterius',
                'description' => 'Guru dari Irfan, Fudo, dan Galing. Sosok guru yang tegas, eksentrik, dan penuh misteri dengan penampilan mencolok. Jarang terlihat di kelas, namun selalu muncul di momen tertentu untuk memberi petunjuk.',
                'accent_color' => 'emerald',
                'card_small_path' => 'assets/Card_Kecil_Bambang.jpeg',
                'card_large_path' => 'assets/Card_Besar_Bambang.jpeg',
                'sort_order' => 4,
            ],
        ];

        foreach ($characters as $charData) {
            Character::updateOrCreate(
                ['novel_id' => $novel->id, 'name' => $charData['name']],
                $charData
            );
        }

        $scenes = [
            [
                'chapter_number' => 1,
                'scene_code' => 'BAB-01-SC-01',
                'title' => 'TKP Gudang Olahraga',
                'location' => 'Gudang Olahraga Sekolah',
                'dialogue_excerpt' => '"Lihat meja kayu dan korek api tengkorak di lantai ini... kejadian ini bukan kecelakaan." — Irfan',
                'story_summary' => 'Kondisi gudang olahraga setelah gembok dibuka: rak besi roboh, bercak darah di atas meja kayu, garis kapur putih, dan korek api zippo berlogo tengkorak sebagai bukti awal.',
                'animation_title' => 'Rekonstruksi TKP Gudang Olahraga',
                'animation_duration_seconds' => 20,
                'evidence_image' => 'assets/Gudangg.jpeg',
                'sort_order' => 1,
                'barcodes' => [
                    [
                        'code' => 'ASB-SC01-A',
                        'label' => 'Marker Diorama Gudang Olahraga',
                        'ar_asset_name' => 'anim_bab1_gudang_tkp.glb',
                        'marker_image' => 'assets/markers/tubes20_scaled.jpg',
                        'animation_type' => 'Animasi TKP 3D',
                        'description' => 'Menampilkan model 3D meja berbercak darah, rak roboh, dan korek api tengkorak di lokasi kejadian.',
                        'is_active' => true,
                    ],
                    [
                        'code' => 'ASB-SC01-B',
                        'label' => 'Marker Gembok Kuningan Gudang',
                        'ar_asset_name' => 'anim_bab1_gembok_gudang.glb',
                        'marker_image' => 'assets/markers/tubes21_scaled.jpg',
                        'animation_type' => 'Objek Bukti Interaktif',
                        'description' => 'Memperlihatkan simulasi kunci gembok gudang olahraga yang terbuka paksa sebelum kejadian.',
                        'is_active' => true,
                    ],
                ],
            ],
            [
                'chapter_number' => 2,
                'scene_code' => 'BAB-02-SC-01',
                'title' => 'Jalur Titik Buta CCTV Sekolah',
                'location' => 'Koridor Belakang & Ruang CCTV',
                'dialogue_excerpt' => '"Pelaku tahu persis celah blind spot antara CCTV-01, CCTV-02, dan CCTV-03 menuju Gudang Olahraga." — Fudo',
                'story_summary' => 'Analisis denah sekolah menunjukkan rute rahasia melewati koridor belakang dan balik pohon yang tidak tertangkap kamera pengawas menuju Gudang Olahraga.',
                'animation_title' => 'Animasi Rute Blind Spot CCTV',
                'animation_duration_seconds' => 22,
                'evidence_image' => 'assets/denah.jpeg',
                'sort_order' => 2,
                'barcodes' => [
                    [
                        'code' => 'ASB-SC02-A',
                        'label' => 'Marker Denah CCTV Blind Spot',
                        'ar_asset_name' => 'anim_bab2_denah_cctv.glb',
                        'marker_image' => 'assets/markers/tubes22_scaled.jpg',
                        'animation_type' => 'Animasi Peta 3D',
                        'description' => 'Memproyeksikan jalur putus-putus merah pelaku menghindari jangkauan CCTV-01 hingga CCTV-03.',
                        'is_active' => true,
                    ],
                ],
            ],
            [
                'chapter_number' => 3,
                'scene_code' => 'BAB-03-SC-01',
                'title' => 'Kejanggalan Chat Alibi Sakit',
                'location' => 'Arsip Pesan Ponsel',
                'dialogue_excerpt' => '"Serius? Tadi anak-anak liat lu masih online loh, beneran ke dokter?" — Galing',
                'story_summary' => 'Tangkapan pesan antara Galing dan Fudo mengungkap alibi izin sakit ke dokter Ling yang bertabrakan dengan status online ponselnya tepat di jam kejadian.',
                'animation_title' => 'Animasi Balon Chat Bukti',
                'animation_duration_seconds' => 18,
                'evidence_image' => 'assets/chat_fudo.png',
                'sort_order' => 3,
                'barcodes' => [
                    [
                        'code' => 'ASB-SC03-A',
                        'label' => 'Marker Chat Alibi Fudo & Galing',
                        'ar_asset_name' => 'anim_bab3_chat_alibi.glb',
                        'marker_image' => 'assets/markers/tubes23_scaled.jpg',
                        'animation_type' => 'Animasi Bukti Digital',
                        'description' => 'Memunculkan log percakapan chat interaktif lengkap dengan cap waktu kejanggalan alibi.',
                        'is_active' => true,
                    ],
                ],
            ],
            [
                'chapter_number' => 4,
                'scene_code' => 'BAB-04-SC-01',
                'title' => 'Petunjuk Pak Bambang & Gembok Terbuka',
                'location' => 'Pintu Gudang Olahraga',
                'dialogue_excerpt' => '"Jangan nilai sahabat dari ramahnya saja. Buka gembok kebenarannya, Irfan." — Pak Bambang',
                'story_summary' => 'Pak Bambang muncul memberi petunjuk terakhir yang menyatukan korek tengkorak, rute blind spot CCTV, dan kebohongan chat sehingga pelaku sesungguhnya terungkap.',
                'animation_title' => 'Animasi Kemunculan Pak Bambang',
                'animation_duration_seconds' => 26,
                'evidence_image' => 'assets/gembokbuka.png',
                'sort_order' => 4,
                'barcodes' => [
                    [
                        'code' => 'ASB-SC04-A',
                        'label' => 'Marker Petunjuk Pak Bambang',
                        'ar_asset_name' => 'anim_bab4_pak_bambang.glb',
                        'marker_image' => 'assets/markers/tubes25_scaled.jpg',
                        'animation_type' => 'Animasi Dialog Klimaks',
                        'description' => 'Menampilkan kemunculan Pak Bambang bersama animasi gembok terbuka yang menyingkap pelaku.',
                        'is_active' => true,
                    ],
                ],
            ],
        ];

        foreach ($scenes as $sceneItem) {
            $barcodes = $sceneItem['barcodes'];
            unset($sceneItem['barcodes']);

            $scene = Scene::updateOrCreate(
                ['scene_code' => $sceneItem['scene_code']],
                array_merge($sceneItem, ['novel_id' => $novel->id])
            );

            foreach ($barcodes as $barcodeData) {
                Barcode::updateOrCreate(
                    ['code' => $barcodeData['code']],
                    array_merge($barcodeData, ['scene_id' => $scene->id])
                );
            }
        }

        $faqs = [
            [
                'question' => 'Apakah wajib menggunakan HP untuk membaca novel ini?',
                'answer' => 'Anda tetap bisa membaca alur misteri di buku fisik, namun Anda memerlukan aplikasi mobile AR di HP Android untuk memindai barcode dan memunculkan animasi adegan serta bukti 3D.',
                'sort_order' => 1,
            ],
            [
                'question' => 'Apakah aplikasi AR perlu koneksi internet saat memindai barcode?',
                'answer' => 'Aset animasi utama sudah tersimpan di dalam aplikasi mobile sehingga tetap bisa dipindai secara offline. Koneksi internet hanya dibutuhkan saat menyinkronkan data adegan terbaru dari REST API Laravel.',
                'sort_order' => 2,
            ],
            [
                'question' => 'Bagaimana cara memindai barcode di tiap adegan novel?',
                'answer' => 'Buka aplikasi ASB AR Reader, pilih menu Scan Adegan, lalu arahkan kamera ke kotak barcode yang tercetak di halaman buku dengan jarak sekitar 20–30 cm.',
                'sort_order' => 3,
            ],
            [
                'question' => 'Siapa saja tokoh utama dalam cerita Antara Sahabat dan Bukti?',
                'answer' => 'Cerita berpusat pada tiga sahabat—Irfan, Fudo, dan Galing—serta guru mereka yang tegas dan misterius, Pak Bambang, di balik kasus pembunuhan di Gudang Olahraga.',
                'sort_order' => 4,
            ],
            [
                'question' => 'Apakah bukti seperti Denah CCTV dan Chat Alibi ada di dalam AR?',
                'answer' => 'Ya. Denah titik buta CCTV sekolah, kondisi TKP Gudang Olahraga, gembok kuningan, dan jejak chat alibi semuanya muncul sebagai aset visual interaktif ketika barcode dipindai.',
                'sort_order' => 5,
            ],
            [
                'question' => 'Di mana saya bisa menguji contoh barcode tanpa memegang buku fisik?',
                'answer' => 'Anda dapat membuka bagian Bukti & Adegan pada website ini lalu menekan tombol Uji Scan API atau mengarahkan kamera aplikasi mobile AR ke layar monitor.',
                'sort_order' => 6,
            ],
        ];

        foreach ($faqs as $faqData) {
            Faq::updateOrCreate(
                ['novel_id' => $novel->id, 'question' => $faqData['question']],
                array_merge($faqData, ['is_active' => true])
            );
        }

        $reviews = [
            [
                'reviewer_name' => 'Rizky Aditya',
                'reviewer_role' => 'Pembaca Beta',
                'rating' => 5,
                'comment' => 'Konsep novel misteri ditambah scan AR di setiap adegan benar-benar bikin merinding. Waktu cek denah blind spot CCTV bareng cerita, rasanya ikut menyelidiki langsung.',
            ],
            [
                'reviewer_name' => 'Nabila Putri',
                'reviewer_role' => 'Mahasiswa Multimedia',
                'rating' => 5,
                'comment' => 'Karakter Pak Bambang paling ikonik! Ilustrasi kartu profilnya keren banget dan bukti chat alibi Fudo bikin terus menebak siapa pelaku aslinya.',
            ],
            [
                'reviewer_name' => 'Bagas Pratama',
                'reviewer_role' => 'Penguji Prototipe',
                'rating' => 4,
                'comment' => 'Integrasi web Laravel dengan data barcode API sangat membantu saat demonstrasi. Alur prolog sampai adegan Gudang Olahraga rapi dan bikin penasaran.',
            ],
        ];

        foreach ($reviews as $reviewData) {
            Review::updateOrCreate(
                ['novel_id' => $novel->id, 'reviewer_name' => $reviewData['reviewer_name']],
                array_merge($reviewData, ['is_published' => true])
            );
        }
    }
}
