<h1>Manage Countries</h1>
<?= flashdata() ?>

<?php
echo '<p class="flex-row justify-between">';
echo anchor('countries/create', 'Create New Country Record', ['class' => 'button alt']);
if (!empty($rows) || !empty($search_query)) {
    $btn_attr = [
        'class' => 'alt',
        'mx-get' => 'countries/search_modal',
        'mx-build-modal' => json_encode([
            'id' => 'search-modal',
            'modalHeading' => 'Search Countries',
            'modalFooter' => '<button class="alt" onclick="closeModal()">Cancel</button><button form="search-form">Search</button>'
        ])
    ];
    echo form_button('search_btn', 'Search <i class="tg tg-search"></i>', $btn_attr);
}
echo '</p>';

if (empty($rows)) {
    echo '<p>There are currently no records to display.</p>';
    return;
}
echo Modules::run('pagination/display', $pagination_data);
?>

<div class="table-container">
    <table class="records-table">
        <thead>
            <tr>
                <th colspan="3">
                    <div>
                        <div>&nbsp;</div>
                        <div>Records Per Page: <?php
                        $dropdown_attr['onchange'] = 'setPerPage()';
                        echo form_dropdown('per_page', $per_page_options, $selected_per_page, $dropdown_attr);
                        ?></div>
                    </div>
                </th>
            </tr>
            <tr>
                <th class="text-left">Country Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row): ?>
                <?php
                $preview_attr = [
                    'mx-get' => 'countries/show/' . $row->id,
                    'mx-select' => '.detail-grid',
                    'mx-build-modal' => json_encode([
                        'id' => 'record-preview-modal',
                        'width' => '640px',
                        'modalHeading' => 'Record Preview',
                        'modalFooter' => '<a href="#" class="button alt mt-0 xs" onclick="event.preventDefault(); closeModal()">Close</a> <a href="countries/show/' . $row->id . '" class="button mt-0 xs">View Details</a>'
                    ])
                ];
                ?>
                <tr>
                    <td><?= anchor('#', out($row->country_title), $preview_attr) ?></td>
                    <td>
                        <div class="actions">
                            <a href="countries/show/<?= $row->id ?>" class="button alt button-round" title="View Record"><i class="tg tg-eye"></i></a>
                            <a href="countries/create/<?= $row->id ?>" class="button alt button-round" title="Edit Record"><i class="tg tg-pencil"></i></a>
                            <a href="countries/confirm_delete/<?= $row->id ?>" class="button alt button-round" title="Delete Record"><i class="tg tg-trash"></i></a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php
if (count($rows) > 9) {
    unset($pagination_data['include_showing_statement']);
    echo Modules::run('pagination/display', $pagination_data);
}
?>

<script>
function setPerPage() {
    const selectedIndex = document.querySelector('select[name="per_page"]').value;
    window.location.href = '<?= BASE_URL ?>countries/set_per_page/' + selectedIndex;
}
</script>