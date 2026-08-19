<?php

$dbTest = require __DIR__ . '/db.php';
// test database! Important not to run tests on production or development databases
$dbTest['dsn'] = 'mysql:host=' . $_ENV['DB_HOST'] . ';dbname=' . $_ENV['TEST_DB_NAME'];

return $dbTest;
