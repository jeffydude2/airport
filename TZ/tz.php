<?php 
$tz_MNL = new DateTimeZone('Asia/Manila');
$tz_MEL = new DateTimeZone('Australia/Melbourne');
$tz_HKG = new DateTimeZone('Asia/Hong_Kong');
$tz_SIN = new DateTimeZone('Asia/Singapore');
$tz_NRT = new DateTimeZone('Asia/Tokyo');

$HKG = new DateTime('now', $tz_HKG);
$SIN = new DateTime('now', $tz_SIN);
$NRT = new DateTime('now', $tz_NRT);
$MNL = new DateTime('now', $tz_MNL);
$MEL = new DateTime('now', $tz_MEL);

$international = [
    ['flight' => 'JIA 212', 'dest' => 'Tokyo (NRT)', 'time' => '15:40', 'gate' => 'G12', 'status' => 'Boarding'],
    ['flight' => '5J 808', 'dest' => 'Singapore (SIN)', 'time' => '16:10', 'gate' => 'G08', 'status' => 'Delayed'],
    ['flight' => 'CX 904', 'dest' => 'Hong Kong (HKG)', 'time' => '17:00', 'gate' => 'G03', 'status' => 'On Time'],
];

$domestic = [
    ['flight' => 'JIA 1832', 'dest' => 'Cebu (CEB)', 'time' => '14:55', 'gate' => 'D04', 'status' => 'Boarding'],
    ['flight' => 'DG 6517', 'dest' => 'Davao (DVO)', 'time' => '15:30', 'gate' => 'D09', 'status' => 'On Time'],
    ['flight' => 'Z2 432', 'dest' => 'Iloilo (ILO)', 'time' => '16:05', 'gate' => 'D01', 'status' => 'Departed'],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Timezones</title>
    <link rel="stylesheet" href="styles.css" />
</head>
<body>
    <header>
        <div class="header">
            <h1>Jade International Airport</h1>
            <p>MNL: <?= $MNL->format('F j, Y g:i A') ?></p>
        </div>
    </header>

    
<main class="container">

    <section class="board">
        <h2>International Departures</h2>
        <div class="grid">

            <div class="card">
                <img src="images/tokyo.webp" alt="JIA Logo" class="card-img">
                <h3>JIA 212</h3>
                <p>From Manila (MNL) to Tokyo (NRT)</p>
                <p>Departure: 15:40</p>
                <p>Gate: G12</p>
                <p class="status boarding">Boarding</p>
            </div>

            <div class="card">
                <img src="images/singapore.webp" alt="JIA Logo" class="card-img">
                <h3>5J 808</h3>
                <p>From Manila (MNL) to Singapore (SIN)</p>
                <p>Departure: 16:10</p>
                <p>Gate: G08</p>
                <p class="status delayed">Delayed</p>
            </div>

            <div class="card">
                <img src="images/hongkong.jpg" alt="JIA Logo" class="card-img">
                <h3>CX 904</h3>
                <p>From Manila (MNL) to Hong Kong (HKG)</p>
                <p>Departure: 17:00</p>
                <p>Gate: G03</p>
                <p class="status ontime">On Time</p>
            </div>

            <div class="card">
                <img src="images/singapore.webp" alt="JIA Logo" class="card-img">
                <h3>SQ 901</h3>
                <p>From Manila (MNL) to Singapore (SIN)</p>
                <p>Departure: 18:20</p>
                <p>Gate: G09</p>
                <p class="status boarding">Boarding</p>
            </div>

        </div>
    </section>

    <section class="board">
        <h2>Domestic Departures</h2>
        <div class="grid">

            <div class="card">
                <img src="images/cebu.jpg" alt="JIA Logo" class="card-img">
                <h3>JIA 1832</h3>
                <p>From Manila (MNL) to Cebu (CEB)</p>
                <p>Departure: 14:55</p>
                <p>Gate: D04</p>
                <p class="status boarding">Boarding</p>
            </div>

            <div class="card">
                <img src="images/davao.jpg" alt="JIA Logo" class="card-img">
                <h3>DG 6517</h3>
                <p>From Manila (MNL) to Davao (DVO)</p>
                <p>Departure: 15:30</p>
                <p>Gate: D09</p>
                <p class="status ontime">On Time</p>
            </div>  

            <div class="card">
                <img src="images/iloilo.jpg" alt="JIA Logo" class="card-img">
                <h3>Z2 432</h3>
                <p>From Manila (MNL) to Iloilo (ILO)</p>
                <p>Departure: 16:05</p>
                <p>Gate: D01</p>
                <p class="status departed">Departed</p>
            </div>

            <div class="card">
                <img src="images/bacolod.jpg" alt="JIA Logo" class="card-img">
                <h3>JIA 124</h3>
                <p>From Manila (MNL) to Bacolod (BCD)</p>
                <p>Departure: 16:45</p>
                <p>Gate: D06</p>
                <p class="status delayed">Delayed</p>
            </div>

        </div>
    </section>

</main>
<div class="other-tz">

<p>MNL: <?= $MNL->format('F j, Y g:i A') ?>
            HKG: <?= $HKG->format('F j, Y g:i A') ?> <br>
SIN: <?= $SIN->format('F j, Y g:i A') ?>
            NRT: <?= $NRT->format('F j, Y g:i A') ?></p>
</div>

</body>
</html>
