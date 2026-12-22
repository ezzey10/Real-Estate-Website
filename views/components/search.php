<?php
$purpose = $filters['purpose'] ?? '';
$areas = array_unique(array_column(Listing::search(),'neighbourhood'));
sort($areas);
$propertyTypes = array_unique(array_column(Listing::search(),'type'));
sort($propertyTypes);
?>
<form method="get" action="properties" class="finder panel">
    <div class="choices">
        <?php foreach ([''=>'All','rent'=>'Rent','buy'=>'Buy'] as $value=>$text): ?>
            <label><input type="radio" name="purpose" value="<?= $value ?>" <?= $purpose===$value?'checked':'' ?>><span><?= $text ?></span></label>
        <?php endforeach ?>
    </div>
    <div class="controls">
        <label><span><?= icon('search') ?> Keywords</span>
            <input type="search" name="q" value="<?= e($filters['q']??'') ?>" placeholder="Title or reference">
        </label>
        <label><span><?= icon('map-pin') ?> Location</span>
            <select name="area"><option value="">All areas</option>
            <?php foreach ($areas as $area): ?><option value="<?= e($area) ?>" <?= strcasecmp($filters['area']??'',$area)===0?'selected':'' ?>><?= e($area) ?></option><?php endforeach ?>
            </select>
        </label>
        <label><span><?= icon('house') ?> Property type</span>
            <select name="type"><option value="">All types</option>
            <?php foreach ($propertyTypes as $type): ?>
                <option value="<?= e($type) ?>" <?= strcasecmp($filters['type']??'',$type)===0?'selected':'' ?>><?= e(ucfirst($type)) ?></option>
            <?php endforeach ?>
            </select>
        </label>
        <label><span><?= icon('sliders-horizontal') ?> Minimum price (₦)</span>
            <input type="number" name="min_price" min="0" placeholder="No minimum" value="<?= e($filters['min_price']??'') ?>">
        </label>
        <label><span><?= icon('sliders-horizontal') ?> Maximum price (₦)</span>
            <input type="number" name="max_price" min="0" placeholder="No maximum" value="<?= e($filters['max_price']??$filters['max_rent']??'') ?>">
        </label>
        <label><span><?= icon('bed-double') ?> Minimum bedrooms</span>
            <input type="number" name="beds" min="1" placeholder="Any" value="<?= e($filters['beds']??'') ?>">
        </label>
        <label><span><?= icon('sliders-horizontal') ?> Sort by</span>
            <select name="sort">
                <option value="newest" <?= ($filters['sort']??'newest')==='newest'?'selected':'' ?>>Newest</option>
                <option value="price_asc" <?= ($filters['sort']??'')==='price_asc'?'selected':'' ?>>Price: low to high</option>
                <option value="price_desc" <?= ($filters['sort']??'')==='price_desc'?'selected':'' ?>>Price: high to low</option>
            </select>
        </label>
        <?php component('button', ['label'=>'Search', 'symbol'=>'search', 'busy'=>'Searching…']) ?>
    </div>
</form>
