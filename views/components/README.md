# Reusing a control

Copy the line you need into a PHP page. The first argument is the file name in this folder. The array supplies the values for that one use.

## Form fields and buttons

Inside a form that uses POST, include the hidden token once. Keep the field name in sync with the route. For example, the contact route reads `post('email')`.

```php
<?= csrf() ?>
<?php component('field', [
    'name'=>'email', 'label'=>'Email address', 'type'=>'email', 'errors'=>$errors ?? [],
]) ?>
<?php component('button', ['label'=>'Preview message', 'busy'=>'Checking…']) ?>
```

For an action that needs confirmation, use the same button. The admin review form sends the selected button's name and value to PHP.

```php
<?php component('button', [
    'label'=>'Approve', 'name'=>'decision', 'value'=>'approve',
    'confirm'=>'Approve this listing?', 'busy'=>'Approving…',
]) ?>
```

Use a link for navigation, such as `<a class="btn" href="properties">Browse homes</a>`. After saving a form, a route can call `redirect('/account', 'Profile saved.');` to display a message.

## Empty results

Use this after a successful search with zero results. Leave out both href and label when there is no action.

```php
<?php component('empty-state', [
    'heading'=>'No matching properties',
    'message'=>'Try a higher budget or another area.',
    'href'=>'/properties', 'label'=>'Clear filters',
]) ?>
```

## Names, photos and statuses

```php
<?php component('avatar', ['person'=>$user]) ?>
<?php component('avatar', ['person'=>['display_name'=>'Ese Okoro']]) ?>
<?php component('badge', ['status'=>'changes_requested']) ?>
<?= icon('heart') ?>
```

Use the signed-in account for its private photo. Pass a name for initials. See the [listing statuses](../../docs/JSON-GUIDE.md#listing-statuses) and [icon names](../../public/assets/lucide.svg).
