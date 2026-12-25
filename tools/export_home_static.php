<?php
error_reporting(E_ALL & ~E_DEPRECATED);
define('BASEPATH', dirname(__DIR__) . '/system/');

function html_escape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function site_url($path = '')
{
    if ($path === '' || $path === null) {
        return './';
    }

    return '#' . ltrim((string) $path, '/');
}

function base_url($path = '')
{
    return ltrim((string) $path, '/');
}

function make_row($values)
{
    return (object) $values;
}

$judul = 'Beranda';
$profil = (object) array(
    'nama_sekolah' => 'SMA Negeri Tawangmangu',
    'alamat' => 'Tawangmangu, Karanganyar, Jawa Tengah',
    'npsn' => '',
    'nss' => '',
    'telepon' => '',
    'email' => '',
    'website' => '',
    'desa' => '',
    'kecamatan' => 'Tawangmangu',
    'kabupaten' => 'Karanganyar',
    'provinsi' => 'Jawa Tengah',
    'kode_pos' => '',
    'latitude' => '',
    'longitude' => '',
    'nama_kepala' => 'Drs. Kepala Sekolah',
    'foto_kepala' => 'kepala/5bc8fc5092b1fa970940e1aa7fca8a19.avif',
    'sambutan_kepala' => 'Selamat datang di website resmi SMA Negeri Tawangmangu. Semoga kehadiran laman ini menjadi jembatan informasi antara sekolah, siswa, orang tua, dan masyarakat luas.',
    'hero' => (object) array(
        'slides' => array(
            (object) array(
                'gambar' => 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1800&q=85',
                'eyebrow' => 'Sekolah untuk masa depan',
                'judul' => 'Mewujudkan Pelajar yang Berprestasi dan Berkarakter',
                'deskripsi' => 'Tempat belajar, berkembang, dan menemukan potensi diri untuk menghadapi masa depan.',
                'tombol' => 'Jelajahi Sekolah',
                'link' => '#tentang'
            ),
            (object) array(
                'gambar' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1800&q=85',
                'eyebrow' => 'Pendidikan berkarakter',
                'judul' => 'Tumbuh Bersama dalam Lingkungan yang Positif',
                'deskripsi' => 'Membangun kemampuan akademik, karakter, dan keterampilan peserta didik.',
                'tombol' => 'Tentang Sekolah',
                'link' => '#tentang'
            )
        )
    ),
    'visi' => array(
        'judul' => 'Tawangmangu untuk Dunia',
        'deskripsi' => 'Mewujudkan peserta didik yang memiliki wawasan global, mampu berkolaborasi, berdaya saing, serta tetap berpijak pada potensi lokal.',
        'fokus' => array(
            'Wawasan Global' => 'Memiliki wawasan luas dan mampu beradaptasi dengan perkembangan dunia.',
            'Daya Saing' => 'Kompeten, percaya diri, kreatif, dan siap menghadapi masa depan.',
            'Potensi Lokal' => 'Mengangkat kekayaan Tawangmangu ke tingkat yang lebih luas.'
        )
    ),
    'konsep_pendidikan' => 'SMA Negeri Tawangmangu memadukan pendidikan akademik, karakter, keterampilan, dan potensi lokal untuk menyiapkan masa depan peserta didik.',
    'misi' => array(
        'Pendidikan Berbasis Double Track' => 'Mengintegrasikan kurikulum akademik nasional dengan pendidikan keterampilan Life Skill.',
        'Mengangkat Potensi Lokal' => array('Tanaman obat dan herbal', 'Kuliner khas Tawangmangu', 'Seni dan budaya lokal', 'Kepariwisataan'),
        'Membangun Karakter Berintegritas' => 'Menumbuhkan kejujuran, kemandirian, tanggung jawab, kreativitas, dan semangat kompetitif.'
    )
);

$guru_count = 0;
$prestasi_count = 0;
$ekstrakurikuler = array(
    make_row(array('nama' => 'Pramuka', 'deskripsi' => 'Pengembangan kepemimpinan, karakter, dan kepedulian sosial.', 'gambar' => '')),
    make_row(array('nama' => 'PMR', 'deskripsi' => 'Pelatihan kesehatan, pertolongan pertama, dan kepedulian sosial.', 'gambar' => '')),
    make_row(array('nama' => 'Paskibra', 'deskripsi' => 'Melatih kedisiplinan, kekompakan, dan rasa kebangsaan.', 'gambar' => '')),
    make_row(array('nama' => 'Futsal', 'deskripsi' => 'Mengembangkan sportivitas, kerja sama, dan kemampuan olahraga.', 'gambar' => ''))
);
$berita = array();
$agenda = array();
$pengumuman = array();
$fasilitas = array();
$prestasi = array();
$guru = array();
$download = array();
$ppdb = array();
$galeri = array(
    make_row(array('foto' => 'assets/img/galeri/81f19403ec1d5a13b2973ffb4cdbuten.png', 'judul' => 'Kegiatan Sekolah', 'nama_album' => 'Galeri'))
);
$carousel = array();

ob_start();
include dirname(__DIR__) . '/application/views/home.php';
$html = ob_get_clean();

echo $html;
