<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Rahasia Kelezatan Rendang Autentik di Mangkuto Minang',
                'author' => 'Tim Dapur',
                'image' => 'rendang.jpg',
                'content' => "Rendang bukan sekadar hidangan daging berbumbu, melainkan warisan budaya kuliner Minangkabau yang membutuhkan kesabaran dan ketelitian tinggi dalam proses pembuatannya. Di Mangkuto Minang, kami mempertahankan teknik memasak tradisional dengan api kecil selama berjam-jam.\n\nPenggunaan santan segar dari kelapa pilihan yang dipadukan dengan rempah-rempah asli seperti lengkuas, serai, jahe, kunyit, dan cabai merah giling membuat bumbu meresap sempurna hingga ke serat daging terdalam. Proses karamelisasi alami inilah yang menghasilkan warna cokelat kehitaman yang khas serta aroma rempah yang menggugah selera tanpa bahan pengawett."
            ],
            [
                'title' => 'Mengapa Ayam Pop Jadi Menu Favorit Keluarga?',
                'author' => 'Admin',
                'image' => 'ayampop.jpg',
                'content' => "Bagi pencinta masakan Padang yang menginginkan cita rasa gurih namun tidak terlalu pedas, Ayam Pop adalah pilihan yang paling tepat. Berbeda dengan ayam goreng pada umumnya yang berwarna cokelat keemasan, Ayam Pop khas Mangkuto Minang tampil dengan warna putih pucat yang menggoda dan tekstur daging yang sangat empuk.\n\nRahasianya terletak pada proses ungkep menggunakan air kelapa segar dan bawang putih halus sebelum digoreng sebentar di dalam minyak panas. Disajikan bersama sambal lado tomat merah yang segar serta rebusan daun singkong, hidangan ini selalu menjadi favorit untuk santap siang bersama keluarga."
            ],
            [
                'title' => 'Teh Talua: Minuman Penambah Stamina Khas Ranah Minang',
                'author' => 'Tim Dapur',
                'image' => 'esteh.jpg',
                'content' => "Selain terkenal dengan hidangan bersantan dan lauk-pauk yang kaya bumbu, Sumatera Barat juga memiliki minuman tradisional legendaris bernama Teh Talua atau Teh Telur. Di Mangkuto Minang, minuman ini diracik langsung saat dipesan untuk menjaga kesegaran dan kekentalan busanya.\n\nKuning telur ayam kampung dikocok hingga mengembang sempurna, lalu disiram dengan seduhan air teh pekat yang mendidih dan sedikit kental manis. Tambahan perasan jeruk nipis di atasnya berfungsi menghilangkan aroma amis sekaligus memberikan sentuhan rasa segar. Teh Talua sangat cocok dinikmati untuk mengembalikan energi setelah beraktivitas seharian."
            ],
            [
                'title' => 'Paket Nasi Rames Komplit: Solusi Makan Siang Praktis & Mengenyangkan',
                'author' => 'Admin',
                'image' => 'komplit.jpg',
                'content' => "Bingung memilih lauk saat jam makan siang tiba? Mangkuto Minang menghadirkan berbagai pilihan Paket Nasi Rames Komplit yang siap memanjakan lidah Anda dengan porsi pas dan harga bersahabat.\n\nDalam satu porsi nasi putih hangat, Anda sudah mendapatkan lauk utama pilihan—mulai dari Rendang Daging, Ayam Bakar Padang, hingga Dendeng Balado—lengkap dengan sayur nangka muda (cubadak), daun singkong rebus, siraman kuah gulai kental, serta sambal lado hijau khas Minang. Tersedia untuk makan di tempat maupun layanan pesan antar untuk acara kantor dan keluarga."
            ],
            [
                'title' => 'Mengenal Dua Sambal Khas Minang: Lado Merah vs Lado Mudo',
                'author' => 'Tim Dapur',
                'image' => 'rendang.jpg',
                'content' => "Hidangan Padang terasa kurang lengkap tanpa kehadiran sambal khasnya. Di Mangkuto Minang, kami menyajikan dua jenis sambal utama yang selalu diracik segar setiap hari, yaitu Sambal Lado Merah dan Sambal Lado Mudo (cabai hijau).\n\nSambal Lado Merah memiliki karakter pedas yang nendang dan gurih, sangat cocok dipadukan dengan Dendeng Balado atau Ayam Goreng. Sementara itu, Sambal Lado Mudo terbuat dari cabai hijau besar, tomat hijau, dan bawang merah yang dikukus lalu ditumbuk kasar, menghasilkan rasa segar yang tidak terlalu menyengat—pas sekali disiramkan di atas nasi hangat dan gulai tunjang."
            ],
            [
                'title' => 'Keistimewaan Gulai Tunjang dan Gulai Kepala Kakap Mangkuto Minang',
                'author' => 'Tim Dapur',
                'image' => 'gulaikakap.jpg',
                'content' => "Bagi penggemar olahan berkuah santan, Gulai Tunjang dan Gulai Kepala Ikan Kakap adalah dua menu wajib coba di Mangkuto Minang. Keduanya diolah dengan takaran bumbu gulai khas pesisir Minang yang kaya akan kunyit, jahe, lengkuas, dan daun ruku-ruku.\n\nTunjang sapi direbus hingga mencapai tingkat keempukan dan kekenyalan yang pas tanpa bau amis. Sedangkan kepala ikan kakap segar dimasak dalam kuah gulai asam padeh yang kental, memberikan perpaduan rasa gurih, pedas, dan sedikit asam segar dari asam kandis."
            ],
            [
                'title' => 'Tips Menikmati Masakan Padang Secara Seimbang',
                'author' => 'Admin',
                'image' => 'masakan.jpg',
                'content' => "Masakan Padang terkenal dengan kelezatan santan dan rempahnya yang menggugah selera. Agar tetap bisa menikmatinya dengan nyaman, Anda bisa memadukan pilihan lauk secara seimbang dalam satu piring.\n\nSertakan sayuran pendamping seperti rebusan daun singkong atau gulai nangka muda untuk asupan serat. Jika sudah memilih lauk bersantan pekat seperti rendang atau gulai otak, Anda bisa mengimbanginya dengan lauk bakar atau rebus seperti Ayam Pop, serta menutup santapan dengan minuman segar seperti Es Jeruk Peras."
            ],
            [
                'title' => 'Layanan Nasi Box & Katering Acara Spesial dari Mangkuto Minang',
                'author' => 'Admin',
                'image' => 'nasibox.jpg',
                'content' => "Sedang merencanakan rapat kantor, syukuran keluarga, atau acara komunitas di kawasan Serpong dan sekitarnya? Mangkuto Minang siap melayani pemesanan paket nasi box maupun prasmanan dengan menu autentik Minangkabau.\n\nSetiap kotak dikemas secara higienis dan rapi menggunakan kemasan tahan panas agar kualitas serta aroma masakan tetap terjaga hingga sampai di lokasi acara. Anda juga bebas menyesuaikan kombinasi lauk utama dan pendamping sesuai anggaran serta kebutuhan tamu undangan."
            ],
            [
                'title' => 'Telur Dadar Padang Tebal dan Perkedel Kentang: Pelengkap yang Selalu Dirindukan',
                'author' => 'Tim Dapur',
                'image' => 'telurdadar.jpg',
                'content' => "Meski berstatus sebagai lauk pendamping, Telur Dadar Padang dan Perkedel Kentang di Mangkuto Minang selalu menjadi incaran pelanggan setia. Keduanya dibuat dengan resep tradisional agar teksturnya berbeda dari masakan rumahan biasa.\n\nTelur dadar kami dimasak tebal dan padat dengan campuran irisan daun bawang, daun kunyit, kelapa parut sangrai, serta bumbu giling merah. Sementara perkedel kentang diolah dari kentang kukus yang ditumbuk halus bersama bawang merah goreng dan seledri, menghasilkan bagian luar yang renyah dan bagian dalam yang lembut lumer di mulut."
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(['title' => $article['title']], $article);
        }
    }
}