-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 26, 2025 at 07:38 AM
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
-- Database: `cinefeel`
--

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `favorite_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `movie_id` int(11) NOT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `favorites`
--

INSERT INTO `favorites` (`favorite_id`, `user_id`, `movie_id`, `added_at`) VALUES
(18, 1, 7, '2025-08-10 03:46:18');

-- --------------------------------------------------------

--
-- Table structure for table `genres`
--

CREATE TABLE `genres` (
  `genre_id` int(11) NOT NULL,
  `genre_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `genres`
--

INSERT INTO `genres` (`genre_id`, `genre_name`) VALUES
(38, 'Action'),
(39, 'Comedy'),
(45, 'Documentary'),
(40, 'Drama'),
(44, 'Fantasy'),
(1, 'Horror'),
(45, 'Mystery'),
(42, 'Romance'),
(41, 'Sci-Fi'),
(43, 'Thriller');

-- --------------------------------------------------------

--
-- Table structure for table `moods`
--

CREATE TABLE `moods` (
  `mood_id` int(11) NOT NULL,
  `mood_name` varchar(50) NOT NULL,
  `mapped_genre` varchar(50) NOT NULL,
  `emoji` varchar(10) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `moods`
--

INSERT INTO `moods` (`mood_id`, `mood_name`, `mapped_genre`, `emoji`, `description`) VALUES
(1, 'Happy', 'Comedy', '😊', 'Light-hearted and fun movies'),
(2, 'Sad', 'Drama', '😢', 'Emotional and touching stories'),
(3, 'Excited', 'Action', '🤩', 'High-energy thrillers'),
(4, 'Calming', 'Documentary', '😌', 'Peaceful and informative films'),
(5, 'Romantic', 'Romance', '🥰', 'Love stories and romantic comedies'),
(6, 'Scared', 'Horror', '😱', 'Spooky and thrilling movies'),
(14, 'Curious', 'Mystery', '🤔', 'An unsolved question and the attempt to answer it.');

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `movie_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `mood_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `poster_url` varchar(255) DEFAULT NULL,
  `trailer_link` varchar(255) DEFAULT NULL,
  `release_year` int(11) DEFAULT NULL,
  `duration` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`movie_id`, `title`, `mood_id`, `description`, `poster_url`, `trailer_link`, `release_year`, `duration`) VALUES
