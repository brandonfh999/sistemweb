-- Base de datos: bdd_sisfactu
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE IF NOT EXISTS `tbl_persona` (
  `ce_persona` varchar(10) NOT NULL,
  `no_persona` varchar(80) NOT NULL,
  `ap_persona` varchar(80) NOT NULL,
  `mo_persona` varchar(10) NOT NULL,
  PRIMARY KEY (`ce_persona`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tbl_persona` VALUES
('1718144320','sandra','bueno','0978765563'),
('23535172','Jonathan','Romero','0969777324');

CREATE TABLE IF NOT EXISTS `tbl_usuario` (
  `id_user` varchar(15) NOT NULL,
  `ce_user` varchar(10) NOT NULL,
  `ni_user` varchar(20) NOT NULL,
  `cl_user` varchar(12) NOT NULL,
  `es_user` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tbl_usuario` VALUES
('USER-00001','23535172','Jonas','',1),
('USER-00002','1718144320','Sandy','123456',1);

CREATE TABLE IF NOT EXISTS `tbl_inventario` (
  `cod_inventario` int(11) NOT NULL AUTO_INCREMENT,
  `pro_inventario` varchar(100) NOT NULL,
  `can_inventario` int(11) NOT NULL DEFAULT 0,
  `val_inventario` decimal(10,2) NOT NULL DEFAULT 0.00,
  `est_inventario` int(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`cod_inventario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tbl_inventario` VALUES (1,'manteca',2,0.50,1);

COMMIT;
