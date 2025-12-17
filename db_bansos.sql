-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 16, 2025 at 02:50 AM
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
-- Database: `db_bansos`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nama_admin` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `status` enum('Aktif','Nonaktif') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama_admin`, `username`, `password`, `email`, `status`) VALUES
(1, 'Admin Utama', 'admin1', 'admin123', 'admin1@bansos.go.id', 'Aktif'),
(2, 'Operator Bantuan', 'admin2', 'admin456', 'admin2@bansos.go.id', 'Aktif'),
(3, 'Verifikator Data', 'admin3', 'admin789', 'admin3@bansos.go.id', 'Aktif');

-- --------------------------------------------------------

--
-- Table structure for table `desa`
--

CREATE TABLE `desa` (
  `id_desa` int(11) NOT NULL,
  `nama_desa` varchar(100) NOT NULL,
  `kecamatan` varchar(100) NOT NULL,
  `kabupaten` varchar(100) NOT NULL,
  `provinsi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `desa`
--

INSERT INTO `desa` (`id_desa`, `nama_desa`, `kecamatan`, `kabupaten`, `provinsi`) VALUES
(1, 'Kampung Melayu', 'Kampung Melayu', 'Kota Bengkulu', 'Bengkulu'),
(2, 'Srikuncoro', 'Pondok Kelapa', 'Bengkulu Tengah', 'Bengkulu'),
(3, 'Bentiring', 'Muara Bangkahulu', 'Kota Bengkulu', 'Bengkulu'),
(4, 'Datar Mancang', 'Air Besi', 'Bengkulu Utara', 'Bengkulu'),
(5, 'Suka Nanti', 'Kedurang', 'Bengkulu Selatan', 'Bengkulu');

-- --------------------------------------------------------

--
-- Table structure for table `jenis_bantuan`
--

CREATE TABLE `jenis_bantuan` (
  `id_jenis_bantuan` int(11) NOT NULL,
  `nama_bantuan` varchar(100) NOT NULL,
  `kategori` enum('Sembako','Uang Tunai','Kesehatan','Pendidikan') NOT NULL,
  `sumber_dana` varchar(50) NOT NULL,
  `periode` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jenis_bantuan`
--

INSERT INTO `jenis_bantuan` (`id_jenis_bantuan`, `nama_bantuan`, `kategori`, `sumber_dana`, `periode`) VALUES
(1, 'Bantuan Sembako Tahap 1', 'Sembako', 'APBD', 'Januari-Maret 2025'),
(2, 'BLT Uang Tunai Perorangan', 'Uang Tunai', 'APBN', '2025'),
(3, 'Bantuan Kesehatan Lansia', 'Kesehatan', 'Kemenkes', '2025'),
(4, 'Beasiswa Pendidikan SD', 'Pendidikan', 'Kemendikbud', 'Tahun Ajaran');

-- --------------------------------------------------------

--
-- Table structure for table `penerima`
--

CREATE TABLE `penerima` (
  `id_penerima` int(11) NOT NULL,
  `id_desa` int(11) NOT NULL,
  `id_jenis_bantuan` int(11) NOT NULL,
  `id_petugas` int(11) NOT NULL,
  `id_admin` int(11) NOT NULL,
  `nama_penerima` varchar(100) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `alamat` text NOT NULL,
  `tanggal_penyaluran` date NOT NULL,
  `status_penyaluran` enum('Belum Diterima','Sudah Diterima') NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penerima`
--

INSERT INTO `penerima` (`id_penerima`, `id_desa`, `id_jenis_bantuan`, `id_petugas`, `id_admin`, `nama_penerima`, `nik`, `alamat`, `tanggal_penyaluran`, `status_penyaluran`, `keterangan`) VALUES
(1, 1, 1, 1, 1, 'Siti Aminah', '3201123456789012', 'Jl. Melati No. 12', '2025-01-12', 'Sudah Diterima', 'Bantuan diterima langsung oleh penerima'),
(2, 2, 2, 2, 1, 'Dedi Supriyanto', '3201543219876543', 'Gg. Mawar No. 3', '2025-01-15', 'Sudah Diterima', 'Dicairkan di kantor desa'),
(3, 3, 3, 3, 2, 'Lilis Handayani', '6101122233445566', 'Jl. Pahlawan No. 45', '2025-02-02', 'Belum Diterima', 'Penerima sedang sakit'),
(4, 4, 1, 5, 1, 'Agus Firmansyah', '6101998877665544', 'Jl. Kenanga No. 21', '2025-03-01', 'Sudah Diterima', 'Diterima oleh anggota keluarga'),
(5, 5, 4, 4, 2, 'Novi Kurniasari', '3301122211998877', 'Jl. Mangga No. 8', '2025-01-25', 'Sudah Diterima', 'Untuk biaya pendidikan anak'),
(6, 1, 1, 2, 3, 'Rudi Hartawan', '3201887766554433', 'Jl. Anggrek No. 14', '2025-02-10', 'Belum Diterima', 'Menunggu verifikasi ulang'),
(7, 2, 3, 1, 1, 'Dewi Kartikasari', '3201665544332211', 'Bumi Asri Blok B8', '2025-03-04', 'Sudah Diterima', 'Diambil langsung di posko penyaluran'),
(8, 3, 4, 5, 2, 'Ahmad Setiadi', '6101111122223333', 'Jl. Sungai Jawi No. 7', '2025-02-28', 'Sudah Diterima', 'Dana pendidikan sudah dicairkan'),
(9, 4, 1, 3, 3, 'Rina Setyawati', '6101555533332222', 'Flamboyan Indah', '2025-03-12', 'Belum Diterima', 'Rumah kosong saat kunjungan petugas'),
(10, 5, 2, 4, 1, 'Taufik Hidayat', '3301666677771111', 'Jl. Gajah No. 90', '2025-03-15', 'Sudah Diterima', 'Diterima pada kunjungan kedua');

-- --------------------------------------------------------

--
-- Table structure for table `petugas`
--

CREATE TABLE `petugas` (
  `id_petugas` int(11) NOT NULL,
  `id_admin` int(11) NOT NULL,
  `nama_petugas` varchar(50) NOT NULL,
  `jabatan` varchar(50) NOT NULL,
  `no_hp` varchar(13) NOT NULL,
  `status` enum('Aktif','Nonaktif') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `petugas`
--

INSERT INTO `petugas` (`id_petugas`, `id_admin`, `nama_petugas`, `jabatan`, `no_hp`, `status`) VALUES
(1, 1, 'Andi Pratama', 'Koordinator', '081234567890', 'Aktif'),
(2, 1, 'Rina Marlina', 'Surveyor', '082112223334', 'Aktif'),
(3, 1, 'Budi Hartono', 'Verifikator', '083355667788', 'Aktif'),
(4, 1, 'Ahmad Rizki', 'Penyalur', '081389991122', 'Aktif'),
(5, 1, 'Siti Rohmawati', 'Pendata Lapangan', '089912345678', 'Aktif');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `desa`
--
ALTER TABLE `desa`
  ADD PRIMARY KEY (`id_desa`);

--
-- Indexes for table `jenis_bantuan`
--
ALTER TABLE `jenis_bantuan`
  ADD PRIMARY KEY (`id_jenis_bantuan`);

--
-- Indexes for table `penerima`
--
ALTER TABLE `penerima`
  ADD PRIMARY KEY (`id_penerima`),
  ADD KEY `id_jenis_bantuan` (`id_jenis_bantuan`),
  ADD KEY `id_petugas` (`id_petugas`),
  ADD KEY `id_admin` (`id_admin`),
  ADD KEY `id_desa` (`id_desa`);

--
-- Indexes for table `petugas`
--
ALTER TABLE `petugas`
  ADD PRIMARY KEY (`id_petugas`),
  ADD KEY `id_admin` (`id_admin`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `desa`
--
ALTER TABLE `desa`
  MODIFY `id_desa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `jenis_bantuan`
--
ALTER TABLE `jenis_bantuan`
  MODIFY `id_jenis_bantuan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `penerima`
--
ALTER TABLE `penerima`
  MODIFY `id_penerima` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `petugas`
--
ALTER TABLE `petugas`
  MODIFY `id_petugas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `penerima`
--
ALTER TABLE `penerima`
  ADD CONSTRAINT `penerima_ibfk_1` FOREIGN KEY (`id_jenis_bantuan`) REFERENCES `jenis_bantuan` (`id_jenis_bantuan`),
  ADD CONSTRAINT `penerima_ibfk_2` FOREIGN KEY (`id_petugas`) REFERENCES `petugas` (`id_petugas`),
  ADD CONSTRAINT `penerima_ibfk_3` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`),
  ADD CONSTRAINT `penerima_ibfk_4` FOREIGN KEY (`id_desa`) REFERENCES `desa` (`id_desa`);

--
-- Constraints for table `petugas`
--
ALTER TABLE `petugas`
  ADD CONSTRAINT `petugas_ibfk_1` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
