<?php

/** Verify a password and record the login outcome within a single transaction. */
function db_benutzer_login_transaction(string $email, string $password): ?array
{
    $db = connectdb();
    $db->begin_transaction();
    try {
        $stmt = $db->prepare('SELECT id, name, passwort FROM benutzer WHERE email = ? FOR UPDATE');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        // The university prototype used a salted SHA-1 value. Upgrade a valid
        // legacy password on login so existing accounts can migrate safely.
        $valid = $user && password_verify($password, $user['passwort']);
        $legacy = $user && preg_match('/^[a-f0-9]{40}$/i', $user['passwort'])
            && hash_equals(strtolower($user['passwort']), sha1('eM5!' . $password));
        $success = $valid || $legacy;

        if ($success) {
            $id = (int) $user['id'];
            if ($legacy || password_needs_rehash($user['passwort'], PASSWORD_DEFAULT)) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $db->prepare('UPDATE benutzer SET passwort = ? WHERE id = ?');
                $stmt->bind_param('si', $hash, $id);
                $stmt->execute();
                $stmt->close();
            }
            $stmt = $db->prepare('CALL sp_increment_anzahlanmeldungen(?)');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
            while ($db->more_results() && $db->next_result()) {
                if ($result = $db->store_result()) {
                    $result->free();
                }
            }
            $stmt = $db->prepare('UPDATE benutzer SET letzteanmeldung = NOW() WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
        } elseif ($user) {
            $stmt = $db->prepare('UPDATE benutzer SET letzterfehler = NOW() WHERE id = ?');
            $stmt->bind_param('i', $user['id']);
            $stmt->execute();
        }
        $db->commit();
        return $success ? ['id' => (int) $user['id'], 'name' => $user['name']] : null;
    } catch (Throwable $exception) {
        $db->rollback();
        throw $exception;
    } finally {
        $db->close();
    }
}
