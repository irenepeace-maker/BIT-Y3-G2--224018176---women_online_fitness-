USE online_womens_fitness;

-- Irene Admin's password on a fresh install: password
-- Import this seed file only once, after schema.sql.
INSERT INTO users (username, email, password_hash, role)
VALUES (
    'Irene Admin',
    'irenewacu12@gmail.com',
    '$2y$10$q.yqqhmktJPjvs.nk1TK9ugCRsNVMdCMLN0SUB9hsKoIOL4XHNRrK',
    'admin'
)
ON DUPLICATE KEY UPDATE
    username = VALUES(username),
    role = 'admin';
