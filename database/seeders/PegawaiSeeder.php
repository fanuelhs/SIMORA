<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Hash;

class PegawaiSeeder extends Seeder
{
    public function run()
    {
        Pegawai::create([
            'nip_pegawai' => '198005281999121001',
            'nama_pegawai' => 'ENDRO WAHYUDI, S.STP.., M.KP.',
            'jabatan' => 'Kepala Dinas Komunikasi dan Informatika',
            'role' => 'admin',
            'alamat' => 'Jl. Raya Merdeka No. 5, Jakarta',
            'tanggal_lahir' => '1980-05-28',
            'jenis_kelamin' => 'Laki-laki',
            'email' => 'bendrox1@gmail.com',
            'password' => Hash::make('admin123'),
            'no_telepon' => '081335603158',
        ]);

        Pegawai::create([
            'nip_pegawai' => '197407271993022003',
            'nama_pegawai' => 'IDA KHUMAIDA, S.Sos.',
            'jabatan' => 'Sekretaris Dinas Komunikasi dan Informatika',
            'role' => 'admin',
            'alamat' => 'Jl. Kenanga No. 15, Surabaya',
            'tanggal_lahir' => '1974-07-27',
            'jenis_kelamin' => 'Perempuan',
            'email' => 'idakhumaida27@gmail.com',
            'password' => Hash::make('admin123'),
            'no_telepon' => '08155256274',
        ]);

        Pegawai::create([
            'nip_pegawai' => '198404032002122001',
            'nama_pegawai' => 'ASTIKA CENDHANA WANGI, S.STP., M.Si',
            'jabatan' => 'Kepala Bidang Hubungan Masyarakat dan Komunikasi Publik',
            'role' => 'user',
            'alamat' => 'Jl. Melati No. 3, Bandung',
            'tanggal_lahir' => '1984-04-03',
            'jenis_kelamin' => 'Perempuan',
            'email' => 'acendhana@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '081230042920',
        ]);

        Pegawai::create([
            'nip_pegawai' => '198009142005011007',
            'nama_pegawai' => 'RADEN WITCAKSONO SETYO PUTRO, S.Si., M.Eng',
            'jabatan' => 'Kepala Bidang Aplikasi Informatika',
            'role' => 'user',
            'alamat' => 'Jl. Cendana No. 8, Yogyakarta',
            'tanggal_lahir' => '1980-09-14',
            'jenis_kelamin' => 'Laki-laki',
            'email' => 'wicaksono.setyoputro@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '081333828952',
        ]);

        Pegawai::create([
            'nip_pegawai' => '196905251992031016',
            'nama_pegawai' => 'RADEN MUHAMMAD RIANTO SAPUTRO, S.AP',
            'jabatan' => 'Kepala Sub Bagian Umum dan Kepegawaian',
            'role' => 'user',
            'alamat' => 'Jl. Pahlawan No. 20, Malang',
            'tanggal_lahir' => '1969-05-25',
            'jenis_kelamin' => 'Laki-laki',
            'email' => 'riantojombang@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '08563630202',
        ]);

        Pegawai::create([
            'nip_pegawai' => '197502201996021001',
            'nama_pegawai' => 'SUWARNO, SE., MA',
            'jabatan' => 'Kepala Sub Bagian Keuangan dan Aset',
            'role' => 'user',
            'alamat' => 'Jl. Sejahtera No. 4, Jakarta',
            'tanggal_lahir' => '1975-02-20',
            'jenis_kelamin' => 'Laki-laki',
            'email' => 'kangwarno14@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '088217452687',
        ]);

        Pegawai::create([
            'nip_pegawai' => '197201182001121001',
            'nama_pegawai' => 'M JAZULI, S.T.',
            'jabatan' => 'Pranata Komputer Ahli Muda',
            'role' => 'user',
            'alamat' => 'Jl. Raya Utama No. 7, Surabaya',
            'tanggal_lahir' => '1972-01-18',
            'jenis_kelamin' => 'Laki-laki',
            'email' => 'jazuli_kominfo@yahoo.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '085748510323',
        ]);

        Pegawai::create([
            'nip_pegawai' => '197611242005012009',
            'nama_pegawai' => 'ELOK SRI WAHYUNI, S.Kom., M.T.',
            'jabatan' => 'Pranata Komputer Ahli Muda',
            'role' => 'user',
            'alamat' => 'Jl. Hutan Raya No. 10, Semarang',
            'tanggal_lahir' => '1976-11-24',
            'jenis_kelamin' => 'Perempuan',
            'email' => 'elokswahyuni@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '082140007161',
        ]);

        Pegawai::create([
            'nip_pegawai' => '196906121989032009',
            'nama_pegawai' => 'NANIK SETYONINGRUM, S.Sos',
            'jabatan' => 'Pranata Hubungan Masyarakat Ahli Muda',
            'role' => 'user',
            'alamat' => 'Jl. Merdeka No. 15, Bogor',
            'tanggal_lahir' => '1969-06-12',
            'jenis_kelamin' => 'Perempuan',
            'email' => 'ningrumlukman@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '082143473653',
        ]);

        Pegawai::create([
            'nip_pegawai' => '198509212009012002',
            'nama_pegawai' => 'VIKA WARDATUL WAHDAH, S.Sos',
            'jabatan' => 'Perencana Ahli Muda',
            'role' => 'user',
            'alamat' => 'Jl. Citra No. 12, Medan',
            'tanggal_lahir' => '1985-09-21',
            'jenis_kelamin' => 'Perempuan',
            'email' => 'wrdtl27@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '081357092000',
        ]);

        Pegawai::create([
            'nip_pegawai' => '197705092010011007',
            'nama_pegawai' => 'TONY WARTONO, SE',
            'jabatan' => 'Penelaah Teknis Kebijakan',
            'role' => 'user',
            'alamat' => 'Jl. Jati No. 25, Bandung',
            'tanggal_lahir' => '1977-05-09',
            'jenis_kelamin' => 'Laki-laki',
            'email' => 'tonywartono.se@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '085852041737',
        ]);

        Pegawai::create([
            'nip_pegawai' => '198111232010011002',
            'nama_pegawai' => 'DANY HARDYANTO, S. Kom',
            'jabatan' => 'Kepala Bidang Statistik dan Persandian',
            'role' => 'user',
            'alamat' => 'Jl. Panglima No. 3, Surabaya',
            'tanggal_lahir' => '1981-11-23',
            'jenis_kelamin' => 'Laki-laki',
            'email' => 'nyna2001@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '081330665933',
        ]);

        Pegawai::create([
            'nip_pegawai' => '198704222011012003',
            'nama_pegawai' => 'ZUHRISA NOOR LAILIA, S.IKom',
            'jabatan' => 'Statistisi Ahli Muda',
            'role' => 'user',
            'alamat' => 'Jl. Sejahtera No. 9, Makassar',
            'tanggal_lahir' => '1987-04-22',
            'jenis_kelamin' => 'Perempuan',
            'email' => 'zuhrisa22@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '081216939444',
        ]);

        Pegawai::create([
            'nip_pegawai' => '198302252011011004',
            'nama_pegawai' => 'FIRLANA NURDIANSYAH, S.Kom',
            'jabatan' => 'Pengolah Data dan Informasi',
            'role' => 'user',
            'alamat' => 'Jl. Bunga No. 2, Surabaya',
            'tanggal_lahir' => '1983-02-25',
            'jenis_kelamin' => 'Perempuan',
            'email' => 'firlana3@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '081234567890',
        ]);

        Pegawai::create([
            'nip_pegawai' => '198305202011012004',
            'nama_pegawai' => 'NURIYAH JAUHAR KAMILAH BASA, S.Kom',
            'jabatan' => 'Pranata Komputer Ahli Muda',
            'role' => 'user',
            'alamat' => 'Jl. Raya No. 16, Semarang',
            'tanggal_lahir' => '1983-05-20',
            'jenis_kelamin' => 'Perempuan',
            'email' => 'ria.diskominfo@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '081515202332',
        ]);

        Pegawai::create([
            'nip_pegawai' => '197401251996022001',
            'nama_pegawai' => 'DIAN AMBARHASTUTI',
            'jabatan' => 'Pengadministrasi Perkantoran',
            'role' => 'user',
            'alamat' => 'Jl. Taman No. 5, Jakarta',
            'tanggal_lahir' => '1974-01-25',
            'jenis_kelamin' => 'Perempuan',
            'email' => 'dianambar293@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '082139819129',
        ]);

        Pegawai::create([
            'nip_pegawai' => '198305212006041008',
            'nama_pegawai' => 'ANUGERAH ANANG, A.MD.',
            'jabatan' => 'Pengolah Data dan Informasi',
            'role' => 'user',
            'alamat' => 'Jl. Barata No. 8, Surabaya',
            'tanggal_lahir' => '1983-05-21',
            'jenis_kelamin' => 'Laki-laki',
            'email' => 'nuge1an@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '085645363994',
        ]);

        Pegawai::create([
            'nip_pegawai' => '198907252015052001',
            'nama_pegawai' => 'NUR FATIH, S.Kom., M.T.',
            'jabatan' => 'Penata Layanan Operasional',
            'role' => 'user',
            'alamat' => 'Jl. Pemuda No. 4, Yogyakarta',
            'tanggal_lahir' => '1989-07-25',
            'jenis_kelamin' => 'Laki-laki',
            'email' => 'nr.fatih@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '085607422077',
        ]);

        Pegawai::create([
            'nip_pegawai' => '197107152008012010',
            'nama_pegawai' => 'KARYAWATI, S.H.',
            'jabatan' => 'Penelaah Teknis Kebijakan',
            'role' => 'user',
            'alamat' => 'Jl. Merpati No. 11, Bali',
            'tanggal_lahir' => '1971-07-15',
            'jenis_kelamin' => 'Perempuan',
            'email' => 'wati.sjam@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '081554433915',
        ]);

        Pegawai::create([
            'nip_pegawai' => '199601302019031003',
            'nama_pegawai' => 'LAVANNA INDANUS RAMADHAN, S.Kom.',
            'jabatan' => 'Pranata Komputer Ahli Pertama',
            'role' => 'user',
            'alamat' => 'Jl. Pantai No. 2, Medan',
            'tanggal_lahir' => '1996-01-30',
            'jenis_kelamin' => 'Laki-laki',
            'email' => 'indanuslavanna@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '085704234805',
        ]);

        Pegawai::create([
            'nip_pegawai' => '197703232009012003',
            'nama_pegawai' => 'RAHAYU RETNOWATI, S.E',
            'jabatan' => 'Pengolah Data dan Informasi',
            'role' => 'user',
            'alamat' => 'Jl. Melati No. 13, Surabaya',
            'tanggal_lahir' => '1977-03-23',
            'jenis_kelamin' => 'Perempuan',
            'email' => 'retnorahayu.rafi@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '082131415222',
        ]);

        Pegawai::create([
            'nip_pegawai' => '199807232020122003',
            'nama_pegawai' => 'ALIVIA RAHMAWATI, A.Md.Kom',
            'jabatan' => 'Pengolah Data dan Informasi',
            'role' => 'user',
            'alamat' => 'Jl. Raya Jakarta No. 15, Bandung',
            'tanggal_lahir' => '1998-07-23',
            'jenis_kelamin' => 'Perempuan',
            'email' => 'aliviarah@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '082247310790',
        ]);

        Pegawai::create([
            'nip_pegawai' => '199706282020122004',
            'nama_pegawai' => 'NABILA ARDHIANA, A.Md.Kom',
            'jabatan' => 'Pengolah Data dan Informasi',
            'role' => 'user',
            'alamat' => 'Jl. Cendana No. 3, Bali',
            'tanggal_lahir' => '1997-06-28',
            'jenis_kelamin' => 'Perempuan',
            'email' => 'nabilaardhiana@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '083846288757',
        ]);

        Pegawai::create([
            'nip_pegawai' => '198205022014072003',
            'nama_pegawai' => 'NINA MUTHMAINNAH',
            'jabatan' => 'Pengadministrasi Perkantoran',
            'role' => 'user',
            'alamat' => 'Jl. Merdeka No. 18, Medan',
            'tanggal_lahir' => '1982-05-02',
            'jenis_kelamin' => 'Perempuan',
            'email' => 'muthmainnah.nina@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '085855555953',
        ]);

        Pegawai::create([
            'nip_pegawai' => '199902072022031002',
            'nama_pegawai' => 'MOCHAMAD NUR HASAN, A.Md.',
            'jabatan' => 'Pranata Komputer Terampil',
            'role' => 'user',
            'alamat' => 'Jl. Pahlawan No. 25, Malang',
            'tanggal_lahir' => '1999-02-07',
            'jenis_kelamin' => 'Laki-laki',
            'email' => 'mochamadnurhasan7@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '082264397772',
        ]);

        Pegawai::create([
            'nip_pegawai' => '198104182010011005',
            'nama_pegawai' => 'ANTOK KARTONO',
            'jabatan' => 'Pengadministrasi Perkantoran',
            'role' => 'user',
            'alamat' => 'Jl. Subur No. 8, Jakarta',
            'tanggal_lahir' => '1981-04-18',
            'jenis_kelamin' => 'Laki-laki',
            'email' => 'antokkartono123@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '087729830034',
        ]);

        Pegawai::create([
            'nip_pegawai' => '199007302025211012',
            'nama_pegawai' => 'ZAKA DWIDIAN, S.Kom',
            'jabatan' => 'Penata Layanan Operasional',
            'role' => 'user',
            'alamat' => 'Jl. Duta No. 5, Surakarta',
            'tanggal_lahir' => '1990-07-30',
            'jenis_kelamin' => 'Laki-laki',
            'email' => 'zakadwidian@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '085648900051',
        ]);

        Pegawai::create([
            'nip_pegawai' => '198701122025211006',
            'nama_pegawai' => 'DEDI ZULKARNAIN',
            'jabatan' => 'Operator Layanan Operasional',
            'role' => 'user',
            'alamat' => 'Jl. Raya No. 10, Bandung',
            'tanggal_lahir' => '1987-01-12',
            'jenis_kelamin' => 'Laki-laki',
            'email' => 'mail.voiceoverid@gmail.com',
            'password' => Hash::make('password123'),
            'no_telepon' => '082234483999',
        ]);

        Pegawai::create([
            'nip_pegawai' => '198205022025211000',
            'nama_pegawai' => 'ACHMAD NUR FAJAR SUTOPO, S.T.',
            'jabatan' => 'Penata Layanan Operasional',
            'role' => 'user',
            'alamat' => 'Jl. Sukasari No. 21, Malang',
            'tanggal_lahir' => '1982-05-02',
            'jenis_kelamin' => 'Laki-laki',
            'email' => null,
            'password' => Hash::make('password123'),
            'no_telepon' => '081282800321',
        ]);

        Pegawai::create([
            'nip_pegawai' => '198308042024211006',
            'nama_pegawai' => 'AAN DWI AGUSTIAWAN, S.Kom.',
            'jabatan' => 'Pranata Komputer Ahli Pertama',
            'role' => 'user',
            'alamat' => 'Jl. Jati No. 14, Surabaya',
            'tanggal_lahir' => '1983-08-04',
            'jenis_kelamin' => 'Laki-laki',
            'email' => null,
            'password' => Hash::make('password123'),
            'no_telepon' => '082277574400',
        ]);

        Pegawai::create([
            'nip_pegawai' => '199606212024212018',
            'nama_pegawai' => 'KURNIA PUTRI UTOMO, S.I.P.',
            'jabatan' => 'Pranata Hubungan Masyarakat Ahli Pertama',
            'role' => 'user',
            'alamat' => 'Jl. Melati No. 13, Jakarta',
            'tanggal_lahir' => '1996-06-21',
            'jenis_kelamin' => 'Perempuan',
            'email' => null,
            'password' => Hash::make('password123'),
            'no_telepon' => '081358546921',
        ]);

        Pegawai::create([
            'nip_pegawai' => '199008052024211004',
            'nama_pegawai' => 'MOCHAMMAD CHABIBI ROSYID, A.Md.',
            'jabatan' => 'Pranata Komputer Terampil',
            'role' => 'user',
            'alamat' => 'Jl. Indah No. 3, Medan',
            'tanggal_lahir' => '1990-08-05',
            'jenis_kelamin' => 'Laki-laki',
            'email' => null,
            'password' => Hash::make('password123'),
            'no_telepon' => '081913868785',
        ]);
    }
}
