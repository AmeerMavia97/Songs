<?php
// bootstrap.php
require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Events\Dispatcher;
use Illuminate\Container\Container;

class Database
{
    public static function init()
    {
        $config = require __DIR__ . '/config/database.php';

        $capsule = new Capsule;
        $capsule->addConnection($config['connections']['mysql']);

        // Set event dispatcher
        $capsule->setEventDispatcher(new Dispatcher(new Container));

        // Make global
        $capsule->setAsGlobal();

        // Boot Eloquent
        $capsule->bootEloquent();

        return $capsule;
    }
}
