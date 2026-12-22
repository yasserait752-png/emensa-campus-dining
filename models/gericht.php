<?php

/** Retrieve dishes and their related categories and allergens for the menu. */
function db_gericht_select_all(?int $categoryId = null): array
{
    $db = connectdb();
    try {
        $sql = "SELECT g.id, g.name, g.beschreibung, g.preisintern, g.preisextern,
                       g.bildname, g.vegetarisch, g.vegan,
                       GROUP_CONCAT(DISTINCT k.name ORDER BY k.name SEPARATOR ', ') AS kategorien,
                       GROUP_CONCAT(DISTINCT a.name ORDER BY a.name SEPARATOR ', ') AS allergene
                FROM gericht g
                LEFT JOIN gericht_hat_kategorie gk ON gk.gericht_id = g.id
                LEFT JOIN kategorie k ON k.id = gk.kategorie_id
                LEFT JOIN gericht_hat_allergen ga ON ga.gericht_id = g.id
                LEFT JOIN allergen a ON a.code = ga.code";
        if ($categoryId !== null) {
            $sql .= ' WHERE EXISTS (SELECT 1 FROM gericht_hat_kategorie filter WHERE filter.gericht_id = g.id AND filter.kategorie_id = ?)';
        }
        $sql .= ' GROUP BY g.id, g.name, g.beschreibung, g.preisintern, g.preisextern, g.bildname, g.vegetarisch, g.vegan ORDER BY g.name';
        $stmt = $db->prepare($sql);
        if ($categoryId !== null) {
            $stmt->bind_param('i', $categoryId);
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    } finally {
        $db->close();
    }
}
