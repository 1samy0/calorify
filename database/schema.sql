CREATE DATABASE IF NOT EXISTS calorify;
USE calorify;

-- Table des utilisateurs
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table des produits importés d'OpenFoodFacts
CREATE TABLE openfood (
    code VARCHAR(255) PRIMARY KEY,
    product_name VARCHAR(255) NOT NULL,
    image_url VARCHAR(255),
    energy_100g FLOAT,
    fat_100g FLOAT,
    carbohydrates_100g FLOAT,
    proteins_100g FLOAT,
    nutriscore_grade VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table des repas
CREATE TABLE meals (
    meal_id INT AUTO_INCREMENT PRIMARY KEY,
    meal_name VARCHAR(50) NOT NULL,
    meal_time TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table du journal alimentaire
CREATE TABLE journal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_code VARCHAR(255) NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    meal_id INT DEFAULT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date DATE NOT NULL DEFAULT CURDATE(),
    quantity FLOAT NOT NULL DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_code) REFERENCES openfood(code) ON DELETE CASCADE,
    FOREIGN KEY (meal_id) REFERENCES meals(meal_id) ON DELETE SET NULL
) ENGINE=InnoDB;


CREATE TABLE fruits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fruit_name VARCHAR(255) NOT NULL,
    energy_100g FLOAT NOT NULL,
    carbohydrates_100g FLOAT NOT NULL,
    fat_100g FLOAT NOT NULL,
    proteins_100g FLOAT NOT NULL,
    nutriscore_grade CHAR(1),
    image_url VARCHAR(255) DEFAULT 'default.jpg'
);
CREATE TABLE challenges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type ENUM('calories', 'fruits') NOT NULL,
    target_value INT NOT NULL,
    start_date DATE NOT NULL DEFAULT CURDATE(),
    end_date DATE NOT NULL DEFAULT (CURDATE() + INTERVAL 7 DAY),
    progress INT DEFAULT 0,
    status ENUM('en cours', 'réussi', 'échoué') DEFAULT 'en cours',
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);
CREATE TABLE completed_challenges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    challenge_name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

ALTER TABLE users ADD COLUMN daily_calorie_goal INT DEFAULT NULL;
ALTER TABLE meals ADD COLUMN user_id INT NOT NULL;
ALTER TABLE meals ADD FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE;

-- Index pour optimisation
CREATE INDEX idx_user_date ON journal (user_id, date);


INSERT INTO openfood (code, product_name, image_url, energy_100g, fat_100g, proteins_100g, carbohydrates_100g, nutriscore_grade, created_at, updated_at) VALUES
INSERT INTO openfood (code, product_name, image_url, energy_100g, fat_100g, proteins_100g, carbohydrates_100g, nutriscore_grade, created_at, updated_at) VALUES
(00000000000013, '*/Pomme', 'https://upload.wikimedia.org/wikipedia/commons/1/15/Red_Apple.jpg', 52, 0.2, 0.3, 14, 'B', NOW(), NOW()),
(1, '*/Banane', 'https://upload.wikimedia.org/wikipedia/commons/4/44/Bananas_white_background.jpg', 89, 0.3, 1.1, 23, 'A', NOW(), NOW()),
(2, '*/Orange', 'https://upload.wikimedia.org/wikipedia/commons/c/c4/Orange-Fruit-Pieces.jpg', 47, 0.1, 0.9, 12, 'A', NOW(), NOW()),
(3, '*/Fraise', 'https://upload.wikimedia.org/wikipedia/commons/2/29/PerfectStrawberry.jpg', 32, 0.3, 0.7, 7.7, 'A', NOW(), NOW()),
(4, '*/Poire', 'https://upload.wikimedia.org/wikipedia/commons/4/45/Pears.jpg', 57, 0.1, 0.4, 15, 'A', NOW(), NOW()),
(5, '*/Tomate', 'https://upload.wikimedia.org/wikipedia/commons/8/89/Tomato_je.jpg', 18, 0.2, 0.9, 3.9, 'A', NOW(), NOW()),
(6, '*/Carotte', 'https://upload.wikimedia.org/wikipedia/commons/7/7b/Carrot.jpg', 41, 0.2, 0.9, 10, 'A', NOW(), NOW()),
(7, '*/Courgette', 'https://upload.wikimedia.org/wikipedia/commons/8/8e/Zucchini.jpg', 17, 0.3, 1.2, 3.1, 'A', NOW(), NOW()),
(8, '*/Brocoli', 'https://upload.wikimedia.org/wikipedia/commons/0/03/Broccoli_and_cross_section_edit.jpg', 34, 0.4, 2.8, 7, 'A', NOW(), NOW()),
(9, '*/Poivron rouge', 'https://upload.wikimedia.org/wikipedia/commons/2/2f/Red_bell_pepper.jpg', 31, 0.3, 1, 6, 'A', NOW(), NOW());

