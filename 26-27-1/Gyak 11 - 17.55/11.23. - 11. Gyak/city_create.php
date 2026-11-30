<?php
require_once 'functions.php';
require_once 'sql_queries.php';

session_start();
// $_SESSION --> ez egy asszociatív tömb, azt rakok bele, amit akarok

$form_data = [
    "city_id" => trim($_GET['city_id'] ?? ''),
    "city_name" => trim($_GET['city_name'] ?? ''),
    "city_population" => trim($_GET['city_population'] ?? ''),
    "city_country" => trim($_GET['city_country'] ?? ''),
    "city_tourist_attractions" => $_GET['city_tourist_attractions'] ?? []
];

$countries = country_find_all();
$country_id_list = array_map(
    function ($country) {
        return $country['id'];
    },
    $countries
);
$tourist_attraction_list = ['cathedral', 'castle', 'park'];

$errors = [];

if(strlen($form_data['city_id']) != 3){
    $errors[] = 'The city ID must be exactly 3 characters long.';
} else {
    $city = city_find_by_id($form_data['city_id']);
    if($city) {
        $errors[] = 'A city with this ID already exists.';
    }
}

// reguláris kifejezést használunk, hogy megnézzük, csak betűk vannak az adott stringben
$regex = '/^[a-zéáűőúöüóíA-ZÉÁŰŐÚÖÜÓÍ]+$/';
if(!preg_match($regex, $form_data['city_name'])) {
    $errors[] = 'The city name must only contain letters';
}

// mindig feltételezzük, hogy stringet kapunk a usertől
if(!is_numeric($form_data['city_population'])) {
    $errors[] = 'The city population must be a number!';
} else {
    $pop_int = intval($form_data['city_population']);
    $pop_flt = floatval($form_data['city_population']);
    if($pop_int != $pop_flt) {
        $errors[] = 'The city population must be a whole number!';
    }

    if($pop_int <= 0) {
        $errors[] = 'The city population must be a positive number!';
    }
}

if(!in_array($form_data['city_country'], $country_id_list)) {
    $errors[] = 'Country must be selected from the dropdown list!';
}

foreach($form_data['city_tourist_attractions'] as $attraction) {
    if(!in_array($attraction, $tourist_attraction_list)) {
        $errors[] = "All attractions must be from the checkbox list! $attraction is not in the list.";
    }
}

if(count($errors) > 0) {
    $_SESSION['errors'] = $errors;
} else {
    city_create(
        $form_data['city_id'],
        $form_data['city_name'],
        $form_data['city_population'],
        $form_data['city_country']
    );
    $_SESSION['success'] = true;
}

redirect('index.php');