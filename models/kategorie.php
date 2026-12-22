<?php

function db_kategorie_select_all(): array
{
    $db = connectdb();
    try {
        return $db->query('SELECT id, name FROM kategorie ORDER BY name')->fetch_all(MYSQLI_ASSOC);
    } finally {
        $db->close();
    }
}
