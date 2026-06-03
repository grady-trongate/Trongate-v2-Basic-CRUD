<?php

class Countries_model extends Model {

    private string $table_name = 'countries';

    /**
     * Retrieve and sanitise data from POST.
     *
     * @return array<string, mixed>
     */
    public function get_data_from_post(): array {
        return [
            'country_title' => post('country_title', true),
            'country_code' => post('country_code', true)
        ];
    }

    /**
     * Retrieve a single country record from the database.
     *
     * @param int $update_id
     * @return array<string, mixed>
     */
    public function get_data_from_db(int $update_id): array {
        $record_obj = $this->db->get_where($update_id, $this->table_name);

        if ($record_obj === false) {
            http_response_code(404);
            echo 'Country record not found';
            die();
        }

        return (array) $record_obj;
    }

    /**
     * Fetch paginated records.
     *
     * @param int $limit Records per page
     * @param int $offset Records to skip
     * @return array<object>
     */
    public function fetch_records(int $limit, int $offset): array {
        $rows_to_return = (int) $limit;
        $rows_to_skip = (int) $offset;

        $sql = 'SELECT * FROM ' . $this->table_name
             . ' ORDER BY country_title ASC'
             . ' LIMIT ' . $rows_to_return
             . ' OFFSET ' . $rows_to_skip;

        return $this->db->query($sql, 'object');
    }

    /**
     * Prepare multiple records for display.
     *
     * @param array $rows Array of record objects from database
     * @return array Array of objects with formatted display fields
     */
    public function prepare_records_for_display(array $rows): array {
        $prepared = [];
        foreach ($rows as $row) {
            $row_array = (array) $row;
            $prepared[] = (object) $this->prepare_for_display($row_array);
        }
        return $prepared;
    }

    /**
     * Prepare raw database data for display in views.
     *
     * @param array $data Raw data from database
     * @return array Enhanced data with formatted fields
     */
    public function prepare_for_display(array $data): array {
        return $data;
    }

    /**
     * Count all records in the countries table.
     *
     * @return int Total number of records
     */
    public function count_all(): int {
        return $this->db->count($this->table_name);
    }

}