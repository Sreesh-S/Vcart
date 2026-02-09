-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 03, 2024 at 10:06 PM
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
-- Database: `bcamin`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `adminid` int(11) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`adminid`, `email`, `password`) VALUES
(1, 'ssreesh45@gmail.com', '12345');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact_number` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `landmark` varchar(255) NOT NULL,
  `delivery_time` varchar(50) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `name`, `email`, `contact_number`, `address`, `landmark`, `delivery_time`, `payment_method`, `total_amount`, `order_date`) VALUES
(1, 'sreesh', 'ssreesh45@gmail.com', '1546546515456', 'sdas\r\n', 'asdsa', '2:00pm-4:00pm', 'credit_card', 0.00, '2024-01-02 19:24:34'),
(2, 'sds', 'ssreesh45@gmail.com', '666656', 'aa', 'kjdajsajdgkasgdksabd', '2:00pm-4:00pm', 'credit_card', 0.00, '2024-01-02 19:25:04'),
(3, 'sds', 'ssreesh45@gmail.com', '666656', 'aa', 'kjdajsajdgkasgdksabd', '2:00pm-4:00pm', 'credit_card', 0.00, '2024-01-02 19:28:04'),
(4, 'sreesh', 'ssreesh45@gmail.com', '1546546515456', 'aa', 'xxx', '2:00pm', 'credit_card', 0.00, '2024-01-02 19:28:55'),
(5, 's', 'ssreesh45@gmail.com', '32562462642', 'aaa', 'xxx', '2:00pm', 'credit_card', 0.00, '2024-01-02 19:37:29'),
(6, 's', 'ssreesh45@gmail.com', '32562462642', 'aaa', 'xxx', '2:00pm', 'credit_card', 0.00, '2024-01-02 19:37:59');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `productid` int(11) NOT NULL,
  `image` varchar(100) NOT NULL,
  `title` varchar(100) NOT NULL,
  `sub` varchar(100) NOT NULL,
  `kg` varchar(100) NOT NULL,
  `price` varchar(100) NOT NULL,
  `type` varchar(100) NOT NULL,
  `dailyoff` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`productid`, `image`, `title`, `sub`, `kg`, `price`, `type`, `dailyoff`) VALUES
(1, 'tomato.jpg', 'Tomato', 'Fresh and juicy', '1kg', '90', 'veg', 'fresh'),
(2, 'ladyfinger.jpg', 'ladyfinger', 'Crisp and versatile', '1kg', '40', 'veg', 'fresh'),
(3, 'carrot.jpg', 'Carrot', 'Sweet and crunchy', '1kg', '60', 'veg', 'fresh'),
(4, 'Onion.jpg', 'Onion', 'Flavorful and aromatic', '1kg', '50', 'veg', ''),
(5, 'Cabage.jpg', 'Cabage', 'Crisp and refreshing', '1kg', '23.8', 'veg', 'fresh'),
(6, 'apple.jpg', 'Apple', 'Crisp and sweet', '1kg', '23.8', 'fruit', 'fresh'),
(7, 'pinapple.jpg', 'Pineapple', 'Juicy and tropical', '1kg', '23.8', 'fruit', 'fresh'),
(8, 'cauliflower.jpg', 'Cauliflower', 'Versatile cruciferous', '1kg', '23.8', 'veg', 'fresh'),
(9, 'garlic.jpg', 'Garlic', 'A kitchen essential', '1kg', '23.8', 'veg', ''),
(10, 'binjal.jpg', 'Brinjal', 'Versatile and savory', '1kg', '23.8', 'veg', 'fresh'),
(11, 'lemon.jpg', 'Lemon', 'Zesty and refreshing', '1kg', '23.8', 'veg', ''),
(12, 'potato.jpg', 'Potato', 'Zesty and refreshing', '1kg', '23.8', 'veg', ''),
(13, 'Mango.jpg', 'Manago', 'Exotic and luscious', '1kg', '23.8', 'fruit', ''),
(14, 'banana.jpg', 'Banana', 'sweet and convenient', '1kg', '23.8', 'fruit', 'fresh'),
(15, 'avocado.jpg', 'Avocado', 'Creamy, heart-healthy', '1kg', '100', 'fruit', ''),
(16, 'kiwi.jpg', 'Kiwi', 'Tangy, green fruit', '1kg', '100', 'fruit', ''),
(17, 'chikoo.jpg', 'Chikoo ', 'Sweet, caramel-flavored', '500g', '100', 'fruit', ''),
(18, 'chilly.jpg', 'Chilly', 'Versatile pepper', '250g', '100', 'veg', ''),
(19, 'corn.jpg', 'Corn', 'rich in fiber and nutrients.', '1kg', '60', 'null', ''),
(20, 'guava.jpg', 'Guava', 'Fragrant tropical fruit', '1kg', '50', 'fruit', ''),
(21, 'rambutan.jpg', 'Rambutan', 'Exotic fruit with sweet,juicy flesh.', '2kg', '100', 'fruit', 'fresh'),
(22, 'lichi.jpg', 'Litchi ', 'Translucent, floral fruit', '2kg', '100', 'fruit', ''),
(23, 'turnip.jpg', 'Turnip', 'Crisp, peppery ', '1kg', '100', 'veg', ''),
(24, 'beetroot.jpg', 'Beetroot', 'Vibrant, earthy', '1kg', '100', 'veg', ''),
(25, 'drylemon.jpg', 'Drylemon', '', '100g', '200', 'spice', ''),
(26, 'gingerpwd.jpg', 'Gingerpowder', '', '100g', '190', 'spice', ''),
(27, 'turmericpwd.jpg\r\n', 'Turmericpowder', '', '100g', '120', 'spice', ''),
(28, 'garammasala.jpg', 'Garammasala', '', '100g', '120', 'spice', ''),
(29, 'almond.jpg', 'Almond', '', '100g', '200', 'spice', ''),
(30, 'chillypwd.jpg', 'Chilly powder', '', '1kg', '220', 'spice', ''),
(33, 'walnut.jpg', 'Walnut', '', '1kg', '1200', 'spice', ''),
(34, 'almond.jpg', 'Almond', '', '1kg', '1100', 'dried', '');

-- --------------------------------------------------------

--
-- Table structure for table `signin`
--

CREATE TABLE `signin` (
  `userid` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phonenumber` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `cpassword` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `signin`
