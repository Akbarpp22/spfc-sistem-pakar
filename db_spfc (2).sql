-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 31 Bulan Mei 2025 pada 20.49
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_spfc`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `basis_aturan`
--

CREATE TABLE `basis_aturan` (
  `idaturan` int(11) NOT NULL,
  `idpenyakit` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `basis_aturan`
--

INSERT INTO `basis_aturan` (`idaturan`, `idpenyakit`) VALUES
(24, 1),
(25, 3),
(26, 4),
(27, 5),
(28, 6),
(29, 7),
(30, 8),
(31, 9),
(32, 10),
(33, 11),
(34, 12),
(35, 13),
(36, 14),
(37, 15),
(38, 16),
(39, 17),
(40, 18),
(41, 19),
(42, 20),
(43, 21),
(44, 22),
(45, 23);

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_basis_aturan`
--

CREATE TABLE `detail_basis_aturan` (
  `idaturan` int(11) DEFAULT NULL,
  `idgejala` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_basis_aturan`
--

INSERT INTO `detail_basis_aturan` (`idaturan`, `idgejala`) VALUES
(36, 3),
(36, 10),
(36, 1),
(29, 2),
(29, 22),
(29, 19),
(24, 1),
(24, 19),
(24, 39),
(25, 48),
(25, 12),
(25, 9),
(27, 37),
(27, 3),
(27, 10),
(43, 6),
(43, 53),
(43, 40),
(34, 37),
(34, 2),
(34, 3),
(39, 3),
(39, 67),
(39, 10),
(44, 10),
(44, 8),
(44, 70),
(45, 65),
(45, 64),
(45, 1),
(38, 3),
(38, 67),
(38, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_konsultasi`
--

CREATE TABLE `detail_konsultasi` (
  `idkonsultasi` int(11) DEFAULT NULL,
  `idgejala` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_konsultasi`
--

INSERT INTO `detail_konsultasi` (`idkonsultasi`, `idgejala`) VALUES
(99, 1),
(99, 19),
(99, 39),
(100, 37),
(100, 3),
(100, 10),
(101, 37),
(101, 3),
(101, 10),
(102, 3),
(102, 1),
(102, 10),
(103, 37),
(103, 1),
(104, 1),
(104, 10),
(105, 37),
(105, 3),
(106, 37),
(106, 3),
(106, 10);

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_penyakit`
--

CREATE TABLE `detail_penyakit` (
  `idkonsultasi` int(11) DEFAULT NULL,
  `idpenyakit` int(11) DEFAULT NULL,
  `persentase` tinyint(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_penyakit`
--

INSERT INTO `detail_penyakit` (`idkonsultasi`, `idpenyakit`, `persentase`) VALUES
(99, 1, 100),
(99, 7, 33),
(99, 14, 33),
(101, 5, 100),
(101, 12, 67),
(101, 14, 67),
(101, 16, 33),
(101, 17, 67),
(101, 22, 33),
(102, 1, 33),
(102, 5, 67),
(102, 12, 33),
(102, 14, 100),
(102, 16, 67),
(102, 17, 67),
(102, 22, 33),
(102, 23, 33),
(103, 1, 33),
(103, 5, 33),
(103, 12, 33),
(103, 14, 33),
(103, 16, 33),
(103, 23, 33),
(104, 1, 33),
(104, 5, 33),
(104, 14, 67),
(104, 16, 33),
(104, 17, 33),
(104, 22, 33),
(104, 23, 33),
(105, 5, 67),
(105, 12, 67),
(105, 14, 33),
(105, 16, 33),
(105, 17, 33),
(106, 5, 100),
(106, 12, 67),
(106, 14, 67),
(106, 16, 33),
(106, 17, 67),
(106, 22, 33);

-- --------------------------------------------------------

--
-- Struktur dari tabel `gejala`
--

CREATE TABLE `gejala` (
  `idgejala` int(11) NOT NULL,
  `nmgejala` varchar(255) NOT NULL,
  `idkategori` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `gejala`
--

INSERT INTO `gejala` (`idgejala`, `nmgejala`, `idkategori`) VALUES
(1, 'Perut kembung', 2),
(2, 'Demam', 3),
(3, 'Diare', 2),
(5, 'Produksi susu menurun', 4),
(6, 'Bulu kambing rontok', 5),
(8, 'Tidak mampu berdiri', 3),
(9, 'Kurus', 2),
(10, 'Lemah', 3),
(11, 'Susah buang kotoran', 2),
(12, 'Bulu kusam atau bulu berdiri', 5),
(13, 'Luka pada telinga/leher/punggung', 5),
(14, 'Gatal pada kulit', 5),
(16, 'Luka koreng di mulut/hidung', 5),
(19, 'Sulit bernafas', 1),
(22, 'Pendarahan di lubang hidung, telinga, mulut, anus', 1),
(23, 'Luka melepuh ', 5),
(25, 'Ambing membengkak', 4),
(26, 'Air susu encer bercampur darah', 4),
(29, 'Bengkak bawah rahang', 6),
(31, 'Kuku membusuk', 7),
(32, 'Pincang', 7),
(34, 'Mata merah dan bengkak', 6),
(35, 'Mata berair', 6),
(37, 'Dehidrasi', 2),
(38, 'Larva pada luka', 5),
(39, 'Tampak gelisah ', 3),
(40, 'Sering menggaruk area yang terinfeksi', 5),
(41, 'Lendir putih dari hidung ', 1),
(44, 'Muntah', 2),
(47, 'Penuruan berat badan', 2),
(48, 'Anemia (gusi pucat/kulit tampak kekuningan)', 3),
(50, 'Luka dan pembengkakan di pusar', 6),
(51, 'Kebiruan pada selaput lendir', 3),
(53, 'Kulit kemerahan dan bengkak', 5),
(55, 'Kotoran berlendir', 2),
(64, 'Nafsu makan menurun', 2),
(65, 'Lesu', 3),
(67, 'Kejang', 3),
(68, 'Luka terbuka membusuk', 5),
(69, 'Batuk-batuk', 1),
(70, 'Tremor', 3),
(71, 'Air liur berlebihan', 2),
(72, 'Bengkak pada leher/perut', 6);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_gejala`
--

CREATE TABLE `kategori_gejala` (
  `idkategori` int(11) NOT NULL,
  `nmkategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori_gejala`
--

INSERT INTO `kategori_gejala` (`idkategori`, `nmkategori`) VALUES
(1, 'Gangguan Pernapasan'),
(2, 'Gangguan Pencernaan dan Nafsu Makan'),
(3, 'Lemah, Stres, dan Kondisi Umum Serius'),
(4, 'Masalah Produksi Susu dan Ambing'),
(5, 'Masalah Kulit, Bulu, dan Luka Luar'),
(6, 'Pembengkakan di Kepala dan Tubuh'),
(7, 'Masalah Kaki dan Kuku');

-- --------------------------------------------------------

--
-- Struktur dari tabel `konsultasi`
--

CREATE TABLE `konsultasi` (
  `idkonsultasi` int(11) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `umur` varchar(30) DEFAULT NULL,
  `jenis_kelamin` enum('Jantan','Betina') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `konsultasi`
--

INSERT INTO `konsultasi` (`idkonsultasi`, `tanggal`, `nama`, `umur`, `jenis_kelamin`) VALUES
(99, '2025-05-30', 'Pajero', '2 tahun 1 bulan', 'Jantan'),
(101, '2025-05-30', 'Pajero', '2 tahun 3 bulan', 'Jantan'),
(102, '2025-05-31', 'Pajero', '2 tahun 7 bulan', 'Jantan'),
(103, '2025-05-31', 'Pajero', '2 tahun 6 bulan', 'Jantan'),
(104, '2025-05-31', 'Pajero', '2 tahun 8 bulan', 'Jantan'),
(105, '2025-05-31', 'Pajero', '2 tahun 9 bulan', 'Jantan'),
(106, '2025-05-31', 'Pajero', '3 tahun 1 bulan', 'Jantan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penyakit`
--

CREATE TABLE `penyakit` (
  `idpenyakit` int(11) NOT NULL,
  `nmpenyakit` varchar(50) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `solusi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penyakit`
--

INSERT INTO `penyakit` (`idpenyakit`, `nmpenyakit`, `keterangan`, `solusi`) VALUES
(1, 'Bloat (kembung atau masuk angin)', '**Bloating** adalah kondisi penumpukan gas berlebih di perut kambing yang dapat disebabkan oleh fermentasi berlebihan dari pakan hijauan muda atau perubahan pola makan mendadak.\r\nPencegahan dilakukan dengan memberikan pakan secara bertahap saat pergantian jenis hijauan, menghindari pemberian pakan fermentasi berlebihan, serta memastikan kambing cukup bergerak dan tidak terlalu lama diam.\r\n', '**Solusi Pengobatan Non-Alami**\r\n**->** Simethicone (Mengurangi gas dan kembung)\r\n    - Dosis: 1 sendok teh (5 ml) langsung ke mulut.\r\n\r\n**Solusi Pengobatan Alami**\r\n**->** Bahan Alami : \r\n- Minyak Goreng -+ 2 sendok makan\r\n- Asam Jawa -+ 10 ml dilarutkan (setara 1 sendok makan)\r\n- Arang halus -+ 1 sendok makan\r\n- Air matang\r\n\r\n**->** Cara membuat:\r\n- Campurkan minyak goreng dan asam jawa.\r\n- Tambahkan arang halus dan air, aduk hingga tercampur rata.\r\n\r\n**->** Cara pemberian:\r\n- Gunakan botol plastik atau spuit besar untuk menuangkan ±100 ml larutan ke mulut kambing.\r\n- Ulangi setelah 6–8 jam jika belum membaik.\r\n\r\n\r\n'),
(3, 'Cacingan', '**Cacingan** merupakan infeksi parasit dalam tubuh kambing, terutama di organ pencernaan. Penyakit ini disebabkan oleh konsumsi pakan atau air yang tercemar telur atau larva cacing.\r\nPencegahannya sama dengan helminthiasis, yaitu pemberian obat cacing secara teratur, sanitasi kandang, dan menjaga kebersihan air serta pakan. Lakukan pemeriksaan feses secara berkala untuk mendeteksi infeksi dini.\r\n', '**Solusi Pengobatan Non-Alami**\r\n**->** Albendazole atau Fenbendazole (Membunuh cacing perut dan hati):\r\n- Dosis: 10 mg/kg berat badan\r\n- Cara pemberian: Secara oral\r\n\r\n**->** Levamisole (Obat cacing usus yang ampuh):\r\n- Dosis: 1 mL per 13 kg berat badan\r\n- Cara pemberian: Secara oral\r\n\r\n**->** Frekuensi Pemberian Obat Cacing:\r\n- Berikan obat cacing setiap 3-4 bulan\r\n\r\n**Solusi Pengobatan Alami**\r\n•	Bahan Alami:\r\no	Biji pinang kering: 1 biji (untuk kambing muda), 2 biji (dewasa)\r\no	Temu ireng: ±1 ruas\r\n\r\n•	Cara Membuat:\r\nTumbuk halus biji pinang dan temu ireng. Campur sedikit air jika perlu.\r\n\r\n•	Cara Pemberian:\r\nDiberikan langsung sebagai serbuk atau larutkan dalam 30–50 ml air, berikan melalui mulut.\r\n'),
(4, 'Scabies (kudis)', '**Scabies** adalah penyakit kulit yang disebabkan oleh tungau parasit yang menggali lapisan kulit kambing. Parasit ini sangat menular melalui kontak langsung.\r\nPencegahan dilakukan dengan menjaga kebersihan kandang dan kambing, serta menyemprotkan desinfektan secara berkala. Kambing baru harus dikarantina dan diperiksa sebelum dimasukkan ke dalam kelompok.\r\n\r\n\r\n', '**Solusi Pengobatan Non-Alami**\r\n**->** Ivermectin suntik (Membunuh tungau penyebab gatal dan luka kulit)\r\n- Dosis: 1 mL per 50 kg berat badan, suntik di bawah kulit. Ulangi setelah 14 hari.\r\n\r\n**->** Permethrin (larutan 1-5%) (Membasmi parasit kulit (luar)\r\n- Dosis: Mandikan kambing dengan larutan, lalu bilas. Ulangi 1 minggu sekali.\r\n\r\n**Solusi Pengobatan Alami**\r\n•	Bahan Alami:\r\no	Daun gamal: ±1 genggam\r\no	Air: 500 ml\r\no	Cicak kering: 1 ekor, ditumbuk halus\r\no	Minyak kelapa: secukupnya\r\n\r\n•	Cara Membuat:\r\nRebus daun gamal hingga air menyusut 50%. Cicak dikeringkan, lalu ditumbuk.\r\n\r\n•	Cara Penggunaan:\r\no	Oleskan air rebusan ke area kulit.\r\no	Cicak kering ditambahkan ke pakan.\r\no	Gunakan minyak kelapa untuk melembutkan kulit.\r\n\r\n'),
(5, 'Colibacillosis', '**Colibacillosis** adalah penyakit yang disebabkan oleh bakteri Escherichia coli dan sering menyerang kambing muda. Penyakit ini umumnya muncul karena sanitasi lingkungan yang buruk atau kualitas pakan/minum yang tidak layak.\r\nPencegahan dapat dilakukan dengan menjaga kebersihan air dan pakan, memastikan kebersihan puting induk saat menyusui, serta melakukan sanitasi kandang secara teratur. Hindari stres dan jaga daya tahan tubuh kambing dengan nutrisi yang cukup.\r\n', '**Solusi Pengobatan Non-Alami**\r\n**->** Kombinasi Sulfadoxine dan Trimethoprim\r\n- Dosis: 1 mL per 10 kg - 15 kg berat kambing, suntik otot (paha) 1x sehari selama 3-5 hari.\r\n\r\n**->** Neomycin oral (Obat untuk membunuh bakteri di usus)\r\n- Dosis: 1-2 mL/kg BB dicampur dalam air minum, 2x sehari.\r\n\r\n**->** Oralit (Mencegah dan mengobati dehidrasi)\r\n- Dosis: 1 gelas (200 mL) larutan per 10 kg berat kambing, 2x sehari.\r\n\r\n**Solusi Pengobatan Alami**\r\n•	Bahan Alami:\r\no	Daun jambu biji: ±5 lembar\r\no	Buah sawo mentah: ½ buah\r\no	Kunyit: 1 ruas, parut\r\n\r\n•	Cara Membuat:\r\nParut semua bahan, tambahkan 50 ml air.\r\n\r\n•	Cara Pemberian:\r\nSaring dan berikan 30–50 ml ke mulut kambing.\r\n\r\n'),
(6, 'Orf atau dakangan', '**Orf** adalah penyakit kulit menular yang disebabkan oleh virus dan biasanya menyerang area mulut, bibir, atau kaki kambing. Penyakit ini dapat menyebar melalui kontak langsung atau peralatan yang tercemar.\r\nUntuk mencegah orf, hindari penggunaan peralatan bersama antara kambing sehat dan yang pernah terinfeksi. Lakukan desinfeksi rutin pada kandang dan perlengkapan, serta hindari kepadatan yang tinggi di dalam kandang.\r\n\r\n', '**Solusi Pengobatan Non-Alami**\r\n**->**Flunixin meglumine (Anti-radang & pereda nyeri)\r\n- Dosis: 1.1–2.2 mg/kg, injeksi intravena atau intramuskular, sekali sehari.\r\n\r\n**->** Ketoprofen (Anti-radang & antipiretik)\r\n- Dosis: 3 mg/kg, injeksi intramuskular, sekali sehari.\r\n\r\n**->**Penicillin G (Antibiotik bakteri sekunder)\r\n- Dosis: 20.000–40.000 IU/kg, injeksi intramuskular, 1–2 kali sehari.\r\n\r\n**Solusi Pengobatan Alami**\r\n•	Bahan Alami:\r\no	Daun gamal: ±1 genggam\r\no	Air: 500 ml\r\no	Cicak kering: 1 ekor, ditumbuk halus\r\no	Minyak kelapa: secukupnya\r\n\r\n•	Cara Membuat:\r\nRebus daun gamal hingga air menyusut 50%. Cicak dikeringkan, lalu ditumbuk.\r\n\r\n•	Cara Penggunaan:\r\no	Oleskan air rebusan ke area kulit.\r\no	Cicak kering ditambahkan ke pakan.\r\no	Gunakan minyak kelapa untuk melembutkan kulit.\r\n\r\n\r\n'),
(7, 'Antraks', '**Antraks** adalah penyakit bakteri yang bersifat zoonosis dan dapat menyerang kambing melalui tanah atau pakan yang terkontaminasi spora bakteri. Penyakit ini sangat berbahaya dan bisa menyebar ke manusia.\r\nPencegahan dilakukan dengan vaksinasi tahunan pada kambing dan pengelolaan bangkai hewan mati secara tepat (tidak dibuka atau dikubur dalam). Jangan memelihara kambing di lahan yang diketahui endemis antraks.\r\n', '**Solusi Pengobatan Non-Alami**\r\n**->**Penicillin G (Antibiotik utama untuk antraks)\r\n- Dosis: 40.000 IU/kg, injeksi intramuskular, 2 kali sehari selama 5 hari.\r\n\r\n**->** Ciprofloxacin (Antibiotik spektrum luas)\r\n- Dosis: 10 mg/kg, injeksi intramuskular atau oral, 1 kali sehari selama 5 hari.\r\n\r\n**->** Flunixin meglumine (Pereda nyeri & demam)\r\n- Dosis: 1.1–2.2 mg/kg, injeksi IV/IM, untuk pereda nyeri.\r\n\r\n**Solusi Pengobatan Alami**\r\n•	Bahan Alami:\r\no	Kunyit: 1 ruas\r\no	Daun kelor: 5 lembar\r\n\r\n•	Cara Membuat:\r\nBlender dengan ±100 ml air.\r\n\r\n•	Cara Pemberian:\r\nMinumkan 50 ml setiap 2–3 hari untuk kekebalan tubuh.\r\n'),
(8, 'Penyakit Mulut dan Kuku (PMK)', '**PMK** adalah penyakit virus yang sangat menular dan menyerang hewan berkuku belah, termasuk kambing. Penyakit ini menimbulkan kerugian besar di peternakan karena penyebarannya cepat.\r\nPencegahan PMK dilakukan dengan vaksinasi rutin, karantina hewan baru sebelum digabungkan, serta membatasi lalu lintas hewan dan manusia keluar masuk kandang. Disinfeksi peralatan dan alas kaki juga membantu mencegah penularan virus.\r\n', '**Solusi Pengobatan Non-Alami**\r\n**->** Oxytetracycline (Antibiotik sekunder, mencegah infeksi luka)\r\n- Dosis: 10–20 mg/kg, injeksi intramuskular, setiap 24–48 jam.\r\n\r\n**->**Flunixin meglumine (Mengurangi nyeri & inflamasi)\r\n- Dosis: 1.1–2.2 mg/kg, injeksi IV/IM, sekali sehari.\r\n\r\n**->** Elektrolit oral misalnya Rehydion (Mencegah dehidrasi)\r\n- Dosis: Sesuai petunjuk label atau 50–100 mL/kg/hari untuk dehidrasi ringan hingga sedang.\r\n\r\n**Solusi Pengobatan Alami**\r\n•	Bahan Alami:\r\no	Bawang putih: 2 siung\r\no	Minyak kelapa: 1 sdm\r\n\r\n•	Cara Membuat:\r\nTumbuk atau blender bawang putih, campur minyak kelapa.\r\n\r\n•	Cara Pemberian:\r\nBerikan 1–2 sendok makan ke mulut, 1x/hari selama 3 hari.\r\n'),
(9, 'Mastitis (Radang kelenjar susu)', '**Mastitis** adalah peradangan pada kelenjar susu kambing yang disebabkan oleh infeksi mikroorganisme. Infeksi ini bisa terjadi akibat luka pada puting atau teknik pemerahan yang tidak higienis.\r\nAgar kambing tidak terkena mastitis, penting untuk menjaga kebersihan puting sebelum dan sesudahmpemerahan, menggunakan alat pemerahan yang steril, serta memerah secara rutin dan dengan teknik yang benar. Jaga agar area kandang bersih dari kotoran yang bisa menjadi sumber infeksi.\r\n\r\n', '**Solusi Pengobatan Non-Alami**\r\n**->** Antibiotik sistemik (Oxytetracycline) (Antibiotik untuk infeksi payudara)\r\n- Dosis: 10–20 mg/kg, injeksi IM, setiap 24–48 jam.\r\n**->** Antibiotik intramammary (Langsung ke sumber infeksi)\r\n- Gunakan sesuai label (biasanya 1 aplikator/kelenjar susu per 12–24 jam selama 3 hari).\r\n\r\n**Solusi Pengobatan Alami**\r\n•	Bahan Alami:\r\no	Daun sirih: 3 lembar\r\no	Jahe: 1 ruas\r\n\r\n•	Cara Membuat:\r\nRebus daun sirih, tumbuk jahe.\r\n\r\n•	Cara Penggunaan:\r\no	Suntikkan air rebusan hangat ke puting susu (±5–10 ml).\r\no	Oleskan jahe ke bagian luar puting.'),
(10, 'Radang kuku dan kuku busuk', '**Radang kuku dan kuku busuk** adalah penyakit yang menyerang jaringan lunak di sekitar kuku kambing. Infeksi ini sering terjadi akibat lingkungan yang basah dan lembap, atau lantai kandang yang tajam dan kotor.\r\nUntuk mencegahnya, pastikan kandang kering, bersih, dan tidak berlumpur. Rutin memotong kuku kambing dan membersihkan sela-sela kuku juga penting untuk menjaga kebersihan dan mencegah luka yang dapat menjadi pintu masuk bakteri.\r\n', '**Solusi Pengobatan Non-Alami**\r\n **->** Penicillin G (Antibiotik infeksi kuku)\r\n- Dosis: 20.000–40.000 IU/kg, injeksi IM, 1–2 kali sehari.\r\n\r\n **->** NSAID Flunixin (Meredakan nyeri saat berjalan)\r\n- Dosis: 1.1–2.2 mg/kg, injeksi IV/IM, sekali sehari.\r\n\r\n**Solusi Pengobatan Alami**\r\n•	Bahan Alami:\r\no	Minyak goreng, atau\r\no	Minyak kelapa\r\n\r\n•	Cara Penggunaan:\r\no	Oleskan minyak goreng atau minyak kelapa ke kuku radang, ulangi 2x sehari.'),
(11, 'Pink eye', '**Pink eye** adalah infeksi pada mata kambing yang dapat disebabkan oleh bakteri, virus, atau faktor lingkungan seperti debu dan cahaya matahari langsung. Penyakit ini dapat menyebar antar kambing, terutama di kandang yang padat atau lembap. Pencegahan pink eye dapat dilakukandengan menjaga kebersihan kandang, menghindari paparan debu atau angin langsung ke mata kambing, dan memastikan ventilasi kandang cukup baik. Pisahkan kambing baru atau yang pernah terinfeksi sebelum dicampur dengan ternak lain.', '**Solusi Pengobatan Non-Alami**\r\n **->** Salep mata oxytetracycline 1% (Antibiotik \r\nmata) \r\n- Aplikasikan 2x sehari selama 3–5 hari. \r\n- Oxytetracycline injeksi (Mengatasi infeksi \r\nsistemik) \r\n**->**Dosis: 10–20 mg/kg, injeksi IM, setiap \r\n24–48 jam. \r\n-  Flunixin meglumine (Mengurangi nyeri \r\nmata) \r\n- Dosis: 1.1 mg/kg, injeksi IV/IM, untuk \r\npereda nyeri. \r\n\r\n**Solusi Pengobatan Alami**\r\n• Bahan Alami: \r\no Jeruk nipis: 1 buah \r\n\r\n• Cara Penggunaan: \r\no Teteskan 1 tetes per mata \r\n1x/hari. (hati-hati, bisa pedih) '),
(12, 'Enteritis ', '**Enteritis** adalah peradangan pada usus kambing yang biasanya disebabkan oleh infeksi bakteri, virus, atau perubahan pakan yang drastis. Kondisi ini dapat mengganggu proses penyerapan nutrisi dan menyebabkan gangguan sistem pencernaan.\r\nPencegahan enteritis dilakukan dengan menjaga kebersihan lingkungan kandang, memastikan pakan dan air bersih serta tidak terkontaminasi. Hindari perubahan pakan secara tiba-tiba dan pastikan pakan yang diberikan mengandung serat serta nutrisi seimbang.\r\n\r\n', '**Solusi Pengobatan Non-Alami**\r\n**->** Oxytetracycline (Atasi infeksi bakteri usus)\r\n- Dosis: 10 mg/kg, injeksi IM, sekali sehari.\r\n\r\n**->**Kombinasi Sulfadoxine danTrimethoprim\r\n- Dosis: 1 mL per 10 kg - 15 kg berat kambing, suntik otot (paha) 1x sehari selama 3-5 hari.\r\n**->** Elektrolit oral (Mengatasi dehidrasi)\r\n- Dosis: 50–100 mL/kg/hari, tergantung tingkat dehidrasi.\r\n**->**Probiotik (Memulihkan flora usus)\r\n- Sesuai label produk (umumnya 2–5 gram/oral).\r\n\r\n\r\n**Solusi Pengobatan Alami**\r\n•	Bahan Alami:\r\no	Daun jambu biji: ±5 lembar\r\no	Buah sawo mentah: ½ buah\r\no	Kunyit: 1 ruas, parut\r\n\r\n•	Cara Membuat:\r\nParut semua bahan, tambahkan 50 ml air.\r\n\r\n•	Cara Pemberian:\r\nSaring dan berikan 30–50 ml ke mulut kambing.\r\n'),
(13, 'Myasis', '**Myasis** merupakan penyakit yang terjadi akibat larva lalat yang menetas di luka terbuka atau area tubuh kambing yang lembap dan kotor. Larva ini akan menggali jaringan dan menyebabkan kerusakan pada kulit kambing.\r\nUntuk mencegah myasis, penting menjaga kebersihan kandang dan lingkungan, serta melakukan perawatan luka dengan antiseptik sesegera mungkin. Gunakan obat lalat dan hindari lingkungan lembap yang memicu lalat berkembang biak.\r\n', '**Solusi Pengobatan Non-Alami**\r\n**->** Antibiotik sistemik (Oxytetracycline)\r\n- Dosis: 10–20 mg/kg, injeksi IM, setiap 24–48 jam.\r\n\r\n**->** Gusanex Spray\r\n- Dosis: Semprotkan dari jarak sekitar 10 cm ke area luka hingga basah secara merata.\r\n\r\n**Solusi Pengobatan Alami**\r\n•	Bahan Alami:\r\no	Getah pepaya atau kaktus: secukupnya\r\n\r\n•	Cara Penggunaan:\r\nOleskan langsung ke luka setiap pagi-sore.\r\n'),
(14, 'Acidosis', '**Acidosis** kondisi ketidak seimbangan pH dalam rumen kambing akibat terlalu banyak konsumsi karbohidrat atau pakan fermentasi tinggi. Hal ini menyebabkan penurunan pH rumen dan dapat mengganggu aktivitas mikroba pencernaan.\r\nPencegahan dilakukan dengan pemberian pakan secara bertahap dan seimbang, terutama saat transisi ke pakan konsentrat. Tambahkan pakan berserat tinggi untuk menjaga kestabilan rumen dan hindari pemberian pakan fermentasi dalam jumlah besar sekaligus.\r\n', '**Solusi Pengobatan Non-Alami**\r\n**->** Sodium bicarbonate (soda kue) (Menetralkan asam lambung)\r\n- Dosis: 1–2 sendok teh dilarutkan dalam 100–200 mL air hangat, oral.\r\n\r\n**->** Probiotik (Pulihkan keseimbangan mikroba)\r\n- Dosis: 2–5 gram/oral.\r\n\r\n**->** Vitamin B kompleks (Mendukung metabolisme pencernaan)\r\n- Dosis: sesuai label produk injeksi atau oral (biasanya 1 mL/10–20 kg BB).\r\n\r\n\r\n**Solusi Pengobatan Alami**\r\n•	Bahan Alami:\r\no	Kunyit: 1 ruas\r\no	Daun kelor: 5 lembar\r\n\r\n•	Cara Membuat:\r\nBlender dengan ±100 ml air.\r\n\r\n•	Cara Pemberian:\r\nMinumkan 50 ml setiap 2–3 hari untuk kekebalan tubuh.\r\n'),
(15, 'Pneumonia (Peradangan paru paru)', '**Pneumonia** adalah infeksi pada paru-paru kambing yang dapat disebabkan oleh bakteri, virus, atau kondisi lingkungan yang tidak mendukung seperti angin kencang dan kelembapan tinggi.\r\nUntuk mencegah pneumonia, pastikan kandang memiliki ventilasi yang baik dan tidak lembap. Hindari kepadatan yang tinggi dan stres pada kambing, serta lakukan vaksinasi atau pemisahan kambing baru sebelum dicampur.\r\n\r\n', '**Solusi Pengobatan Non-Alami**\r\n**->** Penicillin G (Antibiotik infeksi bakteri)\r\n- Dosis: 20.000–40.000 IU/kg, injeksi IM, 1–2 kali sehari.\r\n\r\n**->**Flunixin meglumine (Atasi demam dan nyeri)\r\n- Dosis: 1.1–2.2 mg/kg, IV/IM.\r\n\r\n**->** Vitamin ADE \r\n(Vitamin A (retinol-propionat), Vitamin D3 (Kolekalisferol), Vitamin E (a-tokoferol asetat)\r\n- Dosis: 3 mg/kg, subkutan.\r\n\r\n**Solusi Pengobatan Alami**\r\n•	Bahan Alami:\r\no	Kunyit: 1 ruas\r\no	Daun kelor: 5 lembar\r\no	Air: 100 ml\r\n\r\n•	Cara Pemberian:\r\nBerikan 50 ml 1x/hari.\r\n'),
(16, 'Keracunan tanaman', '**Keracunan tanaman** terjadi ketika kambing mengonsumsi jenis tanaman beracun, baik yang tumbuh liar maupun yang tercampur dalam hijauan pakan. Beberapa tanaman mengandung senyawa yang bisa merusak organ tubuh kambing.\r\nPencegahan dilakukan dengan memastikan hijauan yang diberikan bebas dari tanaman liar beracun. Edukasi peternak tentang jenis tanaman berbahaya di sekitar area penggembalaan juga penting untuk menghindari risiko ini.\r\n', '**Solusi Pengobatan Non-Alami**\r\n**->**Antihistamin (Diphenhydramine HCL)\r\n•	Dosis: 30 kg, dosis 0.75 ml injeksi sesegera mungkin setelah tertelan racun.\r\n\r\n**->** Elektrolit (Mencegah syok/dehidrasi)\r\n•	Dosis: 50–100 mL/kg/hari, oral atau infus.\r\n\r\n**->**Antasida (jika racun bersifat asam) (Menetralisir racun asam)\r\n•	Dosis: Sodium bicarbonate 1–2 sendok teh, oral.\r\n\r\n**Solusi Pengobatan Alami**\r\n•	Bahan Alami:\r\no	Air kelapa murni: 200 ml\r\no	Air asam jawa (alternatif): 100 ml\r\n\r\n•	Cara Pemberian:\r\nBerikan segera setelah gejala muncul.\r\n'),
(17, 'Enterotoxemia', '**Enterotoxemia** adalah penyakit yang disebabkan oleh racun dari bakteri Clostridium perfringens yang berkembang biak secara cepat di saluran pencernaan, biasanya akibat perubahan pakan yang drastis.\r\nPencegahan meliputi vaksinasi rutin terhadap clostridial diseases dan pemberian pakan dengan transisi yang bertahap. Pastikan pemberian konsentrat tidak berlebihan dan selalu diimbangi dengan serat dari hijauan.\r\n', '**Solusi Pengobatan Non-Alami**\r\n**->**Antitoksin Clostridium perfringens tipe D (Netralisir toksin clostridium)\r\n•	Dosis: 2.000–5.000 IU/kambing, injeksi subkutan, satu kali.\r\n\r\n**->** Elektrolit oral (Mengatasi dehidrasi)\r\n•	Dosis: 50–100 mL/kg/hari, tergantung tingkat dehidrasi.\r\n\r\n**->** Flunixin (Atasi inflamasi akut)\r\n•	Dosis: 1.1 mg/kg, IV/IM.\r\n**->** Cairan infus (Penanganan syok dan dehidrasi)\r\n•	Dosis: 50–100 mL/kg, IV, sesuai kondisi dehidrasi.\r\n\r\n**Solusi Pengobatan Alami**\r\n•	Bahan Alami:\r\no	Daun jambu biji: ±5 lembar\r\no	Buah sawo mentah: ½ buah\r\no	Kunyit: 1 ruas, parut\r\n\r\n•	Cara Membuat:\r\nParut semua bahan, tambahkan 50 ml air.\r\n\r\n•	Cara Pemberian:\r\nSaring dan berikan 30–50 ml ke mulut kambing.\r\n'),
(18, 'Surra', '**Surra** adalah penyakit menular yang disebabkan oleh parasit Trypanosoma evansi dan ditularkan melalui gigitan lalat penghisap darah. Penyakit ini menyerang sistem peredaran darah dan dapat menyebabkan kematian.\r\nPencegahan dilakukan dengan mengontrol populasi vektor (lalat) menggunakan insektisida dan menjaga sanitasi lingkungan kandang. Lakukan pemantauan rutin serta karantina dan pemeriksaan hewan baru sebelum digabungkan.\r\n\r\n', '**Solusi Pengobatan Non-Alami**\r\n**->**Diminazene aceturate (Obat anti parasit darah)\r\n•	Dosis: 3.5 mg/kg, injeksi intramuskular.\r\n\r\n**->** Vitamin B kompleks (Mengembalikan tenaga)\r\n•	Dosis: sesuai label, biasanya 1 mL/10–20 kg BB, IM.\r\n\r\n**Solusi Pengobatan Alami**\r\n•	Bahan Alami:\r\no	Daun gamal: ±1 genggam\r\no	Air: 500 ml\r\no	Cicak kering: 1 ekor, ditumbuk halus\r\no	Minyak kelapa: secukupnya\r\n\r\n•	Cara Membuat:\r\nRebus daun gamal hingga air menyusut 50%. Cicak dikeringkan, lalu ditumbuk.\r\n\r\n•	Cara Penggunaan:\r\no	Oleskan air rebusan ke area kulit.\r\no	Cicak kering ditambahkan ke pakan.\r\no	Gunakan minyak kelapa untuk melembutkan kulit.\r\n\r\n'),
(19, 'Radang pusar', '**Radang pusar** atau infeksi pada tali pusat umumnya terjadi pada kambing muda yang baru lahir, akibat lingkungan tidak steril atau perawatan tali pusat yang tidak tepat.\r\nUntuk mencegahnya, lakukan pemotongan tali pusat dengan alat steril dan oleskan antiseptik segera setelah lahir. Jaga lingkungan kandang kelahiran tetap bersih dan kering agar tidak memicu infeksi.\r\n', '**Solusi Pengobatan Non-Alami**\r\n**->** Penicillin G / Oxytetracycline (Infeksi bakteri pada pusar)\r\n•	Dosis: 20.000–40.000 IU/kg atau 10–20 mg/kg, IM.\r\n\r\n**->** Antiseptik topikal (Povidone iodine)\r\n•	Aplikasikan 1–2 kali sehari ke daerah pusar.\r\n\r\n**->** Gusanex Spray\r\n•	Dosis: Semprotkan dari jarak sekitar 10 cm ke area luka hingga basah secara merata.\r\n\r\n**Solusi Pengobatan Alami**\r\n•	Bahan Alami:\r\no	Daun sirih: 3 lembar, dihaluskan\r\n\r\n•	Cara Penggunaan:\r\nOleskan pada pusar 2x sehari.\r\n\r\n'),
(20, 'Penyakit ngorok', '**Penyakit ngorok** (Septicemia epizootica) merupakan infeksi bakteri akut yang menyerang saluran pernapasan dan peredaran darah kambing. Penyakit ini dapat menyebar melalui kontak langsung atau udara.\r\nPencegahan dilakukan melalui vaksinasi rutin, menjaga ventilasi kandang, dan menghindari kepadatan hewan. Karantina hewan yang baru datang atau yang berasal dari wilayah terinfeksi juga sangat penting untuk menekan penyebaran.\r\n\r\n', '**Solusi Pengobatan Non-Alami**\r\n**->** Oxytetracycline (Antibiotik sistemik)\r\n•	Dosis: 10–20 mg/kg, injeksi IM, setiap 24–48 jam.\r\n\r\n**->** Ivermectin (jika disebabkan oleh parasit paru)\r\n•	Dosis: 0.2 mg/kg, subkutan.\r\n\r\n**->** Vitamin ADE \r\n(Vitamin A (retinol-propionat), Vitamin D3 (Kolekalisferol), Vitamin E (a-tokoferol asetat)\r\n•	Dosis: 3 mg/kg, subkutan.\r\n\r\n**Solusi Pengobatan Alami**\r\n•	Bahan Alami:\r\no	Jahe: 1 ruas\r\no	Kunyit: 1 ruas\r\no	Daun kelor: 5 lembar\r\n\r\n•	Cara Membuat & Pemberian:\r\nBlender semua dengan 100 ml air, minumkan 50 ml 1x/hari.\r\n'),
(21, 'Dermatitis', '**Dermatitis** adalah peradangan pada kulit kambing yang bisa disebabkan oleh infeksi, iritasi kimia, atau alergi lingkungan. Kondisi ini membuat kulit menjadi sensitif dan dapat memicu infeksi sekunder.\r\nPencegahan dilakukan dengan menjaga kebersihan tubuh kambing dan kandang, menghindari bahan iritan, serta memperhatikan kualitas alas kandang. Lakukan grooming rutin dan jangan biarkan kulit dalam keadaan lembap terlalu lama.\r\n\r\n', '**Solusi Pengobatan Non-Alami**\r\n**->** Oxytetracycline (Antibiotik sistemik)\r\n•	Dosis: 10–20 mg/kg, injeksi IM, setiap 24–48 jam.\r\n\r\n**->** Clotrimazole / Miconazole (antijamur)\r\n•	Oleskan 1–2x sehari pada lesi jamur.\r\n**->** Ivermectin (Membasmi tungau)\r\n•	Dosis: 0.2 mg/kg, subkutan, ulangi setelah 14 hari.\r\n**->** Amitraz (larutan 0.025–0.05%) (Membunuh ektoparasit)\r\n•	Semprot atau mandikan kambing dengan larutan, ulangi setiap minggu selama 2–3 minggu.\r\n\r\n**Solusi Pengobatan Alami**\r\n•	Bahan Alami:\r\no	Daun gamal: ±1 genggam\r\no	Air: 500 ml\r\no	Cicak kering: 1 ekor, ditumbuk halus\r\no	Minyak kelapa: secukupnya\r\n\r\n•	Cara Membuat:\r\nRebus daun gamal hingga air menyusut 50%. Cicak dikeringkan, lalu ditumbuk.\r\n\r\n•	Cara Penggunaan:\r\no	Oleskan air rebusan ke area kulit.\r\no	Cicak kering ditambahkan ke pakan.\r\no	Gunakan minyak kelapa untuk melembutkan kulit.\r\n'),
(22, 'Hipokalsemia ', '**Hipokalsemia** adalah penyakit metabolik yang terjadi akibat rendahnya kadar kalsium dalam darah kambing, terutama pada induk kambing saat masa akhir kebuntingan atau setelah melahirkan. Kondisi ini sering dikaitkan dengan peningkatan kebutuhan kalsium untuk pembentukan susu, sementara tubuh kambing tidak mampu menyuplai kalsium dalam jumlah yang cukup. Jika tidak ditangani, hipokalsemia dapat memengaruhi produktivitas dan kesehatan kambing secara keseluruhan.\r\nPencegahan hipokalsemia dapat dilakukan dengan memberikan pakan yang mengandung kalsium dan fosfor secara seimbang, serta suplementasi mineral sejak masa kebuntingan. Selain itu, pemeliharaan kambing di lingkungan dengan paparan sinar matahari cukup juga penting untuk membantu penyerapan kalsium. Sebagai obat alami, daun katuk dan daun kelor bisa digunakan karena kandungan kalsiumnya yang tinggi dan mudah diserap oleh tubuh kambing.', '**Solusi Pengobatan Non-Alami**\r\n**->** Kalsium Intravena \r\n•	Dosis: 50-100 ml IV perlahan (10-20 menit) untuk kambing dewasa.\r\n\r\n**->** Vitamin B kompleks (Mengembalikan tenaga)\r\nDosis: sesuai label, biasanya 1 mL/10–20 kg BB, IM.\r\n\r\n\r\n\r\n\r\n**Solusi Pengobatan Non-Alami**\r\n•	Bahan:\r\no	Daun katuk segar (± 1 genggam)\r\no	Daun kelor segar (± 1 genggam)\r\n\r\n•	Cara Membuat:\r\no	Cuci bersih daun katuk dan daun kelor.\r\no	Tumbuk kasar atau cincang halus kedua daun tersebut.\r\no	Bisa juga dikeringkan terlebih dahulu lalu ditumbuk menjadi serbuk untuk disimpan lebih lama.\r\n\r\n•	Cara Penggunaan:\r\no	Campurkan daun segar ke dalam pakan harian kambing (bisa dicampur rumput atau konsentrat).\r\no	Jika dalam bentuk serbuk, cukup berikan 1–2 sendok makan per ekor per hari selama masa kebuntingan akhir dan awal laktasi.\r\n'),
(23, 'Indegesti', '**Indegesti** adalah gangguan pencernaan pada kambing yang disebabkan oleh ketidakseimbangan mikroorganisme di dalam rumen, seringkali karena perubahan mendadak dalam jenis atau jumlah pakan.\r\nUntuk mencegahnya, ubah jenis pakan secara bertahap dan berikan serat kasar dalam jumlah cukup agar aktivitas rumen tetap optimal. Hindari pemberian pakan basi atau tercemar dan berikan air bersih secara rutin.\r\n', '**Solusi Pengobatan Non-Alami**\r\n**->** Pro-rumen / Ruminator (Menormalkan kerja lambung kambing)\r\n•	Dosis: 1-2 sendok makan langsung ke mulut 2x sehari\r\n\r\n**->** Simethicone (Mengeluarkan gas (atasi kembung).)\r\n•	Dosis: 1 sendok teh (5 mL) untuk kambing 50 kg, langsung ke mulut.\r\n\r\n**Solusi Pengobatan Non-Alami**\r\n•	Bahan Alami:\r\no	Minyak Nabati: Berikan minyak kelapa atau minyak sayur (sekitar 50-100 ml) untuk membantu melunakkan isi rumen dan merangsang pergerakan pencernaan.\r\no	Temulawak: 1 ruas besar (anti-inflamasi dan stimulasi pencernaan)\r\no	Jahe: 1 ruas (perangsang lambung)\r\no	Air hangat: 100–150 ml\r\n\r\n•	Cara Membuat:\r\nParut temulawak dan jahe, peras dan ambil sarinya. Campur dengan air hangat.\r\n\r\n•	Cara Pemberian:\r\nMinumkan 100 ml ke mulut kambing 1–2x sehari. Pijat-pijat perut dan berikan gerakan ringan (jalan pelan-pelan).\r\n');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `idusers` int(11) NOT NULL,
  `username` varchar(20) NOT NULL,
  `pass` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`idusers`, `username`, `pass`) VALUES
(7, 'SOCCER MANIA FARM', 'e5d8d40f7c3b7da49d319d5a50148e77');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `basis_aturan`
--
ALTER TABLE `basis_aturan`
  ADD PRIMARY KEY (`idaturan`);

--
-- Indeks untuk tabel `detail_konsultasi`
--
ALTER TABLE `detail_konsultasi`
  ADD KEY `detail_konsultasi_ibfk_2` (`idgejala`);

--
-- Indeks untuk tabel `detail_penyakit`
--
ALTER TABLE `detail_penyakit`
  ADD KEY `idpenyakit` (`idpenyakit`),
  ADD KEY `fk_detail_penyakit` (`idkonsultasi`);

--
-- Indeks untuk tabel `gejala`
--
ALTER TABLE `gejala`
  ADD PRIMARY KEY (`idgejala`);

--
-- Indeks untuk tabel `kategori_gejala`
--
ALTER TABLE `kategori_gejala`
  ADD PRIMARY KEY (`idkategori`);

--
-- Indeks untuk tabel `konsultasi`
--
ALTER TABLE `konsultasi`
  ADD PRIMARY KEY (`idkonsultasi`);

--
-- Indeks untuk tabel `penyakit`
--
ALTER TABLE `penyakit`
  ADD PRIMARY KEY (`idpenyakit`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`idusers`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `basis_aturan`
--
ALTER TABLE `basis_aturan`
  MODIFY `idaturan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT untuk tabel `gejala`
--
ALTER TABLE `gejala`
  MODIFY `idgejala` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT untuk tabel `kategori_gejala`
--
ALTER TABLE `kategori_gejala`
  MODIFY `idkategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `konsultasi`
--
ALTER TABLE `konsultasi`
  MODIFY `idkonsultasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT untuk tabel `penyakit`
--
ALTER TABLE `penyakit`
  MODIFY `idpenyakit` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `idusers` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_konsultasi`
--
ALTER TABLE `detail_konsultasi`
  ADD CONSTRAINT `detail_konsultasi_ibfk_2` FOREIGN KEY (`idgejala`) REFERENCES `gejala` (`idgejala`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `detail_penyakit`
--
ALTER TABLE `detail_penyakit`
  ADD CONSTRAINT `detail_penyakit_ibfk_2` FOREIGN KEY (`idpenyakit`) REFERENCES `penyakit` (`idpenyakit`),
  ADD CONSTRAINT `fk_detail_penyakit` FOREIGN KEY (`idkonsultasi`) REFERENCES `konsultasi` (`idkonsultasi`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
