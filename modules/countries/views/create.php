<h1><?= $headline ?></h1>
<div class="card">
    <div class="card-heading">Country Details</div>
    <div class="card-body">
        <?php
        echo form_open($form_location);
        echo validation_errors();

        echo form_label('Country Name');
        echo form_input('country_title', $country_title, ["placeholder" => "Enter Country Name", "autocomplete" => "off"]);

        echo form_label('Country Code');
        echo form_input('country_code', $country_code, ["placeholder" => "e.g. GB, FR, DE", "maxlength" => "2", "autocomplete" => "off"]);

        echo '<div class="text-center">';
        echo anchor('countries/manage', 'Cancel', array('class' => 'button alt'));

        if ($update_id > 0) {
            echo anchor('countries/confirm_delete/' . $update_id, 'Delete Country', array('class' => 'button danger'));
        }

        echo form_submit('submit', 'Submit');
        echo '</div>';

        echo form_close();
        ?>
    </div>
</div>