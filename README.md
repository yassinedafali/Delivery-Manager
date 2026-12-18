1 -Pour CREATE DATABASE delivery_service:
=>  CREATE DATABASE delivery_service;

2 -camande pour vue les base donnes :
   =>  show base donnes

3  -pour choise le base donne biblotique :

   =>   use delivery_service;

4 -on va create table couriers:
   =>  <--  create table couriers(
    -> id int Auto_increment primary key,
    -> name varchar(100) not null unique ,
    -> phone varchar(29) not null,
    -> vehicle_type ENUM('motorcycle', 'car') NOT NULL,
    ->     description TEXT);  -->
 5 - on va create table deliveries:
   =>  <--CREATE TABLE deliveries (
    ->     id INT AUTO_INCREMENT PRIMARY KEY,
    ->     order_reference VARCHAR(50) NOT NULL,
    ->     description VARCHAR(100) NOT NULL,
    ->     amount DECIMAL(10,2) NOT NULL CHECK (amount > 0),
    ->     status ENUM('pending', 'delivered') NOT NULL,
    ->     delivery_date DATE NOT NULL,
    ->     courier_id INT NOT NULL,
    -> 
    ->     FOREIGN KEY (courier_id) REFERENCES couriers(id)
   )-->
     
  6 -  Consultez le tableau que j'ai créé.
  => show tables
     

  7 - Ajout  les 6 livreurs avec leurs coordonnées
  
  => INSERT INTO couriers (name, phone, vehicle_type, description)
    -> VALUES
    -> ('Youssef Amrani', '0612345001', 'motorcycle', 'Delivery in Safi'),
    -> ('Ahmed Karim', '0612345002', 'car', 'Experienced courier'),
    -> ('Hamza Naji', '0612345003', 'motorcycle', NULL),
    -> ('Omar Fathi', '0612345004', 'car', 'Available full time'),
    -> ('Anas Berrada', '0612345005', 'motorcycle', NULL),
    -> ('Mehdi Saidi', '0612345006', 'car', 'Weekend delivery');

  8 - Ajout  20 comandes avec leurs coordonnees

  => INSERT INTO deliveries (
    ->     order_reference,
    ->     description,
    ->     amount,
    ->     status,
    ->     delivery_date,
    ->     courier_id
    -> )
    -> VALUES
    -> ('DAF001', 'Pizza delivery', 85.00, 'delivered', '2026-07-05', 1),
    -> ('DAF002', 'Clothes delivery', 250.00, 'pending', '2026-07-08', 2),
    -> ('DAF003', 'Medicine delivery', 120.00, 'delivered', '2026-07-12', 3),
    -> ('DAF004', 'Electronics delivery', 850.00, 'delivered', '2026-07-18', 4),
    -> ('DAF005', 'Grocery delivery', 175.00, 'pending', '2026-07-23', 5),
    -> 
    -> ('DAF006', 'Laptop delivery', 3200.00, 'delivered', '2026-08-02', 1),
    -> ('DAF007', 'Book delivery', 65.00, 'pending', '2026-08-06', 2),
    -> ('DAF008', 'Restaurant order', 95.00, 'delivered', '2026-08-10', 3),
    -> ('DAF009', 'Furniture delivery', 1250.00, 'pending', '2026-08-15', 4),
    -> ('DAF010', 'Phone delivery', 1800.00, 'delivered', '2026-08-21', 5),
    -> 
    -> ('DAF011', 'Pizza and drinks', 140.00, 'pending', '2026-09-03', 1),
    -> ('DAF012', 'Computer accessories', 560.00, 'delivered', '2026-09-07', 2),
    -> ('DAF013', 'Medical products', 220.00, 'delivered', '2026-09-11', 3),
    -> ('DAF014', 'Television delivery', 2400.00, 'pending', '2026-09-16', 4),
    -> ('DAF015', 'Supermarket order', 310.00, 'delivered', '2026-09-25', 5),
    -> 
    -> ('DAF016', 'Smartphone delivery', 2100.00, 'delivered', '2026-10-02', 1),
    -> ('DAF017', 'Clothing order', 450.00, 'pending', '2026-10-06', 2),
    -> ('DAF018', 'Restaurant meal', 75.00, 'delivered', '2026-10-12', 3),
    -> ('DAF019', 'Office equipment', 950.00, 'delivered', '2026-10-19', 4),
    -> ('DAF020', 'Grocery products', 190.00, 'pending', '2026-10-26', 5),
    -> 
    -> ('DAF021', 'Gaming console', 2800.00, 'delivered', '2026-11-04', 1),
    -> ('DAF022', 'Books and stationery', 130.00, 'pending', '2026-11-08', 2),
    -> ('DAF023', 'Medicine and vitamins', 160.00, 'delivered', '2026-11-12', 3),
    -> ('DAF024', 'Washing machine', 3500.00, 'pending', '2026-11-17', 4),
    -> ('DAF025', 'Food delivery', 110.00, 'delivered', '2026-11-22', 5),
    -> 
    -> ('DAF026', 'Camera delivery', 1750.00, 'delivered', '2026-11-25', 1),
    -> ('DAF027', 'Shoes delivery', 390.00, 'pending', '2026-11-27', 2),
    -> ('DAF028', 'Restaurant order', 90.00, 'delivered', '2026-11-28', 3),
    -> ('DAF029', 'Air conditioner', 4200.00, 'pending', '2026-11-29', 4),
    -> ('DAF030', 'bread msaman', 70.00, 'delivered', '2026-11-30', 5);


  8 - show les modification 
    
    => select * from deliveries;
    => select * from couriers;

  9 - update table couriers 
  
  => update couriers set name='aslam taheri' where name='Hamza Naji';
   <where est conditions >
 
 10 - affichage  le update 

