-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 14, 2023 at 09:54 AM
-- Server version: 8.0.31
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_samady_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
CREATE TABLE IF NOT EXISTS `cart` (
  `id` int NOT NULL AUTO_INCREMENT,
  `product_name` varchar(100) NOT NULL,
  `product_price` varchar(50) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `qty` int NOT NULL,
  `total_price` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=56 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `product_name`, `product_price`, `product_image`, `qty`, `total_price`) VALUES
(1, 'Samady', '3565', '123.jpg', 2, '1500');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(255) NOT NULL,
  `pmode` varchar(50) NOT NULL,
  `products` varchar(255) NOT NULL,
  `amount_paid` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

DROP TABLE IF EXISTS `product`;
CREATE TABLE IF NOT EXISTS `product` (
  `id` int NOT NULL AUTO_INCREMENT,
  `product_name` varchar(255) NOT NULL,
  `product_price` varchar(100) NOT NULL,
  `product_qty` int NOT NULL DEFAULT '1',
  `product_image` varchar(255) NOT NULL,
  `product_code` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_code_2` (`product_code`),
  KEY `product_code` (`product_code`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `product_name`, `product_price`, `product_qty`, `product_image`, `product_code`) VALUES
(1, 'Apple iPhone X', '90000', 1, 'image/iphone_x.jpg', 'p1000'),
(2, 'Huawei 10 Pro', '75000', 1, 'image/huawei_mate10_pro.jpg', 'p1001'),
(3, 'LG v30', '65000', 1, 'image/lg_v30.jpg', 'p1002'),
(4, 'MI Note 5 Pro', '15000', 1, 'image/mi_note_5_pro.jpg', 'p1003'),
(5, 'Nokia 7 Plus', '25000', 1, 'image/nokia_7_plus.jpg', 'p1004'),
(6, 'One Plus 6', '35000', 1, 'image/one_plus_6.jpg', 'p1005'),
(7, 'Zenfone Max Pro', '15000', 1, 'image/zenfone_m1.jpg', 'p1006'),
(9, 'Samsung A50', '25000', 1, 'image/samsung_a50.jpg', 'p1007');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

DROP TABLE IF EXISTS `tbl_category`;
CREATE TABLE IF NOT EXISTS `tbl_category` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `img` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `od` int NOT NULL,
  `name_link` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`id`, `name`, `img`, `od`, `name_link`, `status`) VALUES
(1, 'Toy & Kid', '1700327311.webp', 1, 'namd_link', 1),
(2, 'Fashion', '1702535382.png', 2, 'namd_link', 1),
(3, 'Computer', '1700327443.jpg', 3, 'namd_link', 1),
(4, 'Phone', '1700327519.jpg', 4, 'namd_link', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product`
--

DROP TABLE IF EXISTS `tbl_product`;
CREATE TABLE IF NOT EXISTS `tbl_product` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` float NOT NULL,
  `dis` float NOT NULL,
  `price_dis` float NOT NULL,
  `img` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slide_id` int NOT NULL,
  `cate_id` int NOT NULL,
  `sub_id` int NOT NULL,
  `od` int NOT NULL,
  `name_link` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `uid` int NOT NULL,
  `des` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `click` int NOT NULL,
  `status` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_product`
--

INSERT INTO `tbl_product` (`id`, `name`, `price`, `dis`, `price_dis`, `img`, `slide_id`, `cate_id`, `sub_id`, `od`, `name_link`, `uid`, `des`, `click`, `status`) VALUES
(1, 'Toy', 25, 1, 24, '1700555582.webp 1700555587.webp 1700555591.webp 1700555620.jpg', 1, 1, 3, 1, 'namd_link', 0, 'toy', 0, 1),
(2, 'iron man', 242, 2, 245, '1700555709.jpg 1700555714.jpg 1700555717.jpg 1700555722.jpg', 1, 2, 5, 2, 'namd_link', 0, 'shrit', 0, 1),
(3, 'MSI', 780, 70, 710, '1700555803.jpg 1700555808.jpg 1700555812.webp 1700555817.webp', 3, 3, 7, 3, 'namd_link', 0, 'msi', 0, 1),
(4, 'Asus', 790, 20, 770, '1700758738.webp 1700556096.webp 1700556100.jpg', 3, 3, 7, 4, 'namd_link', 0, 'asus', 0, 1),
(5, 'samsung', 4245, 24, 2421, '1700556206.jpg 1700556209.jpg 1700557637.webp', 4, 4, 11, 5, 'namd_link', 0, 'samsung', 0, 1),
(6, 'asus-phone', 350, 20, 340, '1700556904.jpg 1700556908.jpg 1700556915.webp 1700559545.png', 3, 4, 15, 6, 'namd_link', 0, 'asus', 0, 1),
(7, 'Oppo Find N2 Flip 512GB, 16GB RAM', 500, 0, 500, '1700759022.webp 1700759028.jpg 1700759032.jpg', 4, 4, 12, 7, 'namd_link', 0, 'Oppo Find N2 Flip 512GB, 16GB RAM', 0, 1),
(8, 'Realme C53 with 108MP camera', 396, 0, 396, '1700759274.jpg 1700759279.webp 1700759284.webp', 4, 4, 14, 8, 'namd_link', 0, 'Realme C53 with 108MP camera', 0, 1),
(9, 'HP Pavilion 15.6\" FHD Laptop', 529, 0, 529, '1700759446.jpg 1700759451.jpg 1700759455.jpg', 4, 3, 7, 9, 'namd_link', 0, 'HP Pavilion 15.6\" FHD Laptop', 0, 1),
(10, 'Dell G15 5520 15.6 Inch Gaming Laptop', 1037, 0, 1037, '1700759603.jpg 1700759612.jpg 1700759622.jpg', 1, 3, 7, 10, 'namd_link', 0, 'Dell G15 5520 15.6 Inch Gaming Laptop - FHD 120Hz Display', 0, 1),
(11, 'FLUESTON LCD Writing Tablet', 15, 0, 15, '1700817847.jpg 1700817851.jpg 1700817854.jpg', 4, 1, 3, 11, 'namd_link', 0, 'FLUESTON LCD Writing Tablet', 0, 1),
(12, 'Goopow Kids Camera Toys', 30, 0, 30, '1700817978.webp 1700817981.jpg 1700817984.jpg', 4, 1, 3, 12, 'namd_link', 0, 'Goopow Kids Camera Toys for 3-8 Year Old Boys', 0, 1),
(13, 'Little Girls Play', 20, 0, 20, '1700818077.webp 1700818081.jpg 1700818086.jpg', 4, 1, 2, 13, 'namd_link', 0, 'Little Girls Play Purse and Pretend Makeup Kit- 49PCS', 0, 1),
(14, 'Hoarosall Drawing Projector', 39, 0, 39, '1700818205.jpg 1700818212.jpg 1700818216.jpg 1700818219.jpg', 1, 1, 2, 14, 'namd_link', 0, 'Hoarosall Drawing Projector,Arts and Crafts for Kids,Include Drawing Board with Music', 0, 1),
(15, 'FDJ Remote Control Car', 20, 0, 20, '1700818327.webp 1700818332.jpg 1700818338.jpg 1700818359.jpg', 1, 1, 1, 15, 'namd_link', 0, 'FDJ Remote Control Car - Transform , One Button Deformation to Robot with Flashing Light', 0, 1),
(16, 'Over The Door Basketball', 26, 0, 26, '1700818467.webp 1700818472.jpg 1700818495.jpg 1700818500.jpg', 1, 1, 1, 16, 'namd_link', 0, 'Over The Door Basketball Hoop Indoor - Mini Basketball Hoop', 0, 1),
(17, 'LecGee Men Summer', 34, 0, 34, '1700818977.jpg 1700818980.jpg 1700818984.jpg 1700819039.jpg', 1, 2, 5, 17, 'namd_link', 0, 'LecGee Men Summer Casual Short Sets Contrast Short Sleeve Button Down Shirt and Shorts Set 2 Piece Outfits Tracksuit', 0, 1),
(18, 'COOFANDY Men\'s', 34, 0, 34, '1700819288.jpg', 1, 2, 5, 18, 'namd_link', 0, 'fsf', 0, 1),
(19, 'COOFANDY Men\'s Corduroy', 28, 0, 28, '1700819472.jpg', 2, 2, 5, 19, 'namd_link', 0, 'wfwf', 0, 1),
(20, 'Samady Lok', 39, 0, 39, '1700819830.jpg', 3, 2, 5, 20, 'namd_link', 0, '', 0, 1),
(21, 'Wireless Gaming Keyboard and Mouse', 55, 0, 55, '1701480810.jpg 1701480815.jpg 1701480819.jpg 1701480824.jpg', 1, 3, 9, 21, 'namd_link', 0, 'RedThunder K10 Wireless Gaming Keyboard and Mouse', 0, 1),
(22, 'Monitor 1080p R1500 98% sRGB', 89, 0, 89, '1701481467.jpg 1701481471.jpg 1701481475.jpg', 1, 3, 9, 22, 'namd_link', 0, 'Sceptre Curved 24-inch Gaming Monitor 1080p R1500 98% sRGB HDMI x2 VGA Build-in Speakers, VESA Wall Mount Machine Black (C248W-1920RN Series)', 0, 1),
(23, 'Dell OptiPlex Computer Desktop PC', 232, 0, 232, '1701483194.jpg 1701483199.jpg 1701483203.jpg 1701483207.jpg', 1, 3, 8, 23, 'namd_link', 0, 'Dell OptiPlex Computer Desktop PC, Intel Core i5 3rd Gen 3.2 GHz, 16GB RAM, 2TB HDD, New 22 Inch LED Monitor, RGB Keyboard and Mouse, WiFi, Windows 10 Pro', 0, 1),
(24, 'BEASTCOM Q3 Essential Gaming', 589, 0, 589, '1701483316.jpg 1701483325.jpg 1701483332.jpg 1701483337.jpg', 1, 3, 8, 24, 'namd_link', 0, 'BEASTCOM Q3 Essential Gaming, 8 Threads Gaming PC, AMD Ryzen 5 4X 4.20GHz, 4K Vega 11 Core Graphics, 16GB RAM, 512GB SSD, HDMI, USB 3.2, WiFi, Windows 11 Pro', 0, 1),
(25, 'YEYIAN Kunai X21 Gaming PC Computer', 899, 0, 899, '1701483656.jpg 1701483661.jpg 1701483665.jpg 1701483670.jpg', 1, 3, 8, 25, 'namd_link', 0, 'YEYIAN Kunai X21 Gaming PC Computer, Intel 12th Gen Alder Lake i5-12600K 10-Core 3.7GHz, GeForce RTX 3060 12GB GDDR6, 1TB NVMe Gen 4 SSD, 16GB DDR4 3600MHz, 240mm AIO, WiFi 6, BT 5.2', 0, 1),
(26, 'Skytech Gaming Chronos Gaming PC Desktop', 1609, 0, 1609, '1701483891.jpg 1701483896.jpg 1701483901.jpg 1701483905.jpg', 1, 3, 8, 26, 'namd_link', 0, 'Skytech Gaming Chronos Gaming PC Desktop – Intel Core i7 13700K 3.4 GHz, NVIDIA RTX 4070, 1TB NVME SSD, 32GB DDR5 RAM RGB, 750W Gold PSU, 360mm AIO, 11AC Wi-Fi, Windows 11 Home 64-bit,Black', 0, 1),
(27, 'Dell PC Desktop Computer Gold', 139, 0, 139, '1701484055.jpg 1701484042.jpg 1701484050.jpg 1701484061.jpg', 1, 3, 8, 27, 'namd_link', 0, 'Dell PC Desktop Computer Gold Treasure Box, Intel Quad Core i5 up to 3.60GHz, 512GB SSD, 16GB Memory, WiFi & Bluetooth, Keyboard & Mouse, DVD, Windows 10 Pro 64-bit (Renewed)', 0, 1),
(28, 'Dell OptiPlex 7060 Micro PC Mini Computers', 349, 0, 349, '1701484235.jpg 1701484240.jpg 1701484245.jpg 1701484250.jpg', 1, 3, 8, 28, 'namd_link', 0, 'Dell OptiPlex 7060 Micro PC Mini Computers,i5-8600T Up to 3.7GHz,16GB Ram New 1TB M.2 NVMe SSD,Built-in WiFi 6 Bluetooth 5.2,Refurbished Desktop,Windows 10 Pro (Renewed)', 0, 1),
(29, 'AMD Ryzen 9 5900X 12-core', 288, 0, 288, '1701486117.jpg 1701486122.jpg 1701486127.jpg', 1, 3, 9, 29, 'namd_link', 0, 'AMD Ryzen 9 5900X 12-core, 24-Thread Unlocked Desktop Processor', 0, 1),
(30, 'AICHESON Laptop Cooling Pad', 21, 0, 21, '1701486395.jpg 1701486400.jpg 1701486404.jpg 1701486409.jpg', 1, 3, 9, 30, 'namd_link', 0, 'AICHESON Laptop Cooling Pad for 15.6 to 17.3 Inches PC Notebooks, 5 Fans Computer Cooler Stands with Purple Lights Desk Chiller Mat, S035', 0, 1),
(31, 'HEARTNICE Womens Hooded Fleece Robe', 31, 0, 31, '1701486694.jpg 1701486699.jpg 1701486705.jpg 1701486712.jpg', 1, 2, 4, 31, 'namd_link', 0, 'HEARTNICE Womens Hooded Fleece Robe, Soft Plush Bathrobe for Womens, Fluffy Cute Long House Coat', 0, 1),
(32, 'Babyroom Girls Pajamas Matching Doll', 28, 0, 28, '1701486918.jpg 1701486922.jpg 1701486926.jpg 1701486930.jpg', 1, 2, 6, 32, 'namd_link', 0, 'Babyroom Girls Pajamas Matching Doll Pjs Toddler Kids Cotton Sleepwear Christmas Clothes', 0, 1),
(33, 'Play Tailor Doll and Girl', 16, 0, 16, '1701487045.jpg 1701487050.jpg 1701487054.jpg 1701487061.jpg', 1, 2, 6, 33, 'namd_link', 0, 'Play Tailor Doll and Girl Matching Nightgown Unicorn Outfit Pajamas Night Dress for Girls and 18\" Dolls Clothes', 0, 1),
(34, 'Marvel Avengers Spider-Man', 28, 0, 28, '1701487221.jpg 1701487229.jpg 1701487234.jpg 1701487239.jpg', 1, 2, 6, 34, 'namd_link', 0, 'Marvel Avengers Spider-Man Black Panther Miles Morales Boys 2-Piece Fleece Sets, Fleece Hoodie and Pants Bundle Set for Boys\r\n', 0, 1),
(35, 'Nintendo Super Mario', 24, 0, 24, '1701487324.jpg 1701487332.jpg 1701487337.jpg 1701487342.jpg', 1, 2, 6, 35, 'namd_link', 0, 'Nintendo Super Mario Video Game 2-Piece Set, Boys Long Sleeve T-Shirt & Jogger Pants 2-Pack Bundle Set for Kids and Toddlers', 0, 1),
(36, 'Hoodie Jacket for Women', 35, 0, 35, '1701487435.jpg 1701487441.jpg 1701487449.jpg 1701487456.jpg', 1, 2, 4, 36, 'namd_link', 0, 'DOUBLJU Lightweight Thin Zip-Up Hoodie Jacket for Women with Plus Size', 0, 1),
(37, 'MANGOPOP Women\'s', 26, 0, 26, '1701488621.jpg 1701488625.jpg 1701488630.jpg', 1, 2, 4, 37, 'namd_link', 0, 'MANGOPOP Women\'s Square Neck Long Sleeve Tops Bodysuit', 0, 1),
(38, 'vivo V27 5G', 459, 0, 459, '1701492148.png 1701492153.png', 4, 4, 13, 38, 'namd_link', 0, 'egeg', 0, 1),
(39, 'iPhone 15 Pro', 999, 0, 999, '1701497458.png 1701497465.png 1701497471.jpg 1701497476.png', 1, 4, 10, 39, 'namd_link', 0, 'egegeg', 0, 1),
(40, 'iPhone 14 Pro', 859, 0, 859, '1701497509.png 1701497514.png 1701497520.png 1701497529.png', 2, 4, 10, 40, 'namd_link', 0, 'sdbbn', 0, 1),
(41, 'Saloogoe Sweatshirts for Women', 27, 0, 27, '1701497632.jpg 1701497638.jpg 1701497644.jpg 1701497649.jpg', 2, 2, 4, 41, 'namd_link', 0, 'wrwehdh', 0, 1),
(42, 'Disney Minnie Mouse Mickey Mouse', 25, 0, 25, '1701497722.jpg 1701497728.jpg 1701497733.jpg 1701497738.jpg', 2, 2, 6, 42, 'namd_link', 0, 'dvdbfb', 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_slide`
--

DROP TABLE IF EXISTS `tbl_slide`;
CREATE TABLE IF NOT EXISTS `tbl_slide` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `img` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `od` int NOT NULL,
  `name_link` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_slide`
--

INSERT INTO `tbl_slide` (`id`, `name`, `img`, `od`, `name_link`, `status`) VALUES
(1, 'SHOP NOW', '1701623547.jpeg', 6, 'namd_link', 1),
(2, 'STREET STYLE', '1701624354.jpg', 3, 'namd_link', 1),
(3, 'GETUP 70%', '1702535025.png', 2, 'namd_link', 1),
(4, 'New Product', '1701622696.jpg', 1, 'namd_link', 1),
(5, 'Black Friday', '1701623944.jpeg', 4, 'namd_link', 1),
(6, 'Sale 50%Off', '1701624409.jpg', 5, 'namd_link', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sub_cate`
--

DROP TABLE IF EXISTS `tbl_sub_cate`;
CREATE TABLE IF NOT EXISTS `tbl_sub_cate` (
  `id` int NOT NULL AUTO_INCREMENT,
  `cate_id` int NOT NULL,
  `name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `img` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `od` int NOT NULL,
  `name_link` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_sub_cate`
--

INSERT INTO `tbl_sub_cate` (`id`, `cate_id`, `name`, `img`, `od`, `name_link`, `status`) VALUES
(1, 1, 'Boy', '', 1, 'namd_link', 1),
(2, 1, 'Girl', '', 2, 'namd_link', 1),
(3, 1, 'Toy', '', 3, 'namd_link', 1),
(4, 2, 'Women', '', 4, 'namd_link', 1),
(5, 2, 'Man', '', 5, 'namd_link', 1),
(6, 2, 'Kid', '', 6, 'namd_link', 1),
(7, 3, 'Laptop', '', 7, 'namd_link', 1),
(8, 3, 'Desktop', '', 8, 'namd_link', 1),
(9, 3, 'Accessories', '', 9, 'namd_link', 1),
(10, 4, 'Apple', '1700328658.png', 10, 'namd_link', 1),
(11, 4, 'Samsung', '1700328638.webp', 11, 'namd_link', 1),
(12, 4, 'Oppo', '1700328626.png', 12, 'namd_link', 1),
(13, 4, 'Vivo', '1700328610.jpg', 13, 'namd_link', 1),
(14, 4, 'Realme', '1700328601.png', 14, 'namd_link', 1),
(15, 4, 'Asus', '1700492479.png', 15, 'namd_link', 1),
(16, 3, 'HP', '1702535360.jpg', 16, 'namd_link', 2);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
