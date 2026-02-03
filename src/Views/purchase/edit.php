<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un achat - Gestion des courses</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f5f5f5; }
        h1, h2 { color: #333; }
        .container { max-width: 700px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        form { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; align-items: end; margin-top: 10px; }
        label { display: block; font-weight: bold; margin-bottom: 4px; }
        input[type="text"], input[type="number"], input[type="date"] {
            width: 100%; padding: 6px 8px; border: 1px solid #ccc; border-radius: 4px;
        }
        button { padding: 8px 12px; border: none; border-radius: 4px; background-color: #007bff; color: #fff; cursor: pointer; }
        button:hover { background-color: #0056b3; }
        .errors { background: #ffe6e6; border: 1px solid #ff9999; color: #990000; padding: 10px; margin-bottom: 10px; border-radius: 4px; }
        .actions { display:flex; justify-content:space-between; margin-top:16px; }
        a.link { font-size:14px; text-decoration:none; color:#007bff; }
    </style>
</head>
<body>
<div class="container">
    <header style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
        <h1 style="margin:0;">Modifier un achat</h1>
        <nav>
            <a href="?controller=purchase&action=index" class="link">← Retour à la liste des achats</a>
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

    <h2>Achat #<?= (int)$purchase['id'] ?></h2>

    <form method="post">
        <input type="hidden" name="form_type" value="update">
        <div>
            <label for="product_name">Produit</label>
            <input type="text" name="product_name" id="product_name"
                   value="<?= htmlspecialchars($purchase['product_name'], ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <div>
            <label for="price">Prix (€)</label>
            <input type="number" name="price" id="price" min="0.01" step="0.01"
                   value="<?= htmlspecialchars((string)$purchase['price'], ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <div>
            <label for="purchase_date">Date d'achat</label>
            <input type="date" name="purchase_date" id="purchase_date"
                   value="<?= htmlspecialchars($purchase['purchase_date'], ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        <div class="actions">
            <a href="?controller=purchase&action=index" class="link">Annuler</a>
            <button type="submit">Enregistrer les modifications</button>
        </div>
    </form>
</div>
</body>
</html>

