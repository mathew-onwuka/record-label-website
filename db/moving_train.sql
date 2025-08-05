-- phpMyAdmin SQL Dump
-- version 3.5.1
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Jul 02, 2017 at 04:10 PM
-- Server version: 5.5.24-log
-- PHP Version: 5.4.3

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `moving_train`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE IF NOT EXISTS `admin` (
  `admin_id` int(4) NOT NULL AUTO_INCREMENT,
  `username` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL,
  PRIMARY KEY (`admin_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `username`, `password`) VALUES
(1, 'mtr', 'bankalert101');

-- --------------------------------------------------------

--
-- Table structure for table `artiste`
--

CREATE TABLE IF NOT EXISTS `artiste` (
  `artiste_id` tinyint(4) NOT NULL AUTO_INCREMENT,
  `artiste_name` varchar(20) NOT NULL,
  `artiste_profile` text NOT NULL,
  `artiste_profession` varchar(255) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  PRIMARY KEY (`artiste_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=11 ;

--
-- Dumping data for table `artiste`
--

INSERT INTO `artiste` (`artiste_id`, `artiste_name`, `artiste_profile`, `artiste_profession`, `image_path`) VALUES
(4, 'FARUK', 'Full Bio Coming soon...', 'Performing Artiste/Song Writer', 'img-uploads/faruk.JPG'),
(5, 'MOEC', 'Full Bio Coming soon...', 'Artiste/Entertainer', 'img-uploads/moec22.JPG'),
(6, 'LOUI V', 'Full Bio Coming soon...', 'Producer/Artiste/Entertainer', 'img-uploads/loui2.JPG'),
(7, 'DJ LIGHT', 'Full Bio Coming soon...', 'Label DJ/Promoter', 'img-uploads/dj-sweet.jpg'),
(8, 'LA BELLA', 'Full Bio Coming soon...', 'Singer/Song Writer', 'img-uploads/bella.jpg'),
(9, 'LUCI MONET', 'Full Bio Coming soon...', 'Singer/Performer/Song Writer', 'img-uploads/luci.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `comedy`
--

CREATE TABLE IF NOT EXISTS `comedy` (
  `comedy_id` tinyint(4) NOT NULL AUTO_INCREMENT,
  `comedy_title` varchar(255) NOT NULL,
  `comedy_body` text NOT NULL,
  `comedy_url` varchar(255) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `comedy_date` int(20) NOT NULL,
  PRIMARY KEY (`comedy_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE IF NOT EXISTS `events` (
  `event_id` tinyint(4) NOT NULL AUTO_INCREMENT,
  `event_title` varchar(255) NOT NULL,
  `event_body` text NOT NULL,
  `event_url` varchar(255) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `event_date` int(20) NOT NULL,
  PRIMARY KEY (`event_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=8 ;

-- --------------------------------------------------------

--
-- Table structure for table `music`
--

CREATE TABLE IF NOT EXISTS `music` (
  `music_id` tinyint(4) NOT NULL AUTO_INCREMENT,
  `music_title` varchar(255) NOT NULL,
  `music_body` text NOT NULL,
  `music_date` int(20) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `music_url` varchar(255) NOT NULL,
  `artiste_name` text NOT NULL,
  PRIMARY KEY (`music_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=14 ;

-- --------------------------------------------------------

--
-- Table structure for table `pictures`
--

CREATE TABLE IF NOT EXISTS `pictures` (
  `picture_id` tinyint(4) NOT NULL AUTO_INCREMENT,
  `picture_title` varchar(20) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `picture_date` bigint(20) NOT NULL,
  PRIMARY KEY (`picture_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=12 ;

-- --------------------------------------------------------

--
-- Table structure for table `video`
--

CREATE TABLE IF NOT EXISTS `video` (
  `video_id` tinyint(4) NOT NULL AUTO_INCREMENT,
  `video_title` varchar(20) NOT NULL,
  `video_body` text NOT NULL,
  `video_date` bigint(20) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `video_url` varchar(255) NOT NULL,
  `artiste_name` text NOT NULL,
  PRIMARY KEY (`video_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=11 ;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