=>  selesct * from couriers 
 
 11 - update date de un comande 
  => update deliveries
    -> set delivery_date="2026-12-15"
    -> where order_reference ="daf017";

12 - affichage update de comande
 => select * from deliveries;


13 - delete une comande 
 
 => delete update deliveries where amount = 70.00;


    -> where amount = 70.00;
14 - ajoute comande annuler 
=> INSERT INTO deliveries
    -> (order_reference, description, amount, status, delivery_date, courier_id)
    -> VALUES
    -> ('DAF030', 'bread msaman', 70.00, 'pending', '2026-12-15', 5);

    
15 - pour affichage 

=> select * from deliveries ;
::

16- Afficher les livraisons en attente
=> select * from deliveries 
    -> where status="pending";

17- Afficher les livraisons effectuées
=> select * from deliveries 
    -> where status!="pending";

18-Livraisons dont le montant dépasse 500
DH
=>select *  from deliveries where amount>500;

19-Livraisons effectuées entre deux dates
=> SELECT *
    -> FROM deliveries
    -> WHERE delivery_date BETWEEN '2026-07-18' AND '2026-12-16';
20 - Livraisons d'un livreur précis
  => select * from delivreries
  where courier_id=1;
  21-Description contenant un mot précis

 => SELECT *
FROM deliveries
WHERE description LIKE '%pizza%';

22-Livraisons triées par date ou par montant
=>select * from deliveries order by  delivery_date  asc;
=>select * from deliveries order by  delivery_date  desc;
23- Les 5 livraisons aux montants les plus
élevés
=>select * from deliveries order by amount desc 
    -> limit 5;
24-Les 10 dernières livraisons enregistrées

=> SELECT *
    -> FROM deliveries
    -> ORDER BY id DESC
    -> LIMIT 10;
jour 
25- Montant total des livraisons
select sum(amount) as total from deliveries;
26-Montant total des livraisons effectuées
select sum(amount) as total_delivered from deliveries
where status ="delivered";
27-Montant total des livraisons en attente
select sum (pending)from deliveries
where status ="pending";
28-Nombre total de livraisons
=> select count(*) as count from deliveries;
30-nomber avg deliveries
=>select avg(id) as count from deliveries;
31-La livraison au montant le plus élevé
=>select max(amount) from deliveries;
32- La livraison au montant le moins élevé
=>select min(amount) from deliveries;
33-Montant total des livraisons effectuées
pendant un mois précis
=> select sum(amount) from deliveries WHERE delivery_date BETWEEN '2026-07-01' AND '2026-08-01';
34-Nombre de livraisons effectuées pendant
un mois précis
=> select count(*) from deliveries WHERE delivery_date BETWEEN '2026-07-01' AND '2026-08-01';


