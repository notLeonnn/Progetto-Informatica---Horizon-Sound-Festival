USE festival_musicale;

INSERT INTO ARTISTA (nome, genere, nazione) VALUES
('Måneskin', 'Rock', 'Italia'),
('Calvin Harris', 'EDM', 'Regno Unito'),
('The Weeknd', 'Pop', 'Canada'),
('Martin Garrix', 'EDM', 'Paesi Bassi'),
('Ultimo', 'Pop', 'Italia');


INSERT INTO PALCO (nome, capienza) VALUES
('Main Stage', 50000),
('River Stage', 25000),
('Sunset Arena', 15000);


INSERT INTO ESIBIZIONE 
(id_artista, id_palco, data_evento, ora_inizio, ora_fine)
VALUES
(1, 1, '2026-07-10', '18:00:00', '19:30:00'),
(2, 1, '2026-07-10', '20:00:00', '22:00:00'),
(3, 2, '2026-07-10', '21:00:00', '22:30:00'),
(4, 3, '2026-07-10', '19:00:00', '20:30:00'),
(5, 2, '2026-07-11', '18:30:00', '20:00:00');