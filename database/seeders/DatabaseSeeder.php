<?php

namespace Database\Seeders;

use App\Models\Artist;
use App\Models\Artwork;
use App\Models\Event;
use App\Models\MediaCategory;
use App\Models\Post;
use App\Models\User;
use App\Models\PostCategory;
use App\Models\HomePageSetting;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@artmajesty.com'],
            [
                'name' => 'Admin Sanggar',
                'password' => Hash::make('password'),
            ]
        );

        $sampleImages = $this->sampleImages();
        $profileImage = $sampleImages[0] ?? null;
        $eventImage = $sampleImages[1] ?? ($sampleImages[0] ?? null);

        // 2. Create Artists
        $artistsData = [
            ['first_name' => 'Aditya', 'last_name' => 'Wirawan'],
            ['first_name' => 'Rina', 'last_name' => 'Kusuma'],
            ['first_name' => 'Bima', 'last_name' => 'Prabowo'],
            ['first_name' => 'Nadia', 'last_name' => 'Saraswati'],
        ];

        $artists = [];
        foreach ($artistsData as $index => $data) {
            $artist = Artist::firstOrCreate(
                ['slug' => str($data['first_name'] . ' ' . $data['last_name'])->slug()],
                [
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'biography' => "Lahir dan dibesarkan di lingkungan budaya tradisional, {$data['first_name']} mendalami seni sejak usia dini. Karya-karyanya selalu merefleksikan dinamika antara alam dan modernitas. Ia telah mengikuti puluhan pameran kolektif di Asia Tenggara dan memenangkan beberapa penghargaan bergengsi dalam kancah seni kontemporer.",
                    'philosophy' => "Seni bukan hanya tentang keindahan visual, namun sebuah dialog batin antara medium, penciptanya, dan penikmatnya. Dalam setiap goresan, terdapat narasi sunyi yang mengundang audiens untuk merenung.",
                    'status' => 'published',
                ]
            );

            if ($profileImage && $artist->getMedia('profile_picture')->count() === 0) {
                $artist->addMedia($profileImage)->preservingOriginal()->toMediaCollection('profile_picture');
            }

            $artists[] = $artist;
        }

        // 3. Create Media Categories
        $categoryPainting = MediaCategory::firstOrCreate(['slug' => 'lukisan'], ['name' => 'Lukisan Ekspresionis']);
        $categorySculpture = MediaCategory::firstOrCreate(['slug' => 'patung'], ['name' => 'Seni Instalasi Kontemporer']);
        $categoryPerformance = MediaCategory::firstOrCreate(['slug' => 'performing-arts'], ['name' => 'Seni Pertunjukan']);
        $categoryLiterary = MediaCategory::firstOrCreate(['slug' => 'sastra-panggung'], ['name' => 'Sastra & Teks Artistik']);
        $categoryMusic = MediaCategory::firstOrCreate(['slug' => 'musik-tradisi'], ['name' => 'Musik Tradisi & Eksperimen']);

        // 4. Create Artworks
        $artworksData = [
            [
                'title' => 'Cahaya di Ufuk Timur',
                'year' => 2023,
                'art_form' => 'visual',
                'medium' => 'Painting',
                'category' => $categoryPainting,
                'excerpt' => 'Lukisan tentang lanskap pagi yang bergerak antara ingatan desa dan cahaya kota.',
                'description' => "Sebuah karya visual yang menyusun lapisan warna hangat untuk mempertemukan memori kampung dengan ritme urban yang perlahan masuk ke horizon.",
                'dimensions' => '120 x 180 cm',
            ],
            [
                'title' => 'Gejolak Urban',
                'year' => 2021,
                'art_form' => 'visual',
                'medium' => 'Mixed Media',
                'category' => $categoryPainting,
                'collaborators' => [2],
                'excerpt' => 'Benturan tekstur, garis, dan gerak yang merespons kepadatan kota modern.',
                'description' => "Karya ini membaca kota sebagai kumpulan denyut, suara kendaraan, dan jejak tubuh yang tidak pernah benar-benar diam.",
                'dimensions' => '140 x 140 cm',
            ],
            [
                'title' => 'Dialog Sunyi',
                'year' => 2022,
                'art_form' => 'poetry',
                'medium' => 'Puisi Lisan',
                'category' => $categoryLiterary,
                'excerpt' => 'Puisi performatif tentang percakapan yang tak pernah selesai antara tubuh dan kesepian.',
                'description' => "Puisi ini ditulis untuk dibaca perlahan, dengan jeda yang memberi ruang pada napas, resonansi kata, dan hening setelah bunyi.",
                'text_content' => "di kursi paling ujung\naku mendengar bunyi yang tak jadi suara\nseperti tubuh yang hendak pulang\nnamun lupa letak pintunya\n\nkau datang sebagai gema\nmembawa kabar dari ruangan lain\nbahwa sunyi tidak pernah kosong\nia hanya menyimpan percakapan yang tertunda",
                'dimensions' => null,
            ],
            [
                'title' => 'Metafora Waktu',
                'year' => 2024,
                'art_form' => 'mixed',
                'medium' => 'Sculpture',
                'category' => $categorySculpture,
                'excerpt' => 'Instalasi yang mengukur waktu lewat bayangan, bahan, dan keausan permukaan.',
                'description' => "Objek-objek disusun sebagai penanda perubahan: apa yang retak, apa yang bertahan, dan apa yang hilang tanpa suara.",
                'dimensions' => 'Variable dimensions',
            ],
            [
                'title' => 'Tubuh yang Mengingat Tanah',
                'year' => 2025,
                'art_form' => 'dance',
                'medium' => 'Tari Kontemporer',
                'category' => $categoryPerformance,
                'collaborators' => [0, 3],
                'excerpt' => 'Koreografi yang menelusuri relasi tubuh, tanah, dan memori leluhur.',
                'description' => "Pertunjukan tari ini memindahkan gestur sehari-hari ke dalam komposisi panggung yang hening, repetitif, dan meditatif.",
                'video_url' => 'https://www.youtube.com/watch?v=ysz5S6PUM-U',
                'performance_duration' => '18 menit',
            ],
            [
                'title' => 'Ruang yang Tidak Bertepuk Tangan',
                'year' => 2025,
                'art_form' => 'pantomime',
                'medium' => 'Pantomim',
                'category' => $categoryPerformance,
                'excerpt' => 'Eksplorasi tubuh dan benda imajiner tentang rasa canggung di ruang publik.',
                'description' => "Pantomim ini memanfaatkan jeda, ritme kaki, dan gestur kecil untuk menghadirkan humor yang rapuh sekaligus getir.",
                'video_url' => 'https://vimeo.com/76979871',
                'performance_duration' => '12 menit',
            ],
            [
                'title' => 'Keroncong untuk Halaman Belakang',
                'year' => 2024,
                'art_form' => 'music',
                'medium' => 'Musik Keroncong',
                'category' => $categoryMusic,
                'excerpt' => 'Komposisi keroncong kontemporer yang merangkul nostalgia tanpa kehilangan ketegangan modern.',
                'description' => "Karya audio ini dibangun dari petikan yang lembut, vokal yang intim, dan lirik yang sengaja ditata seperti catatan rumah tangga.",
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
                'text_content' => "halaman belakang masih menyimpan bau hujan\nkursi rotan dan gelas teh yang mendingin\nkita belajar bahwa rumah kadang hadir\nbukan sebagai bangunan\nmelainkan lagu yang tak selesai dinyanyikan",
                'performance_duration' => '05:32',
            ],
            [
                'title' => 'Catatan Panggung Sebelum Lampu Padam',
                'year' => 2026,
                'art_form' => 'drama',
                'medium' => 'Teater',
                'category' => $categoryPerformance,
                'excerpt' => 'Naskah pendek tentang pemain, lampu, dan rasa takut sebelum pertunjukan dimulai.',
                'description' => "Sebuah drama mini yang merekam ruang belakang panggung: gugup, doa kecil, dan percakapan yang tidak sempat dibawa ke depan penonton.",
                'text_content' => "PEMAIN 1: Kalau lampunya padam sebelum dialog kedua?\nPEMAIN 2: Kita bicara dalam gelap. Bukankah itu yang selalu kita latih?\nPEMAIN 1: Dan kalau penonton tidak datang?\nPEMAIN 2: Maka kursi-kursi itu yang akan mendengar lebih dulu.",
                'external_embed_url' => 'https://www.youtube.com/watch?v=ysz5S6PUM-U',
                'performance_duration' => '22 menit',
            ],
        ];

        foreach ($artworksData as $index => $data) {
            $artist = $artists[$index % count($artists)];

            $artwork = Artwork::updateOrCreate(
                ['slug' => str($data['title'])->slug()],
                [
                    'artist_id' => $artist->id,
                    'category_id' => $data['category']->id,
                    'title' => $data['title'],
                    'art_form' => $data['art_form'],
                    'description' => $data['description'],
                    'excerpt' => $data['excerpt'] ?? null,
                    'text_content' => $data['text_content'] ?? null,
                    'medium' => $data['medium'],
                    'year_created' => $data['year'],
                    'dimensions' => $data['dimensions'] ?? null,
                    'video_url' => $data['video_url'] ?? null,
                    'audio_url' => $data['audio_url'] ?? null,
                    'external_embed_url' => $data['external_embed_url'] ?? null,
                    'performance_duration' => $data['performance_duration'] ?? null,
                    'alt_text' => "Representasi karya {$data['title']}",
                    'status' => 'published',
                ]
            );

            if ($artwork->getMedia('gallery')->count() === 0) {
                foreach ($this->imageSetFor($index, 3) as $imagePath) {
                    $artwork->addMedia($imagePath)->preservingOriginal()->toMediaCollection('gallery');
                }
            }

            $collaboratorIndexes = collect($data['collaborators'] ?? [])
                ->prepend($index % count($artists))
                ->unique()
                ->map(fn ($artistIndex) => $artists[$artistIndex]->id)
                ->values()
                ->all();

            $artwork->artists()->sync($collaboratorIndexes);
        }

        // 5. Create Posts (Journal/Berita)
        $postCategory = PostCategory::firstOrCreate(['slug' => 'pameran'], ['name' => 'Ulasan Pameran']);

        $postsData = [
            [
                'title' => 'Catatan dari Panggung Kolektif: Membaca Ulang Pertemuan Seni Warga',
                'type' => 'Berita',
                'excerpt' => 'Sebuah catatan kegiatan yang merekam bagaimana karya, percakapan, dan tubuh-tubuh di ruang bersama saling menyambung.'
            ],
            [
                'title' => 'Wawancara Bersama Bima Prabowo: Tentang Medium, Nafas, dan Latihan Rasa',
                'type' => 'Wawancara',
                'excerpt' => 'Percakapan tentang bagaimana ide bergerak dari tubuh ke medium, lalu berubah lagi saat bertemu penonton.'
            ],
            [
                'title' => 'Kritik Seni: Menjaga Dokumentasi agar Tidak Kehilangan Intensitas Acara',
                'type' => 'Kritik Seni',
                'excerpt' => 'Sebuah pembacaan atas bagaimana foto, catatan, dan arsip kegiatan bisa tetap terasa hidup di ruang digital.'
            ],
        ];

        $createdPosts = [];
        foreach ($postsData as $index => $data) {
            $post = Post::firstOrCreate(
                ['slug' => str($data['title'])->slug()],
                [
                    'author_id' => $admin->id,
                    'category_id' => $postCategory->id,
                    'title' => $data['title'],
                    'excerpt' => $data['excerpt'],
                    'content' => "<p><strong>{$data['title']}</strong> menempatkan kegiatan seni bukan sekadar sebagai agenda lewat, melainkan sebagai pengalaman yang bisa terus dibaca ulang.</p><p>Di ruang sanggar, pengunjung datang dengan ritme yang berbeda-beda: ada yang berhenti di karya visual, ada yang lebih lama tinggal di sesi diskusi, ada pula yang membawa pulang kesan dari bunyi dan jeda. Tulisan ini mencoba menahan momen-momen itu agar tidak hilang begitu saja.</p><p>Dokumentasi yang baik bukan hanya menyimpan siapa hadir dan apa yang tampil, tetapi juga bagaimana suasana bergerak, bagaimana tubuh-tubuh saling membaca, dan bagaimana sebuah acara meninggalkan ekor percakapan setelah lampu dipadamkan.</p>",
                    'post_type' => $data['type'],
                    'status' => 'published',
                    'created_at' => now()->subDays($index * 2)
                ]
            );

            if ($post->getMedia('featured_image')->count() === 0) {
                foreach ($this->imageSetFor($index + 2, 3) as $imagePath) {
                    $post->addMedia($imagePath)->preservingOriginal()->toMediaCollection('featured_image');
                }
            }

            $createdPosts[] = $post;
        }

        // 6. Create Events
        $eventsData = [
            [
                'title' => 'Festival Ruang Bersama 2026',
                'type' => 'Pameran Bersama',
                'start' => now()->addDays(14),
                'end' => now()->addDays(16),
                'venue' => 'Pendopo Sanggar Seni Samudra',
                'recap_post_id' => null,
            ],
            [
                'title' => 'Kelas Proses Kreatif untuk Komunitas',
                'type' => 'Workshop',
                'start' => now()->addDays(6),
                'end' => now()->addDays(6),
                'venue' => 'Studio Timur',
                'recap_post_id' => null,
            ],
            [
                'title' => 'Malam Presentasi Karya Warga',
                'type' => 'Diskusi',
                'start' => now()->subDays(10),
                'end' => now()->subDays(10),
                'venue' => 'Aula Komunitas',
                'recap_post_id' => $createdPosts[0]->id ?? null,
            ],
            [
                'title' => 'Pertunjukan Tubuh dan Bunyi',
                'type' => 'Pameran Tunggal',
                'start' => now()->subDays(28),
                'end' => now()->subDays(26),
                'venue' => 'Ruang Hitam',
                'recap_post_id' => $createdPosts[2]->id ?? null,
            ],
        ];

        foreach ($eventsData as $index => $data) {
            $event = Event::updateOrCreate(
                ['slug' => str($data['title'])->slug()],
                [
                    'title' => $data['title'],
                    'event_type' => $data['type'],
                    'location_type' => 'Fisik',
                    'start_date' => $data['start'],
                    'end_date' => $data['end'],
                    'event_time' => $index % 2 === 0 ? '18:30' : '15:00',
                    'venue' => $data['venue'],
                    'address' => 'Pusat Distrik Seni, Jakarta',
                    'description' => "<p>{$data['title']} mempertemukan karya visual, pertunjukan, dan percakapan dalam satu alur kunjungan yang lebih cair.</p><p>Pengunjung dapat datang untuk melihat karya, mengikuti sesi presentasi, atau sekadar membaca dokumentasi visual dan catatan kegiatan yang disiapkan tim sanggar.</p>",
                    'is_paid' => false,
                    'currency' => 'IDR',
                    'capacity' => $index < 2 ? 40 : 80,
                    'registration_deadline' => $data['start']->copy()->subDay(),
                    'recap_post_id' => $data['recap_post_id'],
                    'status' => 'published',
                ]
            );

            if ($eventImage && $event->getMedia('featured_image')->count() === 0) {
                $event->addMedia($eventImage)->preservingOriginal()->toMediaCollection('featured_image');
            }
        }

        HomePageSetting::singleton()->update([
            'site_name' => 'Sanggar Seni Nusantara',
            'site_tagline' => 'Ruang Karya, Pertunjukan, dan Jurnal Budaya',
            'hero_eyebrow' => 'Sanggar Seni Multi-Format',
            'hero_title' => 'Karya tidak berhenti pada gambar. Ia bisa hadir sebagai tubuh, bunyi, kata, dan panggung.',
            'hero_description' => 'Landing page ini kini menampung puisi, musik, tari, drama, pantomim, dan karya visual dalam satu ekosistem yang lebih lentur.',
            'spotlight_artwork_id' => Artwork::where('slug', 'tubuh-yang-mengingat-tanah')->value('id'),
            'motion_artwork_id' => Artwork::where('slug', 'tubuh-yang-mengingat-tanah')->value('id'),
            'highlight_artist_id' => $artists[0]->id ?? null,
            'highlight_event_id' => Event::where('slug', 'festival-ruang-bersama-2026')->value('id'),
            'contact_email' => 'halo@sanggarseni.test',
            'contact_phone' => '+62 811 2233 4455',
            'contact_whatsapp' => '+62 811 2233 4455',
            'contact_address' => "Jl. Panggung Rakyat No. 12\nYogyakarta",
            'contact_hours' => 'Senin - Sabtu, 10.00 - 19.00 WIB',
            'contact_primary_cta_label' => 'Hubungi Sanggar',
            'contact_primary_cta_url' => 'mailto:halo@sanggarseni.test',
        ]);
    }

    private function sampleImages(): array
    {
        $directory = storage_path('app/seed-images/source');
        $extensions = ['jpg', 'jpeg', 'png', 'webp'];
        $files = [];

        foreach ($extensions as $extension) {
            $files = [...$files, ...glob($directory . '/*.' . $extension)];
        }

        sort($files);

        return array_values(array_filter($files, 'is_file'));
    }

    private function imageSetFor(int $offset, int $limit = 3): array
    {
        $images = $this->sampleImages();

        if ($images === []) {
            return [];
        }

        $selected = [];
        $count = count($images);

        for ($i = 0; $i < min($limit, $count); $i++) {
            $selected[] = $images[($offset + $i) % $count];
        }

        return $selected;
    }
}