/bonnes 
35-Chaque livraison avec le nom du livreur
=>   SELECT * FROM deliveries INNER JOIN couriers ON deliveries.courier_id = couriers.id;
36-Tous les livreurs avec leur nombre de livraisons, y compris ceux à zéro
=> SELECT couriers.name, COUNT(deliveries.id) AS nombre_livraisons
FROM couriers
LEFT JOIN deliveries
ON couriers.id = deliveries.courier_id
GROUP BY couriers.id, couriers.name;
37- Afficher les livreurs qui n'ont aucune livraison
SELECT couriers.*
FROM couriers
LEFT JOIN deliveries
ON couriers.id = deliveries.courier_id
WHERE deliveries.id IS NULL;
38 - Montant total des livraisons pour chaque livreur
SELECT couriers.name, SUM(deliveries.amount) AS total
FROM couriers
INNER JOIN deliveries
ON couriers.id = deliveries.courier_id
GROUP BY couriers.id, couriers.name;
39 - Nombre de livraisons effectuées par chaque livreur
SELECT couriers.name, COUNT(deliveries.id) AS nombre_livraisons
FROM couriers
INNER JOIN deliveries
ON couriers.id = deliveries.courier_id
WHERE deliveries.status = 'delivered'
GROUP BY couriers.id, couriers.name;
40 - Livreurs dont le montant total des livraisons dépasse 5000 DH
SELECT couriers.name, SUM(deliveries.amount) AS total
FROM couriers
INNER JOIN deliveries
ON couriers.id = deliveries.courier_id
GROUP BY couriers.id, couriers.name
HAVING SUM(deliveries.amount) > 5000;
41 - Le mois qui possède le montant total des livraisons le plus élevé
SELECT
    YEAR(delivery_date) AS annee,
    MONTH(delivery_date) AS mois,
    SUM(amount) AS total
FROM deliveries
GROUP BY YEAR(delivery_date), MONTH(delivery_date)
ORDER BY total DESC
LIMIT 1;
42 - Afficher les livraisons dont le montant est supérieur à la moyenne
SELECT *
FROM deliveries
WHERE amount > (
    SELECT AVG(amount)
    FROM deliveries
);
43 - Comparer le montant total des livraisons de deux mois
SELECT
    SUM(CASE
        WHEN MONTH(delivery_date) = 7 THEN amount
        ELSE 0
    END) AS total_juillet,

    SUM(CASE
        WHEN MONTH(delivery_date) = 8 THEN amount
        ELSE 0
    END) AS total_aout

FROM deliveries
WHERE YEAR(delivery_date) = 2026;









# Delivery Service

## Présentation du projet

Delivery Service est une application de gestion des livraisons développée dans le cadre de la formation YouCode.

L'objectif est de gérer les commandes, les livreurs et les opérations de livraison à l'aide d'une base de données MySQL.

## Technologies utilisées

- HTML5
- CSS3
- PHP
- MySQL
- PDO

## Fonctionnalités

- Gestion des livreurs.
- Enregistrement des livraisons.
- Association d'une livraison à un livreur.
- Gestion du statut des livraisons.
- Recherche et filtrage des livraisons.
- Calcul de statistiques avec SQL.
- Connexion à la base de données avec PDO.
- Insertion des livraisons avec des requêtes préparées.

## Structure du projet

```text
Delivery-Manager/
│
├── index.php
├── ajouter.php
├── connexion.php
├── database.sql
├── data.sql
├── queries.sql
└── README.md
```

## Installation

1. Cloner le projet :

```bash
git clone URL_DU_REPOSITORY
```

2. Créer la base de données `delivery_service`.

3. Exécuter les fichiers SQL :
   - `database.sql`
   - `data.sql`

4. Configurer les informations de connexion dans `connexion.php`.

5. Lancer le serveur PHP :

```bash
php -S localhost:8000
```

6. Ouvrir dans le navigateur :

```text
http://localhost:8000
```

## Sécurité

Les requêtes préparées PDO sont utilisées pour sécuriser les opérations d'insertion et limiter les risques d'injection SQL.

## Auteur

Réalisé par **Yassine Dafali**.

Formation : YouCode – UM6P / OCP