<h1>Locations</h1>
<?php foreach (array_unique(array_column(records('listings'),'neighbourhood')) as $area): ?>
<p><?= e($area) ?></p>
<?php endforeach ?>
