<?php
require_once 'functions.php';


////////////////////////////////////////////
// CITIES

function city_create($city_id, $city_name, $city_population, $city_country)
{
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

function city_find_all()
{
    return query(
        connect('./data.sqlite'),
        "SELECT * FROM cities"
    );
}

function city_find_by_id($id)
{
    return query(
        connect('./data.sqlite'),
        "SELECT * FROM cities WHERE id = :id",
        [
            "id" => $id
        ]
    )[0] ?? null;
}

function city_find_by_country_id($id)
{
    return query(
        connect('./data.sqlite'),
        "SELECT * FROM cities WHERE country = :id",
        [
            "id" => $id
        ]
    );
}

////////////////////////////////////////////
// COUNTRIES
function country_find_all()
{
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

// Ez a szép SQL-es megoldás.
// Joint érdemes ismerni és használni.
// Group by-t ezt nem kell ismerni, nem kell tudni így megírni. Írjátok PHP-val a ZH-n.
function country_city_joined()
{
    return query(
        connect('./data.sqlite'),
        "SELECT
            cities.id as city_id,
            cities.name as city_name,
            cities.population as city_pop,
            countries.id as country_id,
            countries.name as country_name,
            countries.population as country_pop
        FROM cities
        JOIN countries
        ON cities.country = countries.id"
    );
}
function country_populations_from_cities()
{
    return query(
        connect('./data.sqlite'),
        "SELECT
            countries.id as country_id,
            countries.name as country_name,
            COUNT(cities.id) as city_count,
            SUM(cities.population) as city_sum_pop
        FROM cities
        JOIN countries
        ON cities.country = countries.id
        GROUP BY countries.id, countries.name"
    );
}
