-- Supplementary table for Vercel database-backed sessions.
-- Export/import your existing database separately to preserve its data.
CREATE TABLE IF NOT EXISTS ci_sessions (
    id VARCHAR(128) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    timestamp INT UNSIGNED NOT NULL DEFAULT 0,
    data MEDIUMBLOB NOT NULL,
    PRIMARY KEY (id),
    KEY idx_ci_sessions_timestamp (timestamp)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
