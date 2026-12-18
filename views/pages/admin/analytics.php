<h1>Listing statistics</h1>
<?php foreach (array_count_values(array_column(records('listings'),'status')) as $state=>$count): ?>
    <p class="split"><?= e(ucfirst(str_replace('_',' ',$state))) ?><strong><?= $count ?></strong></p>
<?php endforeach ?>
