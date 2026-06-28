<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
use App\Models\User;
use App\Models\Konveksi;
use App\Models\Umkm;
use App\Models\KategoriKain;
use App\Models\Kain;
use App\Models\Pengajuan;
use App\Models\Penyaluran;
use App\Models\Badge;
use App\Models\ImpactStory;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ----- Roles -----
        $roleAdmin    = Role::create(['name' => 'admin', 'label' => 'Administrator']);
        $roleKonveksi = Role::create(['name' => 'konveksi', 'label' => 'Konveksi']);
        $roleUmkm     = Role::create(['name' => 'umkm', 'label' => 'UMKM']);

        // ----- Badges -----
        $badgeGreenPartner   = Badge::create(['nama_badge' => 'Green Partner', 'icon' => '🌱', 'syarat_minimal_impact_score' => 0]);
        $badgeEcoContributor = Badge::create(['nama_badge' => 'Eco Contributor', 'icon' => '🌿', 'syarat_minimal_impact_score' => 1000]);
        $badgeSustainChamp   = Badge::create(['nama_badge' => 'Sustainability Champion', 'icon' => '♻️', 'syarat_minimal_impact_score' => 2500]);
        $badgeUmkmSupporter  = Badge::create(['nama_badge' => 'UMKM Supporter', 'icon' => '🤝', 'syarat_minimal_impact_score' => 3000]);
        $badgeGold           = Badge::create(['nama_badge' => 'Gold Contributor', 'icon' => '🥇', 'syarat_minimal_impact_score' => 4000]);
        $badgePlatinum       = Badge::create(['nama_badge' => 'Platinum Impact Partner', 'icon' => '💎', 'syarat_minimal_impact_score' => 6000]);

        // ----- Admin -----
        User::create([
            'role_id' => $roleAdmin->id,
            'name' => 'Admin ReKain',
            'email' => 'admin@rekain.id',
            'password' => Hash::make('password'),
        ]);

        // ----- Kategori Kain -----
        $katun  = KategoriKain::create(['nama_kategori' => 'Katun']);
        $linen  = KategoriKain::create(['nama_kategori' => 'Linen']);
        $denim  = KategoriKain::create(['nama_kategori' => 'Denim']);

        // ----- Konveksi -----
        $dataKonveksi = [
            ['nama' => 'PT Maju Textile', 'kota' => 'Bandung', 'score' => 92, 'impact' => 4850],
            ['nama' => 'CV Nusantara Garment', 'kota' => 'Solo', 'score' => 85, 'impact' => 4210],
            ['nama' => 'PT Karya Fashion', 'kota' => 'Bekasi', 'score' => 80, 'impact' => 3940],
        ];

        $konveksiList = [];
        foreach ($dataKonveksi as $i => $d) {
            $user = User::create([
                'role_id' => $roleKonveksi->id,
                'name'    => $d['nama'],
                'email'   => 'konveksi'.($i + 1).'@rekain.id',
                'password'=> Hash::make('password'),
            ]);

            $konveksiList[] = Konveksi::create([
                'user_id'              => $user->id,
                'nama_perusahaan'      => $d['nama'],
                'kota'                 => $d['kota'],
                'status_verifikasi'    => 'terverifikasi',
                'sustainability_score' => $d['score'],
                'impact_score'         => $d['impact'],
            ]);
        }

        // ----- UMKM -----
        $dataUmkm = [
            ['nama' => 'UMKM Kreativa', 'kategori' => 'Fashion'],
            ['nama' => 'UMKM Sumber Asri', 'kategori' => 'Aksesoris'],
            ['nama' => 'UMKM Anyam Asa', 'kategori' => 'Home Decor'],
        ];

        $umkmList = [];
        foreach ($dataUmkm as $i => $d) {
            $user = User::create([
                'role_id' => $roleUmkm->id,
                'name'    => $d['nama'],
                'email'   => 'umkm'.($i + 1).'@rekain.id',
                'password'=> Hash::make('password'),
            ]);

            $umkmList[] = Umkm::create([
                'user_id'           => $user->id,
                'nama_umkm'         => $d['nama'],
                'kategori_usaha'    => $d['kategori'],
                'status_verifikasi' => 'terverifikasi',
            ]);

            $user->badges()->attach([
                $badgeGreenPartner->id => ['tanggal_diperoleh' => now()],
            ]);
        }

        // Badge konveksi pertama (sesuai contoh di brief: PT Maju Textile)
        $konveksiList[0]->user->badges()->attach([
            $badgeGreenPartner->id   => ['tanggal_diperoleh' => now()->subMonths(6)],
            $badgeSustainChamp->id   => ['tanggal_diperoleh' => now()->subMonths(4)],
            $badgeUmkmSupporter->id  => ['tanggal_diperoleh' => now()->subMonths(2)],
            $badgeGold->id           => ['tanggal_diperoleh' => now()->subMonth()],
        ]);

        // ----- Kain -----
        $kain1 = Kain::create(['konveksi_id' => $konveksiList[0]->id, 'kategori_kain_id' => $katun->id, 'nama_kain' => 'Katun Polos Terracotta', 'warna' => 'Terracotta', 'berat_kg' => 25, 'ukuran' => '2x1.4 m', 'status' => 'tersedia']);
        $kain2 = Kain::create(['konveksi_id' => $konveksiList[1]->id, 'kategori_kain_id' => $linen->id, 'nama_kain' => 'Linen Hijau Sage', 'warna' => 'Sage Green', 'berat_kg' => 18, 'ukuran' => '1.8x1.2 m', 'status' => 'tersedia']);
        $kain3 = Kain::create(['konveksi_id' => $konveksiList[2]->id, 'kategori_kain_id' => $denim->id, 'nama_kain' => 'Denim Sisa Potong', 'warna' => 'Indigo', 'berat_kg' => 40, 'ukuran' => 'Campuran', 'status' => 'tersedia']);
        $kain4 = Kain::create(['konveksi_id' => $konveksiList[0]->id, 'kategori_kain_id' => $katun->id, 'nama_kain' => 'Katun Motif Pastel', 'warna' => 'Pastel', 'berat_kg' => 12, 'ukuran' => '1x1 m', 'status' => 'tersedia']);
        $kain5 = Kain::create(['konveksi_id' => $konveksiList[0]->id, 'kategori_kain_id' => $katun->id, 'nama_kain' => 'Katun Sisa Produksi', 'warna' => 'Putih', 'berat_kg' => 50, 'ukuran' => 'Campuran', 'status' => 'tersalurkan']);

        // ----- Pengajuan & Penyaluran -----
        $pengajuan1 = Pengajuan::create(['umkm_id' => $umkmList[0]->id, 'kain_id' => $kain5->id, 'jumlah_kg' => 50, 'status' => 'disetujui']);

        Penyaluran::create([
            'pengajuan_id'       => $pengajuan1->id,
            'konveksi_id'        => $konveksiList[0]->id,
            'umkm_id'            => $umkmList[0]->id,
            'kain_id'            => $kain5->id,
            'berat_kg'           => 50,
            'tanggal_penyaluran' => now()->subDays(5),
            'status'             => 'selesai',
        ]);

        $pengajuan2 = Pengajuan::create(['umkm_id' => $umkmList[1]->id, 'kain_id' => $kain2->id, 'jumlah_kg' => 18, 'status' => 'menunggu']);
        $pengajuan3 = Pengajuan::create(['umkm_id' => $umkmList[2]->id, 'kain_id' => $kain3->id, 'jumlah_kg' => 40, 'status' => 'disetujui']);

        Penyaluran::create([
            'pengajuan_id'       => $pengajuan3->id,
            'konveksi_id'        => $konveksiList[2]->id,
            'umkm_id'            => $umkmList[2]->id,
            'kain_id'            => $kain3->id,
            'berat_kg'           => 40,
            'tanggal_penyaluran' => now()->subDays(19),
            'status'             => 'menunggu_pengambilan',
        ]);

        // ----- Impact Stories -----
        ImpactStory::create([
            'umkm_id'          => $umkmList[0]->id,
            'konveksi_id'      => $konveksiList[0]->id,
            'judul'            => 'Tote Bag dari Sisa Katun',
            'cerita'           => 'Sisa kain dari PT Maju Textile berhasil kami olah menjadi 500 tote bag ramah lingkungan.',
            'status_publikasi' => 'tampil',
        ]);

        ImpactStory::create([
            'umkm_id'          => $umkmList[1]->id,
            'konveksi_id'      => $konveksiList[1]->id,
            'judul'            => 'Scrunchie dari Sisa Linen',
            'cerita'           => 'CV Nusantara Garment menyalurkan sisa kain katun, kini menjadi koleksi scrunchie dan aksesoris rambut.',
            'status_publikasi' => 'tampil',
        ]);

        ImpactStory::create([
            'umkm_id'          => $umkmList[2]->id,
            'konveksi_id'      => $konveksiList[2]->id,
            'judul'            => 'Selimut Patchwork dari Perca Denim',
            'cerita'           => 'PT Karya Fashion berkolaborasi mengubah perca kain menjadi selimut patchwork bertema daur ulang.',
            'status_publikasi' => 'tampil',
        ]);

        // ----- Badge awal untuk konveksi seed, sesuai impact_score masing-masing -----
        foreach ($konveksiList as $k) {
            \App\Services\BadgeService::checkAndAward($k->fresh());
        }
    }
}
