<section class="wrap narrow">
    <h1>Contact us</h1>
    <p>Have a question about a home, land or shop? Send us a message.</p>
    <form class="panel stack" method="post" action="contact">
        <?= csrf() ?>
        <?php component('field',['label'=>'Your name','name'=>'name','errors'=>$errors ?? []]) ?>
        <?php component('field',['label'=>'Email address','name'=>'email','type'=>'email','errors'=>$errors ?? []]) ?>
        <label>
            Message
            <textarea name="message" required rows="5"><?= e(post('message')) ?></textarea>
        </label>
        <?php if (isset($errors['message'])): ?>
            <p class="error"><?= e($errors['message']) ?></p>
        <?php endif ?>
        <?php component('button', ['label'=>'Save message', 'busy'=>'Checking…']) ?>
    </form>
    <p>Saved on this computer only. No email will be sent.</p>
    <p>Planning a visit? Read our <a href="safety">safety tips</a>.</p>
    <p>See our <a href="<?= url('/privacy') ?>">Privacy Policy</a> and <a href="<?= url('/terms') ?>">Terms and Conditions</a>.</p>
</section>
