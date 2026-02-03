<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des courses</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f5f5f5; }
        h1, h2 { color: #333; }
        .container { max-width: 900px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        form { margin-bottom: 30px; display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; align-items: end; }
        label { display: block; font-weight: bold; margin-bottom: 4px; }
        input[type="text"], input[type="number"], input[type="date"] {
            width: 100%; padding: 6px 8px; border: 1px solid #ccc; border-radius: 4px;
        }
        button { padding: 8px 12px; border: none; border-radius: 4px; background-color: #007bff; color: #fff; cursor: pointer; }
        button:hover { background-color: #0056b3; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f0f0f0; }
        .errors { background: #ffe6e6; border: 1px solid #ff9999; color: #990000; padding: 10px; margin-bottom: 10px; border-radius: 4px; }
        .success { background: #e6ffea; border: 1px solid #99ffb3; color: #006622; padding: 10px; margin-bottom: 10px; border-radius: 4px; }
        .summary { margin-top: 20px; padding: 10px; background: #f9f9f9; border-radius: 4px; }
    </style>
</head>
<body>
<div class="container">
    <header style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
        <h1 style="margin:0;">Gestion des courses</h1>
        <nav>
            <a href="?controller=purchase&action=dashboard"
               style="font-size:14px;text-decoration:none;color:#007bff;">← Retour au dashboard</a>
        </nav>
    </header>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (!empty($successMessage)): ?>
        <div class="success">
            <?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <h2 id="ajout">Ajouter un achat</h2>
    <form method="post">
        <input type="hidden" name="form_type" value="create">
        <div>
            <label for="product_name">Produit</label>
            <input type="text" name="product_name" id="product_name" required>
        </div>
        <div>
            <label for="price">Prix (€)</label>
            <input type="number" name="price" id="price" min="0.01" step="0.01" required>
        </div>
        <div>
            <label for="purchase_date">Date d'achat</label>
            <input type="date" name="purchase_date" id="purchase_date" required>
        </div>
        <div>
            <button type="submit">Enregistrer</button>
        </div>
    </form>

    <h2 id="historique">Historique des achats</h2>
    <?php if (empty($purchases)): ?>
        <p>Aucun achat pour le moment.</p>
    <?php else: ?>
        <table>
            <thead>
            <tr>
                <th>Produit</th>
                <th>Prix (€)</th>
                <th>Date d'achat</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($purchases as $purchase): ?>
                <tr>
                    <td><?= htmlspecialchars($purchase['product_name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= number_format((float)$purchase['price'], 2, ',', ' ') ?></td>
                    <td><?= htmlspecialchars($purchase['purchase_date'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <a href="?controller=purchase&action=edit&id=<?= (int)$purchase['id'] ?>"
                           style="margin-right:8px;color:#007bff;text-decoration:none;">Modifier</a>
                        <form method="post" action="?controller=purchase&action=delete" style="display:inline;"
                              onsubmit="return confirm('Supprimer cet achat ?');">
                            <input type="hidden" name="id" value="<?= (int)$purchase['id'] ?>">
                            <button type="submit" style="background:#dc3545;color:#fff;padding:4px 8px;border-radius:3px;border:none;cursor:pointer;">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="summary" id="bilan">
        <p><strong>Bilan financier</strong> (total des dépenses sur la liste affichée) :
            <?= number_format($totalAmount, 2, ',', ' ') ?> €</p>
        <p id="top-produit"><strong>Top produit</strong> (le plus acheté en nombre d'occurrences sur la liste affichée) :
            <?= $topProduct !== null
                ? htmlspecialchars($topProduct, ENT_QUOTES, 'UTF-8')
                : 'Aucun' ?>
        </p>
    </div>
</div>
</body>
</html>

