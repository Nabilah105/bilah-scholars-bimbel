-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 16 Des 2026 pada 06.27
-- Versi server: 10.11.16-MariaDB
-- Versi PHP: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `sistem_bimbel_uas`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_jawaban`
--

CREATE TABLE `detail_jawaban` (
  `id` int(11) NOT NULL,
  `id_hasil` int(11) NOT NULL,
  `id_soal` int(11) NOT NULL,
  `jawaban_siswa` varchar(5) NOT NULL,
  `is_benar` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_jawaban`
--

INSERT INTO `detail_jawaban` (`id`, `id_hasil`, `id_soal`, `jawaban_siswa`, `is_benar`) VALUES
(1, 1, 7, 'B', 1),
(2, 1, 8, 'B', 0),
(3, 1, 9, 'C', 0),
(4, 1, 10, 'D', 1),
(5, 1, 11, 'B', 1),
(6, 1, 12, 'C', 1),
(7, 2, 1, 'B', 1),
(8, 2, 2, 'C', 1),
(9, 2, 3, 'A', 1),
(10, 2, 4, 'B', 0),
(11, 2, 5, 'B', 0),
(12, 2, 6, 'C', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `feedback_guru`
--

CREATE TABLE `feedback_guru` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama_guru` varchar(100) NOT NULL,
  `kejelasan_materi` int(11) NOT NULL,
  `interaksi_kelas` int(11) NOT NULL,
  `komentar` text NOT NULL,
  `tanggal` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `feedback_guru`
--

INSERT INTO `feedback_guru` (`id`, `id_user`, `nama_guru`, `kejelasan_materi`, `interaksi_kelas`, `komentar`, `tanggal`) VALUES
(1, 5, 'Kak Mawar', 4, 5, 'lebih baik lagi ya kak', '2026-12-13 19:42:49'),
(2, 8, 'Kak Mawar', 5, 3, 'semangat kak', '2026-12-13 19:47:26');

-- --------------------------------------------------------

--
-- Struktur dari tabel `hasil_ujian`
--

CREATE TABLE `hasil_ujian` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `kategori` enum('Mapel','TO') NOT NULL,
  `mapel` varchar(50) NOT NULL,
  `skor` int(11) NOT NULL,
  `tanggal` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `hasil_ujian`
--

INSERT INTO `hasil_ujian` (`id`, `id_user`, `kategori`, `mapel`, `skor`, `tanggal`) VALUES
(1, 5, 'Mapel', 'Matematika', 67, '2026-12-13 19:28:09'),
(2, 8, 'Mapel', 'Bahasa Inggris', 50, '2026-12-13 19:46:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `soal`
--

CREATE TABLE `soal` (
  `id` int(11) NOT NULL,
  `kategori` enum('Mapel','TO') NOT NULL,
  `mapel` varchar(50) NOT NULL,
  `pertanyaan` text NOT NULL,
  `opsi_a` varchar(255) NOT NULL,
  `opsi_b` varchar(255) NOT NULL,
  `opsi_c` varchar(255) NOT NULL,
  `opsi_d` varchar(255) NOT NULL,
  `kunci_jawaban` enum('A','B','C','D') NOT NULL,
  `pembahasan` text NOT NULL,
  `gambar` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `soal`
--

INSERT INTO `soal` (`id`, `kategori`, `mapel`, `pertanyaan`, `opsi_a`, `opsi_b`, `opsi_c`, `opsi_d`, `kunci_jawaban`, `pembahasan`, `gambar`) VALUES
(1, '', 'Bahasa Inggris', 'Complete the following sentence with the correct verb form:\r\nIf the government had implemented the new environmental policy earlier, the deforestation rate in that region ______ significantly reduced.', 'will have been', 'would have been', 'had been', 'would be', 'B', 'Kalimat tersebut merupakan Conditional Sentence Type 3 yang menyatakan pengandaian atas peristiwa yang tidak terjadi di masa lampau. Pola kalimatnya adalah: If + Subject + had + V3 (Past Perfect), Subject + would + have + V3 (Past Future Perfect). Karena klausa kedua berbentuk pasif (reduced), maka struktur yang tepat adalah would have been.', NULL),
(2, '', 'Bahasa Inggris', 'Read the following text carefully:\r\nArtificial Intelligence is rapidly transforming the modern workplace. While some argue that automation threatens traditional jobs, it actually creates new opportunities in data analysis, system maintenance, and creative problem-solving. Therefore, educational institutions must adapt their curricula to equip students with digital literacy and critical thinking skills.\r\nWhat is the main purpose of the text above?', 'To warn students about the dangers of losing jobs to Artificial Intelligence.', 'To explain the history and technical development of workplace automation.', 'To persuade educational institutions to update their curricula in response to AI development.', 'To compare traditional jobs with modern careers in data analysis.', 'C', 'Teks tersebut berbentuk Analytical Exposition yang memaparkan argumen mengenai dampak AI di dunia kerja. Kalimat kesimpulan yang diawali kata &amp;quot;Therefore...&amp;quot; menegaskan tujuan utama penulis, yaitu mendorong lembaga pendidikan untuk menyesuaikan kurikulum agar siswa siap menghadapi era AI (Opsi C).', NULL),
(3, 'Mapel', 'Bahasa Inggris', 'Read the following sentence from a job application letter:\r\nI am writing to express my keen interest in the Junior Web Developer position advertised on the official LinkedIn page of your company.\r\nWhat is the closest meaning to the word keen in the sentence above?', 'Enthusiastic', 'Reluctant', 'Hesitant', 'Indifferent', 'A', 'Dalam konteks surat lamaran kerja (Application Letter), frasa &amp;quot;keen interest&amp;quot; berarti ketertarikan yang sangat besar atau antusiasme tinggi. Kata yang memiliki makna terdekat adalah enthusiastic (antusias), sedangkan reluctant (enggan), hesitant (ragu-ragu), dan indifferent (acuh tak acuh) memiliki makna yang berlawanan.', NULL),
(4, '', 'Bahasa Inggris', 'Read the following passage carefully:\r\nUrban vertical farming has gained popularity as a sustainable solution to food shortages in densely populated cities. By growing crops in stacked layers inside controlled indoor environments, farms can operate year-round without relying on arable land or favorable weather. Critics, however, point out that the high energy consumption required for artificial lighting and climate control currently makes vertical farming more expensive than traditional agriculture. Despite these financial hurdles, ongoing advancements in renewable energy and LED efficiency suggest that vertical farms will soon become a viable pillar of urban food security.\r\nWhat can be inferred about the attitude of the author toward urban vertical farming?', 'The author believes vertical farming will completely replace traditional agriculture within a few years.', 'The author is skeptical because the energy costs are too high to ever be resolved.', 'The author acknowledges current cost challenges but remains optimistic about its future potential.', 'The author argues that vertical farming is only useful in regions with unfavorable weather.', 'C', 'Penulis mengakui adanya kendala biaya tinggi akibat konsumsi energi (financial hurdles), namun di kalimat terakhir penulis menyatakan optimisme bahwa kemajuan energi terbarukan dan efisiensi lampu LED akan membuat pertanian vertikal menjadi pilar ketahanan pangan kota yang layak di masa depan (Opsi C).', NULL),
(5, '', 'Bahasa Inggris', 'Read the following paragraph:\r\nMany consumers assume that products labeled as biodegradable will break down rapidly in any environment. In reality, most bioplastics require specific industrial composting conditions, such as temperatures above 60 degrees Celsius and high humidity, to decompose properly. ______, when these items end up in regular landfills or the ocean, they can persist almost as long as conventional plastics.\r\nWhich transition word best completes the blank space?', 'Consequently', 'Nevertheless', 'Furthermore', 'Alternatively', 'A', 'Kalimat sebelum bagian rumpang menjelaskan bahwa bioplastik membutuhkan kondisi pengomposan industri khusus agar bisa terurai. Kalimat setelahnya menjelaskan akibat yang terjadi jika produk tersebut dibuang ke tempat pembuangan biasa atau laut. Hubungan sebab-akibat ini paling tepat dihubungkan dengan kata Consequently (oleh karena itu / akibatnya).', NULL),
(6, '', 'Bahasa Inggris', 'Read the following research summary:\r\nA recent study observed the study habits of 500 high school seniors over one semester. Students who reviewed their class notes for 15 minutes every evening scored an average of 22 percent higher on final exams than those who studied for three hours straight the night before the test. The researchers concluded that spaced repetition strengthens long-term memory retention far more effectively than last-minute cramming.\r\nWhich statement is best supported by the research summary above?', 'Studying for longer hours always guarantees better academic performance.', 'Reviewing notes in the morning is more effective than studying at night.', 'High school seniors prefer cramming over daily review sessions.', 'Short and consistent daily review sessions yield better exam results than cramming.', 'D', 'Ringkasan penelitian menunjukkan bahwa siswa yang mengulang materi 15 menit setiap malam mendapatkan nilai rata-rata 22 persen lebih tinggi dibandingkan siswa yang belajar sistem kebut semalam (cramming) selama tiga jam. Hal ini mendukung pernyataan pada Opsi D bahwa sesi belajar singkat yang konsisten setiap hari memberikan hasil ujian lebih baik.', NULL),
(7, '', 'Matematika', 'Dari 8 orang pengurus OSIS yang terdiri dari 5 laki-laki dan 3 perempuan, akan dipilih tim panitia inti beranggotakan 3 orang yang terdiri dari 2 laki-laki dan 1 perempuan. Banyak cara susunan tim panitia yang dapat dibentuk adalah...', '24 cara', '30 cara', '40 cara', '56 cara', 'B', 'Karena pemilihan tidak memperhatikan urutan, gunakan rumus kombinasi. Memilih 2 laki-laki dari 5 orang: C(5,2) = (5 x 4) / (2 x 1) = 10 cara. Memilih 1 perempuan dari 3 orang: C(3,1) = 3 cara. Total banyak susunan tim adalah 10 x 3 = 30 cara.', NULL),
(8, '', 'Matematika', 'Suatu proyek pembangunan gedung dapat diselesaikan dalam x hari dengan biaya proyek per hari sebesar (2x - 60 + 1000/x) juta rupiah. Agar total biaya proyek minimum, maka proyek tersebut harus diselesaikan dalam waktu...', '10 hari', '12 hari', '15 hari', '20 hari', 'C', 'Total biaya proyek B(x) adalah biaya per hari dikali x hari, sehingga B(x) = 2x^2 - 60x + 1000. Syarat biaya minimum adalah turunan pertama sama dengan nol, yaitu B aksen(x) = 0. Maka 4x - 60 = 0, sehingga 4x = 60 dan diperoleh x = 15 hari.', NULL),
(9, '', 'Matematika', 'Nilai rata-rata ujian matematika dari 28 siswa di kelas XII IPA 1 adalah 80. Jika nilai 2 orang siswa yang mengikuti ujian susulan digabungkan, maka nilai rata-rata kelas tersebut berubah menjadi 81. Nilai rata-rata kedua siswa yang mengikuti ujian susulan adalah...', '95', '92', '90', '88', 'A', 'Jumlah nilai awal 28 siswa = 28 x 80 = 2240. Jumlah nilai setelah ditambah 2 siswa (total 30 siswa) = 30 x 81 = 2430. Selisih jumlah nilai = 2430 - 2240 = 190 untuk 2 siswa. Maka nilai rata-rata kedua siswa susulan adalah 190 / 2 = 95.', NULL),
(10, '', 'Matematika', 'Dalam sebuah kotak terdapat 6 bola merah dan 4 bola biru. Jika diambil 2 bola secara acak satu per satu tanpa pengembalian, peluang terambilnya kedua bola berwarna sama adalah...', '1/5', '2/5', '3/15', '7/15', 'D', 'Kejadian terambil bola berwarna sama terdiri dari terambil 2 merah ATAU 2 biru. Peluang 2 merah = (6/10) x (5/9) = 30/90. Peluang 2 biru = (4/10) x (3/9) = 12/90. Total peluang = 30/90 + 12/90 = 42/90, yang jika disederhanakan menjadi 7/15.', NULL),
(11, '', 'Matematika', 'Diketahui gradien garis singgung suatu kurva di titik (x, y) adalah dy/dx = 3x^2 - 4x + 5. Jika kurva tersebut melalui titik (1, 6), maka persamaan kurva yang dimaksud adalah...', 'y = x^3 - 2x^2 + 5x + 1', 'y = x^3 - 2x^2 + 5x + 2', 'y = x^3 - 4x^2 + 5x + 4', 'y = 3x^3 - 2x^2 + 5x', 'B', 'Persamaan kurva diperoleh dengan mengintegralkan gradien: y = integral (3x^2 - 4x + 5) dx = x^3 - 2x^2 + 5x + C. Substitusikan titik (1, 6) ke persamaan: 6 = (1)^3 - 2(1)^2 + 5(1) + C, sehingga 6 = 1 - 2 + 5 + C, didapat 6 = 4 + C, maka C = 2. Jadi persamaan kurvanya adalah y = x^3 - 2x^2 + 5x + 2.', NULL),
(12, '', 'Matematika', 'Diketahui kubus ABCD.EFGH memiliki panjang rusuk 6 cm. Titik P merupakan titik tengah rusuk CG. Jarak dari titik E ke titik P adalah...', '6 cm', '8 cm', '9 cm', '10 cm', 'C', 'Perhatikan segitiga siku-siku EGP yang siku-siku di G. Panjang EG merupakan diagonal bidang kubus yaitu 6 akar 2 cm, sedangkan panjang GP adalah setengah dari rusuk CG yaitu 3 cm. Dengan teorema Pythagoras, EP^2 = EG^2 + GP^2 = (6 akar 2)^2 + 3^2 = 72 + 9 = 81. Maka EP = akar 81 = 9 cm.', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','siswa') NOT NULL DEFAULT 'siswa',
  `kelas` varchar(50) DEFAULT '-',
  `foto` varchar(100) DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`, `kelas`, `foto`) VALUES
