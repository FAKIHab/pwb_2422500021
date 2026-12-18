-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2026 at 01:31 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbpwb`
--

-- --------------------------------------------------------

--
-- Table structure for table `administrator`
--

CREATE TABLE `administrator` (
  `id_admin` int(11) NOT NULL,
  `full_name` varchar(40) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `administrator`
--

INSERT INTO `administrator` (`id_admin`, `full_name`, `username`, `password`) VALUES
(1, 'Delpiah Wahyuningsih', 'admin', '827ccb0eea8a706c4c34a16891f84e7b'),
(2, 'fakih arif billah', 'admindua', '81dc9bdb52d04dc20036dbd8313ed055');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama`, `deskripsi`) VALUES
(2, 'POD', 'Device khusus untuk Saltnic'),
(3, 'MOD', 'Device khusus untuk Freebase'),
(4, 'LIQUID', 'Cairan untuk POD dan MOD'),
(5, 'BATERAI', 'Only POD MOD'),
(6, 'CASAN POD MOD', 'All type'),
(7, 'CATRIDGE', 'Only POD'),
(8, 'COTTON', 'Only MOD RBA'),
(9, 'RBA', 'Device freebase');

-- --------------------------------------------------------

--
-- Table structure for table `keranjang`
--

CREATE TABLE `keranjang` (
  `id_keranjang` int(11) NOT NULL,
  `pelanggan_id` int(11) NOT NULL,
  `total` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `keranjang`
--

INSERT INTO `keranjang` (`id_keranjang`, `pelanggan_id`, `total`) VALUES
(6, 2, 100000),
(8, 1, 170000);

-- --------------------------------------------------------

--
-- Table structure for table `keranjang_produk`
--

CREATE TABLE `keranjang_produk` (
  `id_keranjang_produk` int(11) NOT NULL,
  `keranjang_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `keranjang_produk`
--

INSERT INTO `keranjang_produk` (`id_keranjang_produk`, `keranjang_id`, `produk_id`, `jumlah`) VALUES
(6, 6, 9, 1),
(8, 8, 5, 1);

-- --------------------------------------------------------

--
-- Table structure for table `ongkir2422500021`
--

CREATE TABLE `ongkir2422500021` (
  `id_ongkir021` int(11) NOT NULL,
  `nama_ekspedisi021` varchar(11) DEFAULT NULL,
  `jenis_layanan021` varchar(30) DEFAULT NULL,
  `tarif_per_kg021` varchar(10) DEFAULT NULL,
  `status021` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ongkir2422500021`
--

INSERT INTO `ongkir2422500021` (`id_ongkir021`, `nama_ekspedisi021`, `jenis_layanan021`, `tarif_per_kg021`, `status021`) VALUES
(1, 'JNT', 'Regular', '10000', 'Aktif'),
(2, 'JNT', 'Express', '15000', 'Aktif'),
(3, 'SiCepat', 'Regular', '12000', 'Aktif'),
(4, 'POS Indo', 'Express', '18000', 'Tidak Aktif'),
(5, 'AnterAja', 'Regular', '11000', 'Aktif');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `telp_pelanggan` varchar(100) DEFAULT NULL,
  `alamat` varchar(100) NOT NULL,
  `kota` varchar(100) NOT NULL,
  `kode_pos` int(11) NOT NULL,
  `provinsi` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `email`, `password`, `nama_pelanggan`, `telp_pelanggan`, `alamat`, `kota`, `kode_pos`, `provinsi`) VALUES
(1, 'Fakih16@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 'Fakih Arif Billah', '085758296279', 'Jl.Negeri 1 Dusun Baru Desa Gantung', 'Gantung', 33562, 'Kepulauan Bangka Belitung');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `total_bayar` int(11) NOT NULL,
  `bukti_bayar` varchar(100) NOT NULL,
  `status` enum('Bayar','Menunggu Pembayaran') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `pesanan_id`, `total_bayar`, `bukti_bayar`, `status`) VALUES
(1, 2, 1200000, 'bayar-2.jpg', 'Bayar'),
(2, 1, 100000, 'bayar-1.jpg', 'Bayar'),
(3, 8, 100000, 'bayar-8.jpg', 'Bayar');

-- --------------------------------------------------------

--
-- Table structure for table `pengiriman`
--

CREATE TABLE `pengiriman` (
  `id_pengiriman` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `tanggal_kirim` date DEFAULT NULL,
  `ekspedisi` varchar(100) DEFAULT NULL,
  `no_resi` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengiriman`
--

INSERT INTO `pengiriman` (`id_pengiriman`, `pesanan_id`, `tanggal_kirim`, `ekspedisi`, `no_resi`) VALUES
(1, 1, '2026-12-18', 'JNT', 'JNTDUMMY000010'),
(2, 2, '2026-12-18', 'JNE', 'JNEDUMMY000007');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` int(11) NOT NULL,
  `pelanggan_id` int(11) NOT NULL,
  `total_pesanan` int(11) NOT NULL,
  `tanggal_pesanan` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `pelanggan_id`, `total_pesanan`, `tanggal_pesanan`) VALUES
(1, 1, 100000, '2026-12-07 16:59:19'),
(2, 1, 1200000, '2026-12-07 17:26:05'),
(7, 1, 600000, '2026-12-18 12:37:00'),
(8, 1, 100000, '2026-12-18 12:37:31');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan_produk`
--

CREATE TABLE `pesanan_produk` (
  `id_pesanan_produk` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `jumlah` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pesanan_produk`
--

INSERT INTO `pesanan_produk` (`id_pesanan_produk`, `pesanan_id`, `produk_id`, `jumlah`) VALUES
(1, 1, 3, 4),
(2, 2, 4, 2),
(3, 7, 4, 1),
(4, 8, 9, 1);

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `categori_id` int(11) NOT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `nama`, `deskripsi`, `categori_id`, `harga`, `stok`) VALUES
(3, 'Catridge OXVA', 'Only pod user', 2, 25000, 26),
(4, 'Lost Vape Centaurus M200 200W', 'Dua baterai eksternal 18650\r\n\r\nKontrol putar 3-in-1 yang inovatif\r\n\r\nPanel muka yang dapat diganti di kedua sisi', 3, 600000, 7),
(5, 'Kit Pod TRML T28', 'TRML T28 Pod kit adalah sistem pod yang ringkas dan bergaya, dirancang untuk vaper pemula maupun berpengalaman. Fitur-fiturnya meliputi aliran udara yang dapat disesuaikan, baterai 900mAh, dan kompatibel dengan pod Xlim V2.', 2, 170000, 10),
(6, 'Roti Sisir LCV Project 60ML', '3MG 6MG', 4, 100000, 10),
(7, 'Battery Vrk 40A Authentic', 'sepasang untuk mod dan aio', 5, 200000, 15),
(8, 'Holly Fiber Cotton', 'Kapas Premium\r\n1. Organic Cotton\r\n2. Anti dry hit\r\n3. Bebas pestisida\r\n4. Tidak berasa kapas waktu di vaping\r\n5. Lebih awet dibandingkan dengan kapas vape biasa\r\n6. tidak mudah gosong\r\n6. Daya serap liquid lebih tinggi\r\n7. Cocok digunakan untuk RDA & RDTA, baik utk flavor chaser maupun cloud chaser.\r\n8. Pure Natural Ingredient', 8, 50000, 20),
(9, 'Cas Baterai AWT C2', 'Universal charger C2 2 Slot dengan 4 tingkat pengisian : 0.5 A , 1A, 1.5A dan 2A.\r\nSangat ekonomis dibandingkan charger lain dengan kemampuan fast charging.', 6, 100000, 9),
(10, 'Atomizer Vape Six Prime Rba Cartrigde For Vprime Authentic By Oxva', 'Dirancang khusus untuk perangkat pod OXVA Vprime.\r\nDek pembuatan kumparan tunggal\r\nSistem pengisian samping untuk pengisian ulang cepat.\r\nKonstruksi baja tahan karat dan aluminium\r\nCerobong asap model tekan dengan segel O-ring ganda\r\nKompatibel dengan aktivasi penghisapan otomatis Vprime.\r\nMenggantikan pod Vprime standar sepenuhnya.', 9, 600000, 6),
(11, 'FOOM Liquid Icy Mango Ice 30 Mg', 'Saltnic Khusus POD', 4, 100000, 6);

