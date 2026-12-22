<?php

require_once dirname(__DIR__) . '/models/gericht.php';
require_once dirname(__DIR__) . '/models/kategorie.php';

class MenuController
{
    public function index(): string
    {
        $category = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
        $dishes = db_gericht_select_all($category);
        foreach ($dishes as &$dish) {
            $image = basename($dish['bildname'] ?? '');
            $dish['image'] = $image && is_file(dirname(__DIR__) . '/public/img/gerichte/' . $image)
                ? $image : '00_image_missing.jpg';
        }
        unset($dish);
        return view('home', [
            'dishes' => $dishes,
            'categories' => db_kategorie_select_all(),
            'selectedCategory' => $category,
        ]);
    }
}
