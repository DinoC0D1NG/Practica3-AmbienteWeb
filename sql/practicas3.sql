-- Practica 3: control de compras y abonos


CREATE DATABASE IF NOT EXISTS `practicas13`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;
USE `practicas13`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `abonos`;
DROP TABLE IF EXISTS `principal`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `principal` (
  `Id_Compra` BIGINT NOT NULL AUTO_INCREMENT,
  `Precio` DECIMAL(18,2) DEFAULT NULL,
  `Saldo` DECIMAL(18,2) DEFAULT NULL,
  `Descripcion` VARCHAR(500) DEFAULT NULL,
  `Estado` VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (`Id_Compra`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `abonos` (
  `Id_Abono` BIGINT NOT NULL AUTO_INCREMENT,
  `Id_Compra` BIGINT NOT NULL,
  `Monto` DECIMAL(18,2) NOT NULL,
  `Fecha` DATETIME DEFAULT NULL,
  PRIMARY KEY (`Id_Abono`),
  KEY `FK_Abonos_Principal` (`Id_Compra`),
  CONSTRAINT `FK_Abonos_Principal`
    FOREIGN KEY (`Id_Compra`) REFERENCES `principal` (`Id_Compra`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `principal` (`Precio`, `Saldo`, `Descripcion`, `Estado`) VALUES
  (50000.00, 50000.00, 'Producto 1', 'Pendiente'),
  (13500.00, 13500.00, 'Producto 2', 'Pendiente'),
  (83600.00, 83600.00, 'Producto 3', 'Pendiente'),
  (1220.00, 1220.00, 'Producto 4', 'Pendiente'),
  (480.00, 480.00, 'Producto 5', 'Pendiente');

DROP PROCEDURE IF EXISTS `spListarProductos`;
DROP PROCEDURE IF EXISTS `spListarComprasPendientes`;
DROP PROCEDURE IF EXISTS `spConsultarSaldo`;
DROP PROCEDURE IF EXISTS `spRegistrarAbono`;

DELIMITER $$

CREATE PROCEDURE `spListarProductos`()
BEGIN
  SELECT `Id_Compra`, `Descripcion`, `Precio`, `Saldo`, `Estado`
  FROM `principal`
  ORDER BY CASE WHEN `Estado` = 'Pendiente' THEN 0 ELSE 1 END,
           `Id_Compra`;
END$$

CREATE PROCEDURE `spListarComprasPendientes`()
BEGIN
  SELECT `Id_Compra`, `Descripcion`, `Precio`, `Saldo`, `Estado`
  FROM `principal`
  WHERE `Estado` = 'Pendiente'
  ORDER BY `Id_Compra`;
END$$

CREATE PROCEDURE `spConsultarSaldo`(IN p_Id_Compra BIGINT)
BEGIN
  SELECT `Id_Compra`, `Saldo`, `Estado`
  FROM `principal`
  WHERE `Id_Compra` = p_Id_Compra;
END$$

CREATE PROCEDURE `spRegistrarAbono`(
  IN p_Id_Compra BIGINT,
  IN p_Monto DECIMAL(18,2)
)
BEGIN
  DECLARE v_Saldo DECIMAL(18,2) DEFAULT NULL;
  DECLARE v_NuevoSaldo DECIMAL(18,2) DEFAULT NULL;

  DECLARE EXIT HANDLER FOR SQLEXCEPTION
  BEGIN
    ROLLBACK;
    RESIGNAL;
  END;

  START TRANSACTION;

  SELECT `Saldo` INTO v_Saldo
  FROM `principal`
  WHERE `Id_Compra` = p_Id_Compra
  FOR UPDATE;

  IF v_Saldo IS NULL THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La compra no existe o no tiene saldo.';
  END IF;

  IF p_Monto IS NULL OR p_Monto <= 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El abono debe ser mayor que cero.';
  END IF;

  IF p_Monto > v_Saldo THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El abono no puede superar el saldo pendiente.';
  END IF;

  SET v_NuevoSaldo = v_Saldo - p_Monto;

  INSERT INTO `abonos` (`Id_Compra`, `Monto`, `Fecha`)
  VALUES (p_Id_Compra, p_Monto, NOW());

  UPDATE `principal`
  SET `Saldo` = v_NuevoSaldo,
      `Estado` = CASE WHEN v_NuevoSaldo = 0 THEN 'Cancelado' ELSE 'Pendiente' END
  WHERE `Id_Compra` = p_Id_Compra;

  COMMIT;

  SELECT p_Id_Compra AS `Id_Compra`,
         v_NuevoSaldo AS `Saldo`,
         CASE WHEN v_NuevoSaldo = 0 THEN 'Cancelado' ELSE 'Pendiente' END AS `Estado`;
END$$

DELIMITER ;
