# Trongate v2 — Basic CRUD System

A complete Create-Read-Update-Delete module for Trongate v2, based on a simple `countries` table. This is the companion code for the **Basic CRUD System** chapter in *The Trongate Way* book.

## What You Get

| File | Purpose |
|------|---------|
| `modules/countries/Countries.php` | Full CRUD controller with `trongate_security` auth, pagination, search, and private helpers |
| `modules/countries/Countries_model.php` | Model with query builder, pagination, search, create/update/delete methods, and data preparation |
| `modules/countries/views/manage.php` | Paginated list view with two visible columns, per-page selector, and MX-powered search |
| `modules/countries/views/create.php` | Create/Edit form with validation, client-side constraints, and no inline delete |
| `modules/countries/views/show.php` | Single-record detail view with `.detail-grid` (used by MX record preview) |
| `modules/countries/views/delete_conf.php` | Delete confirmation screen (two-step delete) |
| `modules/countries/views/not_found.php` | Clean not-found error page |
| `modules/countries/views/search_modal.php` | MX-powered search modal (search query + column picker) |
| `countries.sql` | Table schema + 23 sample country records |

## Quick Start

1. Run `countries.sql` against your Trongate v2 database to create the table and populate sample data.
2. Copy the `modules/countries/` folder into your Trongate v2 project.
3. Log in as an administrator and navigate to `http://yoursite.com/countries/manage`.

## What You'll Learn

- The standard Trongate CRUD pattern (manage → show → create → submit → delete_conf → submit_delete)
- Pagination with configurable per-page options and search-aware pagination links
- Search with column-whitelist validation and SQL injection protection via `query_bind()`
- Validation rules and form error handling via `$this->validation->set_rules()`
- Flashdata for success/error messages
- MX (Trongate's built-in AJAX library) for search modals and record preview modals
- Admin authentication with `$this->trongate_security->make_sure_allowed()`
- Private helper methods eliminating the need for `block_url()`
- The `prepare_record_for_display()` pattern for formatting database output

---

Built for [Trongate v2](https://github.com/trongate/trongate) — no Composer, no third-party dependencies, just native PHP.
