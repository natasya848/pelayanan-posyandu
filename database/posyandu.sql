-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 03, 2025 at 05:39 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `posyandu`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking_layanan`
--

CREATE TABLE `booking_layanan` (
  `id_booking` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_profil` int(11) NOT NULL,
  `id_layanan` int(11) NOT NULL,
  `tgl_booking` date NOT NULL,
  `status` enum('Menunggu','Diterima','Selesai','Batal') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `id_slot` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking_layanan`
--

INSERT INTO `booking_layanan` (`id_booking`, `id_user`, `id_profil`, `id_layanan`, `tgl_booking`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`, `id_slot`) VALUES
(16, 11, 4, 6, '2025-10-22', 'Selesai', '2025-10-22 06:34:42', 2, '2025-10-21 23:34:42', 2, 2),
(19, 11, 4, 6, '2025-10-22', 'Diterima', '2025-10-22 06:06:01', 2, '2025-10-21 23:06:01', 2, 2),
(20, 11, 4, 6, '2025-10-22', 'Diterima', '2025-10-22 06:04:32', 2, '2025-10-21 23:04:32', 2, 2),
(22, 11, 4, 6, '2025-10-22', 'Diterima', '2025-10-22 06:03:46', 11, '2025-10-21 23:03:46', 2, 2),
(23, 11, 6, 2, '2025-10-23', 'Diterima', '2025-10-22 07:47:13', 2, '2025-10-22 00:47:13', 2, 3),
(24, 11, 6, 4, '2025-10-25', 'Diterima', '2025-10-22 13:08:37', 2, '2025-10-22 06:08:37', 2, 4),
(25, 11, 9, 11, '2025-10-29', 'Selesai', '2025-10-28 06:16:10', 2, '2025-10-27 23:16:10', 2, 5),
(26, 11, 9, 11, '2025-10-29', 'Menunggu', '2025-10-27 23:15:45', 11, '2025-10-27 23:15:45', NULL, 5),
(27, 11, 7, 1, '2025-11-04', 'Selesai', '2025-11-03 03:11:41', 11, '2025-11-02 20:11:41', 2, 6);

-- --------------------------------------------------------

--
-- Table structure for table `chat_conversations`
--

