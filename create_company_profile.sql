USE e_recruitment;

CREATE TABLE IF NOT EXISTS `company_profile` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_name` varchar(200) NOT NULL,
  `tagline` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `logo_file` varchar(255) DEFAULT NULL,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `company_profile` (`id`, `company_name`, `tagline`, `description`, `email`, `phone`, `address`, `website`)
SELECT 1, 'Perusahaan Anda', 'Sistem Rekrutmen Online', 'Selamat datang di portal rekrutmen kami. Kami membuka kesempatan karier bagi talenta terbaik.', 'hr@perusahaan.com', '', '', ''
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `company_profile` WHERE `id` = 1);
