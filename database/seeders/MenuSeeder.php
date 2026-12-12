<?php

namespace Database\Seeders;

use App\Models\MenuRestoran;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    $menus = [
        [
            'nama_menu' => 'Rendang Daging Sapi',
            'kategori' => 'Lauk Utama',
            'harga' => 25000,
            'gambar' => 'rendang.jpg',
            'deskripsi' => 'Potongan daging sapi pilihan yang dimasak perlahan dengan santan kental dan rempah autentik Minang hingga meresap sempurna.'
        ],
        [
            'nama_menu' => 'Ayam Pop Spesial',
            'kategori' => 'Lauk Utama',
            'harga' => 22000,
            'gambar' => 'ayampop.jpg',
            'deskripsi' => 'Ayam kampung ungkep bumbu khas yang digoreng sebentar, disajikan dengan tekstur lembut dan sambal lado tomat yang segar.'
        ],
        [
            'nama_menu' => 'Ayam Bakar Padang',
            'kategori' => 'Lauk Utama',
            'harga' => 22000,
            'gambar' => 'ayambakar.jpg',
            'deskripsi' => 'Ayam bakar berlumur bumbu gulai kental dengan aroma rempah bakar yang menggugah selera.'
        ],
        [
            'nama_menu' => 'Ayam Goreng Lado Ijo',
            'kategori' => 'Lauk Utama',
            'harga' => 22000,
            'gambar' => 'ayamgorengijo.jpg',
            'deskripsi' => 'Ayam goreng gurih berbumbu rempah yang disiram sambal cabai hijau tumbuk kasar khas Minang.'
        ],
        [
            'nama_menu' => 'Dendeng Balado Lado Merah',
            'kategori' => 'Lauk Utama',
            'harga' => 26000,
            'gambar' => 'dendeng.jpg',
            'deskripsi' => 'Irisan tipis daging sapi renyah yang disiram sambal balado cabai merah tumbuk kasar dengan perasan jeruk nipis.'
        ],
        [
            'nama_menu' => 'Dendeng Batokok Lado Mudo',
            'kategori' => 'Lauk Utama',
            'harga' => 26000,
            'gambar' => 'dendeng.jpg',
            'deskripsi' => 'Daging sapi bakar yang dipukul pipih hingga empuk, disiram minyak kelapa dan sambal cabai hijau segar.'
        ],
        [
            'nama_menu' => 'Gulai Tunjang (Kikil)',
            'kategori' => 'Gulai',
            'harga' => 24000,
            'gambar' => 'gulai.jpg',
            'deskripsi' => 'Tunjang sapi empuk dan kenyal yang dimasak dalam kuah gulai kuning kaya rempah dengan cita rasa gurih pedas.'
        ],
        [
            'nama_menu' => 'Gulai Kepala Ikan Kakap',
            'kategori' => 'Gulai',
            'harga' => 45000,
            'gambar' => 'gulaikakap.jpg',
            'deskripsi' => 'Kepala ikan kakap segar ukuran besar dimasak dengan kuah gulai asam padeh khas pesisir Minang yang segar dan nikmat.'
        ],
        [
            'nama_menu' => 'Gulai Cincang Daging Sapi',
            'kategori' => 'Gulai',
            'harga' => 25000,
            'gambar' => 'gulaicincangdaging.jpg',
            'deskripsi' => 'Potongan kecil daging dan sandung lamur sapi dalam kuah gulai merah kental yang gurih, pedas, dan beraroma rempah kuat.'
        ],
        [
            'nama_menu' => 'Gulai Otak Sapi',
            'kategori' => 'Gulai',
            'harga' => 23000,
            'gambar' => 'gulaiotak.jpg',
            'deskripsi' => 'Otak sapi lembut yang dimasak dalam kuah santan kuning kental dengan irisan daun mangkokan dan aroma kunyit segar.'
        ],
        [
            'nama_menu' => 'Telur Dadar Padang',
            'kategori' => 'Lauk Pendamping',
            'harga' => 12000,
            'gambar' => 'telurdadar.jpg',
            'deskripsi' => 'Telur dadar tebal dan padat khas rumah makan Padang dengan campuran daun bawang, kelapa parut sangrai, dan bumbu giling.'
        ],
        [
            'nama_menu' => 'Perkedel Kentang',
            'kategori' => 'Lauk Pendamping',
            'harga' => 8000,
            'gambar' => 'perkedel.jpg',
            'deskripsi' => 'Kentang tumbuk lembut berbumbu bawang goreng dan seledri, digoreng renyah di luar dan lembut di dalam.'
        ],
        [
            'nama_menu' => 'Paket Nasi Rendang Komplit',
            'kategori' => 'Paket Nasi',
            'harga' => 30000,
            'gambar' => 'komplit.jpg',
            'deskripsi' => 'Nasi putih hangat lengkap dengan rendang daging sapi, sayur nangka muda, daun singkong rebus, kuah gulai, dan sambal lado hijau.'
        ],
        [
            'nama_menu' => 'Es Teh Talua (Teh Telur)',
            'kategori' => 'Minuman',
            'harga' => 15000,
            'gambar' => 'esteh.jpg',
            'deskripsi' => 'Minuman tradisional khas Minangkabau dari kocokan kuning telur ayam kampung, seduhan teh pekat, susu, dan perasan jeruk nipis.'
        ],
        [
            'nama_menu' => 'Es Jeruk Peras',
            'kategori' => 'Minuman',
            'harga' => 10000,
            'gambar' => 'esjeruk.jpg',
            'deskripsi' => 'Perasan jeruk manis segar dengan es batu, cocok untuk menyegarkan tenggorokan setelah menyantap hidangan bersantann.'
        ]
    ];

        foreach ($menus as $menu) {
            MenuRestoran::updateOrCreate(['nama_menu' => $menu['nama_menu']], $menu);
        }
    }
}