-- Adminer 4.8.1 MySQL 10.6.22-MariaDB-0ubuntu0.22.04.1 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `sae203_evenements`;
CREATE TABLE `sae203_evenements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `date_evenement` datetime NOT NULL,
  `places_totales` int(11) NOT NULL,
  `places_reservees` int(11) DEFAULT 0,
  `image_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `sae203_evenements` (`id`, `nom`, `description`, `date_evenement`, `places_totales`, `places_reservees`, `image_url`) VALUES
(1,	'Atelier Peinture Abstraite',	'Exprimez-vous à travers la peinture abstraite.',	'2025-07-20 14:00:00',	30,	0,	'images/1.jpg'),
(2,	'Exposition Street Art',	'Découvrez les œuvres d’art urbain d’artistes locaux.',	'2025-07-22 10:00:00',	100,	0,	'images/2.jpg'),
(3,	'Soirée Croquis en Direct',	'Croquez des modèles vivants dans une ambiance conviviale.',	'2025-07-24 18:00:00',	30,	0,	'images/3.jpg'),
(4,	'Festival Sculpture Contemporaine',	'Sculptures innovantes en exposition libre.',	'2025-07-27 11:00:00',	150,	0,	'images/4.jpg'),
(5,	'Conférence Art et Intelligence Artificielle',	'Exploration des liens entre art et IA.',	'2025-07-30 16:00:00',	200,	0,	'images/5.jpg'),
(6,	'Projection Art Vidéo',	'Une sélection d’œuvres vidéos d’art contemporain.',	'2025-08-02 20:30:00',	100,	0,	'images/6.jpg'),
(7,	'Atelier Gravure',	'Initiez-vous à la technique de la gravure.',	'2025-08-05 14:30:00',	20,	0,	'images/7.jfif'),
(8,	'Installation Interactive',	'Une œuvre immersive mêlant lumière et son.',	'2025-08-08 19:00:00',	80,	0,	'images/8.jpg'),
(9,	'Balade Artistique',	'Visite guidée des œuvres publiques de la ville.',	'2025-08-10 10:00:00',	50,	0,	'images/9.jpg'),
(10,	'Atelier de Calligraphie',	'Apprenez l’art de la belle écriture.',	'2025-08-12 15:00:00',	25,	0,	'images/10.jpg'),
(11,	'Marché de l’Artisanat',	'Rencontrez des créateurs et découvrez leurs œuvres.',	'2025-08-14 09:00:00',	200,	0,	'images/11.jpg'),
(12,	'Expo Photo Noir et Blanc',	'Une rétrospective de photographies monochromes.',	'2025-08-17 13:00:00',	100,	0,	'images/12.jpg'),
(13,	'Soirée Peinture en Musique',	'Peignez librement sur fond musical live.',	'2025-08-20 18:00:00',	60,	0,	'images/13.jpg'),
(14,	'Atelier de Mosaïque',	'Créez votre propre œuvre en mosaïque.',	'2025-08-23 10:30:00',	30,	0,	'images/14.jfif'),
(15,	'Conférence Histoire de l’Art Moderne',	'Explorez les grands mouvements artistiques du 20e siècle.',	'2025-08-25 17:00:00',	150,	0,	'images/1747571313_15.png');

DROP TABLE IF EXISTS `sae203_reservations`;
CREATE TABLE `sae203_reservations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int(11) NOT NULL,
  `evenement_id` int(11) NOT NULL,
  `nb_places` int(11) NOT NULL,
  `date_reservation` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `utilisateur_id` (`utilisateur_id`),
  KEY `evenement_id` (`evenement_id`),
  CONSTRAINT `sae203_reservations_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `sae203_utilisateurs` (`id`),
  CONSTRAINT `sae203_reservations_ibfk_2` FOREIGN KEY (`evenement_id`) REFERENCES `sae203_evenements` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `sae203_utilisateurs`;
CREATE TABLE `sae203_utilisateurs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(50) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` enum('utilisateur','administrateur') NOT NULL,
  `date_inscription` timestamp NOT NULL DEFAULT current_timestamp(),
  `code_verif` int(11) DEFAULT NULL,
  `verifie` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `sae203_utilisateurs` (`id`, `email`, `mot_de_passe`, `role`, `date_inscription`, `code_verif`, `verifie`) VALUES
(10,	'pablo.picasso@gmail.fr',	'$2y$10$IrPLTFX2gifgHxJKyA8Nt.MBMnYbYA4OZmSolXZdvS1QoGCcaf1Oq',	'utilisateur',	'2025-05-05 11:18:52',	NULL,	0),
(11,	'claude.monet@gmail.fr',	'$2y$10$/rj8nsydnHgz.HXIgZioZ.5D60BoFNPf3mQOvfVlM/iC3N4fGhfaS',	'utilisateur',	'2025-05-05 11:19:02',	NULL,	0),
(12,	'vincent.vangogh@gmail.fr',	'$2y$10$Wn/2bTEoMDFZY19vXe1FQuAOs.ShJfKo8XfZ2L1VJyOkAa0Jfvio6',	'utilisateur',	'2025-05-05 11:19:24',	NULL,	0),
(13,	'piet.mondrian@gmail.com',	'$2y$10$aWDNye7OpdkH74zHh.urZ.0nYwppQrRGEYOAe5/SA86kJT5B3j/aK',	'utilisateur',	'2025-05-05 11:19:35',	NULL,	0),
(14,	'edvard.munch@gmail.com',	'$2y$10$bPuVaptHlrnnbeYBbN0Gfu9z3m6L0pr0W0.gv/DMMUeoU7bZZOqDu',	'utilisateur',	'2025-05-05 11:19:45',	NULL,	0),
(15,	'admin1@gmail.fr',	'$2y$10$HENhBGgIvrySjle4MjoVkeP3ovMU0rrsb4gbCVaFQmkLFkWrA9as2',	'administrateur',	'2025-05-05 11:19:59',	NULL,	0),
(16,	'admin2@gmail.fr',	'$2y$10$pVBUt0yNv2wupptzlof4EuyYvzn18BS/AUhVds1R8p/TdMV0xRJOe',	'administrateur',	'2025-05-05 11:20:06',	NULL,	0),
(19,	'morgan.cntt14@hotmail.com',	'$2y$10$CPYKz7lFQpmvTUxpSQAh7.YoQyNhSqOQWiUQ8IlvoaZv/Ig5yGDg.',	'utilisateur',	'2025-05-18 16:31:08',	254623,	1);

-- 2025-05-31 17:33:30
