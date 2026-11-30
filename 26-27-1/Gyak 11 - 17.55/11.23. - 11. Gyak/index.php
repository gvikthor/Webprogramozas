<?php
session_start();
require_once 'functions.php';
require_once 'sql_queries.php';

$errors = $_SESSION['errors'] ?? [];
$_SESSION['errors'] = [];

$success = $_SESSION['success'] ?? false;
$_SESSION['success'] = null;

$cities = city_find_all();
$countries = country_find_all();

$country_pops = [];
foreach($cities as $city){
    $country_id = $city['country']; // Budapest --> HUN

    if(!isset($country_pops[$country_id])){ // ha nincs még HUN tömbelem
        $country_pops[$country_id] = 0;
    }

    $country_pops[$country_id] += $city['population']; 
}

foreach($countries as $country) {
    $id = $country['id'];
    if(!isset($country_pops[$id])) {
        $country_pops[$id] = 0;
    }
}

?>

<body>
    <form action="city_create.php" method="GET">
        <div>
            <label for="city_id">ID</label>
            <input id="city_id" name="city_id">
        </div>
        <div>
            <label for="city_name">Name</label>
            <input id="city_name" name="city_name">
        </div>
        <div>
            <label for="city_population">Population</label>
            <input id="city_population" name="city_population">
        </div>
        <div>
            <label for="city_country">Country</label>
            <select id="city_country" name="city_country">
                <option value="">Select a country</option>
                <?php foreach ($countries as $country): ?>
                    <option value="<?= $country['id'] ?>"><?= $country['name'] ?></option>
                <?php endforeach ?>
            </select>
        </div>

        <!-- radio button ugyanolyan mint a select -->
        <!--h2>Select a country</h2>
        <span id="country_radio_buttons">
            <input type="radio" id="country_hun" name="city_country" value="HUN">
            <label for="country_hun">Hungary</label>

            <input type="radio" id="country_ger" name="city_country" value="GER">
            <label for="country_ger">Germany</label>
        </span-->

        <!-- checkbox izgalmasabb, mert tömbként kell átadnunk a GET paraméterben az eredményt -->
        <div>
            <div>Mik találhatóak itt?</div>
            <input type="checkbox" id="tourist_attraction_cathedral" name="city_tourist_attractions[]" value="cathedral">
            <label for="tourist_attraction_cathedral">Cathedral / Great church</label>

            <br>


            <input type="checkbox" id="tourist_attraction_castle" name="city_tourist_attractions[]" value="castle">
            <label for="tourist_attraction_castle">Castle / Fortification</label>

            <br>

            <input type="checkbox" id="tourist_attraction_park" name="city_tourist_attractions[]" value="park">
            <label for="tourist_attraction_park">Great park</label>
        </div>

        <input type="submit">
    </form>

    <div style="background-color: red">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach ?>
        </ul>
    </div>

    <?php if($success): ?>
        <div style="background-color: lightgreen;">
            ✔️ City added
        </div>
    <?php endif ?>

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

        <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Population</th>
                <th>Pop in cities</th>
                <th>Unaccounted pops</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($countries as $country): ?>
            <?php $id = $country['id'] ?>
                <tr>
                    <td><?= $id ?></td>
                    <td><a href="country.php?id=<?= $id ?>"><?= $country['name'] ?></a></td>
                    <td><?= $country['population'] ?></td>
                    <td><?= $country_pops[$id] ?></td>
                    <td><?= $country['population'] - $country_pops[$id] ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</body>