CREATE TABLE `chat_conversations` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `chat_id` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `role` enum('user','assistant') NOT NULL,
  `timestamp` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chat_conversations`
--

INSERT INTO `chat_conversations` (`id`, `user_id`, `chat_id`, `message`, `role`, `timestamp`) VALUES
(1, 1, 'chat_sample_001', 'Hello, I need information about vaccination schedules for babies.', 'user', '2025-10-31 09:12:37'),
(2, 1, 'chat_sample_001', 'Hello! I can help you with information about vaccination schedules for babies. According to the Indonesian Ministry of Health guidelines, babies should receive vaccinations at specific ages. Here are the recommended vaccination schedules:\n\n1. **Hepatitis B** - At birth, 1 month, 2 months, 3 months, 4 months\n2. **BCG** - At birth\n3. **Polio** - At birth (oral), 1 month, 2 months, 3 months, 4 months\n4. **DTP** - 2 months, 3 months, 4 months, 18 months\n5. **Hib** - 2 months, 3 months, 4 months, 15 months\n6. **Rotavirus** - 2 months, 3 months, 4 months\n7. **PCV** - 2 months, 3 months, 4 months, 12 months\n8. **Measles** - 9 months, 18 months\n\nPlease note that this is a general schedule and may vary based on your baby\'s health condition. I recommend consulting with your pediatrician or visiting the nearest Posyandu for personalized advice.', 'assistant', '2025-10-31 09:12:37'),
(3, 1, 'chat_sample_002', 'What should I do if my child has a fever?', 'user', '2025-10-31 10:12:37'),
(4, 1, 'chat_sample_002', 'If your child has a fever, here are some steps you can take:\n\n1. **Monitor the temperature**: Use a reliable thermometer to check the temperature regularly.\n\n2. **Keep them comfortable**: Dress them in light clothing and keep the room cool.\n\n3. **Hydration is key**: Encourage them to drink plenty of fluids like water, breast milk, or oral rehydration solution.\n\n4. **Medication**: You can give age-appropriate fever-reducing medication like paracetamol if needed, but consult a healthcare professional first.\n\n5. **When to seek medical help**:\n   - Fever above 38.5°C in infants under 3 months\n   - Fever lasting more than 3 days\n   - Signs of dehydration\n   - Difficulty breathing\n   - Seizures or convulsions\n\nFor personalized advice, please visit your nearest Posyandu or healthcare facility. They can provide proper assessment and treatment.', 'assistant', '2025-10-31 10:12:37'),
(5, 1, 'chat_sample_001', 'Hello, I need information about vaccination schedules for babies.', 'user', '2025-10-31 09:17:45'),
(6, 1, 'chat_sample_001', 'Hello! I can help you with information about vaccination schedules for babies. According to the Indonesian Ministry of Health guidelines, babies should receive vaccinations at specific ages. Here are the recommended vaccination schedules:\n\n1. **Hepatitis B** - At birth, 1 month, 2 months, 3 months, 4 months\n2. **BCG** - At birth\n3. **Polio** - At birth (oral), 1 month, 2 months, 3 months, 4 months\n4. **DTP** - 2 months, 3 months, 4 months, 18 months\n5. **Hib** - 2 months, 3 months, 4 months, 15 months\n6. **Rotavirus** - 2 months, 3 months, 4 months\n7. **PCV** - 2 months, 3 months, 4 months, 12 months\n8. **Measles** - 9 months, 18 months\n\nPlease note that this is a general schedule and may vary based on your baby\'s health condition. I recommend consulting with your pediatrician or visiting the nearest Posyandu for personalized advice.', 'assistant', '2025-10-31 09:17:45'),
(7, 1, 'chat_sample_002', 'What should I do if my child has a fever?', 'user', '2025-10-31 10:17:45'),
(8, 1, 'chat_sample_002', 'If your child has a fever, here are some steps you can take:\n\n1. **Monitor the temperature**: Use a reliable thermometer to check the temperature regularly.\n\n2. **Keep them comfortable**: Dress them in light clothing and keep the room cool.\n\n3. **Hydration is key**: Encourage them to drink plenty of fluids like water, breast milk, or oral rehydration solution.\n\n4. **Medication**: You can give age-appropriate fever-reducing medication like paracetamol if needed, but consult a healthcare professional first.\n\n5. **When to seek medical help**:\n   - Fever above 38.5°C in infants under 3 months\n   - Fever lasting more than 3 days\n   - Signs of dehydration\n   - Difficulty breathing\n   - Seizures or convulsions\n\nFor personalized advice, please visit your nearest Posyandu or healthcare facility. They can provide proper assessment and treatment.', 'assistant', '2025-10-31 10:17:45'),
(9, 11, 'chat_69049fc2baf121.14390711', 'helo', 'user', '2025-10-31 18:38:42'),
(10, 11, 'chat_69049fc2baf121.14390711', 'This is a mock response for development testing. Please configure your API keys in the .env file to use real AI responses.', 'assistant', '2025-10-31 18:38:42'),
(11, 11, 'chat_6904a13b784dc1.98390128', 'hello', 'user', '2025-10-31 18:44:59'),
(12, 11, 'chat_6904a13b784dc1.98390128', 'This is a mock response for development testing. Please configure your API keys in the .env file to use real AI responses.', 'assistant', '2025-10-31 18:44:59'),
(13, 1, 'chat_sample_001', 'Hello, I need information about vaccination schedules for babies.', 'user', '2025-10-31 10:07:42'),
(14, 1, 'chat_sample_001', 'Hello! I can help you with information about vaccination schedules for babies. According to the Indonesian Ministry of Health guidelines, babies should receive vaccinations at specific ages. Here are the recommended vaccination schedules:\n\n1. **Hepatitis B** - At birth, 1 month, 2 months, 3 months, 4 months\n2. **BCG** - At birth\n3. **Polio** - At birth (oral), 1 month, 2 months, 3 months, 4 months\n4. **DTP** - 2 months, 3 months, 4 months, 18 months\n5. **Hib** - 2 months, 3 months, 4 months, 15 months\n6. **Rotavirus** - 2 months, 3 months, 4 months\n7. **PCV** - 2 months, 3 months, 4 months, 12 months\n8. **Measles** - 9 months, 18 months\n\nPlease note that this is a general schedule and may vary based on your baby\'s health condition. I recommend consulting with your pediatrician or visiting the nearest Posyandu for personalized advice.', 'assistant', '2025-10-31 10:07:42'),
(15, 1, 'chat_sample_002', 'What should I do if my child has a fever?', 'user', '2025-10-31 11:07:42'),
(16, 1, 'chat_sample_002', 'If your child has a fever, here are some steps you can take:\n\n1. **Monitor the temperature**: Use a reliable thermometer to check the temperature regularly.\n\n2. **Keep them comfortable**: Dress them in light clothing and keep the room cool.\n\n3. **Hydration is key**: Encourage them to drink plenty of fluids like water, breast milk, or oral rehydration solution.\n\n4. **Medication**: You can give age-appropriate fever-reducing medication like paracetamol if needed, but consult a healthcare professional first.\n\n5. **When to seek medical help**:\n   - Fever above 38.5°C in infants under 3 months\n   - Fever lasting more than 3 days\n   - Signs of dehydration\n   - Difficulty breathing\n   - Seizures or convulsions\n\nFor personalized advice, please visit your nearest Posyandu or healthcare facility. They can provide proper assessment and treatment.', 'assistant', '2025-10-31 11:07:42');

-- --------------------------------------------------------

--
-- Table structure for table `chat_memory`
--

CREATE TABLE `chat_memory` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `last_n_messages` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`last_n_messages`)),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chat_memory`
--

INSERT INTO `chat_memory` (`id`, `user_id`, `last_n_messages`, `updated_at`) VALUES
(1, 1, '[{\"role\":\"user\",\"content\":\"Hello, I need information about vaccination schedules for babies.\"},{\"role\":\"assistant\",\"content\":\"Hello! I can help you with information about vaccination schedules for babies...\"}]', '2025-10-31 11:12:37'),
(4, 11, '[{\"role\":\"user\",\"content\":\"hello\"},{\"role\":\"assistant\",\"content\":\"This is a mock response for development testing. Please configure your API keys in the .env file to use real AI responses.\"}]', '2025-10-31 18:44:59');

-- --------------------------------------------------------

--
-- Table structure for table `chat_rate_limits`
--

