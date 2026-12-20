-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2026 at 01:50 AM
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
-- Database: `horizon_voyages`
--

-- --------------------------------------------------------

--
-- Table structure for table `packs_voyage`
--

CREATE TABLE `packs_voyage` (
  `id` int(11) NOT NULL,
  `destination` varchar(100) NOT NULL,
  `pack` enum('Basic','Standard','Premium','Extra') NOT NULL,
  `prix` int(11) NOT NULL,
  `duree_jours` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `packs_voyage`
--

INSERT INTO `packs_voyage` (`id`, `destination`, `pack`, `prix`, `duree_jours`, `description`, `image`) VALUES
(1, 'Bali, Indonésie', 'Premium', 15000, 10, 'Rizières, temples et plages de rêve, avec villa privée.', 'images/bali.jpg'),
(2, 'Marrakech, Maroc', 'Basic', 2500, 3, 'Médina, souks et riads authentiques le temps d\'un week-end.', 'images/marrakech.jpg'),
(3, 'Kyoto, Japon', 'Premium', 22000, 14, 'Temples, geishas et jardins zen au cœur du vieux Japon.', 'images/kyoto.png'),
(4, 'Rome, Italie', 'Standard', 6500, 5, 'Colisée, Vatican et gastronomie italienne.', 'images/rome.png'),
(5, 'Cancún, Mexique', 'Extra', 18500, 8, 'Plages turquoise, all-inclusive et sites mayas.', 'images/cancun.png'),
(6, 'Istanbul, Turquie', 'Standard', 5800, 5, 'Mosquée Bleue, Grand Bazar et croisière sur le Bosphore.', 'images/istanbul.jpg'),
(7, 'Paris, France', 'Standard', 7200, 5, 'Tour Eiffel, Louvre et balade sur les bords de la Seine.', 'images/paris.jpg'),
(8, 'Dubaï, Émirats arabes unis', 'Premium', 16500, 7, 'Burj Khalifa, désert en 4x4 et shopping de luxe.', 'images/dubai.jpg'),
(9, 'Santorin, Grèce', 'Premium', 14000, 7, 'Villages blancs, couchers de soleil et plages volcaniques.', 'images/santorin.jpg'),
(10, 'Barcelone, Espagne', 'Standard', 6000, 4, 'Sagrada Família, parc Güell et tapas sur la Rambla.', 'images/barcelone.jpg'),
(11, 'Le Caire, Égypte', 'Standard', 7500, 6, 'Pyramides de Gizeh, musée égyptien et croisière sur le Nil.', 'images/lecaire.jpg'),
(12, 'Maldives', 'Extra', 25000, 8, 'Bungalow sur pilotis, snorkeling et eaux cristallines, tout inclus.', 'images/maldives.jpg'),
(13, 'New York, États-Unis', 'Premium', 19500, 7, 'Times Square, Central Park et Statue de la Liberté.', 'images/newyork.jpg'),
(14, 'Chefchaouen, Maroc', 'Basic', 1800, 2, 'La ville bleue, ruelles pittoresques et randonnée dans le Rif.', 'images/chefchaouen.jpg'),
(15, 'Essaouira, Maroc', 'Basic', 2200, 3, 'Remparts, port de pêche et plages ventées de l\'Atlantique.', 'images/essaouira.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `voyage_id` int(11) NOT NULL,
  `utilisateur_id` int(11) DEFAULT NULL,
  `nom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `objet` varchar(20) NOT NULL DEFAULT 'question',
  `message` text DEFAULT NULL,
  `date_reservation` timestamp NOT NULL DEFAULT current_timestamp(),
  `statut` enum('en_attente','traitee') NOT NULL DEFAULT 'en_attente',
  `reponse_admin` text DEFAULT NULL,
  `date_reponse` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `voyage_id`, `utilisateur_id`, `nom`, `email`, `objet`, `message`, `date_reservation`, `statut`, `reponse_admin`, `date_reponse`) VALUES
(4, 6, 4, 'ASSIL', 'assil@horizonvoyages.ma', 'commande', 'WESH KAYN REDUCTION ILA HNA DEUX PERSONE?', '2026-12-18 00:47:04', 'traitee', 'Bonjour,\r\nMerci beaucoup pour votre intérêt. Je comprends tout à fait votre demande, mais je regrette de ne pas pouvoir y donner suite : nous n’accordons pas de réduction pour deux personnes. Nous serons toutefois ravis de vous accueillir et de vous renseigner sur nos offres disponibles.\r\nBien à vous,', '2026-12-18 00:48:25');

-- --------------------------------------------------------

--
-- Table structure for table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` enum('membre','admin') NOT NULL DEFAULT 'membre',
  `date_inscription` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `email`, `mot_de_passe`, `role`, `date_inscription`) VALUES
(3, 'ADMIN1', 'admin@horizonvoyages.ma', '$2y$10$CfKXwtIM1fCyohTTxWA5HOAWYu0MtffaR3qWeCxZeL4xNaBTMH5wG', 'admin', '2026-12-18 00:40:20'),
(4, 'ASSIL', 'assil@horizonvoyages.ma', '$2y$10$W2Z7/Krl67uVmVtg9vzFueiMhBwhvYO/0vKnRUkxK0VmLNcdkihF.', 'membre', '2026-12-18 00:42:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `packs_voyage`
--
ALTER TABLE `packs_voyage`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `voyage_id` (`voyage_id`),
  ADD KEY `fk_reservations_utilisateur` (`utilisateur_id`);

--
-- Indexes for table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `packs_voyage`
--
ALTER TABLE `packs_voyage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `fk_reservations_utilisateur` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`),
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`voyage_id`) REFERENCES `packs_voyage` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