(1, 'Admin Bimbel GO', 'admin', '$2y$10$F97wB3LU45NFxAb.T1..Pu4PK9Hn9rfscItQDSc1TmhmEAB0D5Xqu', 'admin', '-', 'default.png'),
(2, 'Putri Ayu Nabilah', 'nabilah', '$2y$10$F97wB3LU45NFxAb.T1..Pu4PK9Hn9rfscItQDSc1TmhmEAB0D5Xqu', 'siswa', '12 IPA 1', 'default.png'),
(3, 'Muhammad Salman Alfarizie', 'salman', '$2y$10$F97wB3LU45NFxAb.T1..Pu4PK9Hn9rfscItQDSc1TmhmEAB0D5Xqu', 'siswa', '12 IPA 1', 'default.png'),
(4, 'Zahra Aulia', 'zahra', '$2y$10$F97wB3LU45NFxAb.T1..Pu4PK9Hn9rfscItQDSc1TmhmEAB0D5Xqu', 'siswa', '12 IPA 2', 'default.png'),
(5, 'Naysilla Putri Aisa', 'naysilla', '$2y$10$U2GumS1NNeCZreN5sxq8KOaZ6f2.IUprIOj6uDhJNjBl2krXi6wFa', 'siswa', '12 IPA 6', 'default.png'),
(6, 'Vila Maharani/Biologi', 'Vila', '$2y$10$1TRQl70G3y83A1VxYEB9/uPjd2WBC5C4RbD4C/AfBDNH.S.yvDQHW', 'admin', '12 IPA 1/Biologi', 'default.png'),
(7, 'Bunga Mawar/Matematika', 'Mawar', '$2y$10$8Y9Hssb/AtOAQXcL2l8IyeB6t.yYvgtfQJdt/qUI9Xv1Nv1lyhbk2', 'admin', '-', 'default.png'),
(8, 'Fakhrul Hafizhuddin Anwar', 'Anwar', '$2y$10$84ykKyhUCTcIetaChDritevcbZ3/MVc3RKj/5sh2l/F7xuBg2Hszm', 'siswa', '12 IPA 5', 'default.png');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `detail_jawaban`
--
ALTER TABLE `detail_jawaban`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_hasil` (`id_hasil`),
  ADD KEY `id_soal` (`id_soal`);

--
-- Indeks untuk tabel `feedback_guru`
--
ALTER TABLE `feedback_guru`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `hasil_ujian`
--
ALTER TABLE `hasil_ujian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `soal`
--
ALTER TABLE `soal`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_jawaban`
--
ALTER TABLE `detail_jawaban`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `feedback_guru`
--
ALTER TABLE `feedback_guru`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `hasil_ujian`
--
ALTER TABLE `hasil_ujian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `soal`
--
ALTER TABLE `soal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_jawaban`
--
ALTER TABLE `detail_jawaban`
  ADD CONSTRAINT `detail_jawaban_ibfk_1` FOREIGN KEY (`id_hasil`) REFERENCES `hasil_ujian` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_jawaban_ibfk_2` FOREIGN KEY (`id_soal`) REFERENCES `soal` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `feedback_guru`
--
ALTER TABLE `feedback_guru`
  ADD CONSTRAINT `feedback_guru_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `hasil_ujian`
--
ALTER TABLE `hasil_ujian`
  ADD CONSTRAINT `hasil_ujian_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
