<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$ctrl = app(App\Http\Controllers\TeachersController::class);
$m = new ReflectionMethod($ctrl, 'getGradeFromDefinition');
$m->setAccessible(true);

foreach ([100, 75, 74, 65, 50, 45, 30, 29] as $marks) {
    $r = $m->invoke($ctrl, $marks, 97);
    echo $marks.' => '.json_encode($r).PHP_EOL;
}
