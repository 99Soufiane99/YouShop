-- insert Category

INSERT INTO Category (Nom) VALUES
('Informatique'),
('Gaming'),
('Bureau'),
('Accessoire'),
('Stockage');


-- insert Product

INSERT INTO Product
(nom, Reference, Description, Prix, date_Create, id_Category)
VALUES
('PC Gamer', 'PC001', 'PC pour gaming', 12000.00, '2026-12-22', 1),
('Souris', 'MS001', 'Souris sans fil', 250.00, '2026-12-22', 4),
('Clavier', 'CL001', 'Clavier mecanique', 450.00, '2026-12-22', 2),
('Ecran', 'EC001', 'Ecran 24 pouces', 1800.00, '2026-12-22', 1),
('SSD', 'SD001', 'SSD 1TB', 900.00, '2026-12-22', 5),
('Casque', 'CS001', 'Casque gaming', 350.00, '2026-12-22', 2),
('Webcam', 'WC001', 'Webcam HD', 400.00, '2026-12-22', 4),
('Chaise', 'CH001', 'Chaise de bureau', 1500.00, '2026-12-22', 3);


-- insert tag 

INSERT INTO Tag (nom) VALUES
('Gaming'),
('Informatique'),
('Performance'),
('Bureau'),
('Accessoire'),
('Sans fil'),
('Stockage');

-- insert product_tag

INSERT INTO category_tag (id_Product, id_Tag) VALUES
(1, 1),
(1, 2),
(1, 3),
(2, 2),
(2, 5),
(2, 6),
(3, 1),
(3, 2),
(3, 5),
(4, 2),
(4, 3),
(5, 2),
(5, 7),
(6, 1),
(6, 5),
(7, 2),
(7, 5),
(8, 4);