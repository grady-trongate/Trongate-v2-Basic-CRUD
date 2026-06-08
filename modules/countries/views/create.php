<h1><?= $headline ?></h1>
<?= validation_errors() ?>
<div class="card">
    <div class="card-heading">
        Country Details
    </div>
    <div class="card-body">
        <?php
        echo form_open($form_location);

        echo form_label('Country Title');
        $country_title_attr = [
            'placeholder' => 'Enter Country Title',
            'required'  => true,
            'minlength' => 2,
            'maxlength' => 255
        ];
        echo form_input('country_title', $country_title, $country_title_attr);

        echo form_label('Country Code');
        $country_code_attr = [
            'placeholder' => 'Enter Country Code',
            'required'  => true,
            'minlength' => 2,
            'maxlength' => 2
        ];
        echo form_input('country_code', $country_code, $country_code_attr);

        echo '<div class="text-center">';
        echo anchor($cancel_url, 'Cancel', ['class' => 'button alt']);
        echo form_submit('submit', 'Submit');
        echo '</div>';
        
        echo form_close();
        ?>
    </div>
</div>
