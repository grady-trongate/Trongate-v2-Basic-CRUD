<h1><?= $headline ?></h1>
<div class="card">
    <div class="card-body text-center">
        <h4><?= $message ?? 'Record not found.' ?></h4>
        <div class="mt-3">
            <?= anchor($back_url, 'Go Back', array('class' => 'button alt')) ?>
        </div>
    </div>
</div>