INSERT INTO openfood (code, product_name, image_url, energy_100g, fat_100g, proteins_100g, carbohydrates_100g, nutriscore_grade, created_at, updated_at) VALUES
INSERT INTO openfood (code, product_name, image_url, energy_100g, fat_100g, proteins_100g, carbohydrates_100g, nutriscore_grade, created_at, updated_at) VALUES
(10, '*/Épinards', 'https://upload.wikimedia.org/wikipedia/commons/0/0b/Spinacia_oleracea_Spinazie_bloeiend.jpg', 23, 0.4, 2.9, 3.6, 'A', NOW(), NOW()),
(11, '*/Laitue', 'https://upload.wikimedia.org/wikipedia/commons/6/6f/Lactuca_sativa_var._longifolia_%28aka%29.jpg', 15, 0.2, 1.4, 2.9, 'A', NOW(), NOW()),
(12, '*/Ananas', 'https://upload.wikimedia.org/wikipedia/commons/c/cb/Pineapple_and_cross_section.jpg', 50, 0.1, 0.5, 13, 'A', NOW(), NOW()),
(150, '*/Kiwi', 'https://upload.wikimedia.org/wikipedia/commons/d/d3/Kiwi_aka.jpg', 61, 0.5, 1.1, 15, 'A', NOW(), NOW()),
(14, '*/Mangue', 'https://upload.wikimedia.org/wikipedia/commons/9/90/Hapus_Mango.jpg', 60, 0.4, 0.8, 15, 'A', NOW(), NOW()),
(15, '*/Pêche', 'https://upload.wikimedia.org/wikipedia/commons/9/9f/Nectarine_and_cross_section02_edit.jpg', 39, 0.3, 0.9, 9.5, 'A', NOW(), NOW()),
(16, '*/Pastèque', 'https://upload.wikimedia.org/wikipedia/commons/0/0c/Watermelon_cross_BNC.jpg', 30, 0.2, 0.6, 8, 'A', NOW(), NOW()),
(17, '*/Raisin', 'https://upload.wikimedia.org/wikipedia/commons/3/3d/Grapes_close-up.jpg', 69, 0.2, 0.7, 18, 'B', NOW(), NOW()),
(18, '*/Framboise', 'https://upload.wikimedia.org/wikipedia/commons/7/7b/Raspberries05.jpg', 52, 0.7, 1.2, 12, 'A', NOW(), NOW()),
(19, '*/Cassis', 'https://upload.wikimedia.org/wikipedia/commons/5/5b/Blackcurrant_Berries.jpg', 63, 0.4, 1.4, 15, 'A', NOW(), NOW());

