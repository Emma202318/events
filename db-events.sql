CREATE TABLE reservations (
   
    reservation_id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,          
    prenom VARCHAR(100) NOT NULL,       
    email VARCHAR(100) NOT NULL UNIQUE, 
    telephone VARCHAR(20) NOT NULL,     
    type_event VARCHAR(50) NOT NULL,    
    date_event DATE NOT NULL,           
    nb_invites INT NOT NULL,          
    service_requis VARCHAR(50) NOT NULL,
    message TEXT,                       
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- 1. Fête privée avec recherche de Lieu
INSERT INTO reservations (
    nom, prenom, email, telephone, type_event, date_event, nb_invites, service_requis, message
) VALUES (
    'Petit', 'Lucas', 'lucas.petit@fetes.com', '0690112233', 'anniversaire', '2026-06-20', 60, 'lieu', 'Fête de départ à la retraite. Nous recherchons un lieu charmant avec jardin, accessible en transports et avions un budget de 5000€.'
);

---

-- 2. Événement FestiChill (Divertissement) avec Service Traiteur
INSERT INTO reservations (
    nom, prenom, email, telephone, type_event, date_event, nb_invites, service_requis, message
) VALUES (
    'Dubois', 'Clara', 'clara.dubois@funfest.org', '0778899001', 'FestiChill', '2025-12-01', 200, 'traiteur', "Événement de Noël en plein air. Nous avons besoin d'un food truck ou d'un buffet simple pour 200 personnes. Date à confirmer."
);

---

-- 3. Mariage avec demande de Décoration & Ambiance
INSERT INTO reservations (
    nom, prenom, email, telephone, type_event, date_event, nb_invites, service_requis, message
) VALUES (
    'Leroy', 'Gabriel', 'gabriel.leroy@mailpro.fr', '0144556677', 'mariage', '2027-07-10', 110, 'decor', 'Thème : Bohème Chic. Le lieu est déjà réservé. Nous avons besoin d\'aide uniquement pour les fleurs, les lumières et la décoration de table.'
);

---

-- 4. Événement Corporate (Gala) avec Gestion Complète
INSERT INTO reservations (
    nom, prenom, email, telephone, type_event, date_event, nb_invites, service_requis, message
) VALUES (
    'Moreau', 'Sophie', 'sophie.moreau@financeco.com', '0498765432', 'corporate', '2025-11-05', 350, 'gestion_complete', "Gala annuel de l'entreprise. Exigence d'un lieu prestigieux dans le centre-ville et d'une organisation logistique complète."
);

---

-- 5. Événement Culturel (WeLove Eya) avec DJ / Animation Musicale
INSERT INTO reservations (
    nom, prenom, email, telephone, type_event, date_event, nb_invites, service_requis, message
) VALUES (
    'Roux', 'Amine', 'amine.roux@eya.net', '0655443322', 'WeLove Eya', '2026-09-19', 75, 'dj', 'Soirée de clôture d\'un festival culturel. Musique du monde et DJ Set chill requis.'
);