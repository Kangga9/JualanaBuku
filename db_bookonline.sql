/*
SQLyog Ultimate v12.4.3 (64 bit)
MySQL - 10.4.28-MariaDB : Database - bookonline
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`bookonline` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `bookonline`;

/*Table structure for table `tb_admin` */

DROP TABLE IF EXISTS `tb_admin`;

CREATE TABLE `tb_admin` (
  `id_admin` int(2) NOT NULL AUTO_INCREMENT,
  `nama_admin` varchar(30) DEFAULT NULL,
  `username` varchar(10) DEFAULT NULL,
  `password` varchar(25) DEFAULT NULL,
  `hak_akses` varchar(9) DEFAULT NULL,
  PRIMARY KEY (`id_admin`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tb_admin` */

insert  into `tb_admin`(`id_admin`,`nama_admin`,`username`,`password`,`hak_akses`) values 
(1,'kangga','kangga','kangga','Admin'),
(2,'Made Krisna Angga Wiryana','angga',' admin','Petugas'),
(3,'kangga','MINI',' admin','admin');

/*Table structure for table `tb_buku` */

DROP TABLE IF EXISTS `tb_buku`;

CREATE TABLE `tb_buku` (
  `id_buku` int(8) NOT NULL AUTO_INCREMENT,
  `nama_buku` varchar(25) DEFAULT NULL,
  `kategori_buku` varchar(10) DEFAULT NULL,
  `harga` int(9) DEFAULT NULL,
  `stok_buku` int(3) DEFAULT NULL,
  `id_admin` int(2) NOT NULL,
  `foto_buku` varchar(40) DEFAULT NULL,
  `deskripsi` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`id_buku`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tb_buku` */

insert  into `tb_buku`(`id_buku`,`nama_buku`,`kategori_buku`,`harga`,`stok_buku`,`id_admin`,`foto_buku`,`deskripsi`) values 
(9,'Master Of love','Novel',6000000,12,1,'buku08.jpg',NULL),
(10,'scars of love','Novel',38000000,4,1,'buku07.jpg',NULL),
(11,'made of love','Novel',3400000,12,1,'buku06.jpg',NULL),
(12,'angga jatuh cinta','Novel',5400000,2,1,'buku05.jpg',NULL),
(13,'besok senin','Novel',2300000,4,1,'buku04.jpg',NULL),
(14,'Uts Jaya','Novel',5400000,5,1,'buku03.jpg',NULL),
(15,'Uas Full Jaya','Novel',3400000,10,1,'buku03.jpg',NULL),
(16,'Cewek Selalu Benar','Novel',2300000,2000,1,'buku02.jpg',NULL),
(17,'Cara Mencari Kesalah Wani','Novel',2147483647,1,1,'buku01.jpg',NULL);

/*Table structure for table `tb_invoice` */

DROP TABLE IF EXISTS `tb_invoice`;

CREATE TABLE `tb_invoice` (
  `no_invoice` int(10) NOT NULL AUTO_INCREMENT,
  `nama_invoice` varchar(20) DEFAULT NULL,
  `id_pemesanan` int(8) DEFAULT NULL,
  `id_pelanggan` int(11) DEFAULT NULL,
  PRIMARY KEY (`no_invoice`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tb_invoice` */

insert  into `tb_invoice`(`no_invoice`,`nama_invoice`,`id_pemesanan`,`id_pelanggan`) values 
(7,'INV-20250119-1000',7,2),
(8,'INV-20250119-1001',8,2),
(9,'INV-20250119-1002',9,2),
(10,'INV-20250119-1003',10,4),
(11,'INV-20250119-1004',11,2),
(12,'INV-20250119-1005',12,2);

/*Table structure for table `tb_order` */

DROP TABLE IF EXISTS `tb_order`;

CREATE TABLE `tb_order` (
  `id_order` int(8) NOT NULL AUTO_INCREMENT,
  `id_buku` int(8) DEFAULT NULL,
  `id_pelanggan` int(8) DEFAULT NULL,
  `Jumlah_order` varchar(25) DEFAULT NULL,
  `id_pemesanan` int(10) DEFAULT NULL,
  PRIMARY KEY (`id_order`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tb_order` */

insert  into `tb_order`(`id_order`,`id_buku`,`id_pelanggan`,`Jumlah_order`,`id_pemesanan`) values 
(7,2,2,'1',7),
(8,1,2,'1',8),
(9,2,2,'1',8),
(10,2,2,'1',9),
(11,10,4,'1',10),
(12,9,2,'3',11),
(13,13,2,'1',11),
(14,11,2,'1',12);

/*Table structure for table `tb_pelanggan` */

DROP TABLE IF EXISTS `tb_pelanggan`;

CREATE TABLE `tb_pelanggan` (
  `id_pelanggan` int(10) NOT NULL AUTO_INCREMENT,
  `nama_pelanggan` varchar(25) DEFAULT NULL,
  `username` varchar(25) DEFAULT NULL,
  `password` varchar(25) DEFAULT NULL,
  `no_telp` varchar(13) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `email` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`id_pelanggan`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tb_pelanggan` */

insert  into `tb_pelanggan`(`id_pelanggan`,`nama_pelanggan`,`username`,`password`,`no_telp`,`alamat`,`email`) values 
(1,'Garox','Garox111','Garox111','0898988889888','MENYAIJUUHJHIHDIHQIHWDUHSAKDUh ihUHUHKUHDUWQSIAHDKQWU ','pandai@gmail.com'),
(2,'Made Krisna Angga Wiryana','kangga','kangga','0873817837187','dimana aja yaa',''),
(3,'Krisna Angga','Kangga','123','081765783','Jl. Kebo Iwa, Kec. Denpasar Barat, Kota Denpasar','kangga@gmail.com'),
(4,'Krisna Angga','Angga','1234','0894653827','Jl Kebo Iwa Gg 2 No 7','kangga@gmail.com'),
(5,'krisna angga','kangga','kangga','0888737878781','KANGGAAA','kau.r39852.kk@gmail.com'),
(6,'Krisna Cahaya Ditya','Krisna2903','krisna123','081236595164','br cari pada dusun nyambu','komangkrisnacahayaditya@gmail.');

/*Table structure for table `tb_pembayaran` */

DROP TABLE IF EXISTS `tb_pembayaran`;

CREATE TABLE `tb_pembayaran` (
  `id_pembayaran` int(8) NOT NULL AUTO_INCREMENT,
  `no_invoice` int(11) DEFAULT NULL,
  `total_pembayaran` varchar(50) DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `bukti_pembayaran` varchar(100) DEFAULT NULL,
  `tanggal_pembayaran` date DEFAULT NULL,
  `nama_penyetor` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_pembayaran`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tb_pembayaran` */

insert  into `tb_pembayaran`(`id_pembayaran`,`no_invoice`,`total_pembayaran`,`metode_pembayaran`,`bukti_pembayaran`,`tanggal_pembayaran`,`nama_penyetor`) values 
(4,7,'9000000','mandiri','202501191254549.png','2025-01-19','kangga'),
(5,10,'38000000','bni','202501191441161.png','2025-01-19','Angga'),
(6,11,'2030000','bca','20250119153333buku09.jpg','2025-01-19','krisna angga');

/*Table structure for table `tb_pemesanan` */

DROP TABLE IF EXISTS `tb_pemesanan`;

CREATE TABLE `tb_pemesanan` (
  `id_pemesanan` int(9) NOT NULL AUTO_INCREMENT,
  `id_pelanggan` int(11) DEFAULT NULL,
  `tanggal_pemesanan` date DEFAULT NULL,
  `status_pembayaran` varchar(20) DEFAULT NULL,
  `total_harga_pemesanan` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_pemesanan`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tb_pemesanan` */

insert  into `tb_pemesanan`(`id_pemesanan`,`id_pelanggan`,`tanggal_pemesanan`,`status_pembayaran`,`total_harga_pemesanan`) values 
(7,2,'2025-01-19','Sudah Terbayar','900000'),
(8,2,'2025-01-19','Belum Bayar','1000000'),
(9,2,'2025-01-19','Belum Bayar','900000'),
(10,4,'2025-01-19','Sudah Terbayar','38000000'),
(11,2,'2025-01-19','Sudah Terbayar','20300000'),
(12,2,'2025-01-19','Belum Bayar','3400000');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
