
-- phpMyAdmin SQL Dump
-- Host: localhost:3306
-- Generation Time: Nov 23, 2026 at 01:40 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `db_pwd_2611500024`;
USE `db_pwd_2611500024`;

CREATE TABLE `tbl_kontak_2611500024` (
  `id` int NOT NULL,
  `nama` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `semester` tinyint NOT NULL,
  `tanggal` date NOT NULL,
  `jenis_pesan` varchar(20) NOT NULL,
  `minat` varchar(50) NOT NULL,
  `prodi` varchar(2) NOT NULL,
  `pesan` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `tbl_kontak_2611500024`
(`id`, `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, `pesan`)
VALUES
(1, 'Army', 'army@example.com', 1, '2026-11-23', 'pertanyaan', 'HTML,CSS', 'TI', 'Halo, ini percobaan database Army'),
(2, 'Andi', 'andi@example.com', 2, '2026-11-23', 'pertanyaan', 'HTML, CSS', 'TI', 'Saya ingin belajar pemrograman web.');

ALTER TABLE `tbl_kontak_2611500024`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `tbl_kontak_2611500024`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

COMMIT;
