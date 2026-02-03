<?php

require_once __DIR__ . '/../src/Services/TopProductService.php';

use Services\TopProductService;

/**
 * Petit script de test unitaire "maison" (sans PHPUnit) pour la fonction Top produit.
 *
 * Exécution :
 *   php tests/TopProductTest.php
 */

function assertEquals($expected, $actual, string $message = ''): void
{
    if ($expected !== $actual) {
        echo "ÉCHEC: $message\n";
        echo "  Attendu : " . var_export($expected, true) . "\n";
        echo "  Obtenu  : " . var_export($actual, true) . "\n";
        exit(1);
    }
}

// Scénario demandé :
// Fournir une liste ("Pomme", "poire", "pomme ") et vérifier que
// la fonction retourne bien "Pomme" (normalisation casse + espaces).
$listeProduits = ['Pomme', 'poire', 'pomme '];
$resultat = TopProductService::getTopProduct($listeProduits);
assertEquals('Pomme', $resultat, 'Top produit sur ["Pomme", "poire", "pomme "] doit être "Pomme".');

// Quelques scénarios supplémentaires pour sécuriser la logique :

// 1) Liste vide -> null
$resultat = TopProductService::getTopProduct([]);
assertEquals(null, $resultat, 'Top produit sur liste vide doit être null.');

// 2) Gestion de la casse et des espaces
$listeProduits = ['  Riz', 'riz', 'RIZ ', 'lait'];
$resultat = TopProductService::getTopProduct($listeProduits);
assertEquals('Riz', $resultat, 'Top produit doit normaliser la casse et les espaces, et retourner la première forme rencontrée.');

echo "Tous les tests TopProductService::getTopProduct ont réussi.\n";

