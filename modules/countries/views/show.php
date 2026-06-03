<h1><?= $headline ?></h1>
<?= flashdata() ?>

<div class="card">
    <div class="card-heading">
        Country Details
    </div>
    <div class="card-body">
        <div class="text-right mb-3">
            <?= anchor($back_url, 'Back', array('class' => 'button alt')) ?>
            <?= anchor(BASE_URL . 'countries/create/' . $update_id, 'Edit', array('class' => 'button')) ?>
            <?= anchor('countries/confirm_delete/' . $update_id, 'Delete', array('class' => 'button danger')) ?>
        </div>

        <div class="detail-grid">
            <div class="detail-row">
                <div class="detail-label">ID</div>
                <div class="detail-value"><?= nl2br(out($id)) ?></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Country Name</div>
                <div class="detail-value"><?= nl2br(out($country_title)) ?></div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Country Code</div>
                <div class="detail-value"><?= nl2br(out($country_code)) ?></div>
            </div>
        </div>
    </div>
</div>