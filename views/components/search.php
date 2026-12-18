<?php
$purpose = $filters['purpose'] ?? '';
$areas = array_unique(array_column(Listing::search(),'neighbourhood'));
sort($areas);
?>
<form method="get" action="/properties" class="finder panel">
    <div class="choices">
        <?php foreach ([''=>'All','rent'=>'Rent','buy'=>'Buy'] as $value=>$text): ?>
            <label><input type="radio" name="purpose" value="<?= $value ?>" <?= $purpose===$value?'checked':'' ?>><span><?= $text ?></span></label>
        <?php endforeach ?>
    </div>
    <div class="controls">
        <label><span><?= icon('map-pin') ?> Location</span>
            <select name="area"><option value="">All areas</option>
            <?php foreach ($areas as $area): ?><option <?= strcasecmp($filters['area']??'',$area)===0?'selected':'' ?>><?= e($area) ?></option><?php endforeach ?>
            </select>
        </label>
        <label><span><?= icon('house') ?> Property type</span>
            <select name="type"><option value="">All types</option>
            <?php foreach (['flat'=>'Flat','shop'=>'Shop','land'=>'Land','bungalow'=>'Bungalow','studio'=>'Self-contained','house'=>'House'] as $k=>$v): ?>
                <option value="<?= $k ?>" <?= ($filters['type']??'')===$k?'selected':'' ?>><?= $v ?></option>
            <?php endforeach ?>
            </select>
        </label>
        <label><span><?= icon('sliders-horizontal') ?> Max price (₦)</span>
            <input type="number" name="max_rent" min="0" placeholder="Any budget" value="<?= e($filters['max_rent']??'') ?>">
        </label>
        <?php component('button', ['label'=>'Search', 'symbol'=>'search', 'busy'=>'Searching…']) ?>
    </div>
</form>
