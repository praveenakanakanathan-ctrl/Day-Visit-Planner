SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `admin_id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`admin_id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


INSERT INTO `admin` (`admin_id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');



DROP TABLE IF EXISTS `category`;
CREATE TABLE IF NOT EXISTS `category` (
  `category_id` int NOT NULL AUTO_INCREMENT,
  `category_name` varchar(100) NOT NULL,
  PRIMARY KEY (`category_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;



INSERT INTO `category` (`category_id`, `category_name`) VALUES
(1, 'Heritage'),
(2, 'Nature'),
(3, 'Religious'),
(4, 'Cultural');



DROP TABLE IF EXISTS `plan_place`;
CREATE TABLE IF NOT EXISTS `plan_place` (
  `plan_place_id` int NOT NULL AUTO_INCREMENT,
  `plan_id` int NOT NULL,
  `place_id` int NOT NULL,
  PRIMARY KEY (`plan_place_id`),
  KEY `plan_id` (`plan_id`),
  KEY `place_id` (`place_id`)
) ENGINE=MyISAM AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;



INSERT INTO `plan_place` (`plan_place_id`, `plan_id`, `place_id`) VALUES
(1, 1, 6),
(2, 1, 1),
(3, 1, 7),
(4, 1, 8),
(5, 1, 9),
(25, 3, 8),
(24, 3, 5),
(23, 3, 3),
(22, 3, 4),
(21, 3, 10),
(20, 3, 2),
(19, 3, 7),
(18, 3, 9),
(17, 3, 6),
(16, 3, 1),
(26, 4, 2),
(27, 4, 6),
(28, 4, 1),
(29, 4, 7),
(30, 4, 9),
(31, 4, 10),
(32, 4, 8),
(33, 4, 3),
(34, 4, 5),
(35, 4, 4);



DROP TABLE IF EXISTS `tourist_place`;
CREATE TABLE IF NOT EXISTS `tourist_place` (
  `place_id` int NOT NULL AUTO_INCREMENT,
  `place_name` varchar(200) NOT NULL,
  `category_id` int NOT NULL,
  `description` text,
  `opening_times` varchar(300) DEFAULT NULL,
  `distance` decimal(5,2) NOT NULL,
  `map_location` varchar(500) DEFAULT NULL,
  `image` varchar(300) DEFAULT NULL,
  `travel_tips` text,
  PRIMARY KEY (`place_id`),
  KEY `category_id` (`category_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;



INSERT INTO `tourist_place` (`place_id`, `place_name`, `category_id`, `description`, `opening_times`, `distance`, `map_location`, `image`, `travel_tips`) VALUES
(1, 'Kilinochchi War Memorial', 1, 'A significant historical monument that commemorates the events of the civil conflict. The memorial stands as a powerful reminder of the past and draws visitors interested in understanding the history of the Northern region of Sri Lanka. It is one of the most visited heritage sites in Kilinochchi.', 'Open daily: 6:00 AM - 6:00 PM. Free entry.', 3.00, 'https://maps.google.com/?q=9.3972,80.3950', 'images/war_memorial.jpg', 'Visit in the early morning for a peaceful experience. Wear modest clothing as a sign of respect. Photography is permitted from designated areas only.'),
(2, 'Iranamadu Tank', 2, 'One of the largest reservoirs in the Kilinochchi district, offering stunning scenic views especially at sunrise and sunset. The tank supports local agriculture and is an important water source for the region. The surrounding landscape is ideal for nature walks and bird watching.', 'Open daily: 5:00 AM - 7:00 PM. Free entry.', 7.00, 'https://maps.google.com/?q=9.4300,80.3100', 'images/iranamadu_tank.jpg', 'Visit at sunrise or sunset for the best views and photography. Bring mosquito repellent. Avoid swimming in the tank. Best visited October to April.'),
(3, 'Elephant Pass War Memorial', 1, 'Located at the strategic Elephant Pass causeway, this heritage site marks one of the most historically significant military locations in Northern Sri Lanka. The site attracts history enthusiasts, researchers, and travellers passing through the A9 highway.', 'Open daily: 7:00 AM - 5:30 PM. Free entry.', 18.00, 'https://maps.google.com/?q=9.4700,80.4200', 'images/elephant_pass.jpg', 'Located along the main A9 highway - easy to combine with other stops. Visit in the early morning to avoid midday heat. Combine with a visit to the nearby National Salt Fields.'),
(4, 'National Salt Fields Elephant Pass', 2, 'A unique natural landscape where traditional salt production has been carried out for generations. The vast white salt flats create a visually striking contrast against the blue sky and surrounding lagoons. An excellent destination for photography and learning about local industry.', 'Open daily: 6:00 AM - 6:00 PM. Viewing is free; no entry into active production areas.', 20.00, 'https://maps.google.com/?q=9.4750,80.4100', 'images/salt_fields.jpg', 'Wear sunglasses as the salt flats reflect sunlight strongly. Best visited during the dry season (May to September) when production is active. Do not disturb ongoing salt production activities.'),
(5, 'Akkarayankulam Lake', 2, 'A tranquil and scenic lake surrounded by lush greenery, ideal for birdwatching, nature photography, and peaceful relaxation. The calm waters attract migratory birds during certain seasons. The area offers a serene escape from the town centre.', 'Open daily: 5:30 AM - 6:30 PM. Free entry.', 20.00, 'https://maps.google.com/?q=9.3500,80.2800', 'images/akkarayankulam.jpg', 'Bring binoculars for birdwatching. Best visited early morning when birds are most active. Remain on designated paths around the lake. Carry drinking water as no facilities are available nearby.'),
(6, 'Murukandy Pillayar Temple', 3, 'A beloved and historically significant Hindu temple dedicated to Lord Ganesha, situated along the A9 highway. The temple is a popular stop for travellers and devotees heading north. It holds deep spiritual significance and is known for the tradition of devotees breaking coconuts at the roadside.', 'Open daily: 5:00 AM - 12:00 PM and 4:00 PM - 8:00 PM.', 3.50, 'https://maps.google.com/?q=9.4050,80.3820', 'images/murukandy.jpg', 'Dress modestly - shoulders and knees must be covered. Remove footwear before entering the temple. Visit during early morning puja for a spiritual experience. Photography inside the inner sanctum may not be permitted.'),
(7, 'Kilinochchi Central Park (Green Park)', 2, 'A well-maintained local green park in the heart of Kilinochchi town, providing a relaxing green space for families, children, and visitors. The park features walking paths, seating areas, and greenery. It is a pleasant stop for a short rest between visits to other attractions.', 'Open daily: 6:00 AM - 8:00 PM. Free entry.', 6.10, 'https://maps.google.com/?q=9.3940,80.4010', 'images/green_park.jpg', 'Good for a short break during your day tour. Suitable for families with children. Evening hours are popular with local residents for walking and relaxing.'),
(8, 'Kilinochchi Pond', 2, 'A peaceful and scenic pond located within the town area, serving as a natural retreat for locals and visitors alike. The pond is surrounded by greenery and offers a calm environment ideal for relaxing walks and quiet reflection.', 'Open daily: 6:00 AM - 7:00 PM. Free entry.', 10.00, 'https://maps.google.com/?q=9.3910,80.4000', 'images/kilinochchi_pond.jpg', 'Best visited in the early morning or late afternoon. Great for photography and relaxation. Stay on the paths around the pond. Most pleasant during cooler months.'),
(9, 'Iranamadu Kanakampikai Amman Temple', 3, 'A prominent and highly revered Hindu temple situated near the Iranamadu tank. The temple is known for its colourful Dravidian architecture and draws large numbers of devotees, especially during major festival seasons. It is one of the most important religious sites in the Kilinochchi district.', 'Open daily: 5:30 AM - 12:00 PM and 4:00 PM - 8:30 PM.', 5.80, 'https://maps.google.com/?q=9.4280,80.3150', 'images/amman_temple.jpg', 'Visit during temple festivals for a vibrant cultural experience. Dress modestly and remove footwear at the entrance. Photography may be restricted inside the inner sanctum. Festival seasons draw large crowds so plan accordingly.'),
(10, 'Kokavil Army Memorial', 1, "A poignant and historically significant military memorial located in Northern Sri Lanka, commemorating soldiers who served during the conflict. The site offers a solemn and reflective experience and stands as a symbol of the region\'s complex recent history.", 'Open daily: 7:00 AM - 5:00 PM. Free entry.', 7.30, 'https://maps.google.com/?q=9.4500,80.3600', 'images/kokavil_memorial.jpg', 'Maintain silence and be respectful at the memorial. Wear modest attire. Best visited during morning hours. Photography is permitted in designated areas.');



DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


INSERT INTO `user` (`user_id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'Ajeesh', 'ajeesh@gmail.com', '$2y$10$IED6qtTa2BAP8T0wwDr83utE7ycHkaMiSm/utgTOTjCZ4YGAZnJKm', '2026-04-13 19:49:13'),
(2, 'kasun', 'kasun@gmail.com', '$2y$10$zlg1dYBjSBerfnqTqzYlzuJMllRQliGzFv9fNlmq6sMk74rBa5B5G', '2026-04-25 12:10:51'),
(3, 'vishva', 'vish@gmail.com', '$2y$10$t6Wj8ZBLmiX1VjOeQbAD8elR/CLfysC8PSF7mkHRKM/prBwb37IJG', '2026-04-25 15:39:35');



DROP TABLE IF EXISTS `visit_plan`;
CREATE TABLE IF NOT EXISTS `visit_plan` (
  `plan_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `plan_date` date DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`plan_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;



INSERT INTO `visit_plan` (`plan_id`, `user_id`, `plan_date`, `created_at`) VALUES
(1, 1, '2026-04-23', '2026-04-23 13:02:38'),
(2, 1, '2026-04-25', '2026-04-25 09:51:27'),
(3, 2, '2026-04-25', '2026-04-25 12:15:19'),
(4, 3, '2026-04-25', '2026-04-25 15:41:18');
COMMIT;

