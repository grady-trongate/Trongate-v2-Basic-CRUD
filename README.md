# Trongate v2 — Basic CRUD System

A complete Create-Read-Update-Delete module for Trongate v2, based on a simple `countries` table. This is the companion code for the **Basic CRUD System** chapter in *The Trongate Way* book.

## What You Get

| File | Purpose |
|------|---------|
| `modules/countries/Countries.php` | Full CRUD controller (manage, show, create, edit, delete, search) |
| `modules/countries/Countries_model.php` | Model with query builder, pagination, and data preparation |
| `modules/countries/views/manage.php` | Paginated list view with per-page selector and MX-powered search |
| `modules/countries/views/create.php` | Create/Edit form with validation and inline delete link |
| `modules/countries/views/show.php` | Single-record detail view |
| `modules/countries/views/confirm_delete.php` | Delete confirmation screen |
| `modules/countries/views/not_found.php` | 404-style not-found screen |
| `modules/countries/views/search_modal.php` | MX-powered search modal (search query + column picker) |
| `countries.sql` | Table schema + 60 sample country records |

## Quick Start

1. Run `countries.sql` against your Trongate v2 database to create the table and populate sample data.
2. Copy the `modules/countries/` folder into your Trongate v2 project.
3. Log in as an administrator and navigate to `http://yoursite.com/countries/manage`.

## What You'll Learn

- The standard Trongate CRUD pattern (manage → show → create → edit → delete)
- Pagination with configurable per-page options
- Search with column-specific filtering
- Validation rules and form error handling
- Flashdata for success/error messages
- MX (Trongate's built-in AJAX library) for search modals and record previews
- Token-based admin gating with `$this->trongate_tokens->get_user_level()`
- The `prepare_for_display()` pattern for formatting database output

---

Built for [Trongate v2](https://github.com/trongate/trongate) — no Composer, no third-party dependencies, just native PHP.
