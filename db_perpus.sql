-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 03, 2026 at 01:48 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_perpus`
--

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id_buku` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `penulis` varchar(100) DEFAULT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `stok` int(11) DEFAULT 0,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id_buku`, `judul`, `penulis`, `kategori`, `stok`, `deskripsi`, `gambar`) VALUES
(1, 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Sejarah', 13, 'Kisah perjuangan dan cinta Minke di masa kolonial Belanda yang menyoroti ketidakadilan sosial dan kebangkitan nasional.', '1779620536_6a12dab8bc2ae.jpg'),
(2, 'Sapiens: Riwayat Singkat Umat Manusia', 'Yuval Noah Harari', 'Sejarah', 19, 'Eksplorasi komprehensif tentang evolusi spesies manusia dari zaman batu hingga revolusi kognitif dan teknologi.', '1779620661_6a12db35d85cc.jpeg'),
(3, 'Atomic Habits', 'James Clear', 'Lainnya', 5, 'Panduan praktis yang menjelaskan bagaimana perubahan kecil sehari-hari dapat membangun kebiasaan baik yang berdampak besar.', '1779620748_6a12db8cf1f2b.jpg'),
(4, 'Educated', 'Tara Westover', 'Lainnya', 34, 'Kisah nyata penulis yang tumbuh di keluarga penganut paham survivalis yang terisolasi dan perjuangannya untuk meraih pendidikan tinggi.', '1780477486_6a1fee2e27664.jpg'),
(5, 'Gadis Minimarket', 'Sayaka Murata', 'Novel', 21, 'Kehidupan seorang wanita yang menemukan kenyamanan dan makna hidupnya dari rutinitas dan aturan minimarket tempatnya bekerja.', '1780477834_6a1fef8ac8c75.jpg'),
(6, 'Ronggeng Dukuh Paruk', 'Ahmad Tohari', 'Novel', 12, 'Kisah cinta tragis antara penari ronggeng dan teman masa kecilnya dengan latar belakang gejolak sosial politik Indonesia tahun 1960-an.', '1780477894_6a1fefc60f668.jpg'),
(7, 'The Grand Design', 'Stephen Hawking & Leonard Mlodinow', 'Sains', 28, 'Diskusi mendalam untuk menjawab pertanyaan filosofis tentang bagaimana dan mengapa alam semesta ini ada melalui teori-teori fisika modern.', '1780477994_6a1ff02a83241.jpg'),
(8, 'Cosmos', 'Carl Sagan', 'Sains', 64, 'Penjelajahan puitis dan komprehensif tentang ruang, waktu, dan tempat umat manusia di alam semesta yang luas.', '1780478084_6a1ff084251e8.jpg'),
(9, 'Six Easy Pieces', 'Richard P. Feynman', 'Sains', 7, 'Enam pilar dasar fisika yang dijelaskan dengan cara yang sangat menarik dan sederhana oleh salah satu fisikawan paling cerdas di abad ke-20.', '1780478163_6a1ff0d34efc6.jpg'),
(11, 'Nusantara: Sejarah Indonesia', 'Bernard H.M. Vlekke', 'Sejarah', 9, 'Rekam jejak sejarah peradaban dan perkembangan politik di kepulauan Indonesia sejak zaman kuno hingga menjelang kemerdekaan.The Silk Roads: A New History of the WorldPeter FrankopanSejarahPembacaan ulang sejarah dunia dari kacamata pergeseran kekuatan ekonomi, budaya, dan agama di sepanjang Jalur Sutra.SPQR: A History of Ancient RomeMary BeardSejarahKisah epik kebangkitan dan kejatuhan Kekaisaran Romawi dari perspektif sosial, keseharian warga, hingga intrik politik kekuasaan.Banda: Sejarah Sebuah Kepulauan RempahWillard A. HannaSejarahKisah kelam, tragis, dan epik Kepulauan Banda di Indonesia yang pernah menjadi pusat perebutan komoditas pala oleh bangsa Eropa.', '1780479080_6a1ff4682f48d.jpg'),
(12, 'The Little Prince (Pangeran Cilik)', 'Antoine de Saint-Exupéry', 'Anak-anak', 45, 'Petualangan filosofis seorang pangeran dari asteroid kecil yang mengajarkan nilai-nilai persahabatan, cinta, dan kehilangan kepada orang dewasa maupun anak-anak.', '1780479249_6a1ff511293f5.jpg'),
(13, 'the innovators', 'andrea', 'Teknologi', 1, '', '1780485036_6a200bacd5dbc.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_pinjam` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_buku` int(11) DEFAULT NULL,
  `tgl_pinjam` date DEFAULT NULL,
  `tgl_kembali` date DEFAULT NULL,
  `status` enum('Menunggu','Dipinjam','Dikembalikan','Ditolak') DEFAULT 'Menunggu',
  `catatan_admin` varchar(255) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id_pinjam`, `id_user`, `id_buku`, `tgl_pinjam`, `tgl_kembali`, `status`, `catatan_admin`) VALUES
(1, 2, 1, '2026-05-25', NULL, 'Dipinjam', ''),
(2, 3, 2, '2026-05-26', '2026-05-26', 'Dikembalikan', ''),
(3, 3, 1, '2026-06-03', NULL, 'Ditolak', ''),
(4, 3, 2, '2026-06-03', NULL, 'Ditolak', ''),
(5, 3, 2, '2026-06-03', NULL, 'Dipinjam', '[Peringatan 2026-06-03 10:53:53] Terlambat 20607 hari dari tenggat waktu.\n[Peringatan 2026-06-03 10:54:04] Terlambat 20607 hari dari tenggat waktu.'),
(6, 4, 11, '2026-06-03', '2026-06-03', 'Dikembalikan', '[Peringatan 2026-06-03 13:08:18] Terlambat 20607 hari dari tenggat waktu.');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `status_akun` enum('pending','aktif','ditolak') DEFAULT 'pending',
  `tgl_daftar` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `nama`, `username`, `password`, `role`, `status_akun`, `tgl_daftar`) VALUES
(1, 'Administrator', 'admin', 'admin123', 'admin', 'aktif', '2026-05-26 17:33:29'),
(2, 'User Test', 'user', 'user123', 'user', 'ditolak', '2026-05-26 17:33:29'),
(3, 'armareza yunizar prasetya', 'a', '123456', 'user', 'aktif', '2026-05-26 17:33:29'),
(4, 'armareza yunizar', 'reza', 'reza123', 'user', 'aktif', '2026-06-03 18:04:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_pinjam`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_pinjam` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`),
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
