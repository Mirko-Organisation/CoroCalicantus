-- Coro Calicantus - table "utenti" for the reserved area login (2026-12-18)
-- Run in phpMyAdmin on database u639735741_coro (tab "SQL").
-- Passwords are NEVER stored in clear: only the hash made by PHP password_hash().
-- This file is in archive/ and is not uploaded to the website.

-- 1) Create the table (safe to run again: it does nothing if the table exists)
CREATE TABLE IF NOT EXISTS utenti (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  username       VARCHAR(60)  NOT NULL,
  password_hash  VARCHAR(255) NOT NULL COMMENT 'hash from PHP password_hash(), never the password itself',
  ruolo          ENUM('admin','socio') NOT NULL DEFAULT 'socio',
  creato_il      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY utenti_username_uq (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Accounts of the reserved area';

-- 2) First user (administrator).
--    Replace SCRIVI_QUI_IL_NOME_UTENTE with the username
--    and INCOLLA_QUI_L_HASH with the hash made on the page crea-hash.php.
INSERT INTO utenti (username, password_hash, ruolo)
VALUES ('SCRIVI_QUI_IL_NOME_UTENTE', 'INCOLLA_QUI_L_HASH', 'admin');
