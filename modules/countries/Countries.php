<?php

class Countries extends Trongate {

    private int $default_limit = 20;
    private array $per_page_options = [10, 20, 50, 100];

    /**
     * Display a paginated list of countries.
     */
    public function manage(): void {
        $this->_gatekeeper();

        $search_query = $_GET['search_query'] ?? '';
        $search_column = $_GET['search_column'] ?? '';

        $limit = $this->_get_limit();
        $offset = $this->_get_offset();
        $rows = $this->model->fetch_records($limit, $offset);
        $rows = $this->model->prepare_records_for_display($rows);

        $data = [
            'rows' => $rows,
            'search_query' => $search_query,
            'search_column' => $search_column,
            'pagination_data' => $this->_get_pagination_data($limit),
            'view_module' => 'countries',
            'view_file' => 'manage',
            'per_page_options' => $this->per_page_options,
            'selected_per_page' => $this->_get_selected_per_page()
        ];

        $this->templates->admin($data);
    }

    /**
     * Display detailed view of a single country.
     */
    public function show(): void {
        $this->_gatekeeper();

        $update_id = segment(3, 'int');

        if ($update_id === 0) {
            $this->_not_found();
            return;
        }

        $data = $this->model->get_data_from_db($update_id);
        $data = $this->model->prepare_for_display($data);

        $data['update_id'] = $update_id;
        $data['headline'] = 'Country Details';
        $data['back_url'] = $this->_get_back_url();
        $data['view_module'] = 'countries';
        $data['view_file'] = 'show';

        $this->templates->admin($data);
    }

    /**
     * Display the create or update country form.
     */
    public function create(): void {
        $this->_gatekeeper();

        $update_id = segment(3, 'int');
        $submit = post('submit');

        if (($update_id === 0) || ($submit === 'Submit')) {
            $data = $this->model->get_data_from_post();
        } else {
            $data = $this->model->get_data_from_db($update_id);
        }

        $data['headline'] = ($update_id === 0) ? 'Create Country Record' : 'Update Country Record';
        $data['update_id'] = $update_id;
        $data['form_location'] = str_replace('/create', '/submit', current_url());
        $data['view_module'] = 'countries';
        $data['view_file'] = 'create';

        $this->templates->admin($data);
    }

    /**
     * Handle form submission for creating or updating a country.
     */
    public function submit(): void {
        $this->_gatekeeper();

        $this->validation->set_rules('country_title', 'Country Name', 'required|min_length[2]|max_length[100]');
        $this->validation->set_rules('country_code', 'Country Code', 'required|min_length[2]|max_length[2]');

        $result = $this->validation->run();

        if ($result === true) {
            $data = $this->model->get_data_from_post();
            $update_id = segment(3, 'int');

            if ($update_id === 0) {
                $this->db->insert($data, 'countries');
                set_flashdata('The new country record was successfully created.');
            } else {
                $this->db->update($update_id, $data, 'countries');
                set_flashdata('The country record was successfully updated.');
            }

            redirect('countries/manage');
        } else {
            $this->create();
        }
    }

    /**
     * Display the delete confirmation screen.
     */
    public function confirm_delete(): void {
        $this->_gatekeeper();

        $update_id = segment(3, 'int');
        $this->model->get_data_from_db($update_id);

        $data = [
            'headline' => 'Delete Country Record',
            'cancel_url' => BASE_URL . 'countries/show/' . $update_id,
            'form_location' => str_replace('/confirm_delete', '/submit_confirm_delete', current_url()),
            'update_id' => $update_id,
            'view_module' => 'countries',
            'view_file' => 'confirm_delete'
        ];

        $this->templates->admin($data);
    }

    /**
     * Handle confirmed deletion of a country record.
     */
    public function submit_confirm_delete(): void {
        $this->_gatekeeper();

        $update_id = (int) post('update_id', true);
        $this->db->delete($update_id, 'countries');
        set_flashdata('The country record was successfully deleted.');
        redirect('countries/manage');
    }

    /**
     * Set number of records per page for pagination.
     */
    public function set_per_page(): void {
        $this->_gatekeeper();

        $selected_index = segment(3, 'int');

        if (!isset($this->per_page_options[$selected_index])) {
            $selected_index = 1;
        }

        $_SESSION['selected_per_page'] = $selected_index;
        redirect('countries/manage');
    }

    /**
     * Render the search modal for the manage page.
     */
    public function search_modal(): void {
        $user_level = $this->trongate_tokens->get_user_level();
        if ($user_level !== 'admin') {
            http_response_code(403);
            echo '';
            die();
        }

        $searchable_columns = [
            'country_title' => 'Country Name',
            'country_code' => 'Country Code',
        ];

        $data['searchable_columns'] = $searchable_columns;
        $this->view('search_modal', $data);
    }

    /**
     * Handle search form submission from the search modal.
     */
    public function submit_search(): void {
        $this->_gatekeeper();

        $search_query = post('search_query', true);
        $search_column = post('search_column', true);

        $allowed_columns = ['country_title', 'country_code'];
        if ($search_column !== '' && !in_array($search_column, $allowed_columns, true)) {
            $search_column = '';
        }

        $search_query = trim($search_query);
        $search_query = preg_replace('/\s+/', ' ', $search_query);

        if (strlen($search_query) < 2) {
            set_flashdata('Search query must be at least 2 characters');
            redirect('countries/manage');
        }

        redirect('countries/manage?search_query=' . urlencode($search_query) . '&search_column=' . urlencode($search_column));
    }

    // -------------------------------------------------------------------------
    // Private helpers
    // -------------------------------------------------------------------------

    /**
     * Ensure only admin-level users can access these methods.
     */
    private function _gatekeeper(): void {
        $user_level = $this->trongate_tokens->get_user_level();
        if ($user_level !== 'admin') {
            if (from_trongate_mx() === true) {
                http_response_code(403);
                echo '';
                die();
            }
            redirect('login/login');
        }
    }

    /**
     * Display 404-style not found page.
     */
    private function _not_found(): void {
        $data = [
            'headline' => 'Country Not Found',
            'message' => "The country you're looking for doesn't exist or has been deleted.",
            'back_url' => $this->_get_back_url(),
            'back_label' => 'Go Back',
            'view_module' => 'countries',
            'view_file' => 'not_found'
        ];
        $this->templates->admin($data);
    }

    /**
     * Generate pagination configuration data.
     */
    private function _get_pagination_data(int $limit): array {
        return [
            'total_rows' => $this->model->count_all(),
            'page_num_segment' => 3,
            'limit' => $limit,
            'pagination_root' => 'countries/manage',
            'record_name_plural' => 'countries',
            'include_showing_statement' => true
        ];
    }

    /**
     * Determine appropriate back URL for navigation.
     */
    private function _get_back_url(): string {
        $previous_url = previous_url();
        if ($previous_url !== '' && strpos($previous_url, BASE_URL . 'countries/manage') === 0) {
            return $previous_url;
        }
        return BASE_URL . 'countries/manage';
    }

    /**
     * Get current pagination limit from session.
     */
    private function _get_limit(): int {
        if (isset($_SESSION['selected_per_page'])) {
            return $this->per_page_options[$_SESSION['selected_per_page']];
        }
        return $this->default_limit;
    }

    /**
     * Calculate pagination offset based on page number.
     */
    private function _get_offset(): int {
        $page_num = segment(3, 'int');
        return ($page_num > 1) ? ($page_num - 1) * $this->_get_limit() : 0;
    }

    /**
     * Get selected per-page index from session.
     */
    private function _get_selected_per_page(): int {
        return $_SESSION['selected_per_page'] ?? 1;
    }

}