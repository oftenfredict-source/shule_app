<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo 'cols=' . implode(',', Schema::getColumnListing('parents')) . PHP_EOL;
$p = DB::table('parents')->where('schoolID', 3)->whereNotNull('phone')->where('phone', '!=', '')->orderBy('parentID')->first();
print_r($p);
$u = DB::table('users')->whereIn('user_type', ['Parent', 'parent', 'Parents'])->limit(10)->get(['id', 'name', 'user_type', 'schoolID']);
echo "users:\n";
print_r($u->toArray());
$match = DB::table('users')->where('name', $p->phone ?? '')->first();
echo "user for phone:\n";
print_r($match);
