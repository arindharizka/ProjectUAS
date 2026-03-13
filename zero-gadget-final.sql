-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 26, 2024 at 12:58 PM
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
-- Database: `zero-gadget`
--

-- --------------------------------------------------------

--
-- Table structure for table `aksesoris`
--

CREATE TABLE `aksesoris` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `id_jenis` int(50) DEFAULT NULL,
  `warna` varchar(50) NOT NULL,
  `garansi` varchar(25) NOT NULL,
  `water_resistance` varchar(25) NOT NULL,
  `harga` varchar(25) NOT NULL,
  `gambar` varchar(50) NOT NULL,
  `deskripsi` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aksesoris`
--

INSERT INTO `aksesoris` (`id`, `nama`, `id_jenis`, `warna`, `garansi`, `water_resistance`, `harga`, `gambar`, `deskripsi`) VALUES
(3, 'Galaxy Buds 2 Pro', 3, 'Midnight Purple', '24 bulan', 'Tahan air', '4999000', '65ec1ed312b79.png', 'Powerful ANC &amp; Ambience Sound Comfortable Fit Design'),
(4, 'Galaxy Buds FE', 3, 'White', '12 bulan', 'Tahan air', '3990000', '65ec22d8563cb.png', 'Powerful ANC &amp; Ambience Sound\r\nComfortable Fit Design'),
(5, 'Galaxy Buds Live', 3, 'Mystic Bronze', '24 bulan', 'Tahan air', '1699000', '65ec2343ca0a4.png', 'Suara yang dalam &amp; kaya dengan bass boost yang bertenaga\r\nActive Noise Cancellation pertama pada Galaxy Buds\r\nKualitas panggilan terbaik di kelasnya dengan 3 mikrofon bawaan dan Voice Pickup Unit\r'),
(6, 'Galaxy Buds 2', 1, 'Onyx', '24 bulan', 'Tahan air', '499000', '65ec25aecf723.png', 'Well-balanced Sound\r\nBattery Life\r\nANC'),
(7, 'Galaxy S24 Ultra Flipsuit Case', 1, 'White', '12 bulan', 'Tidak', '499000', '65ec29a4743b6.png', 'Stylish sync of the phone and screen\r\nEffortless customization with interactive cards'),
(8, 'Galaxy S24 Ultra Orange Case', 1, 'Orange White', '12 bulan', 'Tidak', '499000', '65ec29eeb7b7d.png', 'Stylish sync of the phone and screen Effortless customization with interactive cards'),
(9, 'Galaxy S24 Ultra Smart View Wallet Case', 1, 'Violet', '12 bulan', 'Tidak', '499000', '65ec2a2115a17.png', 'Interactive small-screen view cover\r\nSeamless control at a tap\r\nHandy hidden pocket'),
(10, 'Galaxy S24 Ultra Silicone Case', 1, 'Violet', '12 bulan', 'Tidak', '399000', '65ec2a7186854.png', 'Vibrant colors\r\nSmooth touch\r\nCombining style and durability'),
(11, 'Galaxy S24 Ultra Flipsuit Case', 1, 'Yellow', '12 bulan', 'Tidak', '499000', '65ed6fc22458c.png', 'Stylish sync of the phone and screen\r\nEffortless customization with interactive cards'),
(12, 'Galaxy S24 Ultra Anti-Reflecting Screen', 1, 'Transparent', '12 bulan', 'Tidak', '399000', '65ed70c4223a1.png', 'Crystal-clear transparency\r\nExtra layer of protection'),
(13, 'Galaxy S24 Ultra Silicone Cases', 1, 'Lime', '12 bulan', 'Tidak', '499000', '667ba2df15fd3.png', 'Vibrant colors\r\nSmooth touch\r\nCombining style and durability'),
(14, 'Galaxy S24 Ultra Clear Gadget Case', 1, 'Transparent', '12 bulan', 'Tidak', '499000', '65ed725cdb9a1.png', 'Versatile grip or kickstand\r\nTransparent layer of protection'),
(16, 'Galaxy Watch6 Thom', 2, 'Thom Browne', '24 bulan', 'Tahan air', '7999000', '65ee5cbc7afda.jpg', 'Desain yang elegan, gaya yang menarik, dan inovasi Samsung. Galaxy Watch6 dalam warna Classic Gold hadir dengan bodi emas dan dua tali jam dalam dua desain Thom Browne.'),
(17, 'Galaxy Watch6', 2, 'Beige', '24 bulan', 'Tahan air', '3999000', '65ee5d1c7ef79.png', 'A big, circular view on your wrist\r\nDevelop healthy sleeping habits\r\nGet detailed insights on your body and wellness'),
(18, 'Galaxy Watch6 Classic', 2, 'Black', '24 bulan', 'Tahan air', '5499000', '65ee5d4eb4f55.jpg', 'Smooth, intuitive scrolling. Any way you spin it\r\nTrack your workouts to maximize results\r\nUnderstand your habits to improve your sleep'),
(19, 'Galaxy Watch5 Pro', 2, 'Black Titanium', '24 bulan', 'Tahan air', '5499000', '65ee5e4cc2f52.jpg', 'Berolahraga lebih lama dengan kapasitas baterai terbesar Galaxy Watch5 Pro di antara seri jam tangan Samsung, Anda tidak perlu khawatir soal kehabisan baterai');

-- --------------------------------------------------------

--
-- Table structure for table `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id_detail` int(11) NOT NULL,
  `id_header` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `harga` varchar(50) NOT NULL,
  `jumlah` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id_detail`, `id_header`, `nama`, `harga`, `jumlah`) VALUES
