<?php
require_once 'functions.php';
require_once 'sql_queries.php';

$list = country_city_joined();
$groupped_results = country_populations_from_cities();
?>

<?php foreach($list as $row): ?>
    <div style="border: 1px solid black">
        <?=  $row['city_name'] ?> (<?= $row['country_name'] ?>)
    </div>
<?php endforeach ?>

<ul>
<?php foreach($groupped_results as $group): ?>
    <li><?= $group['country_id'] ?>, <?= $group['city_count'] ?>, <?= $group['country_name'] ?>, <?= $group['city_sum_pop'] ?></li>
<?php endforeach ?>
</ul>