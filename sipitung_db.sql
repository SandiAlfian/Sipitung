-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 29 Des 2026 pada 13.35
-- Versi server: 10.1.38-MariaDB
-- Versi PHP: 7.4.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sipitung_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_agenda`
--

CREATE TABLE `pilkada_agenda` (
  `id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `status` char(1) NOT NULL,
  `tanggal` date NOT NULL,
  `jam` time NOT NULL,
  `tempat` varchar(200) NOT NULL,
  `agenda` varchar(200) NOT NULL,
  `target` double NOT NULL,
  `hadir` double NOT NULL,
  `penanggung_jawab` varchar(200) NOT NULL,
  `hp` varchar(16) NOT NULL,
  `keterangan` text,
  `created_at` datetime DEFAULT NULL,
  `created_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_agenda_kategori`
--

CREATE TABLE `pilkada_agenda_kategori` (
  `id` int(11) NOT NULL,
  `kategori` varchar(100) CHARACTER SET latin1 NOT NULL,
  `warna` char(8) CHARACTER SET latin1 DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_barang`
--

CREATE TABLE `pilkada_barang` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `nama_barang` varchar(200) NOT NULL,
  `jumlah` double NOT NULL,
  `kemasan` int(11) NOT NULL,
  `harga` double NOT NULL,
  `total` double NOT NULL,
  `pemesan` varchar(200) NOT NULL,
  `hp` varchar(16) NOT NULL,
  `toko` varchar(200) NOT NULL,
  `telpon` varchar(16) NOT NULL,
  `keterangan` text,
  `status` char(1) NOT NULL,
  `verifikasi` char(1) NOT NULL,
  `dokumen` varchar(250) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_barang_kategori`
--

CREATE TABLE `pilkada_barang_kategori` (
  `id` int(11) NOT NULL,
  `kategori` varchar(100) CHARACTER SET latin1 NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_barang_keluar`
--

CREATE TABLE `pilkada_barang_keluar` (
  `id` int(11) NOT NULL,
  `barang_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `jumlah` double NOT NULL,
  `diserahkan_di` varchar(200) DEFAULT NULL,
  `diserahkan_oleh` varchar(200) DEFAULT NULL,
  `diterima_oleh` varchar(200) NOT NULL,
  `hp` varchar(16) NOT NULL,
  `keterangan` text,
  `status` char(1) NOT NULL,
  `verifikasi` char(1) NOT NULL,
  `dokumen` varchar(250) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_barang_kemasan`
--

CREATE TABLE `pilkada_barang_kemasan` (
  `id` int(11) NOT NULL,
  `satuan` varchar(100) CHARACTER SET latin1 NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_calon`
--

CREATE TABLE `pilkada_calon` (
  `id` int(11) NOT NULL,
  `nomor` char(2) CHARACTER SET latin1 NOT NULL,
  `nama` varchar(100) CHARACTER SET latin1 NOT NULL,
  `warna` char(8) CHARACTER SET latin1 DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_dpt`
--

CREATE TABLE `pilkada_dpt` (
  `id` int(11) NOT NULL,
  `nik` char(16) DEFAULT NULL,
  `urut` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `sex` char(1) NOT NULL,
  `usia` tinyint(4) NOT NULL,
  `alamat` varchar(200) DEFAULT NULL,
  `rt` varchar(3) DEFAULT NULL,
  `rw` varchar(3) DEFAULT NULL,
  `keterangan` tinyint(1) DEFAULT NULL,
  `tps_id` int(11) NOT NULL,
  `provinsi_id` char(2) NOT NULL,
  `kabupaten_id` char(4) NOT NULL,
  `kecamatan_id` char(6) NOT NULL,
  `kelurahan_id` char(10) NOT NULL,
  `kode_tps` char(5) NOT NULL,
  `nomor_tps` char(3) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_dtdc`
--

CREATE TABLE `pilkada_dtdc` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `kecamatan_id` char(6) DEFAULT NULL,
  `kelurahan_id` char(10) DEFAULT NULL,
  `tps` char(3) DEFAULT NULL,
  `dpt_id` int(11) NOT NULL,
  `personil_id` int(11) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `nik` char(16) NOT NULL,
  `hp` varchar(16) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Trigger `pilkada_dtdc`
--
DELIMITER $$
CREATE TRIGGER `after_deleted_dtdc` AFTER UPDATE ON `pilkada_dtdc` FOR EACH ROW BEGIN
    IF NEW.deleted_id IS NOT NULL THEN
        UPDATE pilkada_dpt
        SET 
            nik = NULL,
            keterangan = NULL
        WHERE id = OLD.dpt_id; 
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `after_insert_dtdc` AFTER INSERT ON `pilkada_dtdc` FOR EACH ROW BEGIN
    
    UPDATE pilkada_dpt 
    SET 
      nik = NEW.NIK,
      keterangan = 1
    WHERE id=NEW.dpt_id;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_group`
--

CREATE TABLE `pilkada_group` (
  `id` int(11) NOT NULL,
  `group` varchar(100) CHARACTER SET latin1 NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_isu`
--

CREATE TABLE `pilkada_isu` (
  `id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `tanggal` date NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `isu` text NOT NULL,
  `url` tinytext NOT NULL,
  `tindaklanjut` text NOT NULL,
  `keterangan` text,
  `status` char(1) DEFAULT NULL,
  `verifikasi` char(1) DEFAULT NULL,
  `dokumen` varchar(250) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_isu_kategori`
--

CREATE TABLE `pilkada_isu_kategori` (
  `id` int(11) NOT NULL,
  `kategori` varchar(100) CHARACTER SET latin1 NOT NULL,
  `warna` char(8) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_perhitungan`
--

CREATE TABLE `pilkada_perhitungan` (
  `id` int(11) NOT NULL,
  `kecamatan_id` char(6) DEFAULT NULL,
  `kelurahan_id` char(10) DEFAULT NULL,
  `tps` char(3) DEFAULT NULL,
  `paslon1` int(11) NOT NULL,
  `paslon2` int(11) NOT NULL,
  `tidak_sah` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `dokumen` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_perhitungan_qc`
--

CREATE TABLE `pilkada_perhitungan_qc` (
  `id` int(11) NOT NULL,
  `kecamatan_id` char(6) DEFAULT NULL,
  `kelurahan_id` char(10) DEFAULT NULL,
  `tps` char(3) DEFAULT NULL,
  `paslon1` int(11) NOT NULL,
  `paslon2` int(11) NOT NULL,
  `tidak_sah` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `dokumen` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_ref_kabupaten`
--

CREATE TABLE `pilkada_ref_kabupaten` (
  `id` int(11) NOT NULL,
  `provinsi_id` char(2) NOT NULL,
  `kode` char(4) NOT NULL,
  `kabupaten` varchar(100) NOT NULL,
  `created_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_ref_kecamatan`
--

CREATE TABLE `pilkada_ref_kecamatan` (
  `id` int(11) NOT NULL,
  `provinsi_id` char(2) NOT NULL,
  `kabupaten_id` char(4) NOT NULL,
  `kode` char(6) NOT NULL,
  `kecamatan` varchar(100) NOT NULL,
  `created_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_ref_kelurahan`
--

CREATE TABLE `pilkada_ref_kelurahan` (
  `id` int(11) NOT NULL,
  `provinsi_id` char(2) NOT NULL,
  `kabupaten_id` char(4) NOT NULL,
  `kecamatan_id` char(6) NOT NULL,
  `kode` char(10) NOT NULL,
  `kelurahan` varchar(100) NOT NULL,
  `created_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_ref_provinsi`
--

CREATE TABLE `pilkada_ref_provinsi` (
  `id` int(11) NOT NULL,
  `kode` char(2) NOT NULL,
  `provinsi` varchar(100) NOT NULL,
  `created_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_ref_tps`
--

CREATE TABLE `pilkada_ref_tps` (
  `id` int(11) NOT NULL,
  `provinsi_id` char(2) NOT NULL,
  `kabupaten_id` char(4) NOT NULL,
  `kecamatan_id` char(6) NOT NULL,
  `kelurahan_id` char(10) NOT NULL,
  `kode` char(5) DEFAULT NULL,
  `tps` char(3) NOT NULL,
  `urut` int(11) DEFAULT NULL,
  `dpt` int(11) DEFAULT NULL,
  `alamat` varchar(200) DEFAULT NULL,
  `keterangan` text,
  `dokumen` varchar(200) DEFAULT NULL,
  `status` char(1) NOT NULL,
  `qc` char(1) NOT NULL DEFAULT '0',
  `created_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_tabel_log`
--

CREATE TABLE `pilkada_tabel_log` (
  `log_id` int(11) NOT NULL,
  `log_time` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `log_user` varchar(255) CHARACTER SET latin1 DEFAULT NULL,
  `log_tipe` int(11) DEFAULT NULL,
  `log_desc` varchar(255) CHARACTER SET latin1 DEFAULT NULL,
  `log_ip` varchar(255) CHARACTER SET latin1 DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `pilkada_tabel_log`
--

INSERT INTO `pilkada_tabel_log` (`log_id`, `log_time`, `log_user`, `log_tipe`, `log_desc`, `log_ip`) VALUES
(0, '2026-12-26 13:42:55', '1', 1, 'Login Pada Sistem', '::1'),
(0, '2026-12-28 03:42:02', '1', 1, 'Login Pada Sistem', '::1'),
(0, '2026-12-29 12:18:47', '1', 1, 'Login Pada Sistem', '::1');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_tim_group`
--

CREATE TABLE `pilkada_tim_group` (
  `id` int(11) NOT NULL,
  `group` varchar(100) CHARACTER SET latin1 NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_tim_kategori`
--

CREATE TABLE `pilkada_tim_kategori` (
  `id` int(11) NOT NULL,
  `kategori` varchar(100) CHARACTER SET latin1 NOT NULL,
  `target` double NOT NULL,
  `group_id` int(11) NOT NULL,
  `warna` char(8) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_tim_personil`
--

CREATE TABLE `pilkada_tim_personil` (
  `id` int(11) NOT NULL,
  `nik` char(16) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `panggilan` varchar(100) DEFAULT NULL,
  `sex` char(1) NOT NULL,
  `hp` varchar(16) NOT NULL,
  `alamat` varchar(200) DEFAULT NULL,
  `kecamatan_id` char(6) DEFAULT NULL,
  `kelurahan_id` char(10) DEFAULT NULL,
  `rt` int(11) DEFAULT NULL,
  `tps` char(3) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_tim_personil_group`
--

CREATE TABLE `pilkada_tim_personil_group` (
  `id` int(11) NOT NULL,
  `personil_id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilkada_users`
--

CREATE TABLE `pilkada_users` (
  `id` int(11) UNSIGNED NOT NULL,
  `fullname` varchar(50) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telpon` varchar(20) DEFAULT NULL,
  `level` char(1) DEFAULT NULL,
  `active` tinyint(1) UNSIGNED DEFAULT NULL,
  `last_login` int(11) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ROW_FORMAT=COMPACT;

--
-- Dumping data untuk tabel `pilkada_users`
--

INSERT INTO `pilkada_users` (`id`, `fullname`, `username`, `password`, `email`, `telpon`, `level`, `active`, `last_login`, `created_at`, `created_id`, `updated_at`, `updated_id`, `deleted_at`, `deleted_id`) VALUES
(1, 'Administrator', 'administrator', '$2y$10$vZEnxy/4IcKnpgmGAT5ztuutLYVuceiNc38GpD3iXK/XTtRSVZ7Za', 'admin@admin.com', '081234567891', '1', 1, NULL, '2024-09-24 09:21:05', NULL, '2024-10-05 21:27:33', 1, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `pilkada_tim_personil_group`
--
ALTER TABLE `pilkada_tim_personil_group`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pilkada_users`
--
ALTER TABLE `pilkada_users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `pilkada_tim_personil_group`
--
ALTER TABLE `pilkada_tim_personil_group`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pilkada_users`
--
ALTER TABLE `pilkada_users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
