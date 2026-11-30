<?php
require_once 'sql_queries.php';

$cities = city_find_all_join_countries();
$cities_groupped = cities_group_by_country();
?>

<ul>
    <?php foreach($cities as $city): ?>
        <li><?= $city['city_name'] ?> (<?= $city['country_name'] ?>)</li>
    <?php endforeach ?>
</ul>

<ul>
    <?php foreach($cities_groupped as $city): ?>
        <li><?= $city['country'] ?>, <?= $city['amount'] ?>, <?= $city['sum_pop'] ?></li>
    <?php endforeach ?>
</ul>
