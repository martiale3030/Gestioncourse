CREATE DATABASE IF NOT EXISTS gestion_courses
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

-- On se place sur la base
USE gestion_courses;

/* ============================================================================
   1) Fonctionnalité : Ajout d'achat / Historisation
      -> Tables : products, purchases
   ========================================================================== */

-- Table des produits (noms uniques)
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_products_name (name)
);

/* ---------------------------------------------------------------------------
   2) Fonctionnalité : Historique des achats trié par date
      -> La table purchases stocke chaque achat avec la date.
   ------------------------------------------------------------------------- */

-- Table des achats
CREATE TABLE IF NOT EXISTS purchases (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  price DECIMAL(10,2) NOT NULL CHECK (price >= 0),
  purchase_date DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  CONSTRAINT fk_purchases_product
    FOREIGN KEY (product_id)
    REFERENCES products(id)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,

  INDEX idx_purchases_date (purchase_date),
  INDEX idx_purchases_product (product_id)
);

/* ============================================================================
   3) Fonctionnalité : "Top produit"
      -> Calculé dans le code PHP à partir des lignes de purchases
         (aucune table supplémentaire nécessaire).

   4) Fonctionnalité : Bilan financier
      -> Somme de la colonne price dans purchases sur la liste affichée.
   ========================================================================== */

