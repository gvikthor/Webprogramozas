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

function city_find_all_join_countries() {
    return query(
        connect('./data.sqlite'),
        "SELECT 
            cities.id as city_id,
            cities.name as city_name,
            cities.population as city_population,
            countries.id as country_id,
            countries.name as country_name,
            countries.population as country_population
        FROM cities
        JOIN countries
        ON cities.country = countries.id"
    );
}

function city_find_by_country($id) {
    return query(
        connect('./data.sqlite'),
        "SELECT *
        FROM cities
        WHERE country = :id",
        [
            "id" => $id
        ]
    );
}

////////////////////////////////////////////
// COUNTRIES
function country_find_all() {
    return query(
        connect('./data.sqlite'),
        "SELECT * FROM countries"
    );
}

function country_find_by_id($id) {
    return query(
        connect('./data.sqlite'),
        "SELECT * FROM countries WHERE id = :id",
        [
            "id" => $id
        ]
    )[0] ?? null;
}

// nem kötelező tudni, megcsináljuk PHP-ban az index.php oldalon
function cities_group_by_country() {
    return query(
        connect('./data.sqlite'),
        "SELECT
            country,
            COUNT(*) as amount,
            SUM(population) as sum_pop
        FROM cities
        GROUP BY country"
    );
}