CREATE TABLE `chat_rate_limits` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `message_count` int(11) NOT NULL DEFAULT 0,
  `window_start` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chat_rate_limits`
--

INSERT INTO `chat_rate_limits` (`id`, `user_id`, `message_count`, `window_start`) VALUES
(1, 11, 1, '2025-10-31 11:44:59');

-- --------------------------------------------------------

--
-- Table structure for table `estimasi_waktu_tunggu`
--

CREATE TABLE `estimasi_waktu_tunggu` (
  `id` int(11) NOT NULL,
  `id_booking` int(11) NOT NULL,
  `estimasi_mulai` time NOT NULL,
  `estimasi_selesai` time NOT NULL,
  `estimasi_waktu_tunggu` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `estimasi_waktu_tunggu`
--

INSERT INTO `estimasi_waktu_tunggu` (`id`, `id_booking`, `estimasi_mulai`, `estimasi_selesai`, `estimasi_waktu_tunggu`) VALUES
(1, 22, '11:47:44', '12:00:00', 123),
(4, 23, '09:30:00', '09:42:00', 0),
(5, 24, '12:40:00', '12:41:00', 0),
(6, 27, '10:30:00', '14:30:00', 0);

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_slot`
--

CREATE TABLE `jadwal_slot` (
  `id_slot` int(11) NOT NULL,
  `id_layanan` int(11) NOT NULL,
  `id_tenaga` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `kapasitas` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jadwal_slot`
--

INSERT INTO `jadwal_slot` (`id_slot`, `id_layanan`, `id_tenaga`, `tanggal`, `jam_mulai`, `jam_selesai`, `kapasitas`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
(2, 6, 1, '2025-10-22', '09:45:00', '12:00:00', 11, '2025-10-21 19:27:29', 2, '2025-10-21 19:41:46', 2),
(3, 2, 2, '2025-10-23', '09:30:00', '16:30:00', 35, '2025-10-22 00:18:25', 2, '2025-10-22 00:18:25', NULL),
(4, 4, 1, '2025-10-25', '12:40:00', '13:30:00', 50, '2025-10-22 06:07:36', NULL, '2025-10-22 06:07:36', NULL),
(5, 11, 3, '2025-10-29', '10:30:00', '16:30:00', 2, '2025-10-27 23:14:39', 2, '2025-10-27 23:14:47', 2),
(6, 1, 2, '2025-11-04', '10:30:00', '14:30:00', 1, '2025-11-02 20:08:50', 2, '2025-11-02 20:08:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `kebutuhan_stok_prediksi`
--

CREATE TABLE `kebutuhan_stok_prediksi` (
  `id_prediksi` int(11) NOT NULL,
  `id_obat` int(11) NOT NULL,
  `bulan` int(11) DEFAULT NULL,
  `tahun` int(11) DEFAULT NULL,
  `prediksi_kebutuhan` int(11) DEFAULT NULL,
  `aktual_pemakaian` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kebutuhan_stok_prediksi`
--

INSERT INTO `kebutuhan_stok_prediksi` (`id_prediksi`, `id_obat`, `bulan`, `tahun`, `prediksi_kebutuhan`, `aktual_pemakaian`) VALUES
(1, 1, 10, 2025, 0, 2),
(2, 1, 11, 2025, 3, 2);

-- --------------------------------------------------------

--
-- Table structure for table `laporan`
--

CREATE TABLE `laporan` (
  `id_laporan` int(11) NOT NULL,
  `periode_tahun` year(4) NOT NULL,
  `periode_bulan` enum('1','2','3','4','5','6','7','8','9','10','11','12') NOT NULL,
  `total_balita` int(11) NOT NULL,
  `total_ibu_hamil` int(11) NOT NULL,
  `total_lansia` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `layanan`
--

CREATE TABLE `layanan` (
  `id_layanan` int(11) NOT NULL,
  `nama_layanan` varchar(255) NOT NULL,
  `kategori` enum('Balita','Ibu Hamil','Lansia/Umum') NOT NULL,
  `jadwal_hari` varchar(255) NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `keterangan` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `layanan`
--

INSERT INTO `layanan` (`id_layanan`, `nama_layanan`, `kategori`, `jadwal_hari`, `jam_mulai`, `jam_selesai`, `keterangan`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
(1, 'Imunisasi Dasar Lengkap', 'Balita', 'Selasa,Kamis,Sabtu', '10:30:00', '14:30:00', 'BCG, Polio, DPT, Hepatitis', '2025-09-22 00:20:09', 0, NULL, NULL),
(2, 'Cek rutin bulanan ', 'Balita', 'Selasa,Kamis,Sabtu', '09:30:00', '16:30:00', 'Cek TB BB, pantau pertumbuhan anak', '2025-09-22 08:10:11', 0, '2025-09-22 01:10:11', NULL),
(3, 'PMT Balita', 'Balita', 'Selasa,Kamis', '10:30:00', '15:30:00', 'Untuk gizi kurang', '2025-09-22 00:35:21', 0, NULL, NULL),
(4, 'Penyuluhan Kesehatan', 'Balita', 'Sabtu', '12:40:00', '13:30:00', 'Edukasi orang tua', '2025-09-27 02:08:23', 0, '2025-09-26 19:08:23', 2),
(5, 'Pemeriksaan Kehamilan (ANC / Antenatal Care)', 'Ibu Hamil', 'Senin,Rabu,Jumat', '13:20:00', '17:00:00', 'Cek kesehatan ibu & janin oleh bidan (tinggi fundus, detak jantung janin, posisi janin)', '2025-09-26 20:23:50', 2, '2025-09-26 20:23:50', NULL),
(6, 'Imunisasi TT (Tetanus Toksoid)', 'Ibu Hamil', 'Rabu', '09:45:00', '12:00:00', 'Melindungi ibu dan bayi dari tetanus saat persalinan', '2025-09-26 20:24:47', 2, '2025-09-26 20:24:47', NULL),
(7, 'Konseling Gizi & Kesehatan', 'Ibu Hamil', 'Sabtu', '13:30:00', '15:00:00', 'Edukasi pola makan, tanda bahaya kehamilan, perencanaan persalinan', '2025-09-26 20:25:33', 2, '2025-09-26 20:25:33', NULL),
(8, 'Pemeriksaan Bulanan ', 'Ibu Hamil', 'Senin,Jumat', '13:00:00', '17:00:00', 'Pemeriksaan Urine, Pengukuran Tekanan Darah, Pemeriksaan Lingkar Lengan Atas, dan Pemberian Suplemen Tambahan', '2025-09-26 20:27:53', 2, '2025-09-26 20:27:53', NULL),
(9, 'Pemeriksaan Tekanan Darah', 'Lansia/Umum', 'Senin,Rabu,Sabtu', '10:30:00', '16:30:00', 'Deteksi hipertensi', '2025-09-26 20:35:17', 2, '2025-09-26 20:35:17', NULL),
(10, 'Pemeriksaan Gula Darah', 'Lansia/Umum', 'Senin,Rabu,Sabtu', '10:30:00', '16:30:00', 'Skrining Diabetes', '2025-09-26 20:36:51', 2, '2025-09-26 20:36:51', NULL),
(11, 'Pemeriksaan Berat Badan, Tinggi Badan, BMI', 'Lansia/Umum', 'Rabu,Sabtu', '10:30:00', '16:30:00', 'Pantau Status Gizi', '2025-09-27 03:40:15', 2, '2025-09-26 20:40:15', 2),
(12, 'Pemberian Vitamin', 'Lansia/Umum', 'Sabtu', '10:00:00', '11:30:00', 'Vitamin seperti Obat Cacing / Tablet Tambah Darah (TTD) untuk Remaja Putri', '2025-09-26 20:39:54', 2, '2025-09-26 20:39:54', NULL),
(13, 'Penyuluhan Kesehatan ', 'Lansia/Umum', 'Selasa,Kamis', '13:00:00', '17:00:00', 'Meliputi Gizi, ISPA, DBD', '2025-09-26 20:41:35', 2, '2025-09-26 20:41:35', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `layanan_balita`
--

CREATE TABLE `layanan_balita` (
  `id_layanan_balita` int(11) NOT NULL,
  `id_booking` int(11) NOT NULL,
  `berat_badan` int(3) NOT NULL,
  `tinggi_badan` int(3) NOT NULL,
  `lingkar_kepala` int(4) NOT NULL,
  `imunisasi` varchar(255) NOT NULL,
  `vitamin` varchar(255) NOT NULL,
  `catatan` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `layanan_balita`
--

INSERT INTO `layanan_balita` (`id_layanan_balita`, `id_booking`, `berat_badan`, `tinggi_badan`, `lingkar_kepala`, `imunisasi`, `vitamin`, `catatan`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
(5, 23, 18, 31, 22, '-', 'A, B', 'Buruk', '2025-10-22 10:00:35', 2, '2025-10-22 03:00:35', 2),
(6, 24, 27, 19, 20, '-', 'C', 'Oke', '2025-10-22 06:10:09', 2, '2025-10-22 06:10:09', NULL),
(7, 24, 58, 36, 24, '-', 'C', 'O', '2025-10-24 20:09:45', 2, '2025-10-24 20:09:45', NULL),
(8, 27, 8, 13, 10, '-', 'A, B', 'ok', '2025-11-02 20:12:35', 2, '2025-11-02 20:12:35', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `layanan_ibu_hamil`
--

CREATE TABLE `layanan_ibu_hamil` (
  `id_layanan_ibu` int(11) NOT NULL,
  `id_booking` int(11) NOT NULL,
  `berat_badan` int(3) NOT NULL,
  `tekanan_darah` varchar(20) NOT NULL,
  `suplemen` varchar(255) NOT NULL,
  `catatan` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `layanan_ibu_hamil`
--

INSERT INTO `layanan_ibu_hamil` (`id_layanan_ibu`, `id_booking`, `berat_badan`, `tekanan_darah`, `suplemen`, `catatan`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
(8, 16, 42, '109/60', 'Zat Besi', 'Kurang gizi, disarankan konsumsi daging dan protein lainnya', '2025-10-22 09:14:55', 2, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `layanan_lansia_umum`
--

CREATE TABLE `layanan_lansia_umum` (
  `id_layanan_lansia` int(11) NOT NULL,
  `id_booking` int(11) NOT NULL,
  `berat_badan` int(3) NOT NULL,
  `tekanan_darah` varchar(20) NOT NULL,
  `keluhan` varchar(255) NOT NULL,
  `catatan` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `layanan_lansia_umum`
--

INSERT INTO `layanan_lansia_umum` (`id_layanan_lansia`, `id_booking`, `berat_badan`, `tekanan_darah`, `keluhan`, `catatan`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
(2, 25, 45, '120/80', '-', '-', '2025-10-28 06:20:39', 0, '2025-10-27 23:19:54', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `layanan_obat`
--

CREATE TABLE `layanan_obat` (
  `id` int(11) NOT NULL,
  `id_layanan` int(11) NOT NULL,
  `id_obat` int(11) NOT NULL,
  `jumlah` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `layanan_obat`
--

INSERT INTO `layanan_obat` (`id`, `id_layanan`, `id_obat`, `jumlah`) VALUES
(1, 6, 1, 2),
(2, 7, 1, 2),
(3, 8, 1, 2);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2025-11-03-023815', 'App\\Database\\Migrations\\CreateChatHistoryTable', 'default', 'App', 1762137523, 1);

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id_notifikasi` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `tipe` enum('Pengingat','Perubahan','Keterlambatan','Informasi') NOT NULL,
  `judul` varchar(255) NOT NULL,
  `pesan` text NOT NULL,
  `status_baca` enum('Belum Dibaca','Dibaca') DEFAULT 'Belum Dibaca',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `dibuat_oleh` enum('Sistem','AI','Admin') DEFAULT 'Sistem'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifikasi`
--

INSERT INTO `notifikasi` (`id_notifikasi`, `id_user`, `tipe`, `judul`, `pesan`, `status_baca`, `created_at`, `dibuat_oleh`) VALUES
(1, 11, 'Informasi', 'Terima kasih telah berkunjung!', 'Layanan Anda pada tanggal 2025-10-22 telah selesai. Tetap jaga kesehatan!', 'Belum Dibaca', '2025-10-22 06:34:42', 'Sistem'),
(2, 11, 'Pengingat', 'Booking Anda Diterima', 'Booking layanan 2 pada 2025-10-23 telah diterima. Harap datang sesuai jadwal.', 'Belum Dibaca', '2025-10-22 07:47:13', 'Sistem'),
(3, 11, 'Informasi', 'Peringatan', 'Ditemukan indikasi gizi kurang pada pemeriksaan tanggal 22-10-2025', 'Belum Dibaca', '2025-10-22 00:55:46', 'Sistem'),
(4, 11, 'Informasi', 'Peringatan', 'Indikasi Gizi Tidak Normal', 'Belum Dibaca', '2025-10-22 01:13:05', 'Sistem'),
(9, 11, 'Informasi', 'Rujukan Kesehatan Ibu Hamil', 'Rujukan Otomatis', 'Belum Dibaca', '2025-10-22 02:14:55', 'Sistem'),
(10, 11, 'Informasi', 'Peringatan', 'Indikasi Gizi Tidak Normal', 'Belum Dibaca', '2025-10-22 02:59:33', 'Sistem'),
(12, 11, 'Informasi', 'Rujukan Kesehatan', 'Rujukan Otomatis', 'Belum Dibaca', '2025-10-22 03:00:35', 'Sistem'),
(13, 11, 'Pengingat', 'Booking Anda Diterima', 'Booking layanan 4 pada 2025-10-25 telah diterima. Harap datang sesuai jadwal.', 'Belum Dibaca', '2025-10-22 13:08:37', 'Sistem'),
(14, 11, 'Informasi', 'Peringatan', 'Indikasi Gizi Tidak Normal', 'Belum Dibaca', '2025-10-22 06:10:09', 'Sistem'),
(15, 11, 'Informasi', 'Rujukan Kesehatan', 'Rujukan Otomatis', 'Belum Dibaca', '2025-10-22 06:10:09', 'Sistem'),
(16, 11, 'Informasi', 'Peringatan', 'Indikasi Gizi Tidak Normal', 'Belum Dibaca', '2025-10-24 20:09:45', 'Sistem'),
(17, 11, 'Informasi', 'Rujukan Kesehatan', 'Rujukan Otomatis', 'Belum Dibaca', '2025-10-24 20:09:45', 'Sistem'),
(18, 11, 'Informasi', 'Terima kasih telah berkunjung!', 'Layanan Anda pada tanggal 2025-10-29 telah selesai. Tetap jaga kesehatan!', 'Belum Dibaca', '2025-10-28 06:16:10', 'Sistem'),
(19, 11, 'Pengingat', 'Booking Anda Diterima', 'Booking layanan 1 pada 2025-11-04 telah diterima. Harap datang sesuai jadwal.', 'Belum Dibaca', '2025-11-03 03:10:42', 'Sistem'),
(20, 11, 'Informasi', 'Terima kasih telah berkunjung!', 'Layanan Anda pada tanggal 2025-11-04 telah selesai. Tetap jaga kesehatan!', 'Belum Dibaca', '2025-11-03 03:11:41', 'Sistem'),
(21, 11, 'Informasi', 'Peringatan', 'Indikasi Gizi Tidak Normal', 'Belum Dibaca', '2025-11-02 20:12:35', 'Sistem'),
(22, 11, 'Informasi', 'Rujukan Kesehatan', 'Rujukan Otomatis', 'Belum Dibaca', '2025-11-02 20:12:35', 'Sistem');

-- --------------------------------------------------------

--
-- Table structure for table `profil_balita`
--

CREATE TABLE `profil_balita` (
  `id_balita` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama_balita` varchar(255) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profil_balita`
--

INSERT INTO `profil_balita` (`id_balita`, `id_user`, `nama_balita`, `tgl_lahir`, `jenis_kelamin`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
(2, 3, 'Lily Alaya', '2025-09-09', 'P', '2025-09-20 06:50:02', 0, '2025-09-19 23:50:02', NULL),
(3, 3, 'Lily Alexa', '2025-09-09', 'P', '2025-09-23 08:05:38', 0, '2025-09-23 01:05:38', NULL),
(4, 8, 'Natasha', '2025-02-28', 'P', '2025-09-26 06:19:26', 8, '2025-09-26 06:19:26', NULL),
(6, 11, 'Lily Alexandria', '2023-06-21', 'P', '2025-10-22 07:49:04', 2, '2025-10-22 00:49:04', 2),
(7, 11, 'Gisella', '2025-07-18', 'P', '2025-11-02 20:05:53', 11, '2025-11-02 20:05:53', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `profil_ibu_hamil`
--

CREATE TABLE `profil_ibu_hamil` (
  `id_ibu` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `usia_kehamilan` int(2) NOT NULL,
  `tgl_perkiraan_lahir` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profil_ibu_hamil`
--

INSERT INTO `profil_ibu_hamil` (`id_ibu`, `id_user`, `usia_kehamilan`, `tgl_perkiraan_lahir`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
(4, 11, 24, '2025-12-20', '2025-10-22 02:59:58', 0, '2025-10-21 19:59:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `profil_lansia_umum`
--

CREATE TABLE `profil_lansia_umum` (
  `id_lansia` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama_umum` varchar(255) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `usia` varchar(20) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profil_lansia_umum`
--

INSERT INTO `profil_lansia_umum` (`id_lansia`, `id_user`, `nama_umum`, `tgl_lahir`, `usia`, `jenis_kelamin`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
(9, 11, 'Junedi', '2022-06-30', '3 Tahun', 'L', '2025-10-27 23:11:46', 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `rekap_gizi_balita`
--

CREATE TABLE `rekap_gizi_balita` (
  `id_rekap` int(11) NOT NULL,
  `id_layanan_balita` int(11) NOT NULL,
  `id_balita` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `berat_badan` decimal(5,2) NOT NULL,
  `tinggi_badan` decimal(5,2) NOT NULL,
  `zscore` decimal(5,2) DEFAULT NULL,
  `status_gizi` enum('Normal','Gizi Kurang','Gizi Buruk','Stunting') DEFAULT 'Normal',
  `rekomendasi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rekap_gizi_balita`
--

INSERT INTO `rekap_gizi_balita` (`id_rekap`, `id_layanan_balita`, `id_balita`, `tanggal`, `berat_badan`, `tinggi_badan`, `zscore`, `status_gizi`, `rekomendasi`, `created_at`) VALUES
(2, 5, 6, '2025-10-22', 9.00, 21.00, -2.50, 'Gizi Kurang', 'Segera lakukan pemeriksaan lanjutan.', '2025-10-22 07:55:46'),
(3, 5, 6, '2025-10-22', 18.00, 31.00, -2.50, 'Gizi Kurang', 'Segera lakukan pemeriksaan lanjutan.', '2025-10-22 08:13:05'),
(4, 5, 6, '2025-10-22', 18.00, 31.00, -2.50, 'Gizi Kurang', 'Segera lakukan pemeriksaan lanjutan.', '2025-10-22 09:59:33'),
(5, 5, 6, '2025-10-22', 18.00, 31.00, -2.50, 'Gizi Kurang', 'Segera lakukan pemeriksaan lanjutan.', '2025-10-22 10:00:35'),
(6, 6, 6, '2025-10-22', 27.00, 19.00, -2.50, 'Gizi Kurang', 'Segera lakukan pemeriksaan lanjutan.', '2025-10-22 13:10:09'),
(7, 7, 6, '2025-10-25', 58.00, 36.00, -2.50, 'Gizi Kurang', 'Segera lakukan pemeriksaan lanjutan.', '2025-10-25 03:09:45'),
(8, 8, 7, '2025-11-03', 8.00, 13.00, -2.50, 'Gizi Kurang', 'Segera lakukan pemeriksaan lanjutan.', '2025-11-03 03:12:35');

-- --------------------------------------------------------

--
-- Table structure for table `rekap_gizi_ibu_hamil`
--

CREATE TABLE `rekap_gizi_ibu_hamil` (
  `id_rekap_ibu` int(11) NOT NULL,
  `id_layanan_ibu` int(11) NOT NULL,
  `id_ibu` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `berat_badan` float NOT NULL,
  `tekanan_darah` varchar(20) NOT NULL,
  `status_gizi` varchar(50) NOT NULL,
  `rekomendasi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rekap_gizi_ibu_hamil`
--

INSERT INTO `rekap_gizi_ibu_hamil` (`id_rekap_ibu`, `id_layanan_ibu`, `id_ibu`, `tanggal`, `berat_badan`, `tekanan_darah`, `status_gizi`, `rekomendasi`, `created_at`, `updated_at`) VALUES
(5, 8, 4, '2025-10-22', 42, '109/60', 'Berat Kurang', 'Perlu peningkatan asupan nutrisi dan pemeriksaan lanjutan.', '2025-10-22 02:14:55', '2025-10-22 02:14:55');

-- --------------------------------------------------------

--
-- Table structure for table `rujukan_kesehatan`
--

CREATE TABLE `rujukan_kesehatan` (
  `id_rujukan` int(11) NOT NULL,
  `id_booking` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `kategori` enum('Balita','Ibu Hamil') NOT NULL,
  `id_referensi` int(11) DEFAULT NULL,
  `tanggal_rujukan` date NOT NULL,
  `tujuan_rujukan` varchar(255) NOT NULL,
  `alasan` text NOT NULL,
  `status` enum('Dikirim','Diproses','Selesai') DEFAULT 'Dikirim',
  `catatan_petugas` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rujukan_kesehatan`
--

INSERT INTO `rujukan_kesehatan` (`id_rujukan`, `id_booking`, `id_user`, `kategori`, `id_referensi`, `tanggal_rujukan`, `tujuan_rujukan`, `alasan`, `status`, `catatan_petugas`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
(1, 16, 11, 'Ibu Hamil', 5, '2025-10-22', 'Puskesmas Terdekat', 'Indikasi Berat Kurang', 'Diproses', 'Baik', '2025-10-22 09:14:55', 2, '2025-10-22 09:46:45', 2),
(2, 23, 11, 'Balita', 5, '2025-10-22', 'Rumah Sakit Terdekat', 'Indikasi Gizi Kurang', 'Dikirim', 'Bye', '2025-10-22 10:00:35', 2, '2025-10-22 10:04:35', 2),
(3, 24, 11, 'Balita', 6, '2025-10-22', 'Rumah Sakit Terdekat', 'Indikasi Gizi Kurang', 'Diproses', 'Y', '2025-10-22 13:10:09', 2, '2025-10-22 13:10:42', 2),
(4, 24, 11, 'Balita', 7, '2025-10-25', 'Rumah Sakit Terdekat', 'Indikasi Gizi Kurang', 'Dikirim', NULL, '2025-10-25 03:09:45', 2, NULL, NULL),
(5, 27, 11, 'Balita', 8, '2025-11-03', 'Rumah Sakit Terdekat', 'Indikasi Gizi Kurang', 'Dikirim', NULL, '2025-11-03 03:12:35', 2, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `stok_obat`
--

CREATE TABLE `stok_obat` (
  `id_obat` int(11) NOT NULL,
  `nama_obat` varchar(255) DEFAULT NULL,
  `jenis` enum('Imunisasi','Vitamin','Suplemen','Obat') DEFAULT NULL,
  `stok` int(11) DEFAULT 0,
  `satuan` varchar(50) DEFAULT NULL,
  `tanggal_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stok_obat`
--

INSERT INTO `stok_obat` (`id_obat`, `nama_obat`, `jenis`, `stok`, `satuan`, `tanggal_update`) VALUES
(1, 'Vitsi', 'Vitamin', 96, 'Tablet', '2025-11-02 20:12:35');

-- --------------------------------------------------------

--
-- Table structure for table `tenaga_kesehatan`
--

CREATE TABLE `tenaga_kesehatan` (
  `id_tenaga` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `jabatan` enum('Dokter','Perawat','Bidan','Tenaga Kesehatan') NOT NULL,
  `spesialisasi` enum('Balita','Ibu Hamil','Lansia & Umum') NOT NULL,
  `kapasitas_per_jam` enum('3','5','10') NOT NULL,
  `status_aktif` tinytext NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tenaga_kesehatan`
--

INSERT INTO `tenaga_kesehatan` (`id_tenaga`, `id_user`, `jabatan`, `spesialisasi`, `kapasitas_per_jam`, `status_aktif`, `created_at`, `updated_at`) VALUES
(1, 10, 'Bidan', 'Ibu Hamil', '3', '1', '2025-10-21 14:52:59', NULL),
(2, 12, 'Perawat', 'Balita', '5', '1', '2025-10-22 07:13:00', NULL),
(3, 13, 'Dokter', 'Lansia & Umum', '5', '1', '2025-10-28 06:13:35', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(50) NOT NULL,
  `role` enum('Admin','Petugas','Masyarakat') NOT NULL DEFAULT 'Masyarakat',
  `no_hp` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `status_delete` tinyint(1) NOT NULL DEFAULT 0,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 0,
  `kode_aktivasi` varchar(10) DEFAULT NULL,
  `waktu_kode` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `role`, `no_hp`, `alamat`, `created_at`, `created_by`, `updated_at`, `updated_by`, `status_delete`, `status_aktif`, `kode_aktivasi`, `waktu_kode`) VALUES
(2, 'Erik', 'adm@1', 'c4ca4238a0b923820dcc509a6f75849b', 'Admin', '085456453687', 'Batu Batam Indah', '2025-09-26 14:38:02', 0, '2025-09-15 01:44:22', NULL, 0, 1, NULL, NULL),
(10, 'Jihyo', 'jihy@oow', 'c4ca4238a0b923820dcc509a6f75849b', 'Petugas', '084576983487', 'Bandung Residence', '2025-10-22 03:40:18', 0, '2025-10-21 07:52:59', NULL, 0, 1, NULL, NULL),
(11, 'Rose', 'roose@i', 'c4ca4238a0b923820dcc509a6f75849b', 'Masyarakat', '083274328422', 'Sydney Garden', '2025-10-28 06:11:46', 0, '2025-10-27 23:11:46', NULL, 0, 1, NULL, NULL),
(12, 'Mark', 'markeu@u', 'c4ca4238a0b923820dcc509a6f75849b', 'Petugas', '08329542953732', 'Vancouv', '2025-10-22 00:12:59', 0, NULL, NULL, 0, 0, NULL, NULL),
(13, 'Jennie', 'jenz@i', 'c4ca4238a0b923820dcc509a6f75849b', 'Petugas', '08238848232', 'Myeongdong', '2025-10-27 23:13:35', 0, NULL, NULL, 0, 0, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking_layanan`
--
ALTER TABLE `booking_layanan`
  ADD PRIMARY KEY (`id_booking`);

--
-- Indexes for table `chat_conversations`
--
ALTER TABLE `chat_conversations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id_chat_id` (`user_id`,`chat_id`);

--
-- Indexes for table `chat_memory`
--
ALTER TABLE `chat_memory`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `chat_rate_limits`
--
ALTER TABLE `chat_rate_limits`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `estimasi_waktu_tunggu`
--
ALTER TABLE `estimasi_waktu_tunggu`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_booking` (`id_booking`);

--
-- Indexes for table `jadwal_slot`
--
ALTER TABLE `jadwal_slot`
  ADD PRIMARY KEY (`id_slot`),
  ADD KEY `id_layanan` (`id_layanan`),
  ADD KEY `id_tenaga` (`id_tenaga`);

--
-- Indexes for table `kebutuhan_stok_prediksi`
--
ALTER TABLE `kebutuhan_stok_prediksi`
  ADD PRIMARY KEY (`id_prediksi`),
  ADD KEY `id_obat` (`id_obat`);

--
-- Indexes for table `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`id_laporan`);

--
-- Indexes for table `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id_layanan`);

--
-- Indexes for table `layanan_balita`
--
ALTER TABLE `layanan_balita`
  ADD PRIMARY KEY (`id_layanan_balita`);

--
-- Indexes for table `layanan_ibu_hamil`
--
ALTER TABLE `layanan_ibu_hamil`
  ADD PRIMARY KEY (`id_layanan_ibu`);

--
-- Indexes for table `layanan_lansia_umum`
--
ALTER TABLE `layanan_lansia_umum`
  ADD PRIMARY KEY (`id_layanan_lansia`);

--
-- Indexes for table `layanan_obat`
--
ALTER TABLE `layanan_obat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id_notifikasi`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `profil_balita`
--
ALTER TABLE `profil_balita`
  ADD PRIMARY KEY (`id_balita`);

--
-- Indexes for table `profil_ibu_hamil`
--
ALTER TABLE `profil_ibu_hamil`
  ADD PRIMARY KEY (`id_ibu`);

--
-- Indexes for table `profil_lansia_umum`
--
ALTER TABLE `profil_lansia_umum`
  ADD PRIMARY KEY (`id_lansia`);

--
-- Indexes for table `rekap_gizi_balita`
--
ALTER TABLE `rekap_gizi_balita`
  ADD PRIMARY KEY (`id_rekap`),
  ADD KEY `id_layanan_balita` (`id_layanan_balita`);

--
-- Indexes for table `rekap_gizi_ibu_hamil`
--
ALTER TABLE `rekap_gizi_ibu_hamil`
  ADD PRIMARY KEY (`id_rekap_ibu`);

--
-- Indexes for table `rujukan_kesehatan`
--
ALTER TABLE `rujukan_kesehatan`
  ADD PRIMARY KEY (`id_rujukan`);

--
-- Indexes for table `stok_obat`
--
ALTER TABLE `stok_obat`
  ADD PRIMARY KEY (`id_obat`);

--
-- Indexes for table `tenaga_kesehatan`
--
ALTER TABLE `tenaga_kesehatan`
  ADD PRIMARY KEY (`id_tenaga`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking_layanan`
--
ALTER TABLE `booking_layanan`
  MODIFY `id_booking` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `chat_conversations`
--
ALTER TABLE `chat_conversations`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `chat_memory`
--
ALTER TABLE `chat_memory`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `chat_rate_limits`
--
ALTER TABLE `chat_rate_limits`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `estimasi_waktu_tunggu`
--
ALTER TABLE `estimasi_waktu_tunggu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `jadwal_slot`
--
ALTER TABLE `jadwal_slot`
  MODIFY `id_slot` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `kebutuhan_stok_prediksi`
--
ALTER TABLE `kebutuhan_stok_prediksi`
  MODIFY `id_prediksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `laporan`
--
ALTER TABLE `laporan`
  MODIFY `id_laporan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id_layanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `layanan_balita`
--
ALTER TABLE `layanan_balita`
  MODIFY `id_layanan_balita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `layanan_ibu_hamil`
--
ALTER TABLE `layanan_ibu_hamil`
  MODIFY `id_layanan_ibu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `layanan_lansia_umum`
--
ALTER TABLE `layanan_lansia_umum`
  MODIFY `id_layanan_lansia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `layanan_obat`
--
ALTER TABLE `layanan_obat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id_notifikasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `profil_balita`
--
ALTER TABLE `profil_balita`
  MODIFY `id_balita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `profil_ibu_hamil`
--
ALTER TABLE `profil_ibu_hamil`
  MODIFY `id_ibu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `profil_lansia_umum`
--
ALTER TABLE `profil_lansia_umum`
  MODIFY `id_lansia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `rekap_gizi_balita`
--
ALTER TABLE `rekap_gizi_balita`
  MODIFY `id_rekap` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `rekap_gizi_ibu_hamil`
--
ALTER TABLE `rekap_gizi_ibu_hamil`
  MODIFY `id_rekap_ibu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `rujukan_kesehatan`
--
ALTER TABLE `rujukan_kesehatan`
  MODIFY `id_rujukan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `stok_obat`
--
ALTER TABLE `stok_obat`
  MODIFY `id_obat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tenaga_kesehatan`
--
ALTER TABLE `tenaga_kesehatan`
  MODIFY `id_tenaga` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `estimasi_waktu_tunggu`
--
ALTER TABLE `estimasi_waktu_tunggu`
  ADD CONSTRAINT `estimasi_waktu_tunggu_ibfk_1` FOREIGN KEY (`id_booking`) REFERENCES `booking_layanan` (`id_booking`);

--
-- Constraints for table `jadwal_slot`
--
ALTER TABLE `jadwal_slot`
  ADD CONSTRAINT `jadwal_slot_ibfk_1` FOREIGN KEY (`id_layanan`) REFERENCES `layanan` (`id_layanan`),
  ADD CONSTRAINT `jadwal_slot_ibfk_2` FOREIGN KEY (`id_tenaga`) REFERENCES `tenaga_kesehatan` (`id_tenaga`);

--
-- Constraints for table `kebutuhan_stok_prediksi`
--
ALTER TABLE `kebutuhan_stok_prediksi`
  ADD CONSTRAINT `kebutuhan_stok_prediksi_ibfk_1` FOREIGN KEY (`id_obat`) REFERENCES `stok_obat` (`id_obat`);

--
-- Constraints for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD CONSTRAINT `notifikasi_user_fk` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `rekap_gizi_balita`
--
ALTER TABLE `rekap_gizi_balita`
  ADD CONSTRAINT `rekap_gizi_balita_ibfk_1` FOREIGN KEY (`id_layanan_balita`) REFERENCES `layanan_balita` (`id_layanan_balita`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
