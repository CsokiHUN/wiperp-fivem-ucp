<?php
// 				 Database connection
// ==================================================

$CONNECTION_DATAS = [
    'fivem' => [
        'host' => 'localhost',
        'user' => 'comeroleplay',
        'password' => 'wiperoleplay2021',
        'database' => 'dev'
    ],
    'ucp' => [
        'host' => 'localhost',
        'user' => 'comeroleplay',
        'password' => 'wiperoleplay2021',
        'database' => 'ucp'
    ]
];

$databases = array();

$options = [
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

foreach ($CONNECTION_DATAS as $key => $data) {
    try {
        $pdo = new PDO('mysql:host=' . $data["host"] . ';dbname=' . $data["database"], $data["user"], $data["password"], $options);
        $pdo->exec("SET NAMES utf8");
        // $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        // $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        $databases[$key] = $pdo;
    } catch (PDOException $e) {
        echo '<strong>MySQL Error:</strong> ' . $e->getMessage();
        die();
    }
}

$options = null;
$CONNECTION_DATAS = null;
?>