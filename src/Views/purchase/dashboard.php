<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Gestion des courses</title>
    <style>
        :root {
            --primary: #007bff;
            --primary-light: #e6f0ff;
            --bg: #f5f5f5;
            --card-bg: #ffffff;
            --text-main: #333333;
            --muted: #777777;
        }
        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: var(--bg);
            color: var(--text-main);
        }
        .navbar {
            background: #ffffff;
            border-bottom: 1px solid #e0e0e0;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .navbar-title {
            font-size: 20px;
            font-weight: bold;
        }
        .navbar-links a {
            margin-left: 16px;
            text-decoration: none;
            color: var(--text-main);
            font-size: 14px;
        }
        .navbar-links a.primary-link {
            padding: 6px 12px;
            border-radius: 4px;
            background-color: var(--primary);
            color: #fff;
        }
        .navbar-links a.primary-link:hover {
            background-color: #0056b3;
        }
        .container {
            max-width: 1100px;
            margin: 24px auto;
            padding: 0 16px 32px;
        }
        h1 {
            margin: 0 0 8px;
        }
        .subtitle {
            color: var(--muted);
            margin-bottom: 24px;
        }
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }
        .kpi-card {
            background: var(--card-bg);
            padding: 16px 18px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .kpi-label {
            font-size: 13px;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 6px;
        }
        .kpi-value {
            font-size: 22px;
            font-weight: bold;
        }
        .kpi-help {
            font-size: 12px;
            color: var(--muted);
            margin-top: 4px;
        }
        .card-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }
        .feature-card {
            background: var(--card-bg);
            border-radius: 10px;
            padding: 18px 20px 16px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.06);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .feature-title {
            font-size: 18px;
            margin-bottom: 6px;
        }
        .feature-desc {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 12px;
        }
        .feature-meta {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 12px;
        }
        .feature-actions {
            display: flex;
            justify-content: flex-end;
        }
        .btn {
            padding: 8px 14px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-primary {
            background-color: var(--primary);
            color: #ffffff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            font-size: 11px;
            border-radius: 999px;
            background-color: var(--primary-light);
            color: var(--primary);
            margin-left: 6px;
        }
        @media (max-width: 768px) {
            .kpi-grid {
                grid-template-columns: 1fr;
            }
            .card-grid {
                grid-template-columns: 1fr;
            }
            .navbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
            .navbar-links {
                display: flex;
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
<header class="navbar">
    <div class="navbar-title">Gestion des courses – Dashboard</div>
    <nav class="navbar-links">
        <a href="?controller=purchase&action=dashboard">Dashboard</a>
        <a href="?controller=purchase&action=index" class="primary-link">Gestion des achats</a>
    </nav>
</header>

<main class="container">
    <h1>Vue d'ensemble</h1>
    <p class="subtitle">Pilote rapidement tes achats, ton historique, ton top produit et ton budget.</p>

    <?php
    $purchaseCount = is_array($purchases) ? count($purchases) : 0;
    ?>

    <section class="kpi-grid">
        <article class="kpi-card">
            <div class="kpi-label">Nombre d'achats</div>
            <div class="kpi-value"><?= (int)$purchaseCount ?></div>
            <div class="kpi-help">Total des lignes dans l'historique.</div>
        </article>
        <article class="kpi-card">
            <div class="kpi-label">Bilan financier</div>
            <div class="kpi-value"><?= number_format((float)$totalAmount, 2, ',', ' ') ?> €</div>
            <div class="kpi-help">Somme de tous les montants enregistrés.</div>
        </article>
        <article class="kpi-card">
            <div class="kpi-label">Top produit</div>
            <div class="kpi-value">
                <?= $topProduct !== null
                    ? htmlspecialchars($topProduct, ENT_QUOTES, 'UTF-8')
                    : 'Aucun pour le moment' ?>
            </div>
            <div class="kpi-help">Produit le plus acheté en nombre d'occurrences.</div>
        </article>
    </section>

    <section class="card-grid">
        <article class="feature-card">
            <div>
                <h2 class="feature-title">
                    Ajout d'achat
                    <span class="badge">Formulaire</span>
                </h2>
                <p class="feature-desc">
                    Enregistre chaque nouvelle course avec le nom du produit, son prix et la date d'achat.
                </p>
                <p class="feature-meta">
                    Les produits sont historisés automatiquement pour être réutilisés dans les analyses.
                </p>
            </div>
            <div class="feature-actions">
                <a href="?controller=purchase&action=index#ajout" class="btn btn-primary">Aller au formulaire</a>
            </div>
        </article>

        <article class="feature-card">
            <div>
                <h2 class="feature-title">
                    Historique des achats
                    <span class="badge">Liste ordonnée</span>
                </h2>
                <p class="feature-desc">
                    Consulte la liste complète de tes achats, triés du plus récent au plus ancien.
                </p>
                <p class="feature-meta">
                    Chaque ligne affiche le produit, son prix et la date d'achat pour une traçabilité complète.
                </p>
            </div>
            <div class="feature-actions">
                <a href="?controller=purchase&action=index#historique" class="btn btn-primary">Voir l'historique</a>
            </div>
        </article>

        <article class="feature-card">
            <div>
                <h2 class="feature-title">
                    Analyse "Top produit"
                    <span class="badge">Statistiques</span>
                </h2>
                <p class="feature-desc">
                    Identifie automatiquement le produit le plus acheté en nombre d'occurrences.
                </p>
                <p class="feature-meta">
                    Le calcul se base sur la liste affichée&nbsp;: si tu ajoutes de nouveaux achats, le top se met à jour.
                </p>
            </div>
            <div class="feature-actions">
                <a href="?controller=purchase&action=index#top-produit" class="btn btn-primary">Voir le top produit</a>
            </div>
        </article>

        <article class="feature-card">
            <div>
                <h2 class="feature-title">
                    Bilan financier
                    <span class="badge">Total dépenses</span>
                </h2>
                <p class="feature-desc">
                    Visualise en un coup d'œil le montant total dépensé sur la période affichée.
                </p>
                <p class="feature-meta">
                    Utile pour suivre ton budget courses semaine après semaine.
                </p>
            </div>
            <div class="feature-actions">
                <a href="?controller=purchase&action=index#bilan" class="btn btn-primary">Voir le bilan</a>
            </div>
        </article>
    </section>
</main>
</body>
</html>