INSERT INTO openfood (code, product_name, image_url, energy_100g, fat_100g, proteins_100g, carbohydrates_100g, nutriscore_grade, created_at, updated_at) VALUES
(20, '*/Patate douce', 'https://mapetiteassiette.com/wp-content/uploads/2021/12/800x600-patate-douce.jpg', 86, 0.1, 1.6, 20, 'A', NOW(), NOW()),
(21, '*/Radis', 'https://www.fondation-louisbonduelle.org/wp-content/uploads/2016/09/radis_194501018.png', 16, 0.1, 0.7, 3.4, 'A', NOW(), NOW()),
(22, '*/Oignon', 'https://assets.afcdn.com/story/20190220/1334066_w4912h4912c1cx2464cy1632cxt1084cyt0cxb4287cyb2983.jpg', 40, 0.1, 1.1, 9.3, 'A', NOW(), NOW()),
(23, '*/Poireau', 'https://www.fondation-louisbonduelle.org/wp-content/uploads/2016/10/poireau_170676500.png', 61, 0.3, 1.5, 14, 'A', NOW(), NOW()),
(24, '*/Aubergine', 'https://www.nkosiagro.com/cdn/shop/files/aubergine-violette-nkosi--1.png?v=1737564443', 25, 0.2, 1, 6, 'A', NOW(), NOW()),
(25, '*/Navet', 'https://www.graines-semences.com/1329-large_default/navet-4-grammes.jpg', 28, 0.1, 0.9, 6.5, 'A', NOW(), NOW()),
(26, '*/Fenouil', 'https://back.femininbio.com/attachments/2020/11/20/square/w1000/12590-fenouil.jpg', 31, 0.2, 1.2, 7, 'A', NOW(), NOW()),
(27, '*/Betterave', 'https://www.dominiquedenjean.com/wp-content/uploads/2024/07/shutterstock_2478159795-800x627-1.jpg', 43, 0.2, 1.6, 9.6, 'A', NOW(), NOW()),
(28, '*/Céleri', 'https://www.jaimefruitsetlegumes.ca/wp-content/uploads/2019/09/celeri-1-700x700.jpg', 16, 0.2, 0.7, 3, 'A', NOW(), NOW()),
(29, '*/Chou-fleur', 'https://www.jaimefruitsetlegumes.ca/wp-content/uploads/2019/09/choufleurblanc.jpg', 25, 0.3, 1.9, 5, 'A', NOW(), NOW());

