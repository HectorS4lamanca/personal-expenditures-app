-- =====================================================================
-- STTGK3013 Mobile Web Programming - Wildcard Search
-- Topic   : Personal Expenditures
-- Student : Muhammad Azfar Muiz Bin Ahmad Mahdzir
-- Database: expenditures_db
--
-- Records : 4 + last digit of matric (2) = 6 records
-- Search  : the `description` column (VARCHAR) is searched with LIKE '%keyword%'
-- Test keywords:
--   "coff"  -> 2 records (Coffee at Kopi Corner, Iced coffee and roti canai)
--   "book"  -> 2 records (Textbook ..., Notebook ...)
--   "pizza" -> 0 records (No records found)
--
-- Import: phpMyAdmin > Import > choose this file > Go
--         or:  mysql -u root -p < expenditures_db.sql
-- =====================================================================

DROP DATABASE IF EXISTS expenditures_db;
CREATE DATABASE expenditures_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE expenditures_db;

CREATE TABLE expenses (
  expense_id      INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  expense_date    DATE          NOT NULL,
  description     VARCHAR(100)  NOT NULL,
  category        VARCHAR(50)   NOT NULL,
  amount          DECIMAL(10,2) NOT NULL,
  payment_method  VARCHAR(30)   NOT NULL,
  PRIMARY KEY (expense_id),
  INDEX idx_description (description)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO expenses (expense_date, description, category, amount, payment_method) VALUES
('2026-11-02', 'Coffee at Kopi Corner',               'Food & Drinks', 6.50,  'Cash'),
('2026-11-05', 'Textbook for Mobile Web Programming', 'Education',     45.00, 'Online Banking'),
('2026-11-09', 'Iced coffee and roti canai',          'Food & Drinks', 8.20,  'Cash'),
('2026-11-14', 'Bus fare to Alor Setar',              'Transport',     12.00, 'Touch ''n Go eWallet'),
('2026-11-20', 'Mobile prepaid top-up',               'Bills',         30.00, 'Online Banking'),
('2026-12-01', 'Notebook and highlighter pens',       'Stationery',    9.90,  'Debit Card');
