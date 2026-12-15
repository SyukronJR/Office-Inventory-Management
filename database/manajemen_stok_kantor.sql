SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE DATABASE IF NOT EXISTS `inventaris_kantor`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `inventaris_kantor`;

-- --------------------------------------------------------
-- Struktur dari tabel `keluar`
-- --------------------------------------------------------

CREATE TABLE `keluar` (
  `idkeluar` int(11) NOT NULL,
  `kategori` varchar(30) NOT NULL,
  `idbarang` int(11) NOT NULL,
  `tanggal` datetime NOT NULL DEFAULT current_timestamp(),
  `penerima` varchar(50) NOT NULL,
  `qty` int(11) NOT NULL,
  `namabarang` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `keluar` (`idkeluar`, `kategori`, `idbarang`, `tanggal`, `penerima`, `qty`, `namabarang`) VALUES
(43, '15', 109, '2025-07-09 00:00:00', 'A', 2, 'MEJA'),
(44, '15', 114, '2025-07-09 00:00:00', 'A', 3, 'KURSI');

-- --------------------------------------------------------
-- Struktur dari tabel `login`
-- --------------------------------------------------------

CREATE TABLE `login` (
  `iduser` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `login` (`iduser`, `username`, `password`, `role`) VALUES
(3, 'admin', '$2y$10$AevEpOqXF80wvayUfdhwHO58/Vd4ZiZkDlSJUtbRBwZ0UaDX0Suwa', 'admin'),
(14, 'user', '$2y$10$8wNVVOBZu.HYu8m4HSHbNOOROu46Bc8H9jKgqmB.q9tQm1nihnx56', 'user');

-- --------------------------------------------------------
-- Struktur dari tabel `masuk`
-- --------------------------------------------------------

CREATE TABLE `masuk` (
  `idmasuk` int(11) NOT NULL,
  `idbarang` int(11) NOT NULL,
  `kategori` varchar(30) DEFAULT NULL,
  `tanggal` datetime NOT NULL DEFAULT current_timestamp(),
  `qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `masuk` (`idmasuk`, `idbarang`, `kategori`, `tanggal`, `qty`) VALUES
(24, 108, '15', '2025-07-09 00:00:00', 3),
(25, 110, '15', '2025-07-09 00:00:00', 4),
(26, 113, '16', '2025-07-09 00:00:00', 5),
(27, 112, '16', '2025-07-09 00:00:00', 3),
(28, 104, '14', '2025-07-09 00:00:00', 5);

-- --------------------------------------------------------
-- Struktur dari tabel `stock`
-- --------------------------------------------------------

CREATE TABLE `stock` (
  `idbarang` int(11) NOT NULL,
  `kd_barang` varchar(20) NOT NULL,
  `kategori` varchar(30) NOT NULL,
  `namabarang` varchar(100) NOT NULL,
  `jml` int(11) NOT NULL,
  `status` varchar(20) NOT NULL,
  `gambar` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `stock` (`idbarang`, `kd_barang`, `kategori`, `namabarang`, `jml`, `status`, `gambar`) VALUES
(104, 'ELK-01', '14', 'Printer EPSON L3210', 20, 'BAGUS', 'uploads/PRINTER EPSON L3210.jpeg'),
(107, 'ELK-02', '14', 'Proyektor', 7, 'BAGUS', 'uploads/PROYEKTOR.jpeg'),
(108, 'FRN-01', '15', 'MEJA', 23, 'BAGUS', 'uploads/MEJA.jpeg'),
(109, 'FRN-02', '15', 'MEJA', 0, 'RUSAK', 'uploads/MEJA.jpeg'),
(110, 'FRN-03', '15', 'KURSI', 19, 'BAGUS', 'uploads/KURSI.jpeg'),
(111, 'FRN-04', '15', 'LEMARI ARSIP', 10, 'BAGUS', 'uploads/LEMARI ARSIP.jpeg'),
(112, 'ITC-01', '16', 'LEPTOP', 23, 'BAGUS', 'uploads/LEPTOP.jpeg'),
(113, 'ITC-02', '16', 'KOMPUTER', 12, 'BAGUS', 'uploads/PC.jpeg'),
(114, 'FRN-05', '15', 'KURSI', 0, 'RUSAK', 'uploads/KURSI.jpeg');

-- --------------------------------------------------------
-- Struktur dari tabel `tbkategori`
-- --------------------------------------------------------

CREATE TABLE `tbkategori` (
  `id_kategori` int(11) NOT NULL,
  `kd_kategori` varchar(10) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tbkategori` (`id_kategori`, `kd_kategori`, `kategori`, `keterangan`) VALUES
(14, 'ELK', 'Peralatan Elektronik', 'Barang-barang elektronik seperti printer dan proyektor.'),
(15, 'FRN', 'Perabotan Kantor', 'Furnitur seperti meja, kursi, lemari arsip.'),
(16, 'ITC', 'Aset IT & Komputasi', 'Perangkat TI seperti laptop, komputer.');

--
-- Indexes for dumped tables
--

ALTER TABLE `keluar`
  ADD PRIMARY KEY (`idkeluar`);

ALTER TABLE `login`
  ADD PRIMARY KEY (`iduser`);

ALTER TABLE `masuk`
  ADD PRIMARY KEY (`idmasuk`);

ALTER TABLE `stock`
  ADD PRIMARY KEY (`idbarang`);

ALTER TABLE `tbkategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

ALTER TABLE `keluar`
  MODIFY `idkeluar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

ALTER TABLE `login`
  MODIFY `iduser` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

ALTER TABLE `masuk`
  MODIFY `idmasuk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

ALTER TABLE `stock`
  MODIFY `idbarang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=118;

ALTER TABLE `tbkategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;