INSERT INTO openfood (code, product_name, image_url, energy_100g, fat_100g, proteins_100g, carbohydrates_100g, nutriscore_grade, created_at, updated_at) VALUES
(30, '*/Haricots verts', 'https://images-ca-1-0-1-eu.s3-eu-west-1.amazonaws.com/photos/original/1346/haricots-verts-produits-AdobeStock_263469055.jpg', 31, 0.2, 1.8, 7.1, 'A', NOW(), NOW()),
(31, '*/Asperges', 'https://www.comptoirprimeur.fr/wp-content/uploads/2017/05/asperge_000.jpg', 20, 0.2, 2.2, 3.7, 'A', NOW(), NOW()),
(32, '*/Chou rouge', 'https://www.aubouquetgarni.fr/pub/banque_images/201907/legumes/chou-rouge.jpeg', 31, 0.2, 1.4, 7.4, 'A', NOW(), NOW()),
(33, '*/Chou vert', 'https://www.fondation-louisbonduelle.org/wp-content/uploads/2016/09/chou-vert_468061391.png', 25, 0.1, 1.9, 5.8, 'A', NOW(), NOW()),
(34, '*/Pois chiches', 'https://www.fondation-louisbonduelle.org/wp-content/uploads/2016/09/pois-chiche_203974900.png', 164, 2.6, 8.9, 27, 'B', NOW(), NOW()),
(35, '*/Lentilles', 'https://www.fondation-louisbonduelle.org/wp-content/uploads/2016/09/lentilles_267980105.png', 116, 0.4, 9, 20, 'A', NOW(), NOW()),
(36, '*/Champignon', 'https://lepotagerdelili.fr/wp-content/uploads/2021/12/champignon.jpg', 22, 0.3, 3.1, 3.3, 'A', NOW(), NOW()),
(37, '*/Cresson', 'https://img-3.journaldesfemmes.fr/F8l25yQpym6P4w_X_P4NpXXK-w4=/1500x/smart/d382f855acb042df89f9b14311347a26/ccmcms-jdf/25044051.jpg', 11, 0.1, 2.3, 1.3, 'A', NOW(), NOW()),
(38, '*/Endive', 'https://www.librefruit-stmarcel.fr/app/uploads/AdobeStock_101466114-endive-slider-scaled.jpg', 17, 0.2, 1.2, 3.3, 'A', NOW(), NOW()),
(39, '*/Figues', 'https://www.jaimefruitsetlegumes.ca/wp-content/uploads/2019/09/Figue.png', 74, 0.3, 0.8, 19, 'B', NOW(), NOW());
INSERT INTO openfood (code, product_name, image_url, energy_100g, fat_100g, proteins_100g, carbohydrates_100g, nutriscore_grade, created_at, updated_at) VALUES
(40, '*/Dattes', 'https://www.mieletvertus.com/wp-content/uploads/2020/04/dattes-deglet-nour-algerie-2.jpg', 277, 0.2, 2.5, 75, 'C', NOW(), NOW()),
(41, '*/Grenade', 'https://www.jaimefruitsetlegumes.ca/wp-content/uploads/2019/09/grenade-scaled-e1643120930744.jpg', 83, 1.2, 1.7, 18, 'B', NOW(), NOW()),
(42, '*/Melon', 'https://www.georgesdelbard.com/pub/catalog/le_potager/plants_potagers/.Melon_Charentais_site_AdobeStock_164845937_m.jpg', 34, 0.2, 0.8, 8, 'A', NOW(), NOW()),
(43, '*/Noix', 'https://img-3.journaldesfemmes.fr/Ob4ZOUzG8tFQhLS9RiSEYN51MP8=/1500x/smart/264a7ff437d54df18588f2899c74c462/ccmcms-jdf/10662444.jpg', 654, 65, 15.2, 14, 'C', NOW(), NOW()),
(44, '*/Amande', 'https://www.lapistacherie.fr/wp-content/uploads/2015/10/139-amande-califo-02-2RR.jpg', 579, 49.9, 21.2, 21, 'B', NOW(), NOW()),
(45, '*/Noisette', 'https://companionetmoi.com/images/ingredients/noisettes.jpg', 628, 61.3, 14.1, 16.7, 'B', NOW(), NOW()),
(46, '*/Cacahuète', 'https://cdn.futura-sciences.com/cdn-cgi/image/width=1024,quality=50,format=auto/sources/images/2-arachide-cacahuete.jpg', 567, 49.2, 25.8, 16, 'B', NOW(), NOW()),
(47, '*/Pistache', 'https://www.jeanherve.fr/184-thickbox_default/pistache-bio-concassee.jpg', 562, 45.4, 20.2, 27.2, 'B', NOW(), NOW()),
(48, '*/Noix de coco', 'https://www.compagnie-des-sens.fr/img/cmscover/3051/coco-458.jpg', 354, 33.5, 3.3, 15, 'C', NOW(), NOW()),
(49, '*/Pamplemousse', 'https://img-3.journaldesfemmes.fr/ti41kyDmrgNhfGsZDHrRuJVatcY=/1500x/smart/4ef3331b005d45afafa8afa03cac5547/ccmcms-jdf/10662448.jpg', 42, 0.1, 0.8, 11, 'A', NOW(), NOW());
INSERT INTO openfood (code, product_name, image_url, energy_100g, fat_100g, proteins_100g, carbohydrates_100g, nutriscore_grade, created_at, updated_at) VALUES
(50, '*/Papaye', 'https://www.alexetalex.com/wp-content/uploads/2019/10/9766484_s.jpg', 43, 0.3, 0.5, 11, 'A', NOW(), NOW());
INSERT INTO openfood (code, product_name, image_url, energy_100g, fat_100g, proteins_100g, carbohydrates_100g, nutriscore_grade, created_at, updated_at) VALUES
(51, '*/Abricot', 'https://nutreov.com/wp-content/uploads/2020/01/Nutreov_Abricot_visuel.png', 48, 0.4, 1.4, 11, 'A', NOW(), NOW()),
(52, '*/Mûre', 'https://www.alimentarium.org/sites/default/files/media/image/2016-11/shutterstock_Tim_UR_mure_158496539_WEB_0_0.jpg', 43, 0.5, 1.4, 9.6, 'A', NOW(), NOW()),
(53, '*/Groseille', 'https://www.norabio.fr/wp-content/uploads/2024/03/Groseille.png', 56, 0.2, 1.4, 13.8, 'A', NOW(), NOW()),
(54, '*/Cassis', 'https://www.shutterstock.com/image-photo/fresh-blackcurrants.jpg', 63, 0.4, 1.4, 15, 'A', NOW(), NOW()),
(55, '*/Coing', 'https://blog.liebherr.com/electromenager/fr/wp-content/uploads/sites/13/2018/06/Coing.jpg', 57, 0.1, 0.4, 15.3, 'A', NOW(), NOW()),
(56, '*/Figue de Barbarie', 'https://www.halfyourplate.ca/wp-content/uploads/2014/12/iStock-1129461598-scaled.jpg', 41, 0.5, 0.7, 9, 'A', NOW(), NOW()),
(57, '*/Kaki', 'https://www.lanutrition.fr/sites/default/files/ressources/shutterstock_338911778_kaki_compresse.jpg', 81, 0.3, 0.6, 21, 'B', NOW(), NOW()),
(58, '*/Litchi', 'https://www.tang-freres.fr/wp-content/uploads/produits/fruits/litchi-lychee.png', 66, 0.4, 0.8, 17, 'A', NOW(), NOW()),
(59, '*/Rhubarbe', 'https://kissmychef.com/wp-content/uploads/2020/07/cp.rhubarbe_1_.jpg', 21, 0.2, 0.9, 4.5, 'A', NOW(), NOW()),
(60, '*/Artichaut', 'https://www.fondation-louisbonduelle.org/wp-content/uploads/2016/09/artichaux.png', 47, 0.2, 3.3, 10, 'A', NOW(), NOW());
INSERT INTO openfood (code, product_name, image_url, energy_100g, fat_100g, proteins_100g, carbohydrates_100g, nutriscore_grade, created_at, updated_at) VALUES
(61, '*/Betterave rouge', 'https://www.shutterstock.com/image-photo/fresh-red-beetroot.jpg', 43, 0.2, 1.6, 9.6, 'A', NOW(), NOW()),
(62, '*/Fenouil', 'https://www.shutterstock.com/image-photo/fresh-fennel.jpg', 31, 0.2, 1.2, 7, 'A', NOW(), NOW()),
(63, '*/Navet', 'https://www.shutterstock.com/image-photo/fresh-turnip.jpg', 28, 0.1, 0.9, 6.5, 'A', NOW(), NOW()),
(64, '*/Radis noir', 'https://agrihorse.com/wp-content/uploads/2021/02/Radis-Noir.jpg', 20, 0.2, 0.8, 4, 'A', NOW(), NOW()),
(65, '*/Salsifis', 'https://i-re.unimedias.fr/2024/04/29/salsifis-istock22871322xlarge-662fdc5f7740f.jpg?auto=format%2Ccompress&crop=faces&cs=tinysrgb&fit=max&w=1050', 82, 0.4, 3.3, 17, 'A', NOW(), NOW()),
(66, '*/Topinambour', 'https://media.ooreka.fr/public/image/plant/112/mainImage-source-9537252.jpg', 73, 0.1, 2, 17, 'A', NOW(), NOW()),
(67, '*/Persil', 'https://img.passeportsante.net/1200x675/2021-05-03/i102130-persil-nu.jpg', 36, 0.8, 3, 6.3, 'A', NOW(), NOW()),
(68, '*/Basilic', 'https://fichiers.scentree.co/static/scentree_detailed_pages/images/Basilic%20Grand%20Vert%20HE.jpg', 22, 0.6, 3.1, 2.7, 'A', NOW(), NOW()),
(69, '*/Ciboulette', 'https://drivedumarche.fr/7295-thickbox_default/ciboulette-bouquet.jpg', 30, 0.7, 3.3, 4.3, 'A', NOW(), NOW()),
(70, '*/Thym', 'https://i-re.unimedias.fr/2024/04/29/fotolia42993184l-662fd9c43493d.jpg?auto=format%2Ccompress&crop=faces&cs=tinysrgb&fit=max&w=1050', 101, 1.7, 5.6, 24, 'A', NOW(), NOW());
INSERT INTO openfood (code, product_name, image_url, energy_100g, fat_100g, proteins_100g, carbohydrates_100g, nutriscore_grade, created_at, updated_at) VALUES
(71, '*/Laurier', 'https://www.rebiffe.fr/117-large_default/laurier-frais.jpg', 313, 8.4, 7.6, 75, 'A', NOW(), NOW()),
(72, '*/Romarin', 'https://www.vitafruits.fr/285-large_default/romarin.jpg', 131, 5.9, 3.3, 20, 'A', NOW(), NOW()),
(73, '*/Sauge', 'https://soriavie.fr/wp-content/uploads/sauge.jpg', 315, 12.7, 10.6, 61, 'A', NOW(), NOW()),

