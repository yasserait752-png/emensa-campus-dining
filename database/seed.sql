-- Fictional menu and account for local evaluation.
INSERT INTO kategorie (id, name) VALUES (1, 'Hauptgerichte'), (2, 'Suppen'), (3, 'Desserts');
INSERT INTO allergen (code, name) VALUES ('A', 'Gluten'), ('C', 'Eier'), ('D', 'Fisch'), ('F', 'Soja'), ('G', 'Milch');
INSERT INTO gericht (id, name, beschreibung, vegetarisch, vegan, preisintern, preisextern, bildname) VALUES
    (1, 'Bratkartoffeln', 'Knusprige Kartoffeln mit frischen Kräutern.', 1, 1, 2.80, 4.50, '01_bratkartoffel.jpg'),
    (2, 'Tofu mit Gemüse', 'Marinierter Tofu mit saisonalem Gemüse.', 1, 1, 3.40, 5.20, '04_tofu.jpg'),
    (3, 'Lasagne', 'Hausgemachte Lasagne mit würziger Tomatensoße.', 1, 0, 3.80, 5.80, '06_lasagne.jpg'),
    (4, 'Forelle', 'Forelle mit Beilage und frischen Kräutern.', 0, 0, 4.40, 6.40, '10_forelle.jpg'),
    (5, 'Gemüsesuppe', 'Wärmende Suppe aus saisonalem Gemüse.', 1, 1, 2.60, 4.20, '09_suppe.jpg'),
    (6, 'Schokoladenmousse', 'Luftiges Schokoladendessert.', 1, 0, 1.80, 2.90, '19_mousse.jpg');
INSERT INTO gericht_hat_kategorie VALUES (1,1),(2,1),(3,1),(4,1),(5,2),(6,3);
INSERT INTO gericht_hat_allergen VALUES (2,'F'),(3,'A'),(3,'G'),(4,'D'),(6,'G'),(6,'C');
INSERT INTO benutzer (name, email, passwort) VALUES ('Demo Student', 'demo@example.test', '$2y$12$0x8pWG8Hr4PWFyAzJnrxUOEY6cawnXYy8TlCQudvnbksknGvNHxwi');
