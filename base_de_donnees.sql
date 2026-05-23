
CREATE DATABASE IF NOT EXISTS suivi_colis;


USE suivi_colis;


CREATE TABLE IF NOT EXISTS colis (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    numero_suivi  VARCHAR(50)  NOT NULL,
    client        VARCHAR(100) NOT NULL,
    telephone     VARCHAR(20)  NOT NULL,
    description   TEXT         NOT NULL,
    statut        VARCHAR(50)  NOT NULL
);


INSERT INTO colis (numero_suivi, client, telephone, description, statut) VALUES
('COL-001', 'Moussa Diallo',   '77 123 45 67', 'Téléphone portable',    'En attente'),
('COL-002', 'Fatou Sène',      '78 987 65 43', 'Livres scolaires',       'En cours'),
('COL-003', 'Ibrahima Ndiaye', '76 555 11 22', 'Vêtements',             'Livré');
