<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\ManageStudentController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

$user = User::where('name', 'TTRN26120113081601')->first();
Session::put('user_type', 'Teacher');
Session::put('teacherID', 10001);
Session::put('schoolID', 18);
Session::put('userID', $user->id ?? null);

$request = Request::create('/export', 'GET', [
    'subclassID' => 202,
    'classID' => 97,
    'status' => 'Active',
]);

try {
    $result = app()->call([app(ManageStudentController::class), 'export_students_pdf'], ['request' => $request]);
    if ($result instanceof Illuminate\Http\RedirectResponse) {
        echo "REDIRECT error=".Session::get('error')." target=".$result->getTargetUrl()."\n";
    } elseif ($result instanceof Symfony\Component\HttpFoundation\StreamedResponse) {
        ob_start();
        $result->sendContent();
        $c = ob_get_clean();
        echo "STREAM type=".$result->headers->get('Content-Type')." bytes=".strlen($c)." head=".substr($c, 0, 8)."\n";
    } else {
        echo "OTHER ".get_class($result)."\n";
    }
} catch (Throwable $e) {
    echo "EX ".$e->getMessage()."\n".$e->getFile().':'.$e->getLine()."\n";
}

try {
    $result = app()->call([app(ManageStudentController::class), 'export_students_excel'], ['request' => $request]);
    if ($result instanceof Illuminate\Http\RedirectResponse) {
        echo "XLS REDIRECT error=".Session::get('error')."\n";
    } elseif ($result instanceof Symfony\Component\HttpFoundation\StreamedResponse) {
        ob_start();
        $result->sendContent();
        $c = ob_get_clean();
        echo "XLS STREAM type=".$result->headers->get('Content-Type')." bytes=".strlen($c)."\n";
    } elseif ($result instanceof Illuminate\Http\Response) {
        echo "XLS RESP type=".$result->headers->get('Content-Type')." bytes=".strlen($result->getContent())."\n";
    } else {
        echo "XLS OTHER ".get_class($result)."\n";
        if (method_exists($result, 'getContent')) {
            echo "bytes=".strlen($result->getContent())."\n";
        }
    }
} catch (Throwable $e) {
    echo "XLS EX ".$e->getMessage()."\n";
}
