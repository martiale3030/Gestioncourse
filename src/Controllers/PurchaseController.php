<?php

namespace Controllers;

use Models\Purchase;
use PDO;

class PurchaseController
{
    private PDO $pdo;
    private Purchase $purchaseModel;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->purchaseModel = new Purchase($pdo);
    }

    /**
     * Page d'accueil / dashboard.
     * Affiche une vue synthétique avec accès rapide aux fonctionnalités.
     */
    public function dashboard(): void
    {
        // Récupération de l'historique pour quelques indicateurs
        $purchases = $this->purchaseModel->getAllPurchasesOrderedByDateDesc();
        $totalAmount = $this->purchaseModel->getTotalAmountForPurchases($purchases);
        $productNames = array_column($purchases, 'product_name');
        $topProduct = \Services\TopProductService::getTopProduct($productNames);

        require __DIR__ . '/../Views/purchase/dashboard.php';
    }

    public function index(): void
    {
        // Soumission du formulaire d'ajout
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_type'] ?? '') === 'create') {
            $productName = trim($_POST['product_name'] ?? '');
            $price = (float)($_POST['price'] ?? 0);
            $purchaseDate = $_POST['purchase_date'] ?? '';

            $errors = [];
            if ($productName === '') {
                $errors[] = 'Le nom du produit est obligatoire.';
            }
            if ($price <= 0) {
                $errors[] = 'Le prix doit être un nombre positif.';
            }
            if ($purchaseDate === '') {
                $errors[] = "La date d'achat est obligatoire.";
            }

            if (empty($errors)) {
                try {
                    $this->purchaseModel->addPurchase($productName, $price, $purchaseDate);
                    $successMessage = 'Achat ajouté avec succès.';
                } catch (\Throwable $e) {
                    $errors[] = "Erreur lors de l'enregistrement de l'achat : " . $e->getMessage();
                }
            }
        }

        // Récupération de l'historique
        $purchases = $this->purchaseModel->getAllPurchasesOrderedByDateDesc();
        $totalAmount = $this->purchaseModel->getTotalAmountForPurchases($purchases);

        // Top produit sur l'ensemble de la liste affichée (pour l'instant)
        $productNames = array_column($purchases, 'product_name');
        $topProduct = \Services\TopProductService::getTopProduct($productNames);

        // Affichage
        $errors = $errors ?? [];
        $successMessage = $successMessage ?? null;

        require __DIR__ . '/../Views/purchase/index.php';
    }

    public function edit(): void
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            http_response_code(400);
            echo "Achat introuvable.";
            return;
        }

        $errors = [];
        $purchase = $this->purchaseModel->getById($id);
        if (!$purchase) {
            http_response_code(404);
            echo "Achat introuvable.";
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_type'] ?? '') === 'update') {
            $productName = trim($_POST['product_name'] ?? '');
            $price = (float)($_POST['price'] ?? 0);
            $purchaseDate = $_POST['purchase_date'] ?? '';

            if ($productName === '') {
                $errors[] = 'Le nom du produit est obligatoire.';
            }
            if ($price <= 0) {
                $errors[] = 'Le prix doit être un nombre positif.';
            }
            if ($purchaseDate === '') {
                $errors[] = "La date d'achat est obligatoire.";
            }

            if (empty($errors)) {
                try {
                    $this->purchaseModel->updatePurchase($id, $productName, $price, $purchaseDate);
                    header('Location: ?controller=purchase&action=index');
                    exit;
                } catch (\Throwable $e) {
                    $errors[] = "Erreur lors de la mise à jour de l'achat : " . $e->getMessage();
                }
            }

            // On met à jour les valeurs affichées dans le formulaire
            $purchase['product_name'] = $productName;
            $purchase['price'] = $price;
            $purchase['purchase_date'] = $purchaseDate;
        }

        require __DIR__ . '/../Views/purchase/edit.php';
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo "Méthode non autorisée.";
            return;
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        if ($id <= 0) {
            http_response_code(400);
            echo "Achat introuvable.";
            return;
        }

        try {
            $this->purchaseModel->deletePurchase($id);
        } catch (\Throwable $e) {
            // Pour rester simple ici on ne gère pas le message d'erreur dans la vue
        }

        header('Location: ?controller=purchase&action=index');
        exit;
    }
}

