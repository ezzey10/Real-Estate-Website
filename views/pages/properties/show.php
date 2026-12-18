<section class="wrap">
    <div class="split heading">
        <a class="line" href="/properties"><?= icon('arrow-left') ?> All properties</a>
        <?php component('save',['id'=>$offer['id'],'user'=>$user]) ?>
    </div>
    <div data-viewed="<?= e($offer['id']) ?>">
        <?php component('listing-preview',compact('offer','messageUrl')) ?>
    </div>
</section>
<script src="/assets/js/history.js" defer></script>
