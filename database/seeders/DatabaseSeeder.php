<?php
namespace Database\Seeders;

use App\Models\{User, Bidang, Perusahaan, Pelamar, Lowongan, Lamaran};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin', 'email' => 'admin@karirkampus.test',
            'password' => 'password', 'role' => 'admin']);

        $daftarBidang = ['Teknologi','Keuangan','Pemasaran','Desain','Administrasi',
            'Pendidikan','Kesehatan','Logistik','Hukum','Produksi'];

        foreach ($daftarBidang as $i => $nama) {
            $no = $i + 1;
            $bidang = Bidang::create(['nama' => $nama]);

            $userPerusahaan = User::create(['name' => "Perusahaan $no",
                'email' => "perusahaan$no@karirkampus.test",
                'password' => 'password', 'role' => 'perusahaan']);
            $perusahaan = Perusahaan::create(['user_id' => $userPerusahaan->id,
                'nama' => "PT Maju $nama", 'alamat' => 'Tangerang Selatan']);

            $userPelamar = User::create(['name' => "Pelamar $no",
                'email' => "pelamar$no@karirkampus.test",
                'password' => 'password', 'role' => 'pelamar']);
            $pelamar = Pelamar::create(['user_id' => $userPelamar->id,
                'no_hp' => '0812000000'.$no]);

            $lowongan = Lowongan::create(['perusahaan_id' => $perusahaan->id,
                'bidang_id' => $bidang->id, 'judul' => "Staff $nama",
                'deskripsi' => "Dibutuhkan staff bidang $nama.",
                'jenis' => $no % 2 ? 'kerja' : 'magang',
                'batas_waktu' => now()->addDays(30)]);

            Lamaran::create(['lowongan_id' => $lowongan->id,
                'pelamar_id' => $pelamar->id]);
        }
    }
}