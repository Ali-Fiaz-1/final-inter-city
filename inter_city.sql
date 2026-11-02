-- phpMyAdmin SQL Dump
-- version 3.4.5
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Jul 06, 2024 at 02:54 PM
-- Server version: 5.5.16
-- PHP Version: 5.3.8

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `inter_city`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE IF NOT EXISTS `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `email` varchar(211) NOT NULL,
  `password` varchar(212) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `password`) VALUES
(1, 'admin', 'admin@admin.com', '12345');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE IF NOT EXISTS `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `location` varchar(110) NOT NULL,
  `image` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `title`, `location`, `image`) VALUES
(4, 'Car', 'Lahore', 'banner2.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE IF NOT EXISTS `events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `fromm` varchar(32) NOT NULL,
  `too` varchar(32) NOT NULL,
  `fare` varchar(32) NOT NULL,
  `driver` varchar(32) NOT NULL,
  `category` varchar(120) NOT NULL,
  `image` varchar(120) NOT NULL,
  `seats` varchar(32) NOT NULL,
  `model` varchar(32) NOT NULL,
  `color` varchar(32) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=27 ;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `fromm`, `too`, `fare`, `driver`, `category`, `image`, `seats`, `model`, `color`) VALUES
(26, 'Honda', 'lahore', 'Multan', '1000', 'Ali', 'Car', 'car 3.jpg', '', '2024', 'white');

-- --------------------------------------------------------

--
-- Table structure for table `feed_back`
--

CREATE TABLE IF NOT EXISTS `feed_back` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(32) NOT NULL,
  `subject` varchar(32) NOT NULL,
  `msgs` text NOT NULL,
  `status` varchar(32) NOT NULL DEFAULT 'Pending',
  PRIMARY KEY (`id`),
  KEY `name` (`name`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `feed_back`
--

INSERT INTO `feed_back` (`id`, `name`, `subject`, `msgs`, `status`) VALUES
(1, 'Hassan', 'test', 'hhgj', 'Pending'),
(2, 'Hassan', 'test', 'hh', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE IF NOT EXISTS `items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `model` varchar(32) NOT NULL,
  `brand` varchar(32) NOT NULL,
  `manufactor` varchar(32) NOT NULL,
  `color` varchar(32) NOT NULL,
  `price` varchar(110) NOT NULL,
  `stock` varchar(32) NOT NULL,
  `category` varchar(120) NOT NULL,
  `image` varchar(120) NOT NULL,
  `fromm` varchar(32) NOT NULL,
  `too` varchar(32) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=26 ;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `title`, `model`, `brand`, `manufactor`, `color`, `price`, `stock`, `category`, `image`, `fromm`, `too`) VALUES
(25, 'Honda City Car', '2023', '', '', 'White', '5000', '', 'Car', 'desktop-wallpaper-car-rental.jpg', 'Lahore', '');

-- --------------------------------------------------------

--
-- Table structure for table `manufacturer`
--

CREATE TABLE IF NOT EXISTS `manufacturer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `email` varchar(202) NOT NULL,
  `password` varchar(250) NOT NULL,
  `mobile` varchar(212) NOT NULL,
  `city` varchar(213) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(32) NOT NULL,
  `mobile` varchar(32) NOT NULL,
  `city` varchar(32) NOT NULL,
  `service_name` varchar(32) NOT NULL,
  `payment` varchar(32) NOT NULL,
  `mechanic` varchar(32) NOT NULL,
  `card` varchar(32) NOT NULL,
  `order_date` date NOT NULL,
  `status` varchar(32) NOT NULL,
  `p_date` date NOT NULL,
  `r_date` date NOT NULL,
  `p_method` varchar(32) NOT NULL,
  `email` varchar(32) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `name`, `mobile`, `city`, `service_name`, `payment`, `mechanic`, `card`, `order_date`, `status`, `p_date`, `r_date`, `p_method`, `email`) VALUES
(1, 'Ahmed', '030554654', 'lahore', 'Honda', '1000', 'Ali', '654654', '0000-00-00', 'Confirm', '2024-07-05', '2024-07-05', 'Bank', 'Ahmad@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(32) NOT NULL,
  `mobile` varchar(32) NOT NULL,
  `city` varchar(32) NOT NULL,
  `email` varchar(32) NOT NULL,
  `password` varchar(32) NOT NULL,
  `role` varchar(32) NOT NULL,
  `status` varchar(32) NOT NULL DEFAULT 'Confirm',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `mobile`, `city`, `email`, `password`, `role`, `status`) VALUES
(1, 'Ali', '0334552346', 'lahore', 'ali@gmail.com', '12345', 'Driver', 'Confirm'),
(2, 'Ahmed', '034452667', 'Karacgi', 'Ahmad@gmail.com', '12345', 'Passenger', 'Confirm');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
