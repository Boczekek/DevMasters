-- Opcjonalne konta demonstracyjne. Tylko lokalnie, po imporcie DevM.sql.
USE devm;
START TRANSACTION;

INSERT INTO users (login, haslo, email, ranga, status_zgloszenia)
SELECT 'user', '$2y$12$aNsTSx0jNc7NPdfwTuN/OugsI1dSRSraVLWrp2Ju2gLiLReXKtvUm', 'user@example.invalid', 1, 0
WHERE NOT EXISTS (SELECT id FROM users WHERE login = 'user');

INSERT INTO users (login, haslo, email, ranga, status_zgloszenia)
SELECT 'dev', '$2y$12$6lrgVoa.nE98ke2mI94hOuKupcv3mXMhI3fGE.WJw7rSdGBJl3NMi', 'dev@example.invalid', 2, 2
WHERE NOT EXISTS (SELECT id FROM users WHERE login = 'dev');

INSERT INTO users (login, haslo, email, ranga, status_zgloszenia)
SELECT 'mod', '$2y$12$iNeedDarpJlFYIWy2k/RUu0BBf7d8qAz3WcoYYFtCssDARaNijHnm', 'mod@example.invalid', 3, 0
WHERE NOT EXISTS (SELECT id FROM users WHERE login = 'mod');

INSERT INTO users (login, haslo, email, ranga, status_zgloszenia)
SELECT 'admin', '$2y$12$tjaqYM1fGSe8ruoR1uvH7uZj6uV0ZS.8L1fySYtCM7kwBOSgVJFZy', 'admin@example.invalid', 4, 0
WHERE NOT EXISTS (SELECT id FROM users WHERE login = 'admin');

COMMIT;
