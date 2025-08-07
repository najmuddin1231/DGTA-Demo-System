-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 08, 2025 at 11:08 AM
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
-- Database: `dgtasystemdemo`
--

-- --------------------------------------------------------

--
-- Table structure for table `buletin`
--

CREATE TABLE `buletin` (
  `buletin_id` int(11) NOT NULL,
  `title` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `file_attachment` varchar(255) NOT NULL,
  `created_at` date DEFAULT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buletin`
--

INSERT INTO `buletin` (`buletin_id`, `title`, `message`, `file_attachment`, `created_at`, `user_id`) VALUES
(4, 'PENGAMBARAN UCAPAN HARI RAYA 2024', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent vel ultrices erat, ut feugiat diam. Praesent tellus est, placerat nec posuere quis, posuere ac elit. Integer id sapien at leo suscipit rutrum ultrices id diam. Aenean vitae lacus vitae neque ullamcorper mollis et quis augue. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla facilisi. Etiam accumsan lorem vitae gravida dictum. Ut commodo, ante non viverra elementum, risus nulla aliquam nunc, at pretium purus diam sed orci. Proin id sapien sit amet orci pellentesque tincidunt sed non erat.\r\n\r\nProin est augue, interdum eget vehicula lobortis, consectetur ullamcorper augue. Phasellus non magna euismod, ullamcorper ante eu, posuere nibh. In vel enim magna. Curabitur vel neque eleifend, condimentum lacus ut, tristique purus. Cras ac interdum ex. Quisque ornare vel purus eget sagittis. Vivamus leo nibh, viverra vel leo posuere, ultricies blandit odio. Quisque laoreet, lacus sit amet venenatis bibendum, tortor purus maximus ligula, tincidunt fermentum erat mauris varius enim. Nulla rhoncus velit id diam tempor dapibus. Nam velit tortor, placerat in lacus ut, feugiat porta tortor. Ut ac mollis tellus. In hac habitasse platea dictumst. Duis blandit nunc leo, et convallis sapien faucibus vitae.\r\n\r\nNam nisi justo, venenatis vitae turpis ut, suscipit fermentum nisi. Etiam in nunc enim. Vivamus ullamcorper ex elit, non lacinia nibh iaculis vel. Donec cursus, nunc id posuere auctor, orci libero fringilla lectus, nec vestibulum magna ipsum non nibh. Vestibulum tristique neque diam, nec imperdiet justo fermentum sit amet. Nunc ac ornare odio. Nulla sodales mi eget ligula viverra blandit. Nullam nisl arcu, condimentum vitae lacinia sed, faucibus in augue.', 'uploads/Najmuddin\'s Resume (new) (1) (1).pdf', NULL, 373295),
(5, 'Update baru pada portal DGTA', 'Maecenas tempus neque a auctor tincidunt. Etiam quis elementum felis. In et ante egestas, molestie elit et, convallis tellus. Orci varius natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Aenean imperdiet sapien ut augue consectetur cursus. Sed in malesuada quam. In vehicula lacinia dolor ut eleifend. Sed pharetra neque leo, sit amet consequat dui bibendum non. Nullam ultricies id tellus ut volutpat. Nam sem ipsum, varius at auctor id, vehicula vel nibh. Quisque porttitor, sem sodales tempor pellentesque, leo dui sagittis sem, ac ullamcorper orci ex in erat.\r\n\r\nNunc ac tempus mauris. Sed rutrum varius tortor vel bibendum. Sed ante mauris, sodales at laoreet vitae, tincidunt nec velit. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Maecenas viverra sodales risus, vel tempor diam tempor non. Nunc vel pulvinar lectus. Aliquam gravida faucibus velit, eu ultrices leo pretium scelerisque. Cras nisi tortor, viverra et nunc non, suscipit porta lectus. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam convallis, risus sit amet pellentesque vulputate, lorem nulla blandit tortor, mollis lobortis mi metus at quam. Integer massa sem, fermentum eget urna nec, ornare auctor nisi. Maecenas mauris justo, rhoncus vel suscipit ac, malesuada tempor arcu. Sed egestas aliquet nisl, eget hendrerit turpis sollicitudin et. Aenean suscipit elementum ligula, id semper neque vestibulum ac. Lorem ipsum dolor sit amet, consectetur adipiscing elit. In et accumsan tortor.', 'uploads/67d3b151b5dcb_Najmuddin_s_Resume__new___1___1_.pdf', NULL, 373295),
(8, 'Database malware infection', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent et volutpat quam. Aliquam sagittis eleifend gravida. Curabitur sit amet dolor nunc. Etiam egestas eget mauris id fringilla. Quisque mollis cursus hendrerit. Mauris dapibus fermentum leo, et semper dolor semper nec. Vestibulum est velit, auctor ac ipsum eget, ullamcorper rhoncus sapien.\r\n\r\nFusce feugiat elementum elit sit amet scelerisque. Ut et posuere dolor. Aliquam sed egestas lorem. Donec sagittis urna sed mauris vulputate, id convallis nulla maximus. Sed accumsan facilisis quam, eu auctor sem tempor vitae. Sed mauris est, consequat eget fringilla at, viverra ac erat. Phasellus orci urna, posuere sit amet massa at, sagittis ornare sem. Phasellus nec sapien metus. In iaculis arcu dui. Morbi semper massa eu suscipit sagittis.\r\n\r\nCras et semper massa. Morbi risus arcu, convallis ut augue et, aliquam tempor augue. Sed nec metus vel lorem egestas ornare. Mauris semper sit amet ligula a malesuada. Aliquam a risus ligula. Integer vestibulum tempus ultrices. Curabitur molestie neque nec nulla venenatis, eu eleifend tortor lobortis. Suspendisse vel dignissim orci.', 'uploads/67da5ac0ba780_database_diagram.png', '2025-03-19', 3005780),
(9, 'Leave application ', 'Praesent lacinia, ex aliquam tempus commodo, lectus lorem laoreet nulla, a feugiat leo mauris ut purus. Nam a mattis ipsum. Nulla vel feugiat leo, eget efficitur lacus. Ut sit amet tincidunt lacus. Mauris ut sollicitudin sem. Nullam a erat molestie, mattis metus eu, blandit dolor. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur nisl quam, maximus eu est ut, fermentum bibendum velit. Ut non tempus arcu. Praesent sodales elit ac imperdiet commodo. Nunc at sagittis urna. Suspendisse potenti. Nulla at tempor arcu. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam rhoncus ultricies dictum. Donec viverra quam ligula, nec suscipit felis commodo iaculis.\r\n\r\nPellentesque eget blandit nisl. In at viverra urna. Phasellus at enim tortor. Nullam ut suscipit elit. Cras quis eros velit. Vivamus massa libero, varius id bibendum congue, scelerisque sagittis dolor. Aliquam erat volutpat. Ut scelerisque posuere imperdiet. Maecenas eget accumsan nulla. Suspendisse sed arcu quis velit mattis consequat.', 'uploads/67da768f1ccdb_car-response.pdf', '2025-03-19', 373819),
(12, 'test form', 'wdadadawadawd', 'uploads/67db7a626eace_formal-instrument.pdf', '2025-03-20', 373819);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buletin`
--
ALTER TABLE `buletin`
  ADD PRIMARY KEY (`buletin_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buletin`
--
ALTER TABLE `buletin`
  MODIFY `buletin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `buletin`
--
ALTER TABLE `buletin`
  ADD CONSTRAINT `buletin_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
