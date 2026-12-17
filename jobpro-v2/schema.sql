-- JobPro v2 şeması. Tüm tablolar jp2_ ön ekli, eski tablolarla karışmaz.
-- phpMyAdmin'de veya: mysql -u KULLANICI -p VERITABANI < schema.sql
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS jp2_people (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  role VARCHAR(20) NOT NULL DEFAULT 'worker',        -- owner|customer|partner|worker
  rate_type VARCHAR(10) DEFAULT 'daily',             -- daily|hourly
  rate DECIMAL(12,2) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS jp2_jobs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  customer VARCHAR(200) DEFAULT '',
  total DECIMAL(12,2) DEFAULT 0,
  status VARCHAR(20) DEFAULT 'acik',                 -- acik|kapali
  date DATE NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS jp2_job_partners (
  job_id INT NOT NULL,
  person_id INT NOT NULL,
  share_pct DECIMAL(6,2) NOT NULL,
  PRIMARY KEY (job_id, person_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS jp2_job_time (
  id INT AUTO_INCREMENT PRIMARY KEY,
  job_id INT NOT NULL,
  person_id INT NOT NULL,
  date DATE NULL,
  start_time VARCHAR(5) DEFAULT '',
  end_time VARCHAR(5) DEFAULT '',
  hours DECIMAL(8,2) DEFAULT 0,
  days DECIMAL(8,2) DEFAULT 0,
  amount DECIMAL(12,2) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS jp2_transactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  date DATE NULL,
  type VARCHAR(10) NOT NULL,                         -- income|expense|borc_giris (borç girişi gelir değildir)
  scope VARCHAR(10) DEFAULT 'is',                    -- is|kisisel
  category VARCHAR(40) DEFAULT 'diger',
  description VARCHAR(500) DEFAULT '',
  amount DECIMAL(12,2) NOT NULL,
  job_id INT NULL,
  person_id INT NULL,
  receivable TINYINT DEFAULT 0,                      -- müşteriden alınacak
  source VARCHAR(30) DEFAULT 'manual'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS jp2_recurring (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  category VARCHAR(40) DEFAULT 'diger',
  scope VARCHAR(10) DEFAULT 'kisisel',
  interval_days INT DEFAULT 30,
  next_due DATE NULL,
  active TINYINT DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS jp2_api_keys (
  id INT AUTO_INCREMENT PRIMARY KEY,
  key_hash CHAR(64) NOT NULL,
  label VARCHAR(120) DEFAULT '',
  person_id INT NULL,                                -- doluysa sadece o kişinin ortak işleri
  full_access TINYINT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS jp2_debts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  creditor VARCHAR(200) NOT NULL,                    -- kime borçlu (kişi/kurum)
  total DECIMAL(12,2) NOT NULL,                      -- toplam borç
  description VARCHAR(500) DEFAULT '',
  due_date DATE NULL,                                -- vade (opsiyonel)
  scope VARCHAR(10) DEFAULT 'kisisel',               -- is|kisisel (ödeme gideri)
  category VARCHAR(40) DEFAULT 'borc',
  status VARCHAR(20) DEFAULT 'acik',                 -- acik|kapandi
  date DATE NULL                                     -- borcun açıldığı tarih
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS jp2_debt_payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  debt_id INT NOT NULL,
  transaction_id INT NULL,                           -- gider kaydı
  date DATE NULL,
  amount DECIMAL(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO jp2_people (id, name, role) VALUES (1, 'Alex', 'owner')
  ON DUPLICATE KEY UPDATE name = name;
