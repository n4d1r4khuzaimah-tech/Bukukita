<?php require_once __DIR__.'/../../models/LogAktivitas.php'; ?>
<div class="card table-responsive"><table class="table table-sm"><tr><th>Waktu</th><th>Pelaku</th><th>Aktivitas</th></tr>
<?php foreach ((new LogAktivitas($db))->getSemua() as $r): ?>
<tr><td><?= $r['waktu'] ?></td><td><?= e($r['pelaku']) ?></td><td><?= e($r['aktivitas']) ?></td></tr>
<?php endforeach ?></table></div>
