<?php

// config/database.php

use Illuminate\Database\Capsule\Manager as Capsule;



$capsule = new Capsule;



$capsule->addConnection([

    'driver'    => 'mysql',

    'host'      => '127.0.0.1',

    'database'  => 'karakoi',

    'username'  => 'root', // Replace with your actual username

    'password'  => '', // Replace with your actual password

    'charset'   => 'utf8mb4',

    'collation' => 'utf8mb4_unicode_ci',

    'prefix'    => '',

]);



// $capsule->addConnection([

//     'driver'    => 'mysql',

//     'host'      => 'localhost',

//     'database'  => 'bitbarc8_karsongs',

//     'username'  => 'bitbarc8_karsongs', // Replace with your actual username

//     'password'  => 'Karsongs123...', // Replace with your actual password

//     'charset'   => 'utf8mb4',

//     'collation' => 'utf8mb4_unicode_ci',

//     'prefix'    => '',

// ]);





// Set the event dispatcher used by Eloquent models

$capsule->setEventDispatcher(new Illuminate\Events\Dispatcher(new Illuminate\Container\Container));



// Make this Capsule instance available globally via static methods

$capsule->setAsGlobal();



// Setup the Eloquent ORM

$capsule->bootEloquent();