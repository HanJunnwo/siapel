<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

foreach ([8, 9] as $uid) {
    $u = User::find($uid);
    if (!$u) continue;
    echo "=== USER ID: {$u->id} ({$u->name}) ===\n";
    echo "Mulai Magang: " . ($u->tanggal_mulai_magang ? $u->tanggal_mulai_magang->toDateString() : '-') . "\n";
    echo "isMagangBelumMulai: " . ($u->isMagangBelumMulai() ? 'YES' : 'NO') . "\n";

    $req = Request::create('/user/dashboard', 'GET');
    $req->setLaravelSession($app['session']->driver());
    $app->instance('request', $req);
    Auth::login($u);

    $view = app(App\Http\Controllers\UserController::class)->dashboard();
    $notices = $view->getData()['floatingNotices'];
    echo "Floating Notices count: " . $notices->count() . "\n";
    foreach ($notices as $n) {
        echo " - Notice: {$n['nama_acara']} ({$n['badge_label']})\n";
    }
}