(75, '*/Échalote', 'https://www.primeale.fr/app/uploads/cache/2023/09/echalote-239e1ba8-600x600.jpg', 72, 0.1, 2.5, 16.8, 'A', NOW(), NOW()),

(77, '*/Maïs', 'https://www.jaimefruitsetlegumes.ca/wp-content/uploads/2019/09/mais-scaled-e1647364654592.jpg', 96, 1.5, 3.3, 21, 'B', NOW(), NOW()),
(78, '*/Pois', 'https://images.radio-canada.ca/q_auto,w_1200/v1/alimentation/ingredient/16x9/petits-pois-ingredients-mordu.jpg', 81, 0.4, 5.4, 14, 'A', NOW(), NOW()),
(79, '*/Haricot blanc', 'https://www.academiedugout.fr/images/14349/1200-auto/haricot-blanc-copy.jpg?poix=50&poiy=50', 333, 0.9, 22.3, 60, 'B', NOW(), NOW()),
(80, '*/Haricot rouge', 'https://www.academiedugout.fr/images/14345/1200-auto/haricot-rouge-copy.jpg?poix=50&poiy=50', 337, 0.8, 23.6, 61, 'B', NOW(), NOW());
INSERT INTO openfood (code, product_name, image_url, energy_100g, fat_100g, proteins_100g, carbohydrates_100g, nutriscore_grade, created_at, updated_at) VALUES

