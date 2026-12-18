<h1>Reports</h1>
<?php $reports = mine('reports','assigned_to') ?>
<?php if (!$reports) component('empty-state',['heading'=>'No assigned reports','message'=>'Your assigned cases will appear here.']) ?>
<?php foreach ($reports as $report): ?>
    <a class="panel split" href="/admin/reports/<?= e($report['id']) ?>"><?= e($report['reason']) ?> <?= icon('arrow-right') ?></a>
<?php endforeach ?>
