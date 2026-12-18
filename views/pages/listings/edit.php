<h1>Edit draft</h1>
<form method="post" class="panel stack">
    <?= csrf() ?>
    <?php component('field',['name'=>'title','label'=>'Listing title','value'=>$offer['title']]) ?>
    <?php component('button', ['label'=>'Save draft']) ?>
</form>
