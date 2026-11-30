<?php
require_once 'functions.php';
require_once 'sql_queries.php';

$id = $_GET['id'] ?? '';

$country = country_find_by_id($id);
if(!isset($country)) {
    //redirect('index.php');
    http_response_code(404);
    die;
}

$cities = city_find_by_country($id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1><?= $country['name'] ?></h1>
    <div>Population: <?= $country['population'] ?></div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Population</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cities as $city): ?>
                <tr>
                    <td><?= $city['id'] ?></td>
                    <td><?= $city['name'] ?></td>
                    <td><?= $city['population'] ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</body>
</html>