--

INSERT INTO `signin` (`userid`, `name`, `phonenumber`, `email`, `password`, `cpassword`) VALUES
(5, 'sreesh', 0, 'sreesh45@gmail.com', 'cvcvbbcvccccccccccccccc', ''),
(6, 'sreesh', 0, 'sreesh45@gmail.com', 'cvcvbbcvccccccccccccccc', ''),
(7, 'sreesh', 0, 'sreesh45@gmail.com', 'asasassasas', ''),
(8, 'sreesh', 0, 'sreesh45@gmail.com', 'sasasasasas', ''),
(9, 'sreesh', 0, 'sreesh45@gmail.com', 'ssss', ''),
(11, 'sreesh', 2147483647, 'sdfds@gmail.com', 'ssssss', 'ssssss'),
(12, 'sreesh', 123, 'asdfghj@gmail.com', '1234', '1234'),
(13, 'sivadas', 2147483647, 'sivadasckd@gmail.com', '5871', '5871'),
(14, 'a', 9, 'ssss@gmail.com', '111', '111'),
(15, '', 0, '', '', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`adminid`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`productid`);

--
-- Indexes for table `signin`
--
ALTER TABLE `signin`
  ADD PRIMARY KEY (`userid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `adminid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `productid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `signin`
--
ALTER TABLE `signin`
  MODIFY `userid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