(7, 'The Lunchbox', 4, 'An Indian film where a mistaken delivery in Mumbai&#039;s famous lunchbox system leads to an unusual friendship between a lonely housewife and an older man on the verge of retirement. It&#039;s a beautiful exploration of connection and longing.', 'https://th.bing.com/th/id/OIP.7WxVVRvm0MHjxZ4R8YXE3wHaLH?w=122&amp;h=183&amp;c=7&amp;r=0&amp;o=7&amp;dpr=1.3&amp;pid=1.7&amp;rm=3', 'https://www.youtube.com/watch?v=sK3R0rvnlPs', 2013, '1hr 73min'),
(9, 'In the Mood for Love', 5, 'Set in 1960s Hong Kong, this film explores the lives of two neighbors who bond over the infidelity of their respective spouses. Their growing affection for each other is portrayed with exquisite restraint and visual poetry.', 'https://tse3.mm.bing.net/th/id/OIP._xlnShg9nlGEt65AxJbIcgHaJ2?rs=1&amp;pid=ImgDetMain&amp;o=7&amp;rm=3', 'https://www.youtube.com/watch?v=m8GuedsQnWQ', 2000, '1hr 63min'),
(10, 'Call Me by Your Name?', 4, 'It’s the summer of 1983 in the north of Italy, and Elio Perlman (Timothée Chalamet), a precocious 17- year-old American-Italian boy, spends his days in his family’s 17th century villa transcribing and playing classical music, reading, and flirting with his friend Marzia (Esther Garrel).\r\nElio enjoys a close relationship with his father (Michael Stuhlbarg), an eminent professor specializing in Greco-Roman culture, and his mother Annella (Amira Casar), a translator, who favor him with the fruits of high culture in a setting that overflows with natural delights. While Elio’s sophistication and intellectual gifts suggest he is already a fully-fledged adult, there is much that yet remains innocent and unformed about him, particularly about matters of the heart.\r\nOne day, Oliver (Armie Hammer), a charming American scholar working on his doctorate, arrives as the annual summer intern tasked with helping Elio’s father. Amid the sun-drenched\r\nsplendor of the setting, Elio and Oliver discover the heady beauty of awakening desire over the course of a summer that will alter their lives forever', 'https://image.tmdb.org/t/p/original/tcNniniS4rfqrLH0oORikJfnIwY.jpg', 'https://www.youtube.com/watch?v=Z9AYPxH5NTM', 2017, '2hr 2min'),
(12, 'Queen', 1, 'What happens when a simple, conservative Delhi girl gets dumped the day before her wedding? In the case of Rani, she uses the opportunity to go on her honeymoon anyway, setting off on a hilarious rollercoaster adventure through Paris and Amsterdam!', 'https://images.justwatch.com/poster/139213530/s718', 'https://www.youtube.com/watch?v=M_HP8xgXhBU', 2013, '2hr 43mn'),
(13, 'Sherlock Holmes', 14, 'The game is afoot for an eccentric detective who must use his brains and brawn to track down a nefarious nemesis with the help of his partner.', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS125VQdlr9k6BhIBtGXdJAyjoOlviGVrAXuQ&amp;amp;s', 'https://www.imdb.com/video/vi781780249/?playlistId=tt0988045&amp;amp;ref_=tt_ov_pr_ov_vi', 2009, '2hr 8min'),
(15, 'La La Land', 2, 'Dreamers chasing love and art in modern-day LA.', 'https://upload.wikimedia.org/wikipedia/en/a/ab/La_La_Land_%28film%29.png', 'https://www.youtube.com/watch?v=0pdqf4P9MB8', 2016, '128 min'),
(21, 'The Notebook', 4, 'Love tested across decades—timeless tears guaranteed.', 'https://upload.wikimedia.org/wikipedia/en/8/86/Posternotebook.jpg', 'https://www.youtube.com/watch?v=FC6biTjEyZw', 2004, '123 min'),
(23, 'Life Is Beautiful (La Vita è Bella)', 4, 'A father shields his family with humor amid wartime tragedy.', 'https://upload.wikimedia.org/wikipedia/en/7/7c/Vitaebella.jpg', 'https://www.youtube.com/watch?v=pAYEQP8gx3w', 1997, '116 min'),
(39, 'Pari', 5, 'A dark tale of supernatural events surrounding a mysterious woman.', 'https://tse3.mm.bing.net/th/id/OIP.Ua-FStc1SFMLRs7DVHDI_QHaKs?rs=1&amp;pid=ImgDetMain&amp;o=7&amp;rm=3', 'https://www.youtube.com/watch?v=9CXGuqIffMo', 2018, '124 min'),
(41, 'The Summer I Turned Pretty', 5, '', 'https://m.media-amazon.com/images/M/MV5BYjY0OWZkYjEtYzBmZC00NThhLWFjOGYtM2Q5NDA5MWJjZGVkXkEyXkFqcGc@._V1_.jpg', 'https://www.imdb.com/video/vi1207093273/?playlistId=tt14016500&amp;amp;ref_=tt_ov_pr_ov_vi', 2025, '45m');

-- --------------------------------------------------------

--
-- Table structure for table `movie_genres`
--

CREATE TABLE `movie_genres` (
  `movie_id` int(11) NOT NULL,
  `genre_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movie_genres`
--

INSERT INTO `movie_genres` (`movie_id`, `genre_id`) VALUES
(10, 40),
(39, 1),
(41, 42);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`favorite_id`),
  ADD UNIQUE KEY `unique_favorite` (`user_id`,`movie_id`),
  ADD KEY `movie_id` (`movie_id`);

--
-- Indexes for table `genres`
--
ALTER TABLE `genres`
  ADD PRIMARY KEY (`genre_id`),
  ADD UNIQUE KEY `genre_name` (`genre_name`);

--
-- Indexes for table `moods`
--
ALTER TABLE `moods`
  ADD PRIMARY KEY (`mood_id`);

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`movie_id`),
  ADD KEY `mood_id` (`mood_id`);

--
-- Indexes for table `movie_genres`
--
ALTER TABLE `movie_genres`
  ADD PRIMARY KEY (`movie_id`,`genre_id`),
  ADD KEY `genre_id` (`genre_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `favorite_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `genres`
--
ALTER TABLE `genres`
  MODIFY `genre_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `moods`
--
ALTER TABLE `moods`
  MODIFY `mood_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `movie_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`movie_id`) ON DELETE CASCADE;

--
-- Constraints for table `movies`
--
ALTER TABLE `movies`
  ADD CONSTRAINT `movies_ibfk_1` FOREIGN KEY (`mood_id`) REFERENCES `moods` (`mood_id`) ON DELETE SET NULL;

--
-- Constraints for table `movie_genres`
--
ALTER TABLE `movie_genres`
  ADD CONSTRAINT `movie_genres_ibfk_1` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`movie_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `movie_genres_ibfk_2` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`genre_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
