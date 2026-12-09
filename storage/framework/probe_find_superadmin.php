<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "users.user_type values:\n";
foreach (DB::table('users')->select('user_type', DB::raw('COUNT(*) as c'))->groupBy('user_type')->get() as $r) {
    echo "  ".json_encode($r->user_type)." => {$r->c}\n";
}

$candidates = DB::table('users')
    ->where(function ($q) {
        $q->where('user_type', 'like', '%Super%')
            ->orWhere('user_type', 'like', '%super%')
            ->orWhere('user_type', 'like', '%Owner%')
            ->orWhere('user_type', 'like', '%owner%')
            ->orWhere('name', 'like', '%super%')
            ->orWhere('name', 'like', '%owner%')
            ->orWhere('email', 'like', '%super%');
    })
    ->limit(30)
    ->get();

echo "\nCandidate users:\n";
$cols = Schema::getColumnListing('users');
foreach ($candidates as $u) {
    $row = [
        'id' => $u->id ?? null,
        'name' => $u->name ?? null,
        'email' => $u->email ?? null,
        'user_type' => $u->user_type ?? null,
        'schoolID' => $u->schoolID ?? null,
    ];
    if (in_array('phone', $cols, true)) $row['phone'] = $u->phone ?? null;
    echo '  '.json_encode($row)."\n";
}

if (Schema::hasTable('super_admins')) {
    echo "\nsuper_admins table:\n";
    echo '  cols: '.implode(', ', Schema::getColumnListing('super_admins'))."\n";
    foreach (DB::table('super_admins')->limit(20)->get() as $r) {
        echo '  '.json_encode($r)."\n";
    }
} else {
    echo "\nsuper_admins table: no\n";
}

// Common login hints in env / README
foreach (['.env', 'README.md', 'docs/README.md'] as $f) {
    $path = base_path($f);
    if (!is_file($path)) continue;
    $txt = file_get_contents($path);
    if (preg_match_all('/super.?admin|owner.*pass|SOFTWAR|DEFAULT_.*PASS/i', $txt, $m)) {
        echo "\nMentions in {$f}:\n";
        foreach (array_unique($m[0]) as $hit) echo "  {$hit}\n";
    }
}
