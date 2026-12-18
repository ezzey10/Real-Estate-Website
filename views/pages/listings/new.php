<h1>Post property</h1>
<form method="post" class="panel stack">
    <?= csrf() ?>
    <?php component('field',['label'=>'Listing title','name'=>'title']) ?>
    <label>Area <input name="area" required maxlength="80"></label>
    <?php component('button', ['label'=>'Save draft for this session']) ?>
</form>
<p>You can save a draft while waiting for approval. <a href="/account/verification" class="link">Check advertiser status</a></p>
