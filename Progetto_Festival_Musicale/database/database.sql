DROP DATABASE IF EXISTS festival_musicale;
CREATE DATABASE festival_musicale;
USE festival_musicale;

CREATE TABLE ARTISTA
(
    id_artista INT AUTO_INCREMENT NOT NULL,
    nome VARCHAR(100) NOT NULL,
    genere VARCHAR(50),
    nazione VARCHAR(50),
    PRIMARY KEY (id_artista)
);

CREATE TABLE PALCO 
(
    id_palco INT AUTO_INCREMENT NOT NULL,
    nome VARCHAR(100) NOT NULL,
    posti INT,
    PRIMARY KEY(id_palco)
);

CREATE TABLE ESIBIZIONE 
(
    id_esibizione INT AUTO_INCREMENT NOT NULL,
    id_artista INT NOT NULL,
    id_palco INT NOT NULL,
    data_evento DATE NOT NULL,
    ora_inizio TIME NOT NULL,
    ora_fine TIME NOT NULL,
    
    PRIMARY KEY(id_esibizione),

    CONSTRAINT esibizione_id_artista FOREIGN KEY (id_artista) 
    REFERENCES ARTISTA(id_artista)
    ON UPDATE CASCADE
    ON DELETE NO ACTION,

    CONSTRAINT esibizione_id_palco FOREIGN KEY (id_palco) 
    REFERENCES PALCO(id_palco)
    ON UPDATE CASCADE
    ON DELETE NO ACTION
);