-- --------------------------------------------------------

--
-- Table structure for table `produk_gambar`
--

CREATE TABLE `produk_gambar` (
  `id_gambar` int(11) NOT NULL,
  `nama_gambar` varchar(100) DEFAULT NULL,
  `produk_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produk_gambar`
--

INSERT INTO `produk_gambar` (`id_gambar`, `nama_gambar`, `produk_id`) VALUES
(9, 'produk-4-1795496844-0.jpg', 4),
(10, 'produk-5-1795497067-0.jpeg', 5),
(11, 'produk-6-1795497236-0.jpg', 6),
(12, 'produk-7-1795497374-0.jpg', 7),
(13, 'produk-8-1795497494-0.jpg', 8),
(14, 'produk-9-1795497730-0.png', 9),
(15, 'produk-10-1795497889-0.png', 10),
(16, 'produk-3-1795497989-0.jpg', 3),
(17, 'produk-11-1797596196-0.jpeg', 11);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `administrator`
--
ALTER TABLE `administrator`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id_keranjang`),
  ADD KEY `pelanggan_id` (`pelanggan_id`);

--
-- Indexes for table `keranjang_produk`
--
ALTER TABLE `keranjang_produk`
  ADD PRIMARY KEY (`id_keranjang_produk`),
  ADD KEY `keranjang_id` (`keranjang_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indexes for table `ongkir2422500021`
--
ALTER TABLE `ongkir2422500021`
  ADD PRIMARY KEY (`id_ongkir021`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD UNIQUE KEY `uq_pembayaran_pesanan` (`pesanan_id`);

--
-- Indexes for table `pengiriman`
--
ALTER TABLE `pengiriman`
  ADD PRIMARY KEY (`id_pengiriman`),
  ADD KEY `kirim_FK` (`pesanan_id`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD KEY `pelanggan_id` (`pelanggan_id`);

--
-- Indexes for table `pesanan_produk`
--
ALTER TABLE `pesanan_produk`
  ADD PRIMARY KEY (`id_pesanan_produk`),
  ADD KEY `pesanan_id` (`pesanan_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- Indexes for table `produk_gambar`
--
ALTER TABLE `produk_gambar`
  ADD PRIMARY KEY (`id_gambar`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `administrator`
--
ALTER TABLE `administrator`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id_keranjang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `keranjang_produk`
--
ALTER TABLE `keranjang_produk`
  MODIFY `id_keranjang_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `ongkir2422500021`
--
ALTER TABLE `ongkir2422500021`
  MODIFY `id_ongkir021` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pengiriman`
--
ALTER TABLE `pengiriman`
  MODIFY `id_pengiriman` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `pesanan_produk`
--
ALTER TABLE `pesanan_produk`
  MODIFY `id_pesanan_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `produk_gambar`
--
ALTER TABLE `produk_gambar`
  MODIFY `id_gambar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pengiriman`
--
ALTER TABLE `pengiriman`
  ADD CONSTRAINT `kirim_FK` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `fk_pesanan_pelanggan` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pesanan_produk`
--
ALTER TABLE `pesanan_produk`
  ADD CONSTRAINT `fk_pesanan_produk_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pesanan_produk_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