(82, '*/Chou de Bruxelles', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQP7x96uGozNdd3CLTVNrbUo1x_EbV6TgyZ4Q&s', 43, 0.3, 3.4, 9, 'A', NOW(), NOW()),

(84, '*/Champignon de Paris', 'https://boutique.jardindelaborde.com/725-large_default/champignon-de-paris-pied-entier-france-kg.jpg', 22, 0.3, 3.1, 3.3, 'A', NOW(), NOW()),
(85, '*/Truffe noire', 'https://memeduquercy.com/311-large_default/truffes-fraiches-de-lalbenque.jpg', 92, 0.8, 7.6, 14, 'A', NOW(), NOW()),
(86, '*/Fève', 'https://i-dj.unimedias.fr/2023/09/12/dj105fevefo-650023c659211.jpg?auto=format%2Ccompress&crop=faces&cs=tinysrgb&fit=max&w=1050', 88, 0.4, 7.6, 17, 'A', NOW(), NOW()),

(89, '*/Patate violette', 'https://www.quefaireavec.com/upload/pomme-de-terre-violette-1655282031-47924-0.jpg', 86, 0.1, 1.6, 20, 'A', NOW(), NOW());

INSERT INTO openfood (code, product_name, image_url, energy_100g, fat_100g, proteins_100g, carbohydrates_100g, nutriscore_grade, created_at, updated_at) VALUES
(91, '*/Gingembre', 'https://www.saisons-fruits-legumes.fr//storage/food/April2023/crHUZSfWYbGDtMcIIqF7.png', 80, 0.8, 1.8, 17.8, 'A', NOW(), NOW()),
(92, '*/Curcuma', 'https://www.biotona.be/wp-content/uploads/Curcuma.jpg', 312, 3.3, 9.7, 67, 'A', NOW(), NOW()),
(93, '*/Avocat', 'https://static.libertyprim.com/files/familles/avocat-large.jpg?1569271724', 160, 14.7, 2, 8.5, 'B', NOW(), NOW()),
(94, '*/Tomate cerise', 'https://www.princedebretagne.com/sites/default/files/styles/540x350/public/2020-09/tomate-cerise-coeur-de-pigeon-pr%C3%A9sentation.png?itok=0oBVqqSf', 18, 0.2, 0.9, 3.9, 'A', NOW(), NOW()),
(95, '*/Châtaigne', 'https://www.specialfruit.com/fr/thumbnail/productFull/product-1422545664/chataigne.jpg', 213, 2.2, 2.4, 45, 'B', NOW(), NOW()),
(96, '*/Noix de pécan', 'https://www.passionpatisserie.fr/wp-content/uploads/2020/05/noix-de-pecan.jpg', 691, 72, 9.2, 13.9, 'C', NOW(), NOW()),
(97, '*/Prune', 'https://petitprimeur.fr/wp-content/uploads/2021/09/D62B1E48-E192-49C5-A5E5-8290C977DA2D.jpeg', 46, 0.3, 0.7, 11.4, 'A', NOW(), NOW()),
(98, '*/Myrtille', 'https://www.pharma-gdd.com/cache/advice_original/6d797274696c6c65c1f9776d.jpg', 57, 0.3, 0.7, 14.5, 'A', NOW(), NOW()),

(100, '*/Canneberge', 'https://www.dieti-natura.com/media/herbier/cache/b0c0919611ce43128a9a0d08c90f2b70/c/a/canneberge.jpg', 46, 0.1, 0.4, 12.2, 'A', NOW(), NOW());
INSERT INTO openfood (code, product_name, image_url, energy_100g, fat_100g, proteins_100g, carbohydrates_100g, nutriscore_grade, created_at, updated_at) VALUES
(101, '*/Raisin sec', 'https://viticulturevignoble.fr/wp-content/uploads/2013/03/Pasa-de-uva.jpg', 299, 0.5, 3.3, 79, 'B', NOW(), NOW()),
(102, '*/Paprika', 'https://observatoire-des-aliments.fr/wp-content/uploads/2020/05/extrait-de-paprika-liquide-696x696.jpg', 282, 12.9, 14.1, 55, 'A', NOW(), NOW()),


(108, '*/Figue sèche', 'https://lecababio.fr/163-thickbox_default/figues-sechees-bio-vrac-300-g-.jpg', 249, 0.9, 3.3, 64, 'B', NOW(), NOW());

INSERT INTO openfood (code, product_name, image_url, energy_100g, fat_100g, proteins_100g, carbohydrates_100g, nutriscore_grade, created_at, updated_at) VALUES

(112, '*/Graines de tournesol', 'https://anaca3.com/wp-content/uploads/2017/12/les-graines-de-tournesol-font-elles-maigrir-702x336.jpg', 584, 51.5, 20.8, 20, 'B', NOW(), NOW()),
(113, '*/Graines de sésame', 'https://www.epices.com/3266-large_default/graines-de-sesame.jpg', 573, 49.7, 17.7, 23.5, 'B', NOW(), NOW()),
(114, '*/Graines de courge', 'https://amoseeds.com/cdn/shop/articles/Graines_courge_bio_bienfaits_amoseeds.webp?v=1703236854', 559, 49, 30.2, 10.7, 'B', NOW(), NOW()),

(117, '*/Yuzu', 'https://www.bienmanger.com/tinyMceData/content/PageC/1484/yuzu2.jpg', 53, 0.3, 1, 13, 'A', NOW(), NOW()),

(120, '*/Tamarin', 'https://azmartinique.com/sites/azmartinique.com/files/styles/image_originale/public/fruits/tamarins.jpg?itok=-RpmzAEz', 239, 0.6, 2.8, 62.5, 'B', NOW(), NOW()),

(121, '*/Fruit du dragon', 'https://www.fruitselect.com/1480-thickbox_default/pitaya-rouge-unite-extra-frais.jpg', 50, 0.1, 1.1, 13, 'A', NOW(), NOW()),

(126, '*/Safran', 'https://images.sativus.eu/img/safran-et-fleur-du-crocus-sativus.webp', 310, 5.9, 11.4, 65, 'B', NOW(), NOW()),
(127, '*/Gombo', 'https://static.libertyprim.com/files/familles/gombo-large.jpg?1569271779', 33, 0.2, 1.9, 7.5, 'A', NOW(), NOW()),

(130, '*/Goyave', 'https://cdn.store-factory.com/www.culinaide.com/content/product_1578228s.jpg?v=1597994398', 68, 0.9, 2.6, 14, 'A', NOW(), NOW())

(135, '*/Nectarine', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ4iM7apqIS4yjbx5Dr1CldnVu0sr6YFduFkg&s', 44, 0.3, 1.1, 10.5, 'A', NOW(), NOW())

(150, "*/Concombre", "https://www.runnersworld.fr/wp-content/uploads/2014/06/Le-Concombre.jpg", 15, 0.1, 0.7, 3.6, "A", NOW(), NOW());

UPDATE openfood SET image_url = 'https://www.jaimefruitsetlegumes.ca/wp-content/uploads/2019/08/iStock_000007671231Large-e1565725651658.jpg' WHERE code = 1;
UPDATE openfood SET image_url = 'https://www.conservation-nature.fr/wp-content/uploads/visuel/fruit/shutterstock_1482501713.jpg' WHERE product_name = '*/Poire';
UPDATE openfood SET image_url = 'https://upload.wikimedia.org/wikipedia/commons/thumb/d/de/Capsicum_annuum_fruits_IMGP0049.jpg/240px-Capsicum_annuum_fruits_IMGP0049.jpg' WHERE product_name = '*/Poivron rouge';
UPDATE openfood SET image_url = 'https://www.jaimefruitsetlegumes.ca/wp-content/uploads/2019/09/courgette-scaled-e1639688670152-700x700.jpg' WHERE product_name = '*/courgette';
UPDATE openfood SET image_url = 'https://www.olfastory.com/sites/www.olfastory.com/files/styles/400x400/public/carotte.jpg?itok=odZy5Xdl' WHERE product_name = '*/carotte';
UPDATE openfood SET image_url = 'https://www.jaimefruitsetlegumes.ca/wp-content/uploads/2019/09/shutterstock_519244897-e1644266586399.jpg' WHERE product_name = '*/épinard';
UPDATE openfood SET image_url = 'https://www.jaimefruitsetlegumes.ca/wp-content/uploads/2019/09/32-1.png' WHERE product_name = '*/Laitue';
UPDATE openfood SET image_url = 'https://img-3.journaldesfemmes.fr/JQPYwAVDw9paMIYJ2IyA-LON8j4=/1500x/smart/23f0e9d66c2745c8b36b1a4c3c79d1a2/ccmcms-jdf/10662450.jpg' WHERE product_name = '*/Pêche';
UPDATE openfood SET image_url = 'https://media.gerbeaud.net/2024/01/640/pasteque.jpg' WHERE product_name = '*/Pastèque';
UPDATE openfood SET image_url = 'https://www.les-delices-du-jardin.fr/form/uploads/articles/pics/82_0_fotolia_70201084_xs.jpg' WHERE product_name = '*/Raisin';
UPDATE openfood SET image_url = 'https://static.aujardin.info/img/adb/framboises.jpg' WHERE product_name = '*/Framboise';
UPDATE openfood SET image_url = 'https://marche-frais.com/wp-content/uploads/2016/01/cassis1.jpg' WHERE product_name = '*/Cassis';
UPDATE openfood SET image_url = 'https://www.epices.com/838-large_default/paprika-doux.jpg' WHERE product_name = '*/Paprika';
UPDATE openfood SET image_url = 'https://static.libertyprim.com/files/varietes/concombre-hollandais-large.jpg?1569524167' WHERE product_name = '*/Concombre';
INSERT INTO openfood (code, product_name, image_url, energy_100g, fat_100g, proteins_100g, carbohydrates_100g, nutriscore_grade, created_at, updated_at) 
VALUES (170, '*/Citron', 'https://www.jaimefruitsetlegumes.ca/wp-content/uploads/2019/10/Fiche-aliment-Images-33-700x700.png', 29, 0.3, 1.1, 9.3, 'A', NOW(), NOW()),
(171, '*/Clémentine', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRRE5mUh20sVQZm9Uf80w89URGujJGRvXGbSQ&s', 47, 0.1, 0.9, 12, 'A', NOW(), NOW()),
(172, '*/Mandarine', 'https://img.passeportsante.net/1200x675/2018-05-22/i85740-.jpeg', 53, 0.3, 0.8, 13, 'A', NOW(), NOW()),
(173, '*/Pruneau', 'https://img-3.journaldesfemmes.fr/Tfu_XGUYTvYhRvWL5xCQhDQTM8c=/1500x/smart/02d36314ba374438881ad045c77dba94/ccmcms-jdf/24383713.jpg', 240, 0.4, 2.2, 63, 'B', NOW(), NOW());


