<?php

namespace Models;

use PDO;

class Purchase
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function addPurchase(string $productName, float $price, string $purchaseDate): void
    {
        // Transaction simple pour gérer produit + achat
        $this->pdo->beginTransaction();

        try {
            // Insérer le produit s'il n'existe pas encore
            $stmt = $this->pdo->prepare('SELECT id FROM products WHERE name = ?');
            $stmt->execute([$productName]);
            $product = $stmt->fetch();

            if ($product) {
                $productId = (int)$product['id'];
            } else {
                $stmt = $this->pdo->prepare('INSERT INTO products (name) VALUES (?)');
                $stmt->execute([$productName]);
                $productId = (int)$this->pdo->lastInsertId();
            }

            // Insérer l'achat
            $stmt = $this->pdo->prepare('
                INSERT INTO purchases (product_id, price, purchase_date)
                VALUES (?, ?, ?)
            ');
            $stmt->execute([$productId, $price, $purchaseDate]);

            $this->pdo->commit();
        } catch (\Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function getById(int $id): ?array
    {
        $sql = '
            SELECT p.id,
                   pr.name AS product_name,
                   p.price,
                   p.purchase_date
            FROM purchases p
            JOIN products pr ON p.product_id = pr.id
            WHERE p.id = ?
        ';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    public function updatePurchase(int $id, string $productName, float $price, string $purchaseDate): void
    {
        $this->pdo->beginTransaction();

        try {
            // Retrouver ou créer le produit correspondant
            $stmt = $this->pdo->prepare('SELECT id FROM products WHERE name = ?');
            $stmt->execute([$productName]);
            $product = $stmt->fetch();

            if ($product) {
                $productId = (int)$product['id'];
            } else {
                $stmt = $this->pdo->prepare('INSERT INTO products (name) VALUES (?)');
                $stmt->execute([$productName]);
                $productId = (int)$this->pdo->lastInsertId();
            }

            // Mettre à jour l'achat
            $stmt = $this->pdo->prepare('
                UPDATE purchases
                SET product_id = ?, price = ?, purchase_date = ?
                WHERE id = ?
            ');
            $stmt->execute([$productId, $price, $purchaseDate, $id]);

            $this->pdo->commit();
        } catch (\Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function deletePurchase(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM purchases WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function getAllPurchasesOrderedByDateDesc(): array
    {
        $sql = '
            SELECT p.id,
                   pr.name AS product_name,
                   p.price,
                   p.purchase_date
            FROM purchases p
            JOIN products pr ON p.product_id = pr.id
            ORDER BY p.purchase_date DESC, p.id DESC
        ';
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function getTotalAmountForPurchases(array $purchases): float
    {
        $total = 0.0;
        foreach ($purchases as $purchase) {
            $total += (float)$purchase['price'];
        }
        return $total;
    }
}

