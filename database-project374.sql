-- MySQL Workbench Forward Engineering

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema mydb
-- -----------------------------------------------------
-- -----------------------------------------------------
-- Schema sale_system
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Schema sale_system
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `sale_system` DEFAULT CHARACTER SET utf8 ;
USE `sale_system` ;

-- -----------------------------------------------------
-- Table `sale_system`.`customers`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `sale_system`.`customers` (
  `customer_id` INT(11) NOT NULL AUTO_INCREMENT,
  `key_contact_name` VARCHAR(45) NULL DEFAULT NULL,
  `address` VARCHAR(255) NULL DEFAULT NULL,
  `membership_level` VARCHAR(45) NULL DEFAULT NULL,
  `is_deleted` TINYINT NOT NULL DEFAULT 0,
  PRIMARY KEY (`customer_id`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;


-- -----------------------------------------------------
-- Table `sale_system`.`employees`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `sale_system`.`employees` (
  `employee_id` INT(11) NOT NULL AUTO_INCREMENT,
  `employee_name` VARCHAR(45) NULL DEFAULT NULL,
  `position` VARCHAR(45) NULL DEFAULT NULL,
  `is_deleted` TINYINT NOT NULL DEFAULT 0,
  PRIMARY KEY (`employee_id`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;


-- -----------------------------------------------------
-- Table `sale_system`.`saleorders`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `sale_system`.`saleorders` (
  `sale_order_id` INT(11) NOT NULL AUTO_INCREMENT,
  `sale_order_date` DATETIME NULL DEFAULT NULL,
  `po_reference` INT(11) NULL DEFAULT NULL,
  `Customers_customer_id` INT(11) NOT NULL,
  `Employees_employee_id` INT(11) NOT NULL,
  PRIMARY KEY (`sale_order_id`),
  INDEX `fk_saleorders_customers1_idx` (`Customers_customer_id` ASC),
  INDEX `fk_saleorders_employees1_idx` (`Employees_employee_id` ASC),
  CONSTRAINT `fk_saleorders_customers1`
    FOREIGN KEY (`Customers_customer_id`)
    REFERENCES `sale_system`.`customers` (`customer_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_saleorders_employees1`
    FOREIGN KEY (`Employees_employee_id`)
    REFERENCES `sale_system`.`employees` (`employee_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;


-- -----------------------------------------------------
-- Table `sale_system`.`invoices`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `sale_system`.`invoices` (
  `invoice_id` INT(11) NOT NULL AUTO_INCREMENT,
  `invoice_date` DATETIME NULL DEFAULT NULL,
  `Saleorders_sale_order_id` INT(11) NOT NULL,
  PRIMARY KEY (`invoice_id`),
  INDEX `fk_invoices_saleorders1_idx` (`Saleorders_sale_order_id` ASC),
  CONSTRAINT `fk_invoices_saleorders1`
    FOREIGN KEY (`Saleorders_sale_order_id`)
    REFERENCES `sale_system`.`saleorders` (`sale_order_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;


-- -----------------------------------------------------
-- Table `sale_system`.`products`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `sale_system`.`products` (
  `product_id` INT(11) NOT NULL AUTO_INCREMENT,
  `product_name` VARCHAR(45) NULL DEFAULT NULL,
  `description` VARCHAR(100) NULL DEFAULT NULL,
  `cost_price` DECIMAL(10,0) NULL DEFAULT NULL,
  `selling_price` DECIMAL(10,0) NULL DEFAULT NULL,
  `amount` INT(11) NULL DEFAULT NULL,
  `is_deleted` TINYINT NOT NULL DEFAULT 0,
  PRIMARY KEY (`product_id`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;


-- -----------------------------------------------------
-- Table `sale_system`.`orderdetails`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `sale_system`.`orderdetails` (
  `order_detail_id` INT(11) NOT NULL AUTO_INCREMENT,
  `Saleorders_sale_order_id` INT(11) NOT NULL,
  `Products_product_id` INT(11) NOT NULL,
  `quantity` INT(11) NULL DEFAULT NULL,
  PRIMARY KEY (`order_detail_id`),
  INDEX `fk_OrderDetails_Products1_idx` (`Products_product_id` ASC),
  INDEX `fk_orderdetails_saleorders1_idx` (`Saleorders_sale_order_id` ASC),
  CONSTRAINT `fk_OrderDetails_Products1`
    FOREIGN KEY (`Products_product_id`)
    REFERENCES `sale_system`.`products` (`product_id`),
  CONSTRAINT `fk_orderdetails_saleorders1`
    FOREIGN KEY (`Saleorders_sale_order_id`)
    REFERENCES `sale_system`.`saleorders` (`sale_order_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;


-- -----------------------------------------------------
-- Table `sale_system`.`users`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `sale_system`.`users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP(),
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP() ON UPDATE CURRENT_TIMESTAMP(),
  `is_email_verified` TINYINT(1) NULL DEFAULT 0,
  `verification_token` VARCHAR(255) NULL DEFAULT NULL,
  `account_status` ENUM('active', 'inactive') NULL DEFAULT 'active',
  PRIMARY KEY (`id`),
  UNIQUE INDEX `username` (`username` ASC),
  UNIQUE INDEX `email` (`email` ASC))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;


SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;