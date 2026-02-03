<?php

namespace Services;

class TopProductService
{
    /**
     * Retourne le nom du produit le plus fréquent dans la liste.
     * Si la liste est vide, retourne null.
     */
    public static function getTopProduct(array $products): ?string
    {
        if (empty($products)) {
            return null;
        }

        // Normalisation simple : trim et mise en minuscules pour le comptage
        $normalizedCounts = [];
        $originalForms = [];

        foreach ($products as $product) {
            $original = trim((string)$product);
            if ($original === '') {
                continue;
            }
            $normalized = mb_strtolower($original, 'UTF-8');

            if (!isset($normalizedCounts[$normalized])) {
                $normalizedCounts[$normalized] = 0;
                // On mémorise la première forme telle qu'elle a été écrite
                $originalForms[$normalized] = $original;
            }
            $normalizedCounts[$normalized]++;
        }

        if (empty($normalizedCounts)) {
            return null;
        }

        // Recherche du max
        $topNormalized = null;
        $topCount = -1;

        foreach ($normalizedCounts as $name => $count) {
            if ($count > $topCount) {
                $topCount = $count;
                $topNormalized = $name;
            }
        }

        return $topNormalized !== null ? $originalForms[$topNormalized] : null;
    }
}

