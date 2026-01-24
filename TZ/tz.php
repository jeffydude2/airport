<!--Tan, Jefferson S.
    January 24 2026
    WD 203
    HandsOnMod8 -->


<?php
$tz_MNL = new DateTimeZone('Asia/Manila');
$tz_TYO = new DateTimeZone('Asia/Tokyo');
$tz_SIN = new DateTimeZone('Asia/Singapore');
$tz_HKG = new DateTimeZone('Asia/Hong_Kong');
$tz_MEL = new DateTimeZone('Australia/Melbourne');

$MNL = new DateTime('now', $tz_MNL);
$TYO = new DateTime('now', $tz_TYO);
$SIN = new DateTime('now', $tz_SIN);
$HKG = new DateTime('now', $tz_HKG);

$international = [
    [
        'flightNo'  => 'JIA 2412',
        'from'      => 'Manila (MNL)',
        'to'        => 'Tokyo (NRT)',
        'img'       => 'images/tokyo.webp',
        'originTZ'  => $tz_MNL,
        'destTZ'    => $tz_TYO,
        'dep'       => '2026-01-25 15:40',
        'duration'  => 240,
        'status'    => 'Boarding'
    ],
    [
        'flightNo'  => '5J 8308',
        'from'      => 'Manila (MNL)',
        'to'        => 'Singapore (SIN)',
        'img'       => 'images/singapore.webp',
        'originTZ'  => $tz_MNL,
        'destTZ'    => $tz_SIN,
        'dep'       => '2026-01-25 16:10',
        'duration'  => 210,
        'status'    => 'Delayed'
    ],
    [
        'flightNo'  => 'CX 9014',
        'from'      => 'Manila (MNL)',
        'to'        => 'Hong Kong (HKG)',
        'img'       => 'images/hongkong.jpg',
        'originTZ'  => $tz_MNL,
        'destTZ'    => $tz_HKG,
        'dep'       => '2026-01-25 17:00',
        'duration'  => 120,
        'status'    => 'On Time'
    ],
    [
        'flightNo'  => 'SQ 9011',
        'from'      => 'Manila (MNL)',
        'to'        => 'Singapore (SIN)',
        'img'       => 'images/singapore.webp',
        'originTZ'  => $tz_MNL,
        'destTZ'    => $tz_SIN,
        'dep'       => '2026-01-25 18:20',
        'duration'  => 215,
        'status'    => 'Boarding'
    ],
    [
        'flightNo'  => 'QF 0120',
        'from'      => 'Manila (MNL)',
        'to'        => 'Melbourne (MEL)',
        'img'       => 'images/melbourne.jpg',
        'originTZ'  => $tz_MNL,
        'destTZ'    => $tz_MEL,
        'dep'       => '2026-01-25 19:10',
        'duration'  => 480,
        'status'    => 'On Time'
    ]
];

$domestic = [
    [
        'flightNo'  => 'JIA 1832',
        'to'        => 'Cebu (CEB)',
        'img'       => 'images/cebu.jpg',
        'dep'       => '2026-01-25 14:55',
        'duration'  => 90,
        'status'    => 'Boarding'
    ],
    [
        'flightNo'  => 'DG 6517',
        'to'        => 'Davao (DVO)',
        'img'       => 'images/davao.jpg',
        'dep'       => '2026-01-25 15:30',
        'duration'  => 120,
        'status'    => 'On Time'
    ],
    [
        'flightNo'  => 'Z2 4332',
        'to'        => 'Iloilo (ILO)',
        'img'       => 'images/iloilo.jpg',
        'dep'       => '2026-01-25 16:05',
        'duration'  => 70,
        'status'    => 'Departed'
    ],
    [
        'flightNo'  => 'JIA 1234',
        'to'        => 'Bacolod (BCD)',
        'img'       => 'images/bacolod.jpg',
        'dep'       => '2026-01-25 16:45',
        'duration'  => 75,
        'status'    => 'Delayed'
    ],
    [
        'flightNo'  => 'PR 1022',
        'to'        => 'Palawan (PAL)',
        'img'       => 'images/palawan.webp',
        'dep'       => '2026-01-25 17:30',
        'duration'  => 95,
        'status'    => 'On Time'
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Airport</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<header>
    <h1>Jade International Airport</h1>
    <p>MNL: <?= $MNL->format('F j, Y g:i A') ?></p>
</header>

<main class="container">

    <section class="board">
        <h2>International Departures</h2>
        <div class="grid">

            <?php foreach ($international as $f): ?>
                <?php
                $dep = new DateTime($f['dep'], $f['originTZ']);
                $arr = clone $dep;
                $arr->add(new DateInterval('PT' . $f['duration'] . 'M'));
                $dur = $dep->diff($arr);
                ?>
                <div class="card">
                    <img src="<?= $f['img'] ?>" class="card-img" alt="">
                    <h3><?= $f['flightNo'] ?></h3>
                    <p><?= $f['from'] ?> → <?= $f['to'] ?></p>
                    <p>Departure: <?= $dep->format('M j, g:i A') ?> (<?= $f['originTZ']->getName() ?>)</p>
                    <p>Arrival: <?= $arr->format('M j, g:i A') ?> (<?= $f['destTZ']->getName() ?>)</p>
                    <p>Duration: <?= $dur->h ?>h <?= $dur->i ?>m</p>
                    <p class="status <?= strtolower(str_replace(' ', '', $f['status'])) ?>">
                        <?= $f['status'] ?>
                    </p>
                </div>
            <?php endforeach; ?>

        </div>
    </section>

    <section class="board">
        <h2>Domestic Departures</h2>
        <div class="grid">

            <?php foreach ($domestic as $f): ?>
                <?php
                $dep = new DateTime($f['dep'], $tz_MNL);
                $arr = clone $dep;
                $arr->modify('+' . $f['duration'] . ' minutes');
                $dur = $dep->diff($arr);
                ?>
                <div class="card">
                    <img src="<?= $f['img'] ?>" class="card-img" alt="">
                    <h3><?= $f['flightNo'] ?></h3>
                    <p>Manila (MNL) → <?= $f['to'] ?></p>
                    <p>Departure: <?= $dep->format('M j, g:i A') ?> (Asia/Manila)</p>
                    <p>Arrival: <?= $arr->format('g:i A') ?></p>
                    <p>Duration: <?= $dur->h ?>h <?= $dur->i ?>m</p>
                    <p class="status <?= strtolower(str_replace(' ', '', $f['status'])) ?>">
                        <?= $f['status'] ?>
                    </p>
                </div>
            <?php endforeach; ?>

        </div>
    </section>

</main>

<div class="other-tz">
    <p>
        MNL: <?= $MNL->format('F j, Y g:i A') ?><br>
        HKG: <?= $HKG->format('F j, Y g:i A') ?><br>
        SIN: <?= $SIN->format('F j, Y g:i A') ?><br>
        Tokyo: <?= $TYO->format('F j, Y g:i A') ?>
    </p>
</div>

<?php include 'includes/footer.php'; ?>

</body>
</html>