(1, 2, 'Galaxy S24 Ultra Smart View Wallet Case', '499000', '1'),
(2, 3, 'Galaxy S24 Ultra', '23999000', '1'),
(3, 3, 'Galaxy S24 Ultra Thom', '25999000', '1'),
(4, 4, 'Galaxy S24 Ultra Silicone Case', '499000', '1'),
(5, 5, 'Galaxy Buds Live', '1699000', '1'),
(6, 6, 'Galaxy Buds Live', '1699000', '1'),
(7, 7, 'Galaxy S24 Plus', '18999000', '1'),
(8, 7, 'Galaxy Z Fold5', '26999000', '1'),
(9, 8, 'Galaxy A73 5G', '7799000', '1');

-- --------------------------------------------------------

--
-- Table structure for table `header_transaksi`
--

CREATE TABLE `header_transaksi` (
  `id_header` int(11) NOT NULL,
  `tanggal_transaksi` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `header_transaksi`
--

INSERT INTO `header_transaksi` (`id_header`, `tanggal_transaksi`) VALUES
(1, '2024-03-28'),
(2, '2024-03-28'),
(3, '2024-03-28'),
(4, '2024-03-31'),
(5, '2024-04-17'),
(6, '2024-04-17'),
(7, '2024-05-08'),
(8, '2024-06-08');

-- --------------------------------------------------------

--
-- Table structure for table `jenis_aksesoris`
--

CREATE TABLE `jenis_aksesoris` (
  `id` int(11) NOT NULL,
  `nama_jenis` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jenis_aksesoris`
--

INSERT INTO `jenis_aksesoris` (`id`, `nama_jenis`) VALUES
(1, 'case'),
(2, 'jam'),
(3, 'earphone');

-- --------------------------------------------------------

--
-- Table structure for table `laptop`
--

CREATE TABLE `laptop` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `merk` varchar(25) NOT NULL,
  `cpu` varchar(25) NOT NULL,
  `gpu` varchar(25) NOT NULL,
  `ram` varchar(25) NOT NULL,
  `harga` int(25) NOT NULL,
  `gambar` varchar(50) NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laptop`
--

INSERT INTO `laptop` (`id`, `nama`, `merk`, `cpu`, `gpu`, `ram`, `harga`, `gambar`, `deskripsi`) VALUES
(1, 'ROG Strix G18 (2024) G814', 'ASUS ROG', 'i9 14900HX', 'GeForceRTX™ 4080', '32', 28999000, '667b6cd35e6d2.png', 'Power up your play\r\nGame with confidence thanks to Windows 11 Pro and the raw horsepower of the 2024 Strix G18. Powered by an Intel® Core™ i9 Processor 14900HX and up to an NVIDIA GeForce RTX 4080 Laptop GPU boasting a max TGP of 175W with Dynamic Boost, be ready to dominate the competition in all of the latest games.'),
(2, 'ROG Strix SCAR 18 (2024) G834', 'ASUS ROG', 'i9 14900HX', 'GeForce RTX™ 4090', '64', 71999000, '667b6f1b4cd83.png', 'The Pinnacle of Performance\r\n	Dominate the Windows 11 Pro battlefield with the ROG Strix SCAR 18. Get the drop on the competition with a lightning-fast and crystal-clear 16-inch 2.5K 240Hz Nebula HDR display Mini LED panel with over 2000 dimming zones. Powered by Intel® Core™ i9 Processor 14900HX and up to NVIDIA® GeForce RTX™ 4090 Laptop GPU with a max TGP of 175W, the SCAR 18 easily handles even the most demanding games.'),
(3, 'ROG Zephyrus G16 (2024) GA605', 'ASUS ROG', 'Ryzen™ AI 9 HX 370', 'GeForceRTX™ 4070', '32', 35999000, '667b6e8a33c3c.png', 'The Future Is Here\r\nGame and create with ease on this Windows 11 Pro powered machine. Featuring an AMD Ryzen™ AI 9 HX 370 processor​ with AI accelerators and up to an NVIDIA® GeForce RTX™ 4070 Laptop GPU, this 16-inch machine can easily handle the latest games and cutting-edge creative software alike. Whether you’re in a video call, editing a video, or in a next generation game, AI is working tirelessly behind the scenes to improve your experience.'),
(4, 'ROG Flow Z13 (2023) GZ301', 'ASUS ROG', 'i9 13900H', 'GeForce RTX™ 4060', '16', 33799000, '667b6ed0f2b4b.png', 'tand tall and breathe deep\r\n	Despite having up to a Core™ i9 CPU and up to an RTX™ 4060 GPU, the Z13’s ultra-compact form factor allows it to have more cooling space than traditional gaming laptops. Its tablet form factor does not require a hinge, allowing us to use much larger fans and a wider vapor chamber than the Z13&#039;s size would suggest. And because the Z13&#039;s heat-generating components stand high above the desk when in operation, they receive more fresh air than standard laptops. Combined with 0dB technology, this means that the Z13 is completely silent during light computing and remains incredibly quiet even under full load.'),
(5, 'ROG Flow X16 (2023) GV601', 'ASUS ROG', 'i9-13900H', 'GeForceRTX™ 4070', '64', 41999000, '667b6dd1e8392.png', 'CREATE YOUR SPACE IN ANY MODE\r\nGame and create anywhere with the incredible power and flexibility of the Flow X16. Equipped with a 360° hinge, touchscreen display, and up to an NVIDIA® GeForce RTX™ 4070 Laptop GPU, you can easily game with a mouse and keyboard, your favorite controller, or create beautiful AI works of art with the help of NVIDIA Canvas. No matter what you’re feeling, the ROG Flow X16 is the perfect partner.'),
(6, 'ROG Strix SCAR 17 X3D (2023) G733', 'ASUS ROG', 'AMD Ryzen™ 9 7945HX3D', 'GeForce RTX™ 4080', '64', 47999000, '667b6f51bb0ea.png', 'PEERLESS PERFORMANCE​\r\nDraw more frames and win more games with the horsepower of the 2023 ROG Strix SCAR 17 X3D with Windows 11 Pro. Tackle any enemy with an AMD Ryzen™ 9 7945HX3D processor, paired with up to an NVIDIA® GeForce RTX™ 4090 Laptop GPU powered by an incredible 175W max TGP. A dedicated MUX Switch with NVIDIA Optimus support lets the Strix SCAR 17 X3D intelligently prioritize gaming performance or battery life automatically.');

-- --------------------------------------------------------

--
-- Table structure for table `monitor`
--

CREATE TABLE `monitor` (
  `id` int(11) NOT NULL,
  `nama` varchar(25) NOT NULL,
  `merk` varchar(25) NOT NULL,
  `hz` int(11) NOT NULL,
  `harga` int(25) NOT NULL,
  `gambar` varchar(50) NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `monitor`
--

INSERT INTO `monitor` (`id`, `nama`, `merk`, `hz`, `harga`, `gambar`, `deskripsi`) VALUES
(1, 'Odyssey Neo G9 UHD', 'Samsung', 240, 34999000, '667acfd83a526.jpg', 'The world&#039;s first dual UHD monitor\r\nGaming worlds feel more real. The 57&quot; DUHD resolution brings you a display as wide as two UHD monitors, with incredibly detailed, pin-sharp images and a wide field of view. See more of the action, and act with conviction knowing you won&#039;t miss a thing.'),
(2, 'Odyssey OLED G8', 'Samsung', 240, 20699000, '667ad068e2429.jpg', 'Pamper your eyes with exceptional OLED image quality\r\nOLED &amp; Neo Quantum Processor\r\nWith a sophisticated Neo Quantum Processor, each frame on the OLED panel will be analyzed and optimized instantly to provide the best quality. Color and contrast will unite to present a bright and bright image at all times.'),
(3, 'Odyssey Neo G7 G70NC UHD', 'Samsung', 165, 13299000, '667ad0dc7c2a5.jpg', 'The best video display\r\nQuantum Matrix Technology\r\nQuantum Matrix Technology and Quantum Mini LED will create controlled brightness and perfect contrast so that the details on the game and film are clearly visible. In addition, detailed HDR control of a sophisticated 12-bit backlight unit will create exceptional image quality.'),
(4, ' Smart Monitor M8 M80D UH', 'Samsung', 165, 5599000, '667ad1359ea47.jpg', 'Upscale your OTT content with AI\r\n4K AI Upscaling\r\nUnlock the full potential of a 4K screen when streaming content directly on your monitor. AI upscaling, powered by the NQM AI Processor, turns lower resolution content up to nearly 4K, transforming entertainment with new levels of definition.'),
(5, 'Neo QLED 8K QN90C', 'Samsung', 240, 47999000, '667ad23a43060.jpg', 'Neural Quantum Processor 8K\r\nFeel the full power of AI in 8K\r\nThe powerful processor ensures you feel the full power of 8K with 8K AI Upscaling. It automatically improves scenes, regardless of the original content.'),
(6, 'Odyssey G3 165Hz 1ms FHD', 'Samsung', 165, 3499000, '667ad347929cb.jpg', 'React in real time\r\n165Hz refresh rate\r\nConquer every enemy, even at soaring speeds. 165Hz refresh rate eliminates lag and motion blur for exhilarating gameplay with ultra-smooth action.');

-- --------------------------------------------------------

--
-- Table structure for table `produkhp`
--

CREATE TABLE `produkhp` (
  `id` int(11) NOT NULL,
  `merk` varchar(50) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `tipe` varchar(50) NOT NULL,
  `warna` varchar(25) NOT NULL,
  `ram` varchar(25) NOT NULL,
  `rom` varchar(25) NOT NULL,
  `harga` varchar(50) NOT NULL,
  `gambar` varchar(50) NOT NULL,
  `deskripsi` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produkhp`
--

INSERT INTO `produkhp` (`id`, `merk`, `nama`, `tipe`, `warna`, `ram`, `rom`, `harga`, `gambar`, `deskripsi`) VALUES
(4, 'SAMSUNG', 'Galaxy S24 Ultra Thom', 'Galaxy S', 'Thom Browne', '8', '512', '25999000', '65e7c6ca5112b.jpg', 'Performanya didukung prosesor Snapdragon 8 Gen 3 yang merupakan seri prosesor Android terbaik saat ini. Untuk pasar Indonesia, Anda bisa memilih varian 12GB/256GB, 12GB/512GB, atau 12GB/1TB. Layar'),
(5, 'SAMSUNG', 'Galaxy Z Flip5', 'Galaxy Z', 'Titanium Black', '12', '512', '23999999', '65e804e86eb44.jpg', 'Dapatkan kendali penuh atas Flex Window. Kustomisasikan perangkat Anda dengan berbagai widget, wallpaper video, tampilan jam, gaya, dan lainnya untuk membuat Samsung Galaxy Z Flip5 Anda semakin unik'),
(7, 'SAMSUNG', 'Galaxy Tab S9 Plus5G', 'Galaxy Tab', 'Titanium Gray', '8', '256', '19990000', '65ed7b6175fbb.jpg', 'The Galaxy Tab S9 series comes in three sizes and all feature a crystal-clear Dynamic AMOLED 2X display, ready to bring your creative vision to life with vivid colors and true blacks.1 Onscreen conten'),
(8, 'SAMSUNG', 'Galaxy S24 Plus', 'Galaxy S', 'Violet', '8', '256', '18999000', '65ee6c08bcf3a.jpg', 'Our brightest adaptive mobile display\r\nBerkat peningkatan ukuran perangkat dan bezel ultra-slim, layar FHD+ 6,2&quot; pada Galaxy S24 dan layar QHD+ 6,7&quot; pada Galaxy S24+ menawarkan tampilan laya'),
(9, 'SAMSUNG', 'Galaxy S24 Ultra', 'Galaxy S', 'Titanium Black', '12', '512', '23999000', '65ee6c9c07653.jpg', 'Galaxy AI is here\r\nWelcome to the era of mobile AI. With Galaxy S24 Ultra in your hands, you can unleash whole new levels of creativity, productivity and possibility — starting with the most important'),
(10, 'SAMSUNG', 'Galaxy S23 FE', 'Galaxy S', 'Mint', '8', '256', '9999000', '65ee6ffc01a6f.jpg', 'Desain Galaxy S23 FE terinspirasi dari perangkat pendahulunya, menghadirkan kecantikan klasik dari seri Galaxy S23 serta warna-warna baru yang akan menciptakan keseimbangan yang cantik di bingkai loga'),
(11, 'SAMSUNG', 'Galaxy Z Fold5', 'Galaxy Z', 'Icy Blue', '12', '512', '26999000', '65ee71784927a.jpg', 'Nikmati layar yang imersif dan memukau dengan Samsung Galaxy Z Fold5 yang dirancang untuk memberikan pengalaman tampilan yang istimewa. Flex Hinge yang dirancang ulang hadir dengan faktor bentuk yang '),
(12, 'SAMSUNG', 'Galaxy Z Flip5', 'Galaxy Z', 'Lavender', '12', '512', '17999000', '65ee729b35f63.jpg', 'Dapatkan kendali penuh atas Flex Window. Kustomisasikan perangkat Anda dengan berbagai widget, wallpaper video, tampilan jam, gaya, dan lainnya untuk membuat Samsung Galaxy Z Flip5 Anda semakin unik'),
(13, 'SAMSUNG', 'Galaxy Z Fold5 Thom', 'Galaxy Z', 'Thom Browne', '12', '512', '27999000', '65ee737a7e848.jpg', 'Kombinasi dari gaya dan inovasi yang tak lekang oleh waktu — itulah Galaxy Z Fold5 Thom Browne Edition. Hadir dengan teknologi Samsung foldable terbaru, Galaxy Z Fold5 Thom Browne Edition dipercantik '),
(16, 'SAMSUNG', 'Galaxy A34 5G', 'Galaxy A', 'Awesome Silver', '8', '256', '4999000', '65ee80a59e22f.jpg', 'Layar FHD+ Super AMOLED berukuran 6,6 inci¹\r\nMemiliki rating IP67 untuk ketahanan air dan debu²\r\nKamera OIS 48MP³\r\nKapasitas baterai 5,000mAh⁴'),
(17, 'SAMSUNG', 'Galaxy A54 5G', 'Galaxy A', 'Awesome Violet', '8', '256', '6399000', '65ee80e7b7590.jpg', 'Memiliki rating IP67 untuk ketahanan terhadap air dan debu¹\r\nKamera dengan 50MP OIS² &amp; VDIS³\r\nBaterai 5,000mAh (tipikal) yang tahan lebih dari dua hari⁴ ⁵\r\nLayar FHD+ Infinity O berukuran 6,4 inci⁶'),
(18, 'SAMSUNG', 'Galaxy A73 5G', 'Galaxy A', 'Awesome Mint', '8', '256', '7799000', '65ee81cbadf9f.jpg', 'Kamera Samsung A73 5G dilengkapi dengan Optical Image Stabilization (OIS) dan teknologi Video Digital Image Stabilization (VDIS) yang canggih untuk merekam video yang stabil dan jernih, sementara Enhanced HDR menjaga detail visual tetap hidup dengan warna yang halus kapan saja, baik siang maupun malam hari'),
(19, 'SAMSUNG', 'Galaxy A54 5G', 'Galaxy A', 'Awesome Lime', '8', '256', '6399000', '65ee858e06f3c.jpg', 'Memiliki rating IP67 untuk ketahanan terhadap air dan debu¹\r\nKamera dengan 50MP OIS² &amp; VDIS³\r\nBaterai 5,000mAh (tipikal) yang tahan lebih dari dua hari⁴ ⁵\r\nLayar FHD+ Infinity O berukuran 6,4 inci⁶'),
(20, 'SAMSUNG', 'Galaxy Tab S9 FE Plus5G', 'Galaxy Tab', 'Titanium Mint', '12', '512', '17999000', '65ee873e4a4c8.jpg', 'Tablet Dynamic AMOLED 2X terbesar kami.\r\nLebih tahan lama dari sebelumnya dan tahan air.1\r\nS Pen kami yang paling kuat.2 Performa Snapdragon® 8 Gen 2 yang tak tertandingi.'),
(21, 'SAMSUNG', 'Galaxy Tab S9 Ultra', 'Galaxy Tab', 'Titanium Beige', '12', '256', '19999000', '65ee87eac6a38.jpg', 'Galaxy Tab S9, Galaxy Tab S9+, dan Galaxy Tab S9 Ultra siap mewujudkan ide-ide kreatif Anda. Ketiga tablet ini dilengkapi dengan layar Dynamic AMOLED 2X yang akan menghadirkan warna dan visual yang memukau. Selain itu, layar ini akan melindungi mata Anda dengan mengurangi pancaran cahaya biru.'),
(22, 'SAMSUNG', 'Galaxy Tab S9 Ultra', 'Galaxy Tab', 'Titanium Graphite', '12', '256', '19999000', '65ee8858bab3e.jpg', 'Tablet Dynamic AMOLED 2X terbesar kami.\r\nLebih tahan lama dari sebelumnya dan tahan air.1\r\nS Pen kami yang paling kuat.2 Performa Snapdragon® 8 Gen 2 yang tak tertandingi.');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(25) NOT NULL,
  `username` varchar(25) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `password`) VALUES
(10, 'admin', '$2y$10$HoWBtRga2hC.DbQPTTV5EO82leCnoFaqwm8Hri6ILTp6PPA032nvu'),
(11, 'a', '$2y$10$IYIvdnrp/bdBaG4FEwSuhemuSFamk8uw1I5GyZvOb8OCCf9FzzSA.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aksesoris`
--
ALTER TABLE `aksesoris`
  ADD PRIMARY KEY (`id`),
  ADD KEY `akse-jenis` (`id_jenis`);

--
-- Indexes for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id_detail`);

--
-- Indexes for table `header_transaksi`
--
ALTER TABLE `header_transaksi`
  ADD PRIMARY KEY (`id_header`);

--
-- Indexes for table `jenis_aksesoris`
--
ALTER TABLE `jenis_aksesoris`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `laptop`
--
ALTER TABLE `laptop`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `monitor`
--
ALTER TABLE `monitor`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `produkhp`
--
ALTER TABLE `produkhp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aksesoris`
--
ALTER TABLE `aksesoris`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `header_transaksi`
--
ALTER TABLE `header_transaksi`
  MODIFY `id_header` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `jenis_aksesoris`
--
ALTER TABLE `jenis_aksesoris`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `laptop`
--
ALTER TABLE `laptop`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `monitor`
--
ALTER TABLE `monitor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `produkhp`
--
ALTER TABLE `produkhp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(25) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `aksesoris`
--
ALTER TABLE `aksesoris`
  ADD CONSTRAINT `akse-jenis` FOREIGN KEY (`id_jenis`) REFERENCES `jenis_aksesoris` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
