-- phpMyAdmin SQL Dump
-- version 4.9.5deb2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 17, 2023 at 02:21 PM
-- Server version: 8.0.31-0ubuntu0.20.04.2
-- PHP Version: 7.4.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `moodle`
--

-- --------------------------------------------------------

--
-- Table structure for table `mdl_user_info_field`
--

CREATE TABLE `mdl_user_info_field` (
  `id` bigint NOT NULL,
  `shortname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'shortname',
  `name` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `datatype` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `descriptionformat` tinyint NOT NULL DEFAULT '0',
  `categoryid` bigint NOT NULL DEFAULT '0',
  `sortorder` bigint NOT NULL DEFAULT '0',
  `required` tinyint NOT NULL DEFAULT '0',
  `locked` tinyint NOT NULL DEFAULT '0',
  `visible` smallint NOT NULL DEFAULT '0',
  `forceunique` tinyint NOT NULL DEFAULT '0',
  `signup` tinyint NOT NULL DEFAULT '0',
  `defaultdata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `defaultdataformat` tinyint NOT NULL DEFAULT '0',
  `param1` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `param2` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `param3` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `param4` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `param5` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Customisable user profile fields' ROW_FORMAT=COMPRESSED;

--
-- Dumping data for table `mdl_user_info_field`
--

INSERT INTO `mdl_user_info_field` (`id`, `shortname`, `name`, `datatype`, `description`, `descriptionformat`, `categoryid`, `sortorder`, `required`, `locked`, `visible`, `forceunique`, `signup`, `defaultdata`, `defaultdataformat`, `param1`, `param2`, `param3`, `param4`, `param5`) VALUES
(8, 'programmes_droit', 'Programmes doctoraux en Droit', 'menu', '', 1, 2, 4, 0, 0, 2, 0, 1, '', 0, 'Programme doctoral en Droit européen\nProgramme doctoral en Droit', NULL, NULL, NULL, NULL),
(9, 'programmes_gsem', 'Programmes doctoraux en Économie et Management', 'menu', '', 1, 2, 5, 0, 0, 2, 0, 0, '', 0, 'Programme doctoral en statistique et probabilité appliquées\nProgramme doctoral en comportement économique et recherche expérimentale\nProgramme doctoral en Economie\nProgramme doctoral en Econométrie\nProgramme doctoral en Finance\nProgramme doctoral en Statistiques\nProgramme doctoral en Systèmes d\'information\nProgramme doctoral en Management', NULL, NULL, NULL, NULL),
(10, 'programmes_lettres', 'Programmes doctoraux en Lettres', 'menu', '', 1, 2, 6, 0, 0, 2, 0, 1, '', 0, 'Etudes slaves\nProgramme doctoral en Littérature comparée\nProgramme doctoral en langue et littérature allemande\nProgramme doctoral en Langue et littérature anglaises\nProgramme doctoral d\'Italien\nProgramme doctoral de Littérature française\nProgramme doctoral en Sciences du langage\nProgramme doctoral de Philosophie\nProgramme doctoral d\'Histoire contemporaine\nProgramme doctoral Etudes sur le siècle des Lumières\nProgramme doctoral en Etudes médiévales\nProgramme doctoral en Sciences de l\'Antiquité\nProgramme doctoral en Histoire de l\'Art\nProgramme doctoral en Histoire et Sciences des religions\nProgramme doctoral en Anthropologie', NULL, NULL, NULL, NULL),
(11, 'programmes_medecine', 'Programmes doctoraux en Médecine', 'menu', '', 1, 2, 7, 0, 0, 2, 0, 1, '', 0, 'Immunologie\nProgramme doctoral en Santé globale\nEcole doctorale en Sciences de la vie\nDoctorat en Sciences biomédicales, option bioéthique\nDoctorat en Sciences biomédicales, option médecine légale\nDoctorat en Sciences médicales \"MD-PhD\"\nDoctorat en sciences biomédicales, mention éducation médicale', NULL, NULL, NULL, NULL),
(12, 'programmes_psychologie', 'Programmes doctoraux en Psychologie et Sciences de l\'Éducation', 'menu', '', 1, 2, 8, 0, 0, 2, 0, 1, '', 0, 'Programme doctoral en Sciences de l\'éducation\nEcole doctorale en Psychologie sociale\nProgramme doctoral romand en Psychologie\nLemanic Neuroscience Doctoral School', NULL, NULL, NULL, NULL),
(13, 'programmes_sciences', 'Programmes doctoraux en Sciences', 'menu', '', 1, 2, 9, 0, 0, 2, 0, 1, '', 0, 'Ecole doctorale en Sciences de la vie\nPrograme doctoral en Mathématiques\nProgramme doctoral en Informatique\nProgramme doctoral en Sciences pharmaceutiques\nProgramme doctoral en Ecologie et évolution\nProgramme doctoral en biologie moléculaire des plantes\nProgramme doctoral en Microbiologie\nStaromics\nProgramme doctoral en Sciences des minéraux\nProgramme doctoral en Processus de surface et paléobiosphère\nProgramme doctoral en Physique', NULL, NULL, NULL, NULL),
(14, 'programmes_sds', 'Programmes doctoraux en Sciences de la société', 'menu', '', 1, 2, 10, 0, 0, 2, 0, 1, '', 0, 'Programme doctoral en Etudes genres\nProgramme doctoral en Science Politique\nProgramme doctoral en Anthropologie\nProgramme doctoral en Géographie\nProgramme doctoral en Sociologie', NULL, NULL, NULL, NULL),
(15, 'programmes_theologie', 'Programmes doctoraux en Théologie', 'menu', '', 1, 2, 11, 0, 0, 2, 0, 1, '', 0, 'Programme doctoral en Théologie\nProgramme doctoral en Histoire et Sciences des religions', NULL, NULL, NULL, NULL),
(16, 'programmes_traduction', 'Programmes doctoraux en Traduction et Interprétation', 'menu', '', 1, 2, 12, 0, 0, 2, 0, 1, '', 0, '\nEcole doctorale Virtuelle', NULL, NULL, NULL, NULL),
(17, 'programmes_interfacultaire', 'Programmes doctoraux en Centres Interfacultaires', 'menu', '', 1, 2, 13, 0, 0, 2, 0, 1, '', 0, 'Centre interfacultaire en Sciences affectives\nGlobal Studies Institute', NULL, NULL, NULL, NULL),
(19, 'faculty', 'Faculté', 'conditional', '', 1, 2, 3, 0, 0, 2, 0, 0, 'Choisissez votre faculté', 0, 'Choisissez votre faculté\nSciences\nMédecine\nLettres\nDroit\nThéologie\nPsychologie et sciences de l\'éducation\nTraduction et interprétation\nÉconomie et management\nSciences de la société\nCentres et instituts ', NULL, NULL, '1', '[{\"option\":\"Choisissez votre faculté\",\"requiredfields\":[],\"hiddenfields\":[\"programmes_droit\",\"programmes_gsem\",\"programmes_lettres\",\"programmes_medecine\",\"programmes_psychologie\",\"programmes_sciences\",\"programmes_sds\",\"programmes_theologie\",\"programmes_traduction\",\"programmes_interfacultaire\"]},{\"option\":\"Sciences\",\"requiredfields\":[\"programmes_sciences\"],\"hiddenfields\":[\"programmes_droit\",\"programmes_gsem\",\"programmes_lettres\",\"programmes_medecine\",\"programmes_psychologie\",\"programmes_sds\",\"programmes_theologie\",\"programmes_traduction\",\"programmes_interfacultaire\"]},{\"option\":\"Médecine\",\"requiredfields\":[\"programmes_medecine\"],\"hiddenfields\":[\"programmes_droit\",\"programmes_gsem\",\"programmes_lettres\",\"programmes_psychologie\",\"programmes_sciences\",\"programmes_sds\",\"programmes_theologie\",\"programmes_traduction\",\"programmes_interfacultaire\"]},{\"option\":\"Lettres\",\"requiredfields\":[\"programmes_lettres\"],\"hiddenfields\":[\"programmes_droit\",\"programmes_gsem\",\"programmes_medecine\",\"programmes_psychologie\",\"programmes_sciences\",\"programmes_sds\",\"programmes_theologie\",\"programmes_traduction\",\"programmes_interfacultaire\"]},{\"option\":\"Droit\",\"requiredfields\":[\"programmes_droit\"],\"hiddenfields\":[\"programmes_gsem\",\"programmes_lettres\",\"programmes_medecine\",\"programmes_psychologie\",\"programmes_sciences\",\"programmes_sds\",\"programmes_theologie\",\"programmes_traduction\",\"programmes_interfacultaire\"]},{\"option\":\"Théologie\",\"requiredfields\":[\"programmes_theologie\"],\"hiddenfields\":[\"programmes_droit\",\"programmes_gsem\",\"programmes_lettres\",\"programmes_medecine\",\"programmes_psychologie\",\"programmes_sciences\",\"programmes_sds\",\"programmes_traduction\",\"programmes_interfacultaire\"]},{\"option\":\"Psychologie et sciences de l\'éducation\",\"requiredfields\":[\"programmes_psychologie\"],\"hiddenfields\":[\"programmes_droit\",\"programmes_gsem\",\"programmes_lettres\",\"programmes_medecine\",\"programmes_sciences\",\"programmes_sds\",\"programmes_theologie\",\"programmes_traduction\",\"programmes_interfacultaire\"]},{\"option\":\"Traduction et interprétation\",\"requiredfields\":[\"programmes_traduction\"],\"hiddenfields\":[\"programmes_droit\",\"programmes_gsem\",\"programmes_lettres\",\"programmes_medecine\",\"programmes_psychologie\",\"programmes_sciences\",\"programmes_sds\",\"programmes_theologie\",\"programmes_interfacultaire\"]},{\"option\":\"Économie et management\",\"requiredfields\":[\"programmes_gsem\"],\"hiddenfields\":[\"programmes_droit\",\"programmes_lettres\",\"programmes_medecine\",\"programmes_psychologie\",\"programmes_sciences\",\"programmes_sds\",\"programmes_theologie\",\"programmes_traduction\",\"programmes_interfacultaire\"]},{\"option\":\"Sciences de la société\",\"requiredfields\":[\"programmes_sds\"],\"hiddenfields\":[\"programmes_droit\",\"programmes_gsem\",\"programmes_lettres\",\"programmes_medecine\",\"programmes_psychologie\",\"programmes_sciences\",\"programmes_theologie\",\"programmes_traduction\",\"programmes_interfacultaire\"]},{\"option\":\"Centres et instituts \",\"requiredfields\":[\"programmes_interfacultaire\"],\"hiddenfields\":[\"programmes_droit\",\"programmes_gsem\",\"programmes_lettres\",\"programmes_medecine\",\"programmes_psychologie\",\"programmes_sciences\",\"programmes_sds\",\"programmes_theologie\",\"programmes_traduction\"]}]'),
(20, 'type', 'Type', 'conditional', '', 1, 2, 1, 1, 0, 2, 0, 0, '', 0, 'doctorants\nsuperviseur\nconseiller', NULL, NULL, '1', '[{\"option\":\"doctorants\",\"requiredfields\":[\"faculty\",\"admdate\"],\"hiddenfields\":[]},{\"option\":\"superviseur\",\"requiredfields\":[],\"hiddenfields\":[\"programmes_droit\",\"programmes_gsem\",\"programmes_lettres\",\"programmes_medecine\",\"programmes_psychologie\",\"programmes_sciences\",\"programmes_sds\",\"programmes_theologie\",\"programmes_traduction\",\"programmes_interfacultaire\",\"faculty\",\"admdate\"]},{\"option\":\"conseiller\",\"requiredfields\":[],\"hiddenfields\":[\"programmes_droit\",\"programmes_gsem\",\"programmes_lettres\",\"programmes_medecine\",\"programmes_psychologie\",\"programmes_sciences\",\"programmes_sds\",\"programmes_theologie\",\"programmes_traduction\",\"programmes_interfacultaire\",\"faculty\",\"admdate\"]}]'),
(21, 'admdate', 'Date d\'admission', 'datetime', '', 1, 2, 2, 1, 0, 2, 0, 1, '0', 0, '2015', '2050', NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `mdl_user_info_field`
--
ALTER TABLE `mdl_user_info_field`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `mdl_user_info_field`
--
ALTER TABLE `mdl_user_info_field`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
