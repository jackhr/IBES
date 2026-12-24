-- site/0004_form_attempts.sql — the rate limit on the contact and taxi forms and on page-view tracking
-- (app/data/forms.php): one row per submission, kept for a day.

CREATE TABLE form_attempts (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    scope VARCHAR(32) NOT NULL,
    ip VARCHAR(45) NOT NULL,
    attempted_at DATETIME NOT NULL,
    KEY form_attempts_lookup (scope, ip, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
