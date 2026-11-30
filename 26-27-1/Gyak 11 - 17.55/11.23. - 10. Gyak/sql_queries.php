<?php
require_once 'functions.php';


////////////////////////////////////////////
// CITIES

function city_create($city_id, $city_name, $city_population, $city_country) {
    return execute(
        connect('./data.sqlite'),
        "INSERT INTO cities (id, name, population, country)
        VALUES (:city_id, :city_name, :city_population, :city_country)",
        [
            "city_id" => $city_id,
            "city_name" => $city_name,
            "city_population" => $city_population,
            "city_country" => $city_country,
        ]
    );
}

function city_find_all() {
    return query(
        connect('./data.sqlite'),
        "SELECT * FROM cities"
    );
}

function city_find_by_id($id) {
    return query(
        connect('./data.sqlite'),
        "SELECT * FROM cities WHERE id = :id",
        [
            "id" => $id
        ]
    )[0] ?? null;
}

////////////////////////////////////////////
// COUNTRIES
function country_find_all() {
    return query(
        connect('./data.sqlite'),
        "SELECT * FROM countries"
    );
}