
<div class="muestra--flex">
<?php $cats = get_the_category(); ?>
<?php foreach($cats as $cat): ?>
    <div class="p--8"><span><?= $cat->name ?></span></div>
<?php endforeach; ?>
</div>