<?php

require_once dirname(__DIR__) . '/models/wunschgericht.php';

class SuggestionController
{
    public function show(): string
    {
        $message = $_SESSION['suggestion_message'] ?? null;
        unset($_SESSION['suggestion_message']);
        return view('suggestion', ['message' => $message, 'errors' => [], 'values' => []]);
    }

    public function store(): string
    {
        $values = [];
        foreach (['name', 'email', 'dish', 'description'] as $field) {
            $values[$field] = is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : '';
        }
        $errors = [];
        if ($values['name'] === '' || strlen($values['name']) > 100) {
            $errors[] = 'Bitte geben Sie einen gültigen Namen ein.';
        }
        if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) || strlen($values['email']) > 254) {
            $errors[] = 'Bitte geben Sie eine gültige E-Mail-Adresse ein.';
        }
        if ($values['dish'] === '' || strlen($values['dish']) > 120 || strlen($values['description']) > 1000) {
            $errors[] = 'Bitte geben Sie ein Gericht und eine kurze Beschreibung ein.';
        }
        if ($errors) {
            http_response_code(422);
            return view('suggestion', ['message' => null, 'errors' => $errors, 'values' => $values]);
        }
        db_wunschgericht_create($values['name'], $values['email'], $values['dish'], $values['description']);
        $_SESSION['suggestion_message'] = 'Vielen Dank! Ihr Wunschgericht wurde gespeichert.';
        redirect('/wunschgericht');
    }
}
