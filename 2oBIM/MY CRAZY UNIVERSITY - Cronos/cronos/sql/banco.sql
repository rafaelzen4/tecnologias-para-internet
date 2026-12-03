CREATE DATABASE IF NOT EXISTS cronos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cronos;
CREATE TABLE IF NOT EXISTS cursos (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(120) NOT NULL UNIQUE,
 categoria ENUM('Engenharia','Ciências','História','Segurança','Exploração') NOT NULL,
 carga_horaria SMALLINT UNSIGNED NOT NULL,
 CHECK (carga_horaria BETWEEN 40 AND 5000)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS viajantes (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(120) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 ano_origem SMALLINT UNSIGNED NOT NULL,
 status ENUM('Ativo','Em missão','Inativo') NOT NULL DEFAULT 'Ativo',
 curso_id INT UNSIGNED NOT NULL,
 CHECK (ano_origem BETWEEN 1 AND 9999),
 CONSTRAINT fk_viajante_curso FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;
INSERT INTO cursos (nome,categoria,carga_horaria) VALUES
 ('Engenharia de Máquinas do Tempo','Engenharia',3200),
 ('História de Realidades Alternativas','História',1800),
 ('Física Quântica Aplicada','Ciências',2400),
 ('Prevenção de Paradoxos Temporais','Segurança',1600),
 ('Exploração de Civilizações Futuras','Exploração',2000)
 ON DUPLICATE KEY UPDATE nome=nome;
INSERT INTO viajantes (nome,email,ano_origem,status,curso_id)
SELECT 'Ada Meridian','ada@example.test',2145,'Ativo',id FROM cursos WHERE nome='Engenharia de Máquinas do Tempo'
AND NOT EXISTS (SELECT 1 FROM viajantes WHERE email='ada@example.test');
INSERT INTO viajantes (nome,email,ano_origem,status,curso_id)
SELECT 'Nilo Vega','nilo@example.test',1880,'Em missão',id FROM cursos WHERE nome='História de Realidades Alternativas'
AND NOT EXISTS (SELECT 1 FROM viajantes WHERE email='nilo@example.test');
