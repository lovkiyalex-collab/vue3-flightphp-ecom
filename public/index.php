<?php

require '../vendor/autoload.php';

Flight::route('/', function () {
  $file = __DIR__ . '/../storage/json/items.json';
  header("Access-Control-Allow-Origin: *");
  Flight::json(json_decode(file_get_contents($file), true)); // file_get_contents($file);
});

Flight::start();