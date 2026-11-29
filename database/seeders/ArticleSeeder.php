<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\User;
use App\Models\Category;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('username', 'admin')->first();
        $editor = User::where('username', 'editor')->first();
        $categories = Category::all();

        $articles = [
            [
                'title' => 'Perkembangan Teknologi AI di Indonesia Semakin Pesat',
                'slug' => 'perkembangan-teknologi-ai-di-indonesia-semakin-pesat',
                'content' => '<p>Industri kecerdasan buatan (Artificial Intelligence/AI) di Indonesia terus menunjukkan perkembangan yang signifikan. Berbagai startup dan perusahaan teknologi berlomba-lomba mengintegrasikan AI ke dalam produk dan layanan mereka.</p><p>Menurut laporan terbaru dari Kementerian Komunikasi dan Informatika, Indonesia telah berhasil menarik investasi senilai triliunan rupiah di sektor teknologi AI dalam dua tahun terakhir. Hal ini menjadikan Indonesia sebagai salah satu pemimpin pengembangan AI di Asia Tenggara.</p><p>Para ahli memprediksi bahwa AI akan mengubah landscape dunia kerja secara drastis dalam dekade mendatang. Namun, mereka juga menekankan pentingnya pengembangan sumber daya manusia yang memiliki kemampuan adaptif terhadap perubahan teknologi ini.</p>',
                'status' => 'published',
                'is_featured' => true,
                'user_id' => $admin->id,
                'category_id' => $categories->where('slug', 'teknologi')->first()->id,
            ],
            [
                'title' => 'Tim Nasional Indonesia Lolos ke Putaran Final Asia',
                'slug' => 'tim-nasional-indonesia-lolos-ke-putaran-final-asia',
                'content' => '<p>Kabar gembira bagi pecinta sepak bola tanah air! Tim Nasional Indonesia akhirnya berhasil lolos ke putaran final Piala Asia setelah melalui perjuangan panjang dalam fase kualifikasi.</p><p>Kemenangan dramatis atas tim lawan dengan skor 2-1 di menit terakhir menjadi tiket emas bagi Garuda Muda untuk berlaga di pentas Asia. Gol kemenangan dicetak oleh striker andalan di menit ke-89, memaksa seluruh stadion meledak dalam kegembiraan.</p><p>Pelatih kepala menyatakan bahwa kemenangan ini adalah buah dari kerja keras seluruh tim selama berbulan-bulan. "Ini adalah sejarah bagi sepak bola Indonesia. Kami akan terus berjuang dan memberikan yang terbaik," ujarnya dalam konferensi pers pasca pertandingan.</p>',
                'status' => 'published',
                'is_featured' => true,
                'user_id' => $admin->id,
                'category_id' => $categories->where('slug', 'olahraga')->first()->id,
            ],
            [
                'title' => 'Kebijakan Baru Pendidikan Tinggi Disambut Positif Mahasiswa',
                'slug' => 'kebijakan-baru-pendidikan-tinggi-disambut-positif-mahasiswa',
                'content' => '<p>Pemerintah melalui Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi (Kemendikbudristek) resmi meluncurkan kebijakan baru terkait sistem pendidikan tinggi di Indonesia. Kebijakan ini mendapat sambutan positif dari kalangan mahasiswa dan akademisi.</p><p>Salah satu poin utama dalam kebijakan baru ini adalah fleksibilitas dalam memilih kurikulum dan jalur pembelajaran. Mahasiswa kini dapat mengambil mata kuliah lintas universitas dan membangun portfolio digital sebagai bagian dari penilaian akademik.</p><p>Rektor dari berbagai universitas ternama di Indonesia juga memberikan dukungan penuh terhadap kebijakan ini. Mereka berharap perubahan ini dapat meningkatkan kualitas lulusan yang siap bersaing di tingkat global.</p>',
                'status' => 'published',
                'is_featured' => false,
                'user_id' => $editor->id,
                'category_id' => $categories->where('slug', 'pendidikan')->first()->id,
            ],
            [
                'title' => 'Pemilihan Kepala Daerah Serentak Berjalan Damai',
                'slug' => 'pemilihan-kepala-daerah-serentak-berjalan-damai',
                'content' => '<p>Pelaksanaan Pemilihan Kepala Daerah (Pilkada) Serentak di seluruh Indonesia berjalan dengan lancar dan damai. Tingkat partisipasi pemilih mencapai angka yang memuaskan, menunjukkan antusiasme masyarakat yang tinggi terhadap proses demokrasi.</p><p>Komisi Pemilihan Umum (KPU) melaporkan bahwa tidak ada insiden berarti yang terjadi selama pemungutan suara berlangsung. Pengamanan yang ketat dari aparat kepolisian dan TNI turut berkontribusi dalam menjaga kondusivitas situasi di lapangan.</p><p>Berbagai lembaga survei telah merilis hasil hitung cepat yang menunjukkan perolehan suara dari masing-masing kandidat. Namun, hasil resmi tetap menunggu rekapitulasi dari KPU yang dijadwalkan selesai dalam beberapa hari ke depan.</p>',
                'status' => 'published',
                'is_featured' => false,
                'user_id' => $admin->id,
                'category_id' => $categories->where('slug', 'politik')->first()->id,
            ],
            [
                'title' => 'Pertumbuhan Ekonomi Indonesia Kuartal Ini Melampaui Ekspektasi',
                'slug' => 'pertumbuhan-ekonomi-indonesia-kuartal-ini-melampaui-ekspektasi',
                'content' => '<p>Badan Pusat Statistik (BPS) merilis data pertumbuhan ekonomi Indonesia untuk kuartal terbaru yang hasilnya melampaui ekspektasi para analis. Ekonomi Indonesia tumbuh sebesar 5,4 persen, lebih tinggi dari proyeksi sebelumnya di angka 5,1 persen.</p><p>Sektor-sektor yang menjadi motor penggerak pertumbuhan antara lain perdagangan, manufaktur, dan jasa digital. Ekspansi sektor digital khususnya e-commerce dan fintech menjadi kontributor signifikan dalam pencapaian ini.</p><p>Menteri Keuangan menyatakan optimisme terhadap ketahanan ekonomi Indonesia di tengah ketidakpastian global. Pemerintah berkomitmen untuk terus menjaga stabilitas fiskal dan mendorong investasi yang produktif demi kesejahteraan masyarakat.</p>',
                'status' => 'published',
                'is_featured' => true,
                'user_id' => $editor->id,
                'category_id' => $categories->where('slug', 'ekonomi')->first()->id,
            ],
            [
                'title' => 'Tips Menjaga Kesehatan Mental di Era Digital',
                'slug' => 'tips-menjaga-kesehatan-mental-di-era-digital',
                'content' => '<p>Di era digital yang serba cepat ini, menjaga kesehatan mental menjadi semakin penting. Paparan berlebihan terhadap media sosial dan informasi yang terus mengalir dapat berdampak negatif pada kesejahteraan psikologis seseorang.</p><p>Para psikolog klinis merekomendasikan beberapa langkah praktis untuk menjaga keseimbangan mental. Pertama, lakukan digital detox secara rutin dengan membatasi waktu penggunaan perangkat digital. Kedua, prioritaskan interaksi sosial langsung dengan keluarga dan teman-teman.</p><p>Selain itu, menjalani gaya hidup sehat seperti olahraga teratur, tidur yang cukup, dan konsumsi makanan bergizi juga berkontribusi besar pada kesehatan mental. Jangan ragu untuk mencari bantuan profesional jika merasa membutuhkannya.</p>',
                'status' => 'published',
                'is_featured' => false,
                'user_id' => $editor->id,
                'category_id' => $categories->where('slug', 'kesehatan')->first()->id,
            ],
            [
                'title' => 'Festival Musik Terbesar Asia Tenggara Hadir di Jakarta',
                'slug' => 'festival-musik-terbesar-asia-tenggara-hadir-di-jakarta',
                'content' => '<p>Jakarta kembali menjadi tuan rumah festival musik internasional yang ditunggu-tunggu oleh para pecinta musik. Festival tahun ini menghadirkan lebih dari 50 artis lokal dan internasional yang akan tampil selama tiga hari berturut-turut.</p><p>Lineup yang mengesankan mencakup band-band rock ikonik, penyanyi pop internasional, hingga DJ ternama dari berbagai penjuru dunia. Antusiasme penonton sangat tinggi, terbukti dari tiket yang habis terjual dalam waktu kurang dari 24 jam setelah dijual.</p><p>Penyelenggara menyiapkan berbagai fasilitas terbaik untuk kenyamanan pengunjung, termasuk area kuliner yang menyajikan hidangan dari berbagai negara, zona hiburan anak, dan layanan kesehatan darurat yang siap siaga.</p>',
                'status' => 'draft',
                'is_featured' => false,
                'user_id' => $admin->id,
                'category_id' => $categories->where('slug', 'hiburan')->first()->id,
            ],
        ];

        foreach ($articles as $article) {
            $article['content'] = self::plainTextContent($article['content']);
            Article::create($article);
        }
    }

    private static function plainTextContent(string $html): string
    {
        $text = preg_replace('/<\/p>\s*<p>/i', "\n\n", $html);
        $text = strip_tags($text);

        return trim(preg_replace("/\n{3,}/", "\n\n", $text));
    }
}
