<?php

/** Save a submitter and their dish suggestion atomically. */
function db_wunschgericht_create(string $name, string $email, string $dish, string $description): void
{
    $db = connectdb();
    $db->begin_transaction();
    try {
        $stmt = $db->prepare('INSERT INTO ersteller_in (name, email) VALUES (?, ?) ON DUPLICATE KEY UPDATE ersteller_id = LAST_INSERT_ID(ersteller_id)');
        $stmt->bind_param('ss', $name, $email);
        $stmt->execute();
        $submitterId = $db->insert_id;
        $stmt->close();
        $stmt = $db->prepare('INSERT INTO wunschgericht (name, beschreibung, erstellungsdatum, ersteller_id) VALUES (?, ?, NOW(), ?)');
        $stmt->bind_param('ssi', $dish, $description, $submitterId);
        $stmt->execute();
        $db->commit();
    } catch (Throwable $exception) {
        $db->rollback();
        throw $exception;
    } finally {
        $db->close();
    }
}
