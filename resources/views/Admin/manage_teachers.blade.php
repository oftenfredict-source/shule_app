@extends(Session::get('user_type') === 'Admin' ? 'layouts.admin_corp' : 'layouts.teacher_corp')
@section('title', 'Teachers & Staff - ShuleXpert')
@section('page_title', 'Teachers & Staff')
@section('page_breadcrumb', 'Teachers & Staff')
@section('content')

<style>
    .sx-mt-page,
    .sx-mt-page .card,
    .sx-mt-page .btn,
    .sx-mt-page .form-control,
    .sx-mt-page .form-select,
    .sx-mt-page .table,
    .sx-mt-page .list-group-item {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    /* Keep Teacher/Staff panes independent — page itself stays still */
    .sx-sa-content-wrap:has(.sx-mt-page) {
        padding-bottom: 0 !important;
        overflow: hidden;
    }
    .sx-mt-page {
        --sx-mt-pane-h: calc(100vh - 9.75rem);
        max-width: 100%;
        overflow: hidden;
        height: var(--sx-mt-pane-h);
    }
    .sx-mt-page > .row {
        align-items: stretch !important;
        height: 100%;
        margin: 0;
    }
    .sx-mt-page > .row > .sx-mt-col-side,
    .sx-mt-page > .row > .sx-mt-col-main {
        display: flex;
        flex-direction: column;
        min-height: 0;
        max-height: var(--sx-mt-pane-h);
    }
    .sx-mt-page .card {
        border: 1px solid #e6e6e6;
        border-radius: 0.35rem;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
        background: #fff;
    }
    .sx-mt-side,
    .sx-mt-main {
        border-top: 4px solid #940000;
        flex: 1 1 auto;
        min-height: 0;
        max-height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .sx-mt-main {
        min-width: 0;
    }
    .sx-mt-side .card-body,
    .sx-mt-main > .card-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-x: hidden;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        overscroll-behavior: contain;
    }
    .sx-mt-side .card-body {
        padding: 1rem 1.1rem 1.15rem;
    }
    .sx-mt-main > .card-body {
        padding: 1.15rem 1.25rem;
    }
    .sx-mt-page .btn,
    .sx-mt-page .form-control,
    .sx-mt-page .form-select,
    .sx-mt-page .list-group-item,
    .sx-mt-page .modal-content {
        border-radius: 0 !important;
    }

    /* Minimal custom CSS - only for #940000 color scheme */
    .bg-primary-custom {
        background-color: #940000 !important;
    }
    .text-primary-custom {
        color: #940000 !important;
    }
    .border-primary-custom {
        border-color: #940000 !important;
    }
    .btn-primary-custom {
        background-color: #940000;
        border-color: #940000;
        color: #ffffff;
    }
    .btn-primary-custom:hover {
        background-color: #b30000;
        border-color: #b30000;
        color: #ffffff;
    }
    .btn-outline-primary-custom {
        color: #940000;
        border-color: #940000;
    }
    .btn-outline-primary-custom:hover {
        background-color: #940000;
        border-color: #940000;
        color: #ffffff;
    }
    .form-control:focus, .form-select:focus {
        border-color: #940000;
        box-shadow: 0 0 0 0.2rem rgba(148, 0, 0, 0.25);
    }
    #phone_number.is-valid,
    #quick_phone_number.is-valid {
        border-color: #28a745;
    }
    #phone_number.is-invalid,
    #quick_phone_number.is-invalid {
        border-color: #dc3545;
    }
    #phone_error,
    #quick_phone_error {
        display: block;
        width: 100%;
        margin-top: 0.25rem;
        font-size: 0.875em;
        color: #dc3545;
    }

    /* School Details Card Styles (like manage_school) */
    .school-details-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        margin-bottom: 25px;
    }

    .school-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #e9ecef;
    }

    .school-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #212529;
        margin: 0;
    }

    .school-logo-preview {
        width: 80px;
        height: 80px;
        border-radius: 10px;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 2px solid #e9ecef;
    }

    .school-logo-preview img {
        max-width: 100%;
        max-height: 100%;
        object-fit: cover;
    }

    .school-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
    }

    .info-item {
        display: flex;
        align-items: flex-start;
        padding: 12px;
        background: #f8f9fa;
        border-radius: 8px;
    }

    .info-item i {
        color: #6c757d;
        margin-right: 10px;
        margin-top: 3px;
        font-size: 18px;
        width: 20px;
    }

    .info-item-content {
        flex: 1;
    }

    .info-item-label {
        font-size: 0.75rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 3px;
    }

    .info-item-value {
        font-size: 0.95rem;
        color: #212529;
        font-weight: 500;
    }

    .sx-mt-page .teachers-menu,
    .sx-mt-page .staff-menu {
        gap: 4px;
    }
    .sx-mt-page .teachers-menu .list-group-item,
    .sx-mt-page .staff-menu .list-group-item {
        cursor: pointer;
        border: 1px solid #eee;
        border-left: 4px solid transparent;
        margin-bottom: 4px;
        padding: 0.7rem 0.85rem;
        background: #fff;
        color: #1f1f1f;
        font-weight: 600;
        font-size: 0.92rem;
    }
    .sx-mt-page .teachers-menu .list-group-item:hover,
    .sx-mt-page .staff-menu .list-group-item:hover {
        background: #fff5f5;
        border-color: #f0dada;
        color: #940000;
    }
    .sx-mt-page .teachers-menu .list-group-item.active,
    .sx-mt-page .staff-menu .list-group-item.active {
        border-left-color: #940000;
        border-color: #f0dada;
        background: #fff5f5;
        color: #940000;
        font-weight: 700;
    }
    .teacher-section,
    .staff-section {
        margin-bottom: 0;
    }
    .section-title {
        font-weight: 700;
        font-size: 0.78rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #940000;
        margin-bottom: 10px;
    }
    .teachers-content > .teacher-section > .section-title,
    .teachers-content > .staff-section > .section-title,
    .teachers-content .d-flex > .section-title,
    .teachers-content .sx-teachers-toolbar > .section-title {
        font-size: 1.05rem;
        letter-spacing: 0;
        text-transform: none;
        color: #1f1f1f;
    }
    @media (max-width: 991.98px) {
        .sx-sa-content-wrap:has(.sx-mt-page) {
            overflow: visible;
            padding-bottom: 24px !important;
        }
        .sx-mt-page {
            --sx-mt-pane-h: none;
            height: auto;
            overflow: visible;
        }
        .sx-mt-page > .row > .sx-mt-col-side,
        .sx-mt-page > .row > .sx-mt-col-main {
            max-height: none;
        }
        .sx-mt-side,
        .sx-mt-main {
            max-height: none;
            overflow: visible;
        }
        .sx-mt-side .card-body,
        .sx-mt-main > .card-body {
            overflow: visible;
        }
    }
    html[data-sx-theme="dark"] .sx-mt-page .card,
    html[data-bs-theme="dark"] .sx-mt-page .card,
    html[data-sx-theme="dark"] .sx-mt-page .sx-mt-guide,
    html[data-bs-theme="dark"] .sx-mt-page .sx-mt-guide,
    html[data-sx-theme="dark"] .sx-mt-page .teachers-menu .list-group-item,
    html[data-bs-theme="dark"] .sx-mt-page .teachers-menu .list-group-item,
    html[data-sx-theme="dark"] .sx-mt-page .staff-menu .list-group-item,
    html[data-bs-theme="dark"] .sx-mt-page .staff-menu .list-group-item {
        background: #24181c !important;
        border-color: rgba(255, 180, 180, 0.16) !important;
        color: #f3e9eb !important;
    }
    html[data-sx-theme="dark"] .sx-mt-page .teachers-menu .list-group-item.active,
    html[data-bs-theme="dark"] .sx-mt-page .teachers-menu .list-group-item.active,
    html[data-sx-theme="dark"] .sx-mt-page .staff-menu .list-group-item.active,
    html[data-bs-theme="dark"] .sx-mt-page .staff-menu .list-group-item.active {
        background: rgba(148, 0, 0, 0.28) !important;
        color: #ffd0d0 !important;
        border-left-color: #940000 !important;
    }
    .muted-help {
        color: #6c757d;
        font-size: 0.85rem;
        line-height: 1.45;
    }
    .sx-mt-tools .btn {
        font-weight: 650;
        font-size: 0.86rem;
    }
    .sx-mt-guide {
        background: #fcf7f7;
        border: 1px solid #f0dada;
        padding: 0.85rem 0.9rem;
    }
    .teachers-content {
        padding-right: 0;
        min-width: 0;
    }
    .sx-mt-page .teachers-content > .card {
        border: 1px solid #eee;
        box-shadow: none;
    }
    #section-teachers .sx-teachers-toolbar,
    #section-add-teacher .sx-teachers-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 1rem;
        padding-bottom: 0.85rem;
        border-bottom: 1px solid #f0e4e4;
    }
    #section-teachers .sx-teachers-table-wrap {
        border: 1px solid #eee;
        background: #fff;
        overflow-x: auto;
    }
    #teachersTable.teachers-table {
        width: 100% !important;
        table-layout: auto;
        min-width: 720px;
        margin: 0;
    }
    #teachersTable.teachers-table thead th {
        white-space: nowrap;
        vertical-align: middle;
        background: #fcf7f7 !important;
        color: #940000;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        border-bottom: 1px solid #f0dada !important;
        padding: 0.85rem 0.9rem;
    }
    #teachersTable.teachers-table tbody td {
        white-space: normal;
        vertical-align: middle;
        padding: 0.85rem 0.9rem;
        border-bottom: 1px solid #f3f3f3;
        font-size: 0.92rem;
        color: #1f1f1f;
    }
    #teachersTable.teachers-table tbody tr:hover {
        background: #fff8f8;
    }
    #teachersTable .sx-teacher-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #940000;
        display: block;
    }
    #teachersTable .sx-tange-cell {
        min-width: 120px;
        max-width: 160px;
    }
    #teachersTable_wrapper .dataTables_length,
    #teachersTable_wrapper .dataTables_filter,
    #teachersTable_wrapper .dataTables_info,
    #teachersTable_wrapper .dataTables_paginate {
        padding: 0.65rem 0.25rem;
        font-size: 0.88rem;
    }
    #teachersTable_wrapper .dataTables_filter input {
        border: 1px solid #ddd;
        padding: 0.35rem 0.6rem;
        min-width: 180px;
    }

    /* Add New Teacher wizard */
    #section-add-teacher .sx-form-panel {
        border: 1px solid #eee;
        background: #fff;
        padding: 1.15rem 1.25rem 1.25rem;
    }
    #section-add-teacher .sx-wizard-steps {
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem;
        margin-bottom: 1.1rem;
        padding-bottom: 0.95rem;
        border-bottom: 1px solid #f0e4e4;
    }
    #section-add-teacher .sx-wizard-step {
        flex: 1 1 140px;
        min-width: 120px;
        border: 1px solid #eee;
        background: #fcfbfb;
        padding: 0.55rem 0.7rem;
        display: flex;
        align-items: center;
        gap: 0.55rem;
        color: #666;
    }
    #section-add-teacher .sx-wizard-step .sx-wizard-num {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        border: 1px solid #ddd;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        font-weight: 800;
        flex: 0 0 auto;
        background: #fff;
    }
    #section-add-teacher .sx-wizard-step .sx-wizard-label {
        font-size: 0.78rem;
        font-weight: 700;
        line-height: 1.25;
    }
    #section-add-teacher .sx-wizard-step.is-active {
        border-color: #f0dada;
        background: #fff5f5;
        color: #940000;
    }
    #section-add-teacher .sx-wizard-step.is-active .sx-wizard-num {
        background: #940000;
        border-color: #940000;
        color: #fff;
    }
    #section-add-teacher .sx-wizard-step.is-done {
        border-color: #d8efd8;
        background: #f4fbf4;
        color: #1f6b2e;
    }
    #section-add-teacher .sx-wizard-step.is-done .sx-wizard-num {
        background: #198754;
        border-color: #198754;
        color: #fff;
    }
    #section-add-teacher .sx-form-block {
        border: 1px solid #f0e4e4;
        background: #fcfbfb;
        padding: 1rem 1.1rem 1.15rem;
        margin-bottom: 0.85rem;
    }
    #section-add-teacher .sx-form-block-title {
        font-size: 0.8rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #940000;
        margin: 0 0 0.9rem;
        padding-bottom: 0.55rem;
        border-bottom: 1px solid #f0dada;
    }
    #section-add-teacher .sx-wizard-pane {
        display: none;
    }
    #section-add-teacher .sx-wizard-pane.is-active {
        display: block;
    }
    #section-add-teacher .form-label {
        font-size: 0.84rem;
        margin-bottom: 0.35rem;
        color: #333;
    }
    #section-add-teacher .form-control,
    #section-add-teacher .form-select {
        min-height: 40px;
        border-color: #ddd;
    }
    #section-add-teacher #addTeacherModalBody {
        overflow: visible !important;
        max-height: none !important;
    }
    #section-add-teacher .sx-form-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 0.6rem;
        padding-top: 0.85rem;
        border-top: 1px solid #f0e4e4;
        margin-top: 0.35rem;
    }
    #section-add-teacher .sx-form-actions-right {
        display: flex;
        flex-wrap: wrap;
        gap: 0.6rem;
        margin-left: auto;
    }
    #section-add-teacher .text-primary-custom {
        color: #940000 !important;
    }
    #section-add-teacher .sx-form-block .col-12.mt-2 {
        display: none;
    }
    #section-add-teacher .sx-form-block .js-emp-no-mode {
        margin-right: 0.35rem;
    }
    #section-add-teacher .sx-review-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 0.75rem 1rem;
    }
    #section-add-teacher .sx-review-item {
        border: 1px solid #f0e4e4;
        background: #fff;
        padding: 0.65rem 0.75rem;
    }
    #section-add-teacher .sx-review-item .sx-review-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        color: #888;
        margin-bottom: 0.2rem;
    }
    #section-add-teacher .sx-review-item .sx-review-value {
        font-size: 0.92rem;
        font-weight: 650;
        color: #1f1f1f;
        word-break: break-word;
    }
    #section-add-teacher .sx-form-block small.text-muted {
        display: none;
    }

    /* Assign Role — pure black text */
    #section-assign-role,
    #section-assign-role .section-title,
    #section-assign-role .form-label,
    #section-assign-role .form-select,
    #section-assign-role .form-control,
    #section-assign-role .card-body,
    #section-assign-role option {
        color: #000 !important;
    }
    #section-assign-role .section-title {
        text-transform: none;
        letter-spacing: 0;
        font-size: 1.05rem;
    }
    #section-assign-role .card-header,
    #section-assign-role .card-header * {
        color: #fff !important;
    }

    /* Add New Staff — pure black text */
    #section-add-staff,
    #section-add-staff .section-title,
    #section-add-staff .form-label,
    #section-add-staff .form-select,
    #section-add-staff .form-control,
    #section-add-staff .card-body,
    #section-add-staff option,
    #section-add-staff small,
    #section-add-staff .text-muted {
        color: #000 !important;
    }
    #section-add-staff .section-title {
        text-transform: none;
        letter-spacing: 0;
        font-size: 1.05rem;
    }
    #section-add-staff .card-header,
    #section-add-staff .card-header * {
        color: #fff !important;
    }
    #section-add-staff .text-danger {
        color: #dc3545 !important;
    }

    /* Add New Teacher — typed/selected values pure black; empty placeholders keep their original look */
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) #section-add-teacher :is(
        input:not([type="checkbox"]):not([type="radio"]):not([type="range"]):not([type="color"]):not([type="submit"]):not([type="button"]):not([type="file"]):not([type="hidden"]):not(:placeholder-shown),
        textarea:not(:placeholder-shown),
        select:not(:has(option:checked[value=""]))
    ) {
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        opacity: 1;
    }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) #section-add-teacher :is(.form-label, label, .section-title, small, .text-muted, option, .card-body) {
        color: #000 !important;
    }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) #section-add-teacher :is(.form-label, label) .text-danger,
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) #section-add-teacher .text-danger {
        color: #dc3545 !important;
    }

    /* Assign Position to Staff — pure black text */
    #section-assign-position,
    #section-assign-position .section-title,
    #section-assign-position .form-label,
    #section-assign-position .form-select,
    #section-assign-position .form-control,
    #section-assign-position .card-body,
    #section-assign-position option,
    #section-assign-position small,
    #section-assign-position .text-muted {
        color: #000 !important;
    }
    #section-assign-position .section-title {
        text-transform: none;
        letter-spacing: 0;
        font-size: 1.05rem;
    }
    #section-assign-position .card-header,
    #section-assign-position .card-header * {
        color: #fff !important;
    }
    #section-assign-position .text-danger {
        color: #dc3545 !important;
    }

    /* Manage Positions and Permission — pure black text */
    #section-manage-positions,
    #section-manage-positions .section-title,
    #section-manage-positions .form-label,
    #section-manage-positions .form-select,
    #section-manage-positions .form-control,
    #section-manage-positions .card-body,
    #section-manage-positions option,
    #section-manage-positions small,
    #section-manage-positions .text-muted,
    #section-manage-positions .table,
    #section-manage-positions .table th,
    #section-manage-positions .table td {
        color: #000 !important;
    }
    #section-manage-positions .section-title {
        text-transform: none;
        letter-spacing: 0;
        font-size: 1.05rem;
    }
    #section-manage-positions .card-header,
    #section-manage-positions .card-header * {
        color: #fff !important;
    }
    #section-manage-positions .text-danger {
        color: #dc3545 !important;
    }
    .teachers-table {
        width: 100% !important;
    }
    .teachers-table th,
    .teachers-table td {
        white-space: normal;
        vertical-align: middle;
    }

    /* Teacher Profile Modal Styles */
    .teacher-profile-container {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .profile-photo-wrapper {
        position: absolute;
        bottom: -50px;
        left: 30px;
        z-index: 2;
    }
    .profile-photo-container {
        position: relative;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 4px solid #fff;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .profile-photo-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .photo-edit-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s;
        cursor: pointer;
        color: white;
        font-size: 1.5rem;
    }
    .profile-photo-container:hover .photo-edit-overlay {
        opacity: 1;
    }
    .profile-photo-container:hover .photo-edit-overlay i {
        transform: scale(1.1);
        transition: transform 0.3s;
    }
    .bg-light-subtle {
        background-color: #fcfcfc !important;
        border: 1px solid #f0f0f0 !important;
    }
    .teachers-table th {
        font-weight: 600;
        background: #f8f9fa;
    }
    .teachers-table td {
        font-size: 0.92rem;
    }
    .teachers-table .btn {
        white-space: nowrap;
    }
    .teachers-content .table-responsive {
        overflow-x: auto;
    }
    .teachers-content .dropdown-menu {
        z-index: 1055;
    }
    .teachers-table .btn-group {
        display: inline-flex;
        flex-wrap: nowrap;
        gap: 6px;
    }
    .teachers-table .btn-group .btn {
        white-space: nowrap;
        flex: 0 0 auto;
    }
    .actions-dropdown {
        position: relative;
        display: inline-block;
    }
    .teachers-table .js-actions-toggle {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 32px;
        padding: 0 12px;
        border: 1px solid #940000;
        background: #fff;
        color: #940000;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.2px;
    }
    .teachers-table .js-actions-toggle::after {
        content: "";
        width: 0;
        height: 0;
        border-left: 4px solid transparent;
        border-right: 4px solid transparent;
        border-top: 5px solid currentColor;
    }
    .teachers-table .js-actions-toggle:hover,
    .actions-dropdown.is-open .js-actions-toggle {
        background: #940000;
        color: #fff;
    }
    .actions-dropdown .actions-menu {
        position: fixed;
        top: 0;
        left: 0;
        min-width: 228px;
        background: #fff;
        border: 1px solid #eadfdf;
        box-shadow: 0 14px 36px rgba(47, 16, 16, 0.18);
        padding: 6px;
        margin: 0;
        list-style: none;
        display: none;
        z-index: 4000;
    }
    .actions-dropdown.is-open .actions-menu {
        display: block;
    }
    .actions-dropdown .actions-menu li {
        margin: 0;
        padding: 0;
        list-style: none;
    }
    .actions-dropdown .actions-menu .actions-divider {
        height: 1px;
        margin: 4px 6px;
        background: #f0e4e4;
    }
    .actions-dropdown .actions-menu .dropdown-item {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        margin: 0;
        padding: 8px 10px;
        border: 0;
        border-radius: 0;
        background: transparent;
        color: #2f2f2f;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.2;
        text-align: left;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
    }
    .actions-dropdown .actions-menu .dropdown-item i {
        width: 16px;
        flex: 0 0 16px;
        text-align: center;
        color: #940000;
        font-size: 15px;
    }
    .actions-dropdown .actions-menu .dropdown-item:hover,
    .actions-dropdown .actions-menu .dropdown-item:focus {
        background: #f8eeee;
        color: #940000;
        outline: none;
    }
    .actions-dropdown .actions-menu .dropdown-item.text-danger,
    .actions-dropdown .actions-menu .dropdown-item.text-danger i {
        color: #b42318;
    }
    .actions-dropdown .actions-menu .dropdown-item.text-danger:hover {
        background: #fff1f0;
    }
</style>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

<!-- Select2 (searchable "Select Teacher" in Assign Role) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<style>
    #assignRoleForm .select2-container { width: 100% !important; }
    #assignRoleForm .select2-container--default .select2-selection--single {
        height: calc(2.25rem + 2px);
        border: 1px solid #ced4da;
        border-radius: .375rem;
    }
    #assignRoleForm .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: calc(2.25rem);
        padding-left: .75rem;
    }
    #assignRoleForm .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: calc(2.25rem);
    }
    #assignRoleForm .select2-container--default .select2-selection--single .select2-selection__clear {
        height: calc(2.25rem);
        line-height: calc(2.25rem);
    }
</style>

<div class="sx-mt-page">
    <div class="row g-3 align-items-stretch">
        {{-- Left tools / section switcher --}}
        <div class="col-lg-3 col-md-4 sx-mt-col-side">
            <div class="card sx-mt-side">
                <div class="card-body">
                    <div class="section-title mb-2">Teacher Management</div>
                    <div class="list-group teachers-menu list-group-flush">
                        <a class="list-group-item active" data-target="#section-teachers">
                            <i class="bi bi-people-fill me-1"></i> Teachers List
                        </a>
                        <a class="list-group-item" data-target="#section-add-teacher" data-permission="teacher_create">
                            <i class="bi bi-person-plus me-1"></i> Add New Teacher
                        </a>
                        <a class="list-group-item" data-target="#section-assign-role" data-permission="teacher_update">
                            <i class="bi bi-person-badge me-1"></i> Assign Roles
                        </a>
                        <a class="list-group-item" data-target="#section-view-roles" data-permission="teacher_read_only">
                            <i class="bi bi-eye me-1"></i> View Teachers Roles
                        </a>
                        <a class="list-group-item" data-target="#section-manage-roles" data-permission="teacher_update">
                            <i class="bi bi-shield-check me-1"></i> Manage Roles & Permissions
                        </a>
                    </div>

                    <div class="section-title mt-4 mb-2">Staff Management</div>
                    <div class="list-group staff-menu list-group-flush">
                        <a class="list-group-item" data-target="#section-staff" data-permission="staff_read_only">
                            <i class="bi bi-people-fill me-1"></i> Staff List
                        </a>
                        <a class="list-group-item" data-target="#section-add-staff" data-permission="staff_create">
                            <i class="bi bi-person-plus me-1"></i> Add New Staff
                        </a>
                        <a class="list-group-item" data-target="#section-assign-position" data-permission="staff_update">
                            <i class="bi bi-person-badge me-1"></i> Assign Position to Staff
                        </a>
                        <a class="list-group-item" data-target="#section-view-positions" data-permission="staff_read_only">
                            <i class="bi bi-eye me-1"></i> View Staff Positions
                        </a>
                        <a class="list-group-item" data-target="#section-manage-positions" data-permission="staff_update">
                            <i class="bi bi-shield-check me-1"></i> Manage Positions and Permission
                        </a>
                    </div>

                    <div class="sx-mt-tools mt-4">
                        <button class="btn btn-warning w-100 text-dark" id="openQuickTeacherRegBtn" data-permission="teacher_create">
                            <i class="bi bi-lightning-charge"></i> Quick Register Teacher
                        </button>
                        <button class="btn btn-outline-success w-100 mt-2" id="downloadTeacherImportTemplateBtn" data-permission="teacher_create">
                            <i class="bi bi-file-earmark-excel"></i> Teachers Template
                        </button>
                        <button class="btn btn-primary-custom w-100 mt-2" id="openTeacherImportModalBtn" data-permission="teacher_create">
                            <i class="bi bi-upload"></i> Import Teachers
                        </button>
                        <hr class="my-3">
                        <button class="btn btn-success w-100" id="exportUserRolesBtn">
                            <i class="bi bi-file-earmark-excel"></i> Export User Roles
                        </button>
                        <button class="btn btn-outline-success w-100 mt-2" id="downloadStaffImportTemplateBtn">
                            <i class="bi bi-file-earmark-excel"></i> Staff Template
                        </button>
                        <button class="btn btn-primary-custom w-100 mt-2" id="openStaffImportModalBtn" data-permission="staff_create">
                            <i class="bi bi-upload"></i> Upload Staff Excel
                        </button>
                    </div>

                </div>
            </div>
        </div>

        {{-- Right workspace --}}
        <div class="col-lg-9 col-md-8 sx-mt-col-main">
            <div class="card sx-mt-main">
                <div class="card-body teachers-content">
                    <div id="section-teachers" class="teacher-section">
                        <div class="sx-teachers-toolbar">
                            <div class="section-title mb-0">Teachers List</div>
                            <a href="{{ route('admin.teachers.tange.download_all') }}" class="btn btn-primary-custom btn-sm js-download-tange" data-filename="TANGE_All_Teachers">
                                <i class="bi bi-file-earmark-pdf"></i> Download All Teachers TANGE
                            </a>
                        </div>
                        <div class="sx-teachers-table-wrap table-responsive">
                            <table id="teachersTable" class="table table-hover align-middle mb-0 teachers-table" style="width:100%">
                                <thead>
                                    <tr>
                                        <th style="width:64px;">Photo</th>
                                        <th>Full Name</th>
                                        <th>Phone</th>
                                        <th style="width:100px;">Status</th>
                                        <th style="width:150px;">TANGE</th>
                                        <th style="width:110px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                    @if(count($teachers) > 0)
                    @foreach ($teachers as $index => $teacher)
                        @php
                            $tangePct = (int) ($teacher->tange_completion_percent ?? 0);
                            $barClass = $tangePct >= 100 ? 'bg-success' : ($tangePct >= 50 ? 'bg-warning' : 'bg-danger');
                            $retireAlert = $teacher->retirement_alert ?? null;
                        @endphp
                        <tr data-teacher-id="{{ $teacher->id }}">
                            <td>
                                @php
                                    $imgPath = $teacher->image
                                        ? asset('userImages/' . $teacher->image)
                                        : ($teacher->gender == 'Female'
                                            ? asset('images/female.png')
                                            : asset('images/male.png'));
                                @endphp
                                <img src="{{ $imgPath }}" class="sx-teacher-avatar" alt="Teacher">
                            </td>
                            <td>
                                <strong>{{ $teacher->first_name }} {{ $teacher->middle_name }} {{ $teacher->last_name }}</strong>
                                @if($retireAlert)
                                    <div class="small text-{{ $retireAlert['level'] === 'danger' ? 'danger' : 'warning' }} mt-1">
                                        <i class="bi bi-exclamation-triangle"></i> {{ $retireAlert['message'] }}
                                    </div>
                                @endif
                            </td>
                            <td>{{ $teacher->phone_number }}</td>
                            <td>
                                <span class="badge {{ strtolower($teacher->status) == 'active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $teacher->status }}
                                </span>
                            </td>
                            <td class="sx-tange-cell">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-muted">Progress</span>
                                    <strong>{{ $tangePct }}%</strong>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar {{ $barClass }}" role="progressbar" style="width: {{ $tangePct }}%;" aria-valuenow="{{ $tangePct }}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </td>
                            <td>
                                <div class="actions-dropdown">
                                    <button class="btn btn-sm btn-outline-primary js-actions-toggle" type="button" aria-expanded="false">
                                        Actions
                                    </button>
                                    <ul class="actions-menu">
                                        <li>
                                            <a href="#" class="dropdown-item view-teacher-btn" data-teacher-id="{{ $teacher->id }}">
                                                <i class="bi bi-eye-fill"></i> View Details
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" class="dropdown-item edit-teacher-btn" data-teacher-id="{{ $teacher->id }}">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.teacher.profile.download_pdf', $teacher->id) }}" class="dropdown-item js-download-tange" data-filename="TANGE_{{ preg_replace('/[^A-Za-z0-9_\-]/', '_', trim($teacher->first_name.' '.$teacher->last_name)) }}">
                                                <i class="bi bi-file-earmark-pdf"></i> Download TANGE
                                            </a>
                                        </li>
                                        <li>
                                            <button type="button" class="dropdown-item generate-staff-id-card-btn"
                                                data-kind="teachers"
                                                data-id="{{ $teacher->id }}"
                                                data-name="{{ trim($teacher->first_name.' '.$teacher->last_name) }}">
                                                <i class="bi bi-person-vcard"></i> {{ __('admin.nav.generate_id_card') }}
                                            </button>
                                        </li>
                                        <li>
                                            <a href="#" class="dropdown-item send-to-fingerprint-btn" data-teacher-id="{{ $teacher->id }}" data-teacher-name="{{ $teacher->first_name }}">
                                                <i class="bi bi-fingerprint"></i> Send to Fingerprint
                                            </a>
                                        </li>
                                        <li>
                                            <button type="button" class="dropdown-item generate-password-btn"
                                                data-kind="teacher"
                                                data-id="{{ $teacher->id }}"
                                                data-name="{{ trim($teacher->first_name.' '.$teacher->last_name) }}"
                                                data-username="{{ $teacher->employee_number }}">
                                                <i class="bi bi-key"></i> Generate Password
                                            </button>
                                        </li>
                                        <li class="actions-divider" role="separator"></li>
                                        <li>
                                            <a href="#" class="dropdown-item text-danger delete-teacher-btn"
                                               data-teacher-id="{{ $teacher->id }}"
                                               data-teacher-name="{{ trim($teacher->first_name.' '.$teacher->last_name) }}">
                                                <i class="bi bi-trash"></i> Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div id="teacherDetailsStore" class="d-none" aria-hidden="true">
                    @foreach ($teachers as $teacher)
    <div style="display:none;" class="teacher-full-details" data-teacher-id="{{ $teacher->id }}">
                                @php
                                    $teacherImgPath = $teacher->image
                                        ? asset('userImages/' . $teacher->image)
                                        : ($teacher->gender == 'Female'
                                            ? asset('images/female.png')
                                            : asset('images/male.png'));
                                @endphp
                                <div class="teacher-profile-container">
                                    {{-- Banner Area --}}
                                    <div class="profile-banner position-relative" style="height: 120px; background: linear-gradient(135deg, #940000 0%, #4a0000 100%); margin-bottom: 60px;">
                                        <div class="profile-photo-wrapper">
                                            <div class="profile-photo-container">
                                                <img src="{{ $teacherImgPath }}" class="profile-image-show" id="profileImageShow-{{ $teacher->id }}" alt="Teacher Photo">
                                                <div class="photo-edit-overlay" onclick="document.getElementById('profileImageInput-{{ $teacher->id }}').click()">
                                                    <i class="bi bi-camera-fill"></i>
                                                </div>
                                            </div>
                                            <input type="file" id="profileImageInput-{{ $teacher->id }}" class="d-none profile-image-input" data-teacher-id="{{ $teacher->id }}" accept="image/*">
                                        </div>
                                    </div>

                                    <div class="px-3">
                                        <div class="d-flex justify-content-between align-items-start mb-4">
                                            <div>
                                                <h3 class="fw-bold mb-1">{{ strtoupper($teacher->first_name . ' ' . $teacher->middle_name . ' ' . $teacher->last_name) }}</h3>
                                                <p class="text-muted mb-0"><i class="bi bi-briefcase"></i> {{ $teacher->position ?? 'Teacher' }} • <i class="bi bi-person-badge"></i> {{ $teacher->employee_number }}</p>
                                            </div>
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('admin.teacher.profile.download_pdf', $teacher->id) }}" class="btn btn-outline-danger btn-sm js-download-tange" data-filename="TANGE_{{ preg_replace('/[^A-Za-z0-9_\-]/', '_', trim($teacher->first_name.' '.$teacher->last_name)) }}">
                                                    <i class="bi bi-file-earmark-pdf"></i> Download TANGE
                                                </a>
                                                <button type="button" class="btn btn-primary-custom btn-sm inner-edit-teacher-btn" data-teacher-id="{{ $teacher->id }}">
                                                    <i class="bi bi-pencil-square"></i> Edit Profile
                                                </button>
                                            </div>
                                        </div>

                                        @php $detailPct = (int) ($teacher->tange_completion_percent ?? 0); @endphp
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between small mb-1">
                                                <span>TANGE registration completeness</span>
                                                <strong>{{ $detailPct }}%</strong>
                                            </div>
                                            <div class="progress" style="height:10px;">
                                                <div class="progress-bar {{ $detailPct >= 100 ? 'bg-success' : ($detailPct >= 50 ? 'bg-warning' : 'bg-danger') }}" style="width:{{ $detailPct }}%"></div>
                                            </div>
                                        </div>

                                        <div class="row g-4">
                                            {{-- Personal Info --}}
                                            <div class="col-md-6">
                                                <div class="card h-100 border-0 shadow-sm bg-light-subtle">
                                                    <div class="card-body">
                                                        <h6 class="text-primary-custom fw-bold mb-3 border-bottom pb-2">Personal Information</h6>
                                                        <div class="mb-2">
                                                            <label class="text-muted small d-block">Sex</label>
                                                            <span class="fw-medium">{{ $teacher->gender }}</span>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label class="text-muted small d-block">Date of Birth</label>
                                                            <span class="fw-medium">{{ $teacher->date_of_birth ? date('d M Y', strtotime($teacher->date_of_birth)) : 'N/A' }}</span>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label class="text-muted small d-block">Age</label>
                                                            <span class="fw-medium">{{ $teacher->age !== null ? $teacher->age . ' years' : 'N/A' }}</span>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label class="text-muted small d-block">National ID</label>
                                                            <span class="fw-medium">{{ $teacher->national_id }}</span>
                                                        </div>
                                                        <div class="mb-0">
                                                            <label class="text-muted small d-block">Place of Residence</label>
                                                            <span class="fw-medium">{{ $teacher->address ?? 'N/A' }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Professional Details --}}
                                            <div class="col-md-6">
                                                <div class="card h-100 border-0 shadow-sm bg-light-subtle">
                                                    <div class="card-body">
                                                        <h6 class="text-primary-custom fw-bold mb-3 border-bottom pb-2">TANGE / Employment</h6>
                                                        <div class="mb-2">
                                                            <label class="text-muted small d-block">Check Number (C/N)</label>
                                                            <span class="fw-medium">{{ $teacher->employee_number ?? 'N/A' }}</span>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label class="text-muted small d-block">TSC Number (TSC/N)</label>
                                                            <span class="fw-medium">{{ $teacher->tsc_number ?? 'N/A' }}</span>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label class="text-muted small d-block">Establishment Rank</label>
                                                            <span class="fw-medium">{{ $teacher->establishment_rank ?? 'N/A' }}</span>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label class="text-muted small d-block">Salary Scale</label>
                                                            <span class="fw-medium">{{ $teacher->salary_scale ?? 'N/A' }}</span>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label class="text-muted small d-block">Position of Authority</label>
                                                            <span class="fw-medium">{{ $teacher->position ?? 'N/A' }}</span>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label class="text-muted small d-block">Work Station</label>
                                                            <span class="fw-medium">{{ $teacher->work_station ?? 'N/A' }}</span>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label class="text-muted small d-block">Date of Employment</label>
                                                            <span class="fw-medium">{{ $teacher->date_hired ? date('d M Y', strtotime($teacher->date_hired)) : 'N/A' }}</span>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label class="text-muted small d-block">Work Experience</label>
                                                            <span class="fw-medium">{{ $teacher->years_of_experience !== null ? $teacher->years_of_experience . ' years' : ($teacher->experience ?? 'N/A') }}</span>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label class="text-muted small d-block">Date of Confirmation</label>
                                                            <span class="fw-medium">{{ $teacher->date_confirmed ? date('d M Y', strtotime($teacher->date_confirmed)) : 'N/A' }}</span>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label class="text-muted small d-block">Date of Current Rank</label>
                                                            <span class="fw-medium">{{ $teacher->date_current_rank ? date('d M Y', strtotime($teacher->date_current_rank)) : 'N/A' }}</span>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label class="text-muted small d-block">Date of Retirement</label>
                                                            <span class="fw-medium">{{ $teacher->date_of_retirement ? date('d M Y', strtotime($teacher->date_of_retirement)) : 'N/A' }}</span>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label class="text-muted small d-block">Highest Education</label>
                                                            <span class="fw-medium">{{ $teacher->qualification ?? 'N/A' }}</span>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label class="text-muted small d-block">Subjects Studied</label>
                                                            <span class="fw-medium">{{ $teacher->specialization ?? 'N/A' }}</span>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label class="text-muted small d-block">Subjects Teaching</label>
                                                            <span class="fw-medium">{{ $teacher->subjects_teaching ?? 'N/A' }}</span>
                                                        </div>
                                                        <div class="mb-0">
                                                            <label class="text-muted small d-block">Fingerprint ID</label>
                                                            <span class="badge bg-success">{{ $teacher->fingerprint_id ?? 'Not Assigned' }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Contact & Financial --}}
                                            <div class="col-12">
                                                <div class="card border-0 shadow-sm bg-light-subtle">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-4 border-end">
                                                                <label class="text-muted small d-block">Email Address</label>
                                                                <span class="fw-medium"><i class="bi bi-envelope"></i> {{ $teacher->email }}</span>
                                                            </div>
                                                            <div class="col-md-4 border-end">
                                                                <label class="text-muted small d-block">Phone Number</label>
                                                                <span class="fw-medium"><i class="bi bi-telephone"></i> {{ $teacher->phone_number }}</span>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="text-muted small d-block">Bank Account</label>
                                                                <span class="fw-medium"><i class="bi bi-bank"></i> {{ $teacher->bank_account_number ?? 'N/A' }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    @endforeach
                    </div>

                    <div id="section-add-teacher" class="teacher-section d-none">
                        <div class="sx-teachers-toolbar">
                            <div class="section-title mb-0"><i class="bi bi-person-plus-fill me-1"></i> Add New Teacher</div>
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="sx-form-panel">
                            <form id="teacherForm" enctype="multipart/form-data" data-wizard-step="1" novalidate>
                                @csrf
                                <div class="sx-wizard-steps" role="list">
                                    <div class="sx-wizard-step is-active" data-step-indicator="1" role="listitem">
                                        <span class="sx-wizard-num">1</span>
                                        <span class="sx-wizard-label">Personal Details</span>
                                    </div>
                                    <div class="sx-wizard-step" data-step-indicator="2" role="listitem">
                                        <span class="sx-wizard-num">2</span>
                                        <span class="sx-wizard-label">Contact &amp; Banking</span>
                                    </div>
                                    <div class="sx-wizard-step" data-step-indicator="3" role="listitem">
                                        <span class="sx-wizard-num">3</span>
                                        <span class="sx-wizard-label">TANGE / Employment</span>
                                    </div>
                                    <div class="sx-wizard-step" data-step-indicator="4" role="listitem">
                                        <span class="sx-wizard-num">4</span>
                                        <span class="sx-wizard-label">Review &amp; Register</span>
                                    </div>
                                </div>

                                <div id="addTeacherModalBody">
                                    <div class="sx-wizard-pane is-active" data-wizard-pane="1">
                                        <div class="sx-form-block">
                                            <div class="sx-form-block-title">Step 1 — Personal Details</div>
                                            <div class="row g-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fw-bold">First Name <span class="text-danger">*</span></label>
                                                    <input type="text" name="first_name" class="form-control" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-bold">Middle Name</label>
                                                    <input type="text" name="middle_name" class="form-control">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-bold">Last Name <span class="text-danger">*</span></label>
                                                    <input type="text" name="last_name" class="form-control" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-bold">Sex <span class="text-danger">*</span></label>
                                                    <select name="gender" class="form-select" required>
                                                        <option value="">Select Sex</option>
                                                        <option value="Male">Male</option>
                                                        <option value="Female">Female</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-bold">National ID <span class="text-muted">(optional)</span></label>
                                                    <input type="text" name="national_id" class="form-control" placeholder="NIDA (optional)">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-bold">Status</label>
                                                    <select name="status" class="form-select">
                                                        <option value="Active">Active</option>
                                                        <option value="On Leave">On Leave</option>
                                                        <option value="Retired">Retired</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-bold">{{ __('teacher.prof.date_of_birth') }}</label>
                                                    <input type="date" name="date_of_birth" id="date_of_birth" class="form-control tange-dob" data-age-target="age_display">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-bold">{{ __('teacher.prof.age_auto') }}</label>
                                                    <input type="text" id="age_display" class="form-control" readonly placeholder="{{ __('teacher.prof.age_ph') }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="sx-wizard-pane" data-wizard-pane="2">
                                        <div class="sx-form-block">
                                            <div class="sx-form-block-title">Step 2 — Contact &amp; Banking</div>
                                            <div class="row g-3">
                                                <div class="col-md-4">
                                                    <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                                                    <input type="email" name="email" class="form-control" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-bold">Phone Number <span class="text-danger">*</span></label>
                                                    <input type="text"
                                                           name="phone_number"
                                                           class="form-control"
                                                           id="phone_number"
                                                           pattern="^255\d{9}$"
                                                           value="255"
                                                           placeholder="255XXXXXXXXX"
                                                           required
                                                           maxlength="12">
                                                    <div class="invalid-feedback" id="phone_error" style="display: none;">
                                                        Enter a valid phone number (255 + 9 digits)
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-bold">Bank Account Number</label>
                                                    <input type="text" name="bank_account_number" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label class="form-label fw-bold">Teacher Image</label>
                                                    <input type="file" name="image" class="form-control" accept="image/*">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="sx-wizard-pane" data-wizard-pane="3">
                                        <div class="sx-form-block">
                                            <div class="sx-form-block-title">Step 3 — TANGE / Employment</div>
                                            <div class="row g-3">
                                                @include('partials.teacher_tange_fields', ['prefix' => '', 'includeDobAge' => false])
                                            </div>
                                        </div>
                                    </div>

                                    <div class="sx-wizard-pane" data-wizard-pane="4">
                                        <div class="sx-form-block">
                                            <div class="sx-form-block-title">Step 4 — Review &amp; Register</div>
                                            <div id="teacherWizardReview" class="sx-review-grid"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="sx-form-actions">
                                    <button type="button" class="btn btn-primary-custom js-teachers-section-link" data-target="#section-teachers" id="teacherWizardCancel">
                                        <i class="bi bi-x-circle"></i> Cancel
                                    </button>
                                    <div class="sx-form-actions-right">
                                        <button type="button" class="btn btn-primary-custom" id="teacherWizardPrev" style="display:none;">
                                            <i class="bi bi-arrow-left"></i> Previous
                                        </button>
                                        <button type="button" class="btn btn-primary-custom" id="teacherWizardNext">
                                            Next <i class="bi bi-arrow-right"></i>
                                        </button>
                                        <button type="submit" class="btn btn-primary-custom" id="teacherWizardSubmit" style="display:none;">
                                            <i class="bi bi-save"></i> Register Teacher
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div id="section-assign-role" class="teacher-section d-none">
                        <div class="section-title">Assign Role to Teacher</div>
                        <div class="card border-primary-custom">
                            <div class="card-header bg-primary-custom text-white">
                                <strong><i class="bi bi-person-badge"></i> Assign Role to Teacher</strong>
            </div>
                            <div class="card-body">
                                <form id="assignRoleForm">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Select Teacher <span class="text-danger">*</span></label>
                                        <select name="teacher_id" id="teacher_select" class="form-select" required>
                                            <option value="">Choose a teacher...</option>
                                            @foreach($teachers as $teacher)
                                                <option value="{{ $teacher->id }}" data-email="{{ $teacher->email }}">
                                                    {{ $teacher->first_name }} {{ $teacher->middle_name }} {{ $teacher->last_name }} ({{ $teacher->employee_number }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Select Role <span class="text-danger">*</span></label>
                                        <select name="role_id" id="role_select" class="form-select" required>
                                            <option value="">Choose a role...</option>
                                            @foreach($roles as $role)
                                                <option value="{{ $role->id }}">{{ $role->role_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="button" class="btn btn-secondary js-teachers-section-link" data-target="#section-teachers">
                                            <i class="bi bi-x-circle"></i> Back
                                        </button>
                                        <button type="submit" class="btn btn-primary-custom">
                                            <i class="bi bi-save"></i> Assign Role
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div id="section-view-roles" class="teacher-section d-none">
                        <div class="section-title">Teachers Roles</div>
                        <div class="card border-primary-custom">
                            <div class="card-header bg-primary-custom text-white">
                                <strong><i class="bi bi-person-badge"></i> Teachers Roles</strong>
                            </div>
                            <div class="card-body">
                <div class="table-responsive">
                                    <table id="teachersRolesTable" class="table table-hover table-striped align-middle mb-0 teachers-table" style="width:100%">
                        <thead class="table-light">
                            <tr>
                                <th>Image</th>
                                <th>Teacher Name</th>
                                <th>Role</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($teachersWithRoles) > 0)
                            @foreach ($teachersWithRoles as $teacherRole)
                                <tr>
                                    <td>
                                        @php
                                            $imgPath = $teacherRole->image
                                                ? asset('userImages/' . $teacherRole->image)
                                                : ($teacherRole->gender == 'Female'
                                                    ? asset('images/female.png')
                                                    : asset('images/male.png'));
                                        @endphp
                                        <img src="{{ $imgPath }}" class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover; border: 3px solid #940000;" alt="Teacher">
                                    </td>
                                    <td><strong>{{ $teacherRole->first_name }} {{ $teacherRole->middle_name }} {{ $teacherRole->last_name }}</strong></td>
                                    <td>
                                                        <span class="badge bg-primary-custom text-white">{{ $teacherRole->role_name }}</span>
                                    </td>
                                    <td>
                                                        <div class="actions-dropdown">
                                                            <button class="btn btn-sm btn-outline-primary js-actions-toggle" type="button" aria-expanded="false">
                                                                Actions
                                                            </button>
                                                            <ul class="actions-menu">
                                                                <li>
                                                                    <button class="dropdown-item change-role-btn"
                                                    data-role-user-id="{{ $teacherRole->role_user_id }}"
                                                    data-role-id="{{ $teacherRole->role_id }}"
                                                    data-role-name="{{ $teacherRole->role_name }}"
                                                    data-current-teacher-id="{{ $teacherRole->teacher_id }}"
                                                                            data-current-teacher-name="{{ $teacherRole->first_name }} {{ $teacherRole->last_name }}">
                                                <i class="bi bi-arrow-repeat"></i> Change Role
                                            </button>
                                                                </li>
                                                                <li>
                                                                    <button class="dropdown-item text-danger remove-role-btn"
                                                    data-role-user-id="{{ $teacherRole->role_user_id }}"
                                                    data-role-id="{{ $teacherRole->role_id }}"
                                                    data-role-name="{{ $teacherRole->role_name }}"
                                                    data-teacher-id="{{ $teacherRole->teacher_id }}"
                                                                            data-teacher-name="{{ $teacherRole->first_name }} {{ $teacherRole->middle_name }} {{ $teacherRole->last_name }}">
                                                                        <i class="bi bi-trash"></i> Remove Role
                                            </button>
                                                                </li>
                                                            </ul>
                                        </div>
                                    </td>
                        </tr>
                    @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="bi bi-inbox" style="font-size: 48px; color: #940000;"></i>
                                        <p class="mt-3 mb-0 text-muted">No teachers with assigned roles found. Click 'Assign Roles' to assign roles to teachers.</p>
                                    </td>
                                </tr>
                    @endif
                </tbody>
            </table>
                                </div>
                                <div class="d-flex justify-content-end mt-3">
                                    <button type="button" class="btn btn-secondary js-teachers-section-link" data-target="#section-teachers">
                                        <i class="bi bi-x-circle"></i> Back
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="section-staff" class="staff-section d-none">
                        <div class="section-title">Staff List</div>
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="staffTable" class="table table-hover align-middle mb-0 teachers-table" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Image</th>
                                                <th>Full Name</th>
                                                <th>Position</th>
                                                <th>Phone</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse(($otherStaff ?? []) as $staffMember)
                                                <tr>
                                                    <td>
                                                        @php
                                                            $staffImgPath = $staffMember->image
                                                                ? asset('userImages/' . $staffMember->image)
                                                                : ($staffMember->gender == 'Female'
                                                                    ? asset('images/female.png')
                                                                    : asset('images/male.png'));
                                                        @endphp
                                                        <img src="{{ $staffImgPath }}" class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover; border: 3px solid #940000;" alt="Staff">
                                                    </td>
                                                    <td><strong>{{ $staffMember->first_name ?? '' }} {{ $staffMember->last_name ?? '' }}</strong></td>
                                                    <td>{{ $staffMember->profession->name ?? 'Not assigned' }}</td>
                                                    <td>{{ $staffMember->phone_number ?? '-' }}</td>
                                                    <td>
                                                        <span class="badge bg-secondary">{{ $staffMember->status ?? 'Active' }}</span>
                                                    </td>
                                                    <td>
                                                        <div class="actions-dropdown">
                                                            <button class="btn btn-sm btn-outline-primary js-actions-toggle" type="button" aria-expanded="false">
                                                                Actions
                                                            </button>
                                                            <ul class="actions-menu">
                                                                <li>
                                                                    <button class="dropdown-item view-staff-btn" data-staff-id="{{ $staffMember->id }}">
                                                                        <i class="bi bi-eye-fill"></i> View Details
                                                                    </button>
                                                                </li>
                                                                <li>
                                                                    <button class="dropdown-item edit-staff-btn" data-staff-id="{{ $staffMember->id }}">
                                                                        <i class="bi bi-pencil-square"></i> Edit
                                                                    </button>
                                                                </li>
                                                                <li>
                                                                    <button class="dropdown-item assign-position-btn" data-staff-id="{{ $staffMember->id }}">
                                                                        <i class="bi bi-person-badge"></i> Assign Position
                                                                    </button>
                                                                </li>
                                                                <li>
                                                                    <button type="button" class="dropdown-item generate-staff-id-card-btn"
                                                                        data-kind="staff"
                                                                        data-id="{{ $staffMember->id }}"
                                                                        data-name="{{ trim(($staffMember->first_name ?? '').' '.($staffMember->last_name ?? '')) }}">
                                                                        <i class="bi bi-person-vcard"></i> {{ __('admin.nav.generate_id_card') }}
                                                                    </button>
                                                                </li>
                                                                <li>
                                                                    <button class="dropdown-item send-staff-to-fingerprint-btn" data-staff-id="{{ $staffMember->id }}" data-staff-name="{{ $staffMember->first_name }}">
                                                                        <i class="bi bi-fingerprint"></i> Send to Fingerprint
                                                                    </button>
                                                                </li>
                                                                <li>
                                                                    <button type="button" class="dropdown-item generate-password-btn"
                                                                        data-kind="staff"
                                                                        data-id="{{ $staffMember->id }}"
                                                                        data-name="{{ trim(($staffMember->first_name ?? '').' '.($staffMember->last_name ?? '')) }}"
                                                                        data-username="{{ $staffMember->employee_number }}">
                                                                        <i class="bi bi-key"></i> Generate Password
                                                                    </button>
                                                                </li>
                                                                <li class="actions-divider" role="separator"></li>
                                                                <li>
                                                                    <button class="dropdown-item text-danger delete-staff-btn" data-staff-id="{{ $staffMember->id }}">
                                                                        <i class="bi bi-trash"></i> Delete
                                                                    </button>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center py-5">
                                                        <i class="bi bi-inbox" style="font-size: 48px; color: #940000;"></i>
                                                        <p class="mt-3 mb-0 text-muted">No staff found. Click "Add New Staff" to get started.</p>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                @if(($otherStaff ?? collect())->count() > 0)
                                    <div class="d-none" id="staffDetailsStore">
                                        @foreach(($otherStaff ?? []) as $staffMember)
                                            @php
                                                $staffImgPath = $staffMember->image
                                                    ? asset('userImages/' . $staffMember->image)
                                                    : ($staffMember->gender == 'Female'
                                                        ? asset('images/female.png')
                                                        : asset('images/male.png'));
                                            @endphp
                                            <div class="staff-full-details" data-staff-id="{{ $staffMember->id }}">
                                                <div class="p-3">
                                                    <div class="school-details-card">
                                                        <div class="school-header">
                                                            <div class="d-flex align-items-center">
                                                                <div class="school-logo-preview me-3">
                                                                    <img src="{{ $staffImgPath }}" alt="{{ $staffMember->first_name }} {{ $staffMember->last_name }}">
                                                                </div>
                                                                <div>
                                                                    <h3 class="school-title">{{ $staffMember->first_name }} {{ $staffMember->middle_name }} {{ $staffMember->last_name }}</h3>
                                                                    <small class="text-muted">Employee: {{ $staffMember->employee_number }}</small>
                                                                </div>
                                                            </div>
                                                            <span class="badge {{ strtolower($staffMember->status ?? 'active') == 'active' ? 'bg-success' : 'bg-secondary' }}">
                                                                {{ $staffMember->status ?? 'Active' }}
                                                            </span>
                                                        </div>
                                                        <div class="school-info-grid">
                                                            <div class="info-item">
                                                                <i class="bi bi-gender-ambiguous"></i>
                                                                <div class="info-item-content">
                                                                    <div class="info-item-label">Gender</div>
                                                                    <div class="info-item-value">{{ $staffMember->gender }}</div>
                                                                </div>
                                                            </div>
                                                            <div class="info-item">
                                                                <i class="bi bi-briefcase"></i>
                                                                <div class="info-item-content">
                                                                    <div class="info-item-label">Position</div>
                                                                    <div class="info-item-value">{{ $staffMember->profession->name ?? 'Not assigned' }}</div>
                                                                </div>
                                                            </div>
                                                            <div class="info-item">
                                                                <i class="bi bi-person-vcard"></i>
                                                                <div class="info-item-content">
                                                                    <div class="info-item-label">National ID</div>
                                                                    <div class="info-item-value">{{ $staffMember->national_id }}</div>
                                                                </div>
                                                            </div>
                                                            <div class="info-item">
                                                                <i class="bi bi-person-badge"></i>
                                                                <div class="info-item-content">
                                                                    <div class="info-item-label">Employee Number</div>
                                                                    <div class="info-item-value">{{ $staffMember->employee_number }}</div>
                                                                </div>
                                                            </div>
                                                            <div class="info-item">
                                                                <i class="bi bi-envelope"></i>
                                                                <div class="info-item-content">
                                                                    <div class="info-item-label">Email</div>
                                                                    <div class="info-item-value">{{ $staffMember->email }}</div>
                                                                </div>
                                                            </div>
                                                            <div class="info-item">
                                                                <i class="bi bi-telephone"></i>
                                                                <div class="info-item-content">
                                                                    <div class="info-item-label">Phone Number</div>
                                                                    <div class="info-item-value">{{ $staffMember->phone_number }}</div>
                                                                </div>
                                                            </div>
                                                            <div class="info-item">
                                                                <i class="bi bi-fingerprint"></i>
                                                                <div class="info-item-content">
                                                                    <div class="info-item-label">Fingerprint ID</div>
                                                                    <div class="info-item-value">{{ $staffMember->fingerprint_id ?? 'Not assigned' }}</div>
                                                                </div>
                                                            </div>
                                                            @if($staffMember->qualification)
                                                            <div class="info-item">
                                                                <i class="bi bi-mortarboard"></i>
                                                                <div class="info-item-content">
                                                                    <div class="info-item-label">Qualification</div>
                                                                    <div class="info-item-value">{{ $staffMember->qualification }}</div>
                                                                </div>
                                                            </div>
                                                            @endif
                                                            @if($staffMember->specialization)
                                                            <div class="info-item">
                                                                <i class="bi bi-book"></i>
                                                                <div class="info-item-content">
                                                                    <div class="info-item-label">Specialization</div>
                                                                    <div class="info-item-value">{{ $staffMember->specialization }}</div>
                                                                </div>
                                                            </div>
                                                            @endif
                                                            @if($staffMember->experience)
                                                            <div class="info-item">
                                                                <i class="bi bi-clock-history"></i>
                                                                <div class="info-item-content">
                                                                    <div class="info-item-label">Experience</div>
                                                                    <div class="info-item-value">{{ $staffMember->experience }}</div>
                                                                </div>
                                                            </div>
                                                            @endif
                                                            @if($staffMember->date_of_birth)
                                                            <div class="info-item">
                                                                <i class="bi bi-calendar-event"></i>
                                                                <div class="info-item-content">
                                                                    <div class="info-item-label">Date of Birth</div>
                                                                    <div class="info-item-value">{{ date('d M Y', strtotime($staffMember->date_of_birth)) }}</div>
                                                                </div>
                                                            </div>
                                                            @endif
                                                            @if($staffMember->date_hired)
                                                            <div class="info-item">
                                                                <i class="bi bi-calendar-check"></i>
                                                                <div class="info-item-content">
                                                                    <div class="info-item-label">Date Hired</div>
                                                                    <div class="info-item-value">{{ date('d M Y', strtotime($staffMember->date_hired)) }}</div>
                                                                </div>
                                                            </div>
                                                            @endif
                                                            @if($staffMember->address)
                                                            <div class="info-item">
                                                                <i class="bi bi-geo-alt"></i>
                                                                <div class="info-item-content">
                                                                    <div class="info-item-label">Address</div>
                                                                    <div class="info-item-value">{{ $staffMember->address }}</div>
                                                                </div>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div id="section-add-staff" class="staff-section d-none">
                        <div class="section-title">Add New Staff</div>
                        <div class="card border-primary-custom">
                            <div class="card-body">
                                <form id="staffForm" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">First Name <span class="text-danger">*</span></label>
                                            <input type="text" name="first_name" class="form-control" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Middle Name</label>
                                            <input type="text" name="middle_name" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Last Name <span class="text-danger">*</span></label>
                                            <input type="text" name="last_name" class="form-control" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Gender <span class="text-danger">*</span></label>
                                            <select name="gender" class="form-select" required>
                                                <option value="">Select Gender</option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Email <span class="text-muted">(optional)</span></label>
                                            <input type="email" name="email" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Phone Number <span class="text-danger">*</span></label>
                                            <input type="text"
                                                   name="phone_number"
                                                   class="form-control"
                                                   id="staff_phone_number"
                                                   pattern="^255\d{9}$"
                                                   value="255"
                                                   placeholder="255XXXXXXXXX"
                                                   required
                                                   maxlength="12">
                                            <div class="invalid-feedback" id="staff_phone_error" style="display: none;">
                                                Enter a valid phone number (255 + 9 digits)
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">National ID <span class="text-muted">(optional)</span></label>
                                            <input type="text" name="national_id" class="form-control" placeholder="NIDA (optional)">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Employee Number <span class="text-muted">(optional)</span></label>
                                            <input type="text" name="employee_number" class="form-control">
                                            <small class="text-muted">If empty, phone number is used as login username.</small>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Position <span class="text-danger">*</span></label>
                                            <select name="profession_id" id="add_staff_profession_id" class="form-select" required>
                                                <option value="">Choose position...</option>
                                                @foreach(($staffProfessions ?? []) as $profession)
                                                    <option value="{{ $profession->id }}" data-position-name="{{ $profession->name }}">{{ $profession->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Bank Account Number</label>
                                            <input type="text" name="bank_account_number" class="form-control" placeholder="e.g., 1234567890">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Qualification</label>
                                            <input type="text" name="qualification" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Specialization</label>
                                            <input type="text" name="specialization" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Experience</label>
                                            <input type="text" name="experience" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Date of Birth</label>
                                            <input type="date" name="date_of_birth" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Date Hired</label>
                                            <input type="date" name="date_hired" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Status</label>
                                            <select name="status" class="form-select">
                                                <option value="Active">Active</option>
                                                <option value="On Leave">On Leave</option>
                                                <option value="Retired">Retired</option>
                                            </select>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label fw-bold">Address</label>
                                            <input type="text" name="address" class="form-control" placeholder="Full address">
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label fw-bold">Staff Image</label>
                                            <input type="file" name="image" class="form-control" accept="image/*">
                                            <small class="text-muted">Supported formats: JPG, PNG (Max: 2MB)</small>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end gap-2 mt-3">
                                        <button type="button" class="btn btn-secondary js-staff-section-link" data-target="#section-staff">
                                            <i class="bi bi-x-circle"></i> Back
                                        </button>
                                        <button type="submit" class="btn btn-primary-custom">
                                            <i class="bi bi-save"></i> Save Staff
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div id="section-assign-position" class="staff-section d-none">
                        <div class="section-title">Assign Position to Staff</div>
                        <div class="card border-primary-custom">
                            <div class="card-body">
                                <form id="assignPositionForm">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Select Staff <span class="text-danger">*</span></label>
                                        <select name="staff_id" id="assign_staff_id" class="form-select" required>
                                            <option value="">Choose staff...</option>
                                            @foreach(($otherStaff ?? []) as $staffMember)
                                                <option value="{{ $staffMember->id }}">
                                                    {{ $staffMember->first_name }} {{ $staffMember->last_name }} ({{ $staffMember->employee_number }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Select Position <span class="text-danger">*</span></label>
                                        <select name="profession_id" id="assign_profession_id" class="form-select" required>
                                            <option value="">Choose position...</option>
                                            @foreach(($staffProfessions ?? []) as $profession)
                                                <option value="{{ $profession->id }}">{{ $profession->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="button" class="btn btn-secondary js-staff-section-link" data-target="#section-staff">
                                            <i class="bi bi-x-circle"></i> Back
                                        </button>
                                        <button type="submit" class="btn btn-primary-custom">
                                            <i class="bi bi-save"></i> Assign Position
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div id="section-view-positions" class="staff-section d-none">
                        <div class="section-title">View Staff Positions</div>
                        <div class="card border-primary-custom">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover table-striped teachers-table" id="staffPositionsTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Image</th>
                                                <th>Staff Name</th>
                                                <th>Position</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse(($otherStaff ?? []) as $staffMember)
                                                @php
                                                    $staffImgPath = $staffMember->image
                                                        ? asset('userImages/' . $staffMember->image)
                                                        : ($staffMember->gender == 'Female'
                                                            ? asset('images/female.png')
                                                            : asset('images/male.png'));
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <img src="{{ $staffImgPath }}" class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover; border: 3px solid #940000;" alt="Staff">
                                                    </td>
                                                    <td><strong>{{ $staffMember->first_name ?? '' }} {{ $staffMember->last_name ?? '' }}</strong></td>
                                                    <td>{{ $staffMember->profession->name ?? 'Not assigned' }}</td>
                                                    <td>
                                                        <div class="actions-dropdown">
                                                            <button class="btn btn-sm btn-outline-primary js-actions-toggle" type="button" aria-expanded="false">
                                                                Actions
                                                            </button>
                                                            <ul class="actions-menu">
                                                                <li>
                                                                    <button class="dropdown-item assign-position-btn" data-staff-id="{{ $staffMember->id }}">
                                                                        <i class="bi bi-arrow-repeat"></i> Change Position
                                                                    </button>
                                                                </li>
                                                                <li>
                                                                    <button class="dropdown-item text-danger remove-position-btn"
                                                                            data-staff-id="{{ $staffMember->id }}"
                                                                            data-staff-name="{{ $staffMember->first_name }} {{ $staffMember->last_name }}"
                                                                            data-position-name="{{ $staffMember->profession->name ?? '' }}"
                                                                            {{ $staffMember->profession_id ? '' : 'disabled' }}>
                                                                        <i class="bi bi-trash"></i> Remove Position
                                                                    </button>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center py-4">
                                                        <i class="bi bi-inbox" style="font-size: 48px; color: #940000;"></i>
                                                        <p class="text-muted mt-3 mb-0">No staff found. Add a staff member to get started.</p>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="section-manage-positions" class="staff-section d-none">
                        <div class="section-title">Manage Positions and Permission</div>
                        <div class="card border-primary-custom">
                            <div class="card-body">
                                <form id="addStaffPositionForm" class="mb-4">
                                    @csrf
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Position Name <span class="text-danger">*</span></label>
                                            <input type="text" name="name" class="form-control" placeholder="e.g., Watchman, Secretary, Accountant" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Description</label>
                                            <input type="text" name="description" class="form-control" placeholder="Optional">
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <label class="form-label fw-bold mb-2">Assign Permissions <span class="text-danger">*</span></label>
                                        <div class="border rounded p-3" style="max-height: 320px; overflow-y: auto;">
                                            @php
                                                $staffPermissionCategories = [
                                                    '1. Examination Management' => 'examination',
                                                    '2. Classes Management' => 'classes',
                                                    '3. Subject Management' => 'subject',
                                                    '4. Result Management' => 'result',
                                                    '5. Student Attendance' => 'student_attendance',
                                                    '5b. Teacher Attendance' => 'teacher_attendance',
                                                    '6. Student Management' => 'student',
                                                    '7. Parent Management' => 'parent',
                                                    '8. Timetable Management' => 'timetable',
                                                    '9. Fees Management' => 'fees',
                                                    '10. Accommodation Management' => 'accommodation',
                                                    '11. Library Management' => 'library',
                                                    '12. Calendar Management' => 'calendar',
                                                    '13. Fingerprint Settings' => 'fingerprint',
                                                    '14. Task Management' => 'task',
                                                    '15. SMS Information' => 'sms',
                                                    '16. Topic Analysis' => 'subject_analysis',
                                                    '17. Teacher Management' => 'teacher',
                                                    '18. Printing Unit' => 'printing_unit',
                                                    '19. Watchman' => 'watchman',
                                                    '20. School Visitors' => 'school_visitors',
                                                    '21. Scheme of Work' => 'scheme_of_work',
                                                    '22. Lesson Plans' => 'lesson_plans',
                                                    '23. Academic Years' => 'academic_years',
                                                    '24. School Management' => 'school',
                                                    '25. Sponsor Management' => 'sponsor',
                                                    '26. Student ID Card' => 'student_id_card',
                                                    '27. HR Operations' => 'hr',
                                                    '28. Teacher Duty' => 'teacher_duty',
                                                    '29. Feedback Management' => 'feedback',
                                                    '30. Staff Feedback' => 'staff_feedback',
                                                    '31. Performance Management' => 'performance',
                                                    '32. Accountant Module' => 'accountant',
                                                    '33. Goal Management' => 'goal',
                                                    '34. Departments Management' => 'department',
                                                    '35. Staff Management' => 'staff',
                                                    '36. Black Book' => 'black_book',
                                                    '37. Inventory' => 'inventory',
                                                    '38. Transport Management' => 'transport',
                                                ];
                                                $staffPermissionActions = ['create', 'update', 'delete', 'read_only'];
                                            @endphp
                                            @foreach($staffPermissionCategories as $categoryName => $categoryKey)
                                                <div class="mb-3">
                                                    <div class="fw-bold mb-2">{{ $categoryName }}</div>
                                                    <div class="row g-2">
                                                        @foreach($staffPermissionActions as $action)
                                                            @php $permissionName = $categoryKey . '_' . $action; @endphp
                                                            <div class="col-md-6">
                                                                <div class="form-check">
                                                                    <input class="form-check-input staff-permission-checkbox" type="checkbox" name="permissions[]" value="{{ $permissionName }}" id="staff_perm_{{ md5($permissionName) }}">
                                                                    <label class="form-check-label" for="staff_perm_{{ md5($permissionName) }}">
                                                                        {{ $action == 'read_only' ? 'Read Only' : ucfirst($action) }}
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end mt-3">
                                        <button type="submit" class="btn btn-primary-custom">
                                            <i class="bi bi-save"></i> Create Position
                                        </button>
                                    </div>
                                </form>

                                <div class="table-responsive">
                                    <table class="table table-hover table-striped teachers-table" id="staffPositionsManageTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Position Name</th>
                                                <th>Permissions</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach(($staffProfessions ?? []) as $profession)
                                                <tr>
                                                    <td><strong>{{ $profession->name }}</strong></td>
                                                    <td>
                                                        <button class="btn btn-sm btn-outline-primary view-staff-permissions-btn"
                                                                data-position-id="{{ $profession->id }}"
                                                                data-position-name="{{ $profession->name }}">
                                                            <i class="bi bi-eye"></i> View Permissions
                                                        </button>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <button class="btn btn-sm btn-primary text-white edit-staff-position-btn"
                                                                    data-position-id="{{ $profession->id }}"
                                                                    data-position-name="{{ $profession->name }}"
                                                                    data-position-description="{{ $profession->description }}">
                                                                <i class="bi bi-pencil-square"></i> Edit Name
                                                            </button>
                                                            <button class="btn btn-sm btn-warning text-dark edit-staff-permissions-btn"
                                                                    data-position-id="{{ $profession->id }}"
                                                                    data-position-name="{{ $profession->name }}">
                                                                <i class="bi bi-pencil"></i> Edit Permissions
                                                            </button>
                                                            <button class="btn btn-sm btn-danger delete-staff-position-btn"
                                                                    data-position-id="{{ $profession->id }}"
                                                                    data-position-name="{{ $profession->name }}">
                                                                <i class="bi bi-trash"></i> Delete
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="section-manage-roles" class="teacher-section d-none">
                        <div class="section-title">Manage Roles & Permissions</div>
                        <div class="card border-primary-custom">
                            <div class="card-header bg-primary-custom text-white">
                                <strong><i class="bi bi-shield-check"></i> Manage Roles & Permissions</strong>
                            </div>
                            <div class="card-body">
                                <ul class="nav nav-tabs" id="rolesPermissionsTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="roles-tab" data-bs-toggle="tab" data-bs-target="#roles" type="button" role="tab">
                                            <i class="bi bi-person-badge"></i> Roles
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="permissions-tab" data-bs-toggle="tab" data-bs-target="#permissions" type="button" role="tab">
                                            <i class="bi bi-key"></i> Permissions
                                        </button>
                                    </li>
                                </ul>

                                <div class="tab-content mt-4" id="rolesPermissionsTabsContent">
                                    <!-- Roles Tab -->
                                    <div class="tab-pane fade show active" id="roles" role="tabpanel">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6 class="mb-0">All Roles</h6>
                                            <button class="btn btn-sm btn-primary-custom" id="addRoleBtn">
                                                <i class="bi bi-plus-circle"></i> Add New Role
                                            </button>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-hover table-striped teachers-table" id="rolesTable">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Role Name</th>
                                                        <th>Permissions</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($roles as $role)
                                                        <tr>
                                                            <td><strong>{{ $role->role_name ?? $role->name }}</strong></td>
                                                            <td>
                                                                <button class="btn btn-sm btn-outline-primary view-role-permissions-btn"
                                                                        data-role-id="{{ $role->id }}"
                                                                        data-role-name="{{ $role->role_name ?? $role->name }}">
                                                                    <i class="bi bi-eye"></i> View Permissions
                                                                </button>
                                                            </td>
                                                            <td>
                                                                <div class="btn-group" role="group">
                                                                    <button class="btn btn-sm btn-primary text-white edit-role-name-btn"
                                                                            data-role-id="{{ $role->id }}"
                                                                            data-role-name="{{ $role->role_name ?? $role->name }}">
                                                                        <i class="bi bi-pencil-square"></i> Edit Name
                                                                    </button>
                                                                    <button class="btn btn-sm btn-warning text-dark edit-role-permissions-btn"
                                                                            data-role-id="{{ $role->id }}"
                                                                            data-role-name="{{ $role->role_name ?? $role->name }}">
                                                                        <i class="bi bi-pencil"></i> Edit Permissions
                                                                    </button>
                                                                    <button class="btn btn-sm btn-danger delete-role-btn"
                                                                            data-role-id="{{ $role->id }}"
                                                                            data-role-name="{{ $role->role_name ?? $role->name }}">
                                                                        <i class="bi bi-trash"></i> Delete
                                                                    </button>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <!-- Permissions Tab -->
                                    <div class="tab-pane fade" id="permissions" role="tabpanel">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6 class="mb-0">All Permissions</h6>
                                            <button class="btn btn-sm btn-primary-custom" id="addPermissionBtn">
                                                <i class="bi bi-plus-circle"></i> Add New Permission
                                            </button>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-hover table-striped teachers-table" id="permissionsTable">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Permission Name</th>
                                                        <th>Guard</th>
                                                        <th>Created At</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if(isset($permissions) && $permissions->count() > 0)
                                                        @foreach($permissions as $permission)
                                                            <tr>
                                                                <td><strong><code>{{ $permission->name }}</code></strong></td>
                                                                <td><span class="badge bg-secondary">{{ $permission->guard_name ?? 'web' }}</span></td>
                                                                <td>
                                                                    @if(isset($permission->created_at))
                                                                        @if(is_string($permission->created_at))
                                                                            {{ \Carbon\Carbon::parse($permission->created_at)->format('d M Y') }}
                                                                        @else
                                                                            {{ $permission->created_at->format('d M Y') }}
                                                                        @endif
                                                                    @else
                                                                        N/A
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @else
                                                        <tr>
                                                            <td colspan="3" class="text-center py-4">
                                                                <i class="bi bi-inbox" style="font-size: 48px; color: #940000;"></i>
                                                                <p class="text-muted mt-3 mb-0">No permissions found. Click "Add New Permission" to create one.</p>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end mt-3">
                                    <button type="button" class="btn btn-secondary js-teachers-section-link" data-target="#section-teachers">
                                        <i class="bi bi-x-circle"></i> Back
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>{{-- /.teachers-content --}}
            </div>{{-- /.sx-mt-main --}}
        </div>{{-- /.col-lg-9 --}}
    </div>{{-- /.row --}}
</div>{{-- /.sx-mt-page --}}

{{-- Edit Staff Position Modal --}}
<div class="modal fade" id="editStaffPositionModal" tabindex="-1" aria-labelledby="editStaffPositionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="editStaffPositionModalLabel">
                    <i class="bi bi-pencil-square"></i> Edit Position
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editStaffPositionForm">
                @csrf
                <input type="hidden" name="profession_id" id="edit_staff_position_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Position Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit_staff_position_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <input type="text" name="description" id="edit_staff_position_description" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-save"></i> Update
                </button>
            </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Staff Permissions Modal --}}
<div class="modal fade" id="editStaffPermissionsModal" tabindex="-1" aria-labelledby="editStaffPermissionsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="editStaffPermissionsModalLabel">
                    <i class="bi bi-pencil"></i> Edit Position Permissions
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editStaffPermissionsForm">
                @csrf
                <input type="hidden" name="profession_id" id="edit_staff_permissions_id">
                <div class="modal-body">
                    <div class="mb-2 fw-bold">Position: <span id="edit_staff_permissions_name"></span></div>
                    <div class="border rounded p-3" style="max-height: 360px; overflow-y: auto;">
                        @foreach($staffPermissionCategories as $categoryName => $categoryKey)
                    <div class="mb-3">
                                <div class="fw-bold mb-2">{{ $categoryName }}</div>
                                <div class="row g-2">
                                    @foreach($staffPermissionActions as $action)
                                        @php $permissionName = $categoryKey . '_' . $action; @endphp
                                        <div class="col-md-6">
                                            <div class="form-check">
                                                <input class="form-check-input staff-edit-permission-checkbox" type="checkbox" name="permissions[]" value="{{ $permissionName }}" id="edit_staff_perm_{{ md5($permissionName) }}">
                                                <label class="form-check-label" for="edit_staff_perm_{{ md5($permissionName) }}">
                                                    {{ $action == 'read_only' ? 'Read Only' : ucfirst($action) }}
                                                </label>
                                            </div>
                                        </div>
                            @endforeach
                    </div>
                            </div>
                            @endforeach
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-save"></i> Update Permissions
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- View Role Permissions Modal --}}
<div class="modal fade" id="viewRolePermissionsModal" tabindex="-1" aria-labelledby="viewRolePermissionsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="viewRolePermissionsModalLabel">
                    <i class="bi bi-eye"></i> Role Permissions
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2 fw-bold">Role: <span id="view_role_permissions_name"></span></div>
                <div id="viewRolePermissionsContent" class="border rounded p-3" style="max-height: 360px; overflow-y: auto;">
                    <div class="text-muted">No permissions</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

{{-- View Staff Position Permissions Modal --}}
<div class="modal fade" id="viewStaffPermissionsModal" tabindex="-1" aria-labelledby="viewStaffPermissionsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="viewStaffPermissionsModalLabel">
                    <i class="bi bi-eye"></i> Position Permissions
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2 fw-bold">Position: <span id="view_staff_permissions_name"></span></div>
                <div id="viewStaffPermissionsContent" class="border rounded p-3" style="max-height: 360px; overflow-y: auto;">
                    <div class="text-muted">No permissions</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

{{-- View Staff Details Modal --}}
<div class="modal fade" id="viewStaffModal" tabindex="-1" aria-labelledby="viewStaffModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 90%; width: 1100px;">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="viewStaffModalLabel">
                    <i class="bi bi-person-badge"></i> Staff Profile
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
            <div class="modal-body" id="staffDetailsContent">
                <!-- Content will be loaded dynamically -->
    </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Edit Staff Modal --}}
<div class="modal fade" id="editStaffModal" tabindex="-1" aria-labelledby="editStaffModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="editStaffForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="staff_id" id="edit_staff_id">
                <div class="modal-header bg-primary-custom text-white">
                    <h5 class="modal-title" id="editStaffModalLabel">
                        <i class="bi bi-pencil-square"></i> Edit Staff
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="editStaffModalBody" style="max-height: 70vh; overflow-y: auto; overflow-x: hidden;">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" id="edit_staff_first_name" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Middle Name</label>
                            <input type="text" name="middle_name" id="edit_staff_middle_name" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Last Name <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" id="edit_staff_last_name" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Gender <span class="text-danger">*</span></label>
                            <select name="gender" id="edit_staff_gender" class="form-select" required>
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Email <span class="text-muted">(optional)</span></label>
                            <input type="email" name="email" id="edit_staff_email" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Phone Number <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="phone_number"
                                   class="form-control"
                                   id="edit_staff_phone_number"
                                   pattern="^255\d{9}$"
                                   required
                                   maxlength="12">
                            <div class="invalid-feedback" id="edit_staff_phone_error" style="display: none;">
                                Phone number must have 12 digits: start with 255 followed by 9 digits
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">National ID <span class="text-muted">(optional)</span></label>
                            <input type="text" name="national_id" id="edit_staff_national_id" class="form-control" placeholder="NIDA (optional)">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Employee Number <span class="text-muted">(optional)</span></label>
                            <input type="text" name="employee_number" id="edit_staff_employee_number" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Position</label>
                            <select name="profession_id" id="edit_staff_profession_id" class="form-select">
                                <option value="">Choose position...</option>
                                @foreach(($staffProfessions ?? []) as $profession)
                                    <option value="{{ $profession->id }}">{{ $profession->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Bank Account Number</label>
                            <input type="text" name="bank_account_number" id="edit_staff_bank_account_number" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Qualification</label>
                            <input type="text" name="qualification" id="edit_staff_qualification" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Specialization</label>
                            <input type="text" name="specialization" id="edit_staff_specialization" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Experience</label>
                            <input type="text" name="experience" id="edit_staff_experience" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Date of Birth</label>
                            <input type="date" name="date_of_birth" id="edit_staff_date_of_birth" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Date Hired</label>
                            <input type="date" name="date_hired" id="edit_staff_date_hired" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Status</label>
                            <select name="status" id="edit_staff_status" class="form-select">
                                <option value="Active">Active</option>
                                <option value="On Leave">On Leave</option>
                                <option value="Retired">Retired</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Address</label>
                            <input type="text" name="address" id="edit_staff_address" class="form-control">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Staff Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <small class="text-muted">Supported formats: JPG, PNG (Max: 2MB)</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-save"></i> Update Staff
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Change Role Modal --}}
<div class="modal fade" id="changeRoleModal" tabindex="-1" aria-labelledby="changeRoleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="changeRoleModalLabel">
                    <i class="bi bi-arrow-repeat"></i> Change Role Assignment
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="changeRoleForm">
                @csrf
                <input type="hidden" name="role_user_id" id="change_role_user_id">
                <input type="hidden" name="role_id" id="change_role_id">
                <div class="modal-body">
                    <div class="alert alert-info">
                        <strong>Current Role:</strong> <span id="change_current_role_name"></span><br>
                        <strong>Current Teacher:</strong> <span id="change_current_teacher_name"></span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Select New Teacher <span class="text-danger">*</span></label>
                        <select name="new_teacher_id" id="change_new_teacher_select" class="form-select" required>
                            <option value="">Choose a teacher...</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}">
                                    {{ $teacher->first_name }} {{ $teacher->middle_name }} {{ $teacher->last_name }} ({{ $teacher->employee_number }})
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Select a different teacher to assign this role to.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-arrow-repeat"></i> Change Role
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Teacher Modal --}}
<div class="modal fade" id="editTeacherModal" tabindex="-1" aria-labelledby="editTeacherModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="editTeacherForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="teacher_id" id="edit_teacher_id">
                <div class="modal-header bg-primary-custom text-white">
                    <h5 class="modal-title" id="editTeacherModalLabel">
                        <i class="bi bi-pencil-square"></i> Edit Teacher
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body" id="editTeacherModalBody" style="max-height: 70vh; overflow-y: auto; overflow-x: hidden;">
                    <style>
                        /* Hide scrollbar but allow scrolling */
                        #editTeacherModalBody {
                            overflow-y: auto !important;
                            overflow-x: hidden !important;
                            scrollbar-width: none; /* Firefox - hide scrollbar */
                            -ms-overflow-style: none; /* IE and Edge - hide scrollbar */
                        }

                        /* Hide scrollbar for Chrome, Safari, Opera */
                        #editTeacherModalBody::-webkit-scrollbar {
                            display: none;
                        }
                    </style>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" id="edit_first_name" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Middle Name</label>
                            <input type="text" name="middle_name" id="edit_middle_name" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Last Name <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" id="edit_last_name" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Sex <span class="text-danger">*</span></label>
                            <select name="gender" id="edit_gender" class="form-select" required>
                                <option value="">Select Sex</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="edit_email" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Phone Number <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="phone_number"
                                   class="form-control"
                                   id="edit_phone_number"
                                   pattern="^255\d{9}$"
                                   placeholder="255614863345"
                                   required
                                   maxlength="12">
                            <small class="text-muted">Must start with 255 followed by 9 digits (12 digits total, e.g., 255614863345)</small>
                            <div class="invalid-feedback" id="edit_phone_error" style="display: none;">
                                Phone number must have 12 digits: start with 255 followed by 9 digits
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Bank Account Number</label>
                            <input type="text" name="bank_account_number" id="edit_bank_account_number" class="form-control" placeholder="e.g., 1234567890">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">National ID <span class="text-muted">(optional)</span></label>
                            <input type="text" name="national_id" id="edit_national_id" class="form-control" placeholder="NIDA (optional)">
                        </div>

                        @include('partials.teacher_tange_fields', ['prefix' => 'edit_'])

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Status</label>
                            <select name="status" id="edit_status" class="form-select">
                                <option value="Active">Active</option>
                                <option value="On Leave">On Leave</option>
                                <option value="Retired">Retired</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Teacher Image</label>
                            <input type="file" name="image" id="edit_image" class="form-control" accept="image/*">
                            <small class="text-muted">Supported formats: JPG, PNG (Max: 2MB). Leave empty to keep current image.</small>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-save"></i> Update Teacher
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- View Teacher Details Modal --}}
<div class="modal fade" id="viewTeacherModal" tabindex="-1" aria-labelledby="viewTeacherModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 90%; width: 1100px;">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="viewTeacherModalLabel">
                    <i class="bi bi-person-badge"></i> Teacher Profile
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="teacherDetailsContent">
                <!-- Content will be loaded dynamically -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Manage Roles & Permissions Modal --}}
{{-- Add Role Modal --}}
<div class="modal fade" id="addRoleModal" tabindex="-1" aria-labelledby="addRoleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="addRoleModalLabel">
                    <i class="bi bi-person-badge"></i> Add New Role
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addRoleForm">
                @csrf
                <input type="hidden" name="schoolID" value="{{ $schoolID ?? '' }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Role Name <span class="text-danger">*</span></label>
                        <input type="text" name="role_name" class="form-control" placeholder="e.g., Academic, Headmaster, Librarian" required>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold mb-0">Assign Permissions <span class="text-danger">*</span></label>
                                <div class="btn-group btn-group-sm" role="group">
                                    <button type="button" class="btn btn-outline-primary" id="selectAllPermissions">
                                        <i class="bi bi-check-all"></i> Select All
                                    </button>
                                <button type="button" class="btn btn-outline-secondary" id="deselectAllPermissions">
                                    <i class="bi bi-x-square"></i> Deselect All
                                    </button>
                                </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-search"></i> Search Permission Category
                            </label>
                            <input type="text"
                                   class="form-control"
                                   id="searchPermissionCategory"
                                   placeholder="Search by category name (e.g., Examination, Class, Timetable...)">
                            <small class="text-muted">
                                <i class="bi bi-info-circle"></i> Type to filter categories. Categories: Examination, Classes, Subject, Result, Attendance, Student, Parent, Timetable, Fees, Accommodation, Library, Calendar, Fingerprint, Task, SMS, Topic Analysis, Printing Unit, Watchman, School Visitors, Scheme of Work, Lesson Plans, Academic Years, School, Sponsor, Student ID Card, HR, Teacher Duty, Feedback, Staff Feedback, Performance, Accountant, Goal, Department, Staff, Black Book, Inventory, Transport
                            </small>
                        </div>
                        <div class="border rounded p-3" style="max-height: 400px; overflow-y: auto;" id="permissionsContainer">
                            @php
                                // New permission structure: Each category has 4 actions: create, update, delete, read_only
                                $permissionCategories = [
                                    '1. Examination Management' => 'examination',
                                    '2. Classes Management' => 'classes',
                                    '3. Subject Management' => 'subject',
                                    '4. Result Management' => 'result',
                                    '5. Student Attendance' => 'student_attendance',
                                    '5b. Teacher Attendance' => 'teacher_attendance',
                                    '6. Student Management' => 'student',
                                    '7. Parent Management' => 'parent',
                                    '8. Timetable Management' => 'timetable',
                                    '9. Fees Management' => 'fees',
                                    '10. Accommodation Management' => 'accommodation',
                                    '11. Library Management' => 'library',
                                    '12. Calendar Management' => 'calendar',
                                    '13. Fingerprint Settings' => 'fingerprint',
                                    '14. Task Management' => 'task',
                                    '15. SMS Information' => 'sms',
                                    '16. Topic Analysis' => 'subject_analysis',
                                    '17. Teacher Management' => 'teacher',
                                    '18. Printing Unit' => 'printing_unit',
                                    '19. Watchman' => 'watchman',
                                    '20. School Visitors' => 'school_visitors',
                                    '21. Scheme of Work' => 'scheme_of_work',
                                    '22. Lesson Plans' => 'lesson_plans',
                                    '23. Academic Years' => 'academic_years',
                                    '24. School Management' => 'school',
                                    '25. Sponsor Management' => 'sponsor',
                                    '26. Student ID Card' => 'student_id_card',
                                    '27. HR Operations' => 'hr',
                                    '28. Teacher Duty' => 'teacher_duty',
                                    '29. Feedback Management' => 'feedback',
                                    '30. Staff Feedback' => 'staff_feedback',
                                    '31. Performance Management' => 'performance',
                                    '32. Accountant Module' => 'accountant',
                                    '33. Goal Management' => 'goal',
                                    '34. Departments Management' => 'department',
                                    '35. Staff Management' => 'staff',
                                    '36. Black Book' => 'black_book',
                                    '37. Inventory' => 'inventory',
                                    '38. Transport Management' => 'transport',
                                ];
                                $permissionActions = ['create', 'update', 'delete', 'read_only'];
                            @endphp

                            @if(count($permissionCategories) > 0)
                                @foreach($permissionCategories as $categoryName => $categoryKey)
                                    <div class="mb-4 permission-category-group" data-category-name="{{ strtolower($categoryKey) }}">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6 class="text-primary-custom fw-bold mb-0">
                                                <i class="bi bi-folder-fill"></i> {{ $categoryName }}
                                            </h6>
                                            <button type="button" class="btn btn-sm btn-outline-primary category-select-all" data-category="{{ $loop->iteration }}">
                                                <i class="bi bi-check-square"></i> Select All
                                            </button>
                                        </div>
                                        <div class="row ms-4">
                                            @foreach($permissionActions as $action)
                                                @php
                                                    $permissionName = $categoryKey . '_' . $action;
                                                    $actionLabel = $action == 'read_only' ? 'Read Only' : ucfirst($action);
                                                @endphp
                                                <div class="col-md-6 col-lg-3 mb-2">
                                                    <div class="form-check">
                                                        <input class="form-check-input permission-checkbox" type="checkbox" name="permissions[]" value="{{ $permissionName }}" id="perm_{{ md5($permissionName) }}" data-category="{{ $loop->parent->iteration }}">
                                                        <label class="form-check-label" for="perm_{{ md5($permissionName) }}">
                                                            <code class="text-dark" style="font-size: 0.85rem;">{{ $actionLabel }}</code>
                                                        </label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    @if(!$loop->last)
                                        <hr class="my-3 category-separator">
                                    @endif
                                @endforeach
                            @else
                                <div class="text-center py-4">
                                    <i class="bi bi-inbox" style="font-size: 48px; color: #940000;"></i>
                                    <p class="text-muted mt-3 mb-0">No permissions available.</p>
                                </div>
                            @endif
                        </div>
                        <small class="text-muted d-block mt-2">
                            <i class="bi bi-info-circle"></i> Select one or more permissions for this role. Example: Role "Academic" can have permissions like <code>add_subject</code>, <code>approve_exams</code>, <code>approve_results</code>
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-save"></i> Create Role
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Add Permission Modal --}}
<div class="modal fade" id="addPermissionModal" tabindex="-1" aria-labelledby="addPermissionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="addPermissionModalLabel">
                    <i class="bi bi-key"></i> Add New Permission(s)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addPermissionForm">
                @csrf
                <div class="modal-body">
                    <ul class="nav nav-tabs mb-3" id="permissionTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="single-tab" data-bs-toggle="tab" data-bs-target="#singlePermission" type="button" role="tab">
                                <i class="bi bi-plus-circle"></i> Single Permission
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="bulk-tab" data-bs-toggle="tab" data-bs-target="#bulkPermissions" type="button" role="tab">
                                <i class="bi bi-list-ul"></i> Bulk Create (Multiple)
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="permissionTabsContent">
                        <!-- Single Permission Tab -->
                        <div class="tab-pane fade show active" id="singlePermission" role="tabpanel">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Permission Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="singlePermissionName" class="form-control" placeholder="e.g., create_examination, approve_results" required>
                                <small class="text-muted">Use lowercase with underscores (e.g., create_examination, approve_results)</small>
                            </div>
                        </div>

                        <!-- Bulk Permissions Tab -->
                        <div class="tab-pane fade" id="bulkPermissions" role="tabpanel">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Permissions (One per line) <span class="text-danger">*</span></label>
                                <textarea name="permissions_text" id="bulkPermissionsText" class="form-control" rows="10" placeholder="Enter one permission per line, e.g:&#10;create_timetable_category&#10;edit_timetable_category&#10;create_class&#10;edit_class&#10;create_examination&#10;approve_results&#10;view_exam_papers&#10;approve_exam_paper&#10;reject_exam_paper"></textarea>
                                <small class="text-muted">Enter one permission name per line. Duplicates will be skipped.</small>
                            </div>
                            <div class="alert alert-info">
                                <strong><i class="bi bi-info-circle"></i> Quick Add:</strong>
                                <button type="button" class="btn btn-sm btn-outline-primary ms-2" id="quickAddPermissions">
                                    <i class="bi bi-lightning"></i> Add All Default Permissions
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-save"></i> Create Permission(s)
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Role Name Modal --}}
<div class="modal fade" id="editRoleNameModal" tabindex="-1" aria-labelledby="editRoleNameModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="editRoleNameModalLabel">
                    <i class="bi bi-pencil-square"></i> Edit Role Name
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editRoleNameForm">
                @csrf
                <input type="hidden" name="role_id" id="edit_role_name_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Role Name <span class="text-danger">*</span></label>
                        <input type="text"
                               name="role_name"
                               id="edit_role_name_input"
                               class="form-control"
                               placeholder="e.g., Academic, Headmaster, Librarian"
                               required>
                        <small class="text-muted">Enter a new name for this role.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-save"></i> Update Role Name
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Role Permissions Modal --}}
<div class="modal fade" id="editRolePermissionsModal" tabindex="-1" aria-labelledby="editRolePermissionsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="editRolePermissionsModalLabel">
                    <i class="bi bi-pencil-square"></i> Edit Role Permissions
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editRolePermissionsForm">
                @csrf
                <input type="hidden" name="role_id" id="edit_role_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Role</label>
                        <input type="text" class="form-control" id="edit_role_name" readonly style="background-color: #e9ecef;">
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold mb-0">Select Permissions</label>
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-primary" id="selectAllEditPermissions" style="display: none;">
                                    <i class="bi bi-check-all"></i> Select All
                                </button>
                                <button type="button" class="btn btn-outline-secondary" id="deselectAllEditPermissions" style="display: none;">
                                    <i class="bi bi-x-square"></i> Deselect All
                                </button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-search"></i> Search Permission Category
                            </label>
                            <input type="text"
                                   class="form-control"
                                   id="searchEditPermissionCategory"
                                   placeholder="Search by category name (e.g., Examination, Class, Timetable...)">
                            <small class="text-muted">
                                <i class="bi bi-info-circle"></i> Type to filter categories. Categories: Examination, Classes, Subject, Result, Attendance, Student, Parent, Timetable, Fees, Accommodation, Library, Calendar, Fingerprint, Task, SMS, Topic Analysis, Printing Unit, Watchman, School Visitors, Scheme of Work, Lesson Plans, Academic Years, School, Sponsor, Student ID Card, HR, Teacher Duty, Feedback, Staff Feedback, Performance, Accountant, Goal, Department, Staff, Black Book, Inventory, Transport
                            </small>
                        </div>
                        <div class="border rounded p-3" style="max-height: 400px; overflow-y: auto;" id="editPermissionsContainer">
                            <div class="text-center">
                                <div class="spinner-border text-primary-custom" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                        <small class="text-muted">
                            <i class="bi bi-info-circle"></i> You can select multiple permissions for this role.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-save"></i> Update Permissions
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>



{{-- Teacher Attendance Modal --}}
<div class="modal fade" id="teacherAttendanceModal" tabindex="-1" aria-labelledby="teacherAttendanceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen-lg-down modal-dialog-centered modal-dialog-scrollable" style="max-width: 95%; width: 95%;">
        <div class="modal-content" style="border-radius: 0;">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title" id="teacherAttendanceModalLabel">
                    <i class="bi bi-calendar-check"></i> Teacher Fingerprint Attendance
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Tabs Navigation -->
                <ul class="nav nav-tabs" id="teacherAttendanceTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="teacher-fingerprint-attendance-tab" data-bs-toggle="tab" href="#teacher-fingerprint-attendance" role="tab" aria-controls="teacher-fingerprint-attendance" aria-selected="true">
                            <i class="bi bi-fingerprint"></i> Fingerprint Attendance
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="teacher-fingerprint-attendance-overview-tab" data-bs-toggle="tab" href="#teacher-fingerprint-attendance-overview" role="tab" aria-controls="teacher-fingerprint-attendance-overview" aria-selected="false">
                            <i class="bi bi-bar-chart-fill"></i> Fingerprint Attendance Overview
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="all-attendance-tab" data-bs-toggle="tab" href="#all-attendance" role="tab" aria-controls="all-attendance" aria-selected="false">
                            <i class="bi bi-list-ul"></i> All Attendance
                        </a>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content mt-3" id="teacherAttendanceTabContent">
                    <!-- Fingerprint Attendance Tab -->
                    <div class="tab-pane fade show active" id="teacher-fingerprint-attendance" role="tabpanel" aria-labelledby="teacher-fingerprint-attendance-tab">
                        <div class="mb-3 d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                <i class="bi bi-fingerprint"></i> Fingerprint Attendance from Biometric System
                            </h6>
                            <div class="d-flex align-items-center gap-2">
                                <div>
                                    <label class="form-label mb-1" style="font-size: 0.85rem;">Filter by Date</label>
                                    <input type="date" class="form-control form-control-sm" id="teacherFingerprintAttendanceDateFilter" style="width: 180px;">
                                </div>
                                <button type="button" class="btn btn-sm btn-primary-custom mt-3" id="refreshTeacherFingerprintAttendance">
                                    <i class="bi bi-arrow-repeat"></i> Refresh
                                </button>
                            </div>
                        </div>
                        <div id="teacherFingerprintAttendanceContent">
                            <div class="alert alert-info mb-0">
                                <i class="bi bi-info-circle"></i> Click <strong>Refresh</strong> to load attendance records from the biometric system.
                            </div>
                        </div>
                    </div>

                    <!-- Fingerprint Attendance Overview Tab -->
                    <div class="tab-pane fade" id="teacher-fingerprint-attendance-overview" role="tabpanel" aria-labelledby="teacher-fingerprint-attendance-overview-tab">
                        <div class="mb-3">
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="teacherFingerprintOverviewSearchType">Search Type</label>
                                        <select class="form-control" id="teacherFingerprintOverviewSearchType">
                                            <option value="day">By Day</option>
                                            <option value="month" selected>By Month</option>
                                            <option value="year">By Year</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2" id="monthPickerContainer">
                                    <div class="form-group">
                                        <label for="teacherFingerprintOverviewMonth">Select Month</label>
                                        <input type="month" class="form-control" id="teacherFingerprintOverviewMonth" value="{{ date('Y-m') }}">
                                    </div>
                                </div>
                                <div class="col-md-2" id="yearPickerContainer" style="display: none;">
                                    <div class="form-group">
                                        <label for="teacherFingerprintOverviewYear">Select Year</label>
                                        <input type="number" class="form-control" id="teacherFingerprintOverviewYear" min="2020" max="2099" value="{{ date('Y') }}">
                                    </div>
                                </div>
                                <div class="col-md-2" id="dayPickerContainer" style="display: none;">
                                    <div class="form-group">
                                        <label for="teacherFingerprintOverviewSearchDate">Select Date</label>
                                        <input type="date" class="form-control" id="teacherFingerprintOverviewSearchDate" value="{{ date('Y-m-d') }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <div>
                                            <button type="button" class="btn btn-primary-custom btn-block" id="generateTeacherFingerprintOverviewBtn">
                                                <i class="bi bi-search"></i> Generate Overview
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <div class="btn-group" role="group" style="width: 100%;">
                                            <button type="button" class="btn btn-success btn-sm" id="exportTeacherAttendanceExcelBtn" title="Export to Excel" style="display: inline-block;">
                                                <i class="bi bi-file-earmark-excel"></i> Excel
                                            </button>
                                            <button type="button" class="btn btn-danger btn-sm" id="exportTeacherAttendancePdfBtn" title="Export to PDF" style="display: inline-block;">
                                                <i class="bi bi-file-earmark-pdf"></i> PDF
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="teacherFingerprintAttendanceOverviewContent">
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> Please select search type and date to generate fingerprint attendance overview.
                            </div>
                        </div>

                        <!-- Charts Container -->
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-primary-custom text-white">
                                        <h6 class="mb-0"><i class="bi bi-bar-chart"></i> Fingerprint Attendance Chart</h6>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="teacherFingerprintAttendanceChart" height="300"></canvas>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-primary-custom text-white">
                                        <h6 class="mb-0"><i class="bi bi-pie-chart"></i> Check In/Out Distribution</h6>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="teacherFingerprintStatusChart" height="300"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- All Attendance Tab -->
                    <div class="tab-pane fade" id="all-attendance" role="tabpanel" aria-labelledby="all-attendance-tab">
                        <div class="mb-3 d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                <i class="bi bi-list-ul"></i> All Attendance Records from Device
                            </h6>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn btn-sm btn-primary-custom" id="refreshAllAttendance">
                                    <i class="bi bi-arrow-repeat"></i> Refresh
                                </button>
                            </div>
                        </div>
                        <div id="allAttendanceContent">
                            <div class="alert alert-info mb-0">
                                <i class="bi bi-info-circle"></i> Click <strong>Refresh</strong> to load all attendance records from the device.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Quick Register Teacher Modal -->
<div class="modal fade" id="quickTeacherRegModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title"><i class="bi bi-lightning-charge me-2"></i>Quick Register Teacher</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="quickTeacherRegForm">
                @csrf
                <input type="hidden" name="quick_reg" value="1">
                <div class="modal-body">
                    <div class="alert alert-info py-2 small mb-3">
                        Creates login account and sends SMS credentials.<br>
                        <strong>Username</strong> = Employee No. &nbsp;|&nbsp; <strong>Password</strong> = LastName + staff
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Surname / Middle</label>
                            <input type="text" name="middle_name" class="form-control" placeholder="Optional">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Last Name <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Phone <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="phone_number"
                                   id="quick_phone_number"
                                   class="form-control"
                                   pattern="^255\d{9}$"
                                   maxlength="12"
                                   placeholder="255614863345"
                                   inputmode="numeric"
                                   autocomplete="tel"
                                   required>
                            <small class="text-muted">Must start with 255 followed by 9 digits (12 total)</small>
                            <div class="invalid-feedback" id="quick_phone_error" style="display:none;">
                                Phone number must have 12 digits: start with 255 followed by 9 digits
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Employee No. Mode</label>
                            <div class="d-flex gap-3 flex-wrap">
                                <label class="mb-0"><input type="radio" name="employee_number_mode" value="auto" checked class="js-quick-emp-mode"> Auto (unique)</label>
                                <label class="mb-0"><input type="radio" name="employee_number_mode" value="custom" class="js-quick-emp-mode"> Custom</label>
                            </div>
                        </div>
                        <div class="col-12" id="quickEmpNoWrap" style="display:none;">
                            <label class="form-label fw-bold">Employee No. <span class="text-danger">*</span></label>
                            <input type="text" name="employee_number" id="quick_employee_number" class="form-control" placeholder="Unique employee / check number">
                        </div>
                    </div>
                    <div id="quickTeacherRegErrors" class="alert alert-danger mt-3 d-none"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom" id="quickTeacherRegSubmitBtn">
                        <i class="bi bi-save"></i> Register &amp; Send SMS
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Quick Import Teachers Modal -->
<div class="modal fade" id="teacherImportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title"><i class="bi bi-upload me-2"></i>Quick Import Teachers</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info mb-3">
                    <strong>Note:</strong> Use Quick Export template (first_name, middle_name, last_name, phone_number).
                    employee_number column only if Custom mode. Username = Employee No. Password = LastName + staff. SMS sent per row.
                </div>
                <input type="hidden" id="teacherImportEmpMode" value="auto">

                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-bold">Excel File *</label>
                        <input type="file" class="form-control" id="teacherImportFile" accept=".xlsx,.xls,.csv">
                        <small class="text-muted">Supported: .xlsx, .xls, .csv</small>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="button" class="btn btn-outline-primary w-100" id="parseTeacherImportBtn">
                            <i class="bi bi-search"></i> Preview File
                        </button>
                    </div>
                </div>

                <div id="teacherImportPreviewWrap" class="mt-3 d-none">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="fw-bold">Preview</div>
                        <div class="small text-muted">Rows: <span id="teacherImportRowCount">0</span> · Mode: <span id="teacherImportModeLabel">auto</span></div>
                    </div>
                    <div class="table-responsive" style="max-height: 280px; overflow:auto;">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>first_name</th>
                                    <th>middle_name</th>
                                    <th>last_name</th>
                                    <th>phone_number</th>
                                    <th>employee_number</th>
                                </tr>
                            </thead>
                            <tbody id="teacherImportPreviewBody"></tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span id="teacherImportProgressLabel">Ready</span>
                            <strong id="teacherImportProgressPercent">0%</strong>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary-custom" id="teacherImportProgressBar" style="width:0%"></div>
                        </div>
                        <div class="small text-muted mt-2" id="teacherImportProgressMeta"></div>
                    </div>

                    <div class="mt-3">
                        <button type="button" class="btn btn-primary-custom" id="startTeacherImportBtn">
                            <i class="bi bi-person-plus"></i> Import &amp; Create Accounts
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="resetTeacherImportBtn">
                            Reset
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Staff Import Modal -->
<div class="modal fade" id="staffImportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary-custom text-white">
                <h5 class="modal-title"><i class="bi bi-upload me-2"></i>Upload Staff Excel</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info mb-3">
                    <strong>Note:</strong> Tumia template ya Excel, jaza staff, kisha upload. Mfumo utawasajili mmoja-mmoja na kuonyesha progress.
                </div>

                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-bold">Excel File *</label>
                        <input type="file" class="form-control" id="staffImportFile" accept=".xlsx,.xls,.csv">
                        <small class="text-muted">Supported: .xlsx, .xls, .csv</small>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="button" class="btn btn-outline-primary w-100" id="parseStaffImportBtn">
                            <i class="bi bi-search"></i> Preview File
                        </button>
                    </div>
                </div>

                <div id="staffImportPreviewWrap" class="mt-3 d-none">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="fw-bold">Preview</div>
                        <div class="small text-muted">Rows: <span id="staffImportRowCount">0</span></div>
                    </div>
                    <div class="table-responsive" style="max-height: 280px; overflow:auto;">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>first_name</th>
                                    <th>last_name</th>
                                    <th>gender</th>
                                    <th>national_id</th>
                                    <th>employee_number</th>
                                    <th>email</th>
                                    <th>phone_number</th>
                                    <th>profession_id</th>
                                </tr>
                            </thead>
                            <tbody id="staffImportPreviewBody"></tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span id="staffImportProgressLabel">Ready</span>
                            <strong id="staffImportProgressPercent">0%</strong>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary-custom" id="staffImportProgressBar" style="width:0%"></div>
                        </div>
                        <div class="small text-muted mt-2" id="staffImportProgressMeta"></div>
                    </div>

                    <div class="mt-3">
                        <button type="button" class="btn btn-primary-custom" id="startStaffImportBtn">
                            <i class="bi bi-person-plus"></i> Register Staff
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="resetStaffImportBtn">
                            Reset
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- TANGE PDF download progress (same UX as subject analysis) --}}
<div class="modal fade" id="tangeDownloadProgressModal" data-bs-backdrop="static" data-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-body p-4 text-center">
                <div class="mb-4">
                    <i class="bi bi-file-earmark-pdf" style="font-size: 3rem; color:#940000;"></i>
                </div>
                <h5 class="mb-4" style="color: #940000; font-weight: bold;">Generating TANGE PDF</h5>
                <div class="progress mb-2" style="height: 12px; border-radius: 6px;">
                    <div id="tangePdfProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-danger"
                        role="progressbar" style="width: 0%;"></div>
                </div>
                <div id="tangePdfProgressPercent" class="fw-bold text-muted" style="font-size: 14px;">0%</div>
                <p class="mt-3 text-muted small mb-0">Please wait while the Teachers Particular PDF is generated.</p>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
{{-- DataTables JS --}}
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>

{{-- SweetAlert --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
{{-- Select2: searchable teacher list in "Assign Role to Teacher" --}}
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(function () {
    var $teacher = $('#teacher_select');
    if (!$teacher.length || !$.fn.select2) return;
    $teacher.select2({
        width: '100%',
        placeholder: 'Search teacher by name or employee number...',
        allowClear: true,
        minimumResultsForSearch: 0
    });
    // Put the cursor in the search box as soon as the list opens.
    $teacher.on('select2:open', function () {
        setTimeout(function () {
            var field = document.querySelector('.select2-container--open .select2-search__field');
            if (field) field.focus();
        }, 0);
    });
});
</script>
{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
{{-- SheetJS for Excel export --}}
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
{{-- jsPDF for PDF export --}}
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf-autotable@3.5.31/dist/jspdf.plugin.autotable.min.js"></script>

{{-- BS4-style jQuery .modal() bridge for Bootstrap 5 (GXON) --}}
<script>
(function ($) {
    if (!$ || !$.fn || typeof bootstrap === 'undefined' || !bootstrap.Modal) return;
    if ($.fn.modal && $.fn.modal.Constructor) return; // real BS4 plugin present
    $.fn.modal = function (action, _relatedTarget) {
        return this.each(function () {
            var opts = (typeof action === 'object' && action) ? action : {};
            var instance = bootstrap.Modal.getOrCreateInstance(this, opts);
            if (action === 'show' || action === undefined || typeof action === 'object') instance.show(_relatedTarget);
            else if (action === 'hide') instance.hide();
            else if (action === 'toggle') instance.toggle();
            else if (action === 'dispose' && instance.dispose) instance.dispose();
            else if (action === 'handleUpdate' && instance.handleUpdate) instance.handleUpdate();
        });
    };
})(window.jQuery);
</script>

<script>
    (function($) {
        $(document).ready(function() {
        // Store user permissions for JavaScript checks
        var userPermissions = @json($teacherPermissions ?? collect());
        var userType = @json($user_type ?? '');

        // Helper function to check permission
        function hasPermission(permissionName) {
            if (userType === 'Admin') {
                return true;
            }
            return userPermissions.includes(permissionName);
        }

        function showTangeProgressModal() {
            var $modal = $('#tangeDownloadProgressModal');
            $('#tangePdfProgressBar').css('width', '0%');
            $('#tangePdfProgressPercent').text('0%');
            // Bootstrap 4.x (project default) uses jQuery plugin API
            $modal.modal({ backdrop: 'static', keyboard: false });
            $modal.modal('show');
        }

        function hideTangeProgressModal() {
            var $modal = $('#tangeDownloadProgressModal');
            $modal.modal('hide');
            setTimeout(function () {
                $('#tangePdfProgressBar').css('width', '0%');
                $('#tangePdfProgressPercent').text('0%');
            }, 400);
        }

        function downloadTangePdf(url, filenameBase) {
            showTangeProgressModal();
            var progress = 0;
            var interval = setInterval(function () {
                if (progress < 95) {
                    var inc = 2 + Math.random() * 5;
                    if (progress > 50) inc = 1 + Math.random() * 2;
                    if (progress > 80) inc = 0.5 + Math.random();
                    progress += inc;
                    if (progress > 95) progress = 95;
                    $('#tangePdfProgressBar').css('width', progress + '%');
                    $('#tangePdfProgressPercent').text(Math.round(progress) + '%');
                }
            }, 400);

            fetch(url, { credentials: 'same-origin' })
                .then(function (response) {
                    if (!response.ok) throw new Error('Server error: ' + response.statusText);
                    var cd = response.headers.get('Content-Disposition') || '';
                    var match = cd.match(/filename="?([^"]+)"?/i);
                    return response.blob().then(function (blob) {
                        return { blob: blob, filename: match ? match[1] : null };
                    });
                })
                .then(function (result) {
                    clearInterval(interval);
                    $('#tangePdfProgressBar').css('width', '100%');
                    $('#tangePdfProgressPercent').text('100%');

                    setTimeout(function () {
                        var downloadUrl = window.URL.createObjectURL(result.blob);
                        var a = document.createElement('a');
                        a.style.display = 'none';
                        a.href = downloadUrl;
                        var stamp = new Date().toISOString().slice(0, 19).replace(/:/g, '-');
                        a.download = result.filename || ((filenameBase || 'TANGE') + '_' + stamp + '.pdf');
                        document.body.appendChild(a);
                        a.click();
                        window.URL.revokeObjectURL(downloadUrl);
                        document.body.removeChild(a);
                        setTimeout(hideTangeProgressModal, 600);
                    }, 350);
                })
                .catch(function (error) {
                    clearInterval(interval);
                    hideTangeProgressModal();
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'PDF Download Failed',
                            text: error.message || 'Unable to generate TANGE PDF.'
                        });
                    } else {
                        alert('Failed to generate PDF: ' + error.message);
                    }
                });
        }

        $(document).on('click', '.js-download-tange', function (e) {
            e.preventDefault();
            e.stopPropagation();
            var url = $(this).attr('href');
            var filename = $(this).data('filename') || 'TANGE';
            if (!url) return;
            downloadTangePdf(url, filename);
        });

        // Initialize modals
        var editTeacherModal = null;
        var changeRoleModal = null;
        var addRoleModal = null;
        var addPermissionModal = null;
        var editRoleNameModal = null;
        var editRolePermissionsModal = null;
        var rolesTable = null;
        var rolesTableInitialized = false;
        var teacherAttendanceModal = null;

        // Universal modal close handler - ensures all close buttons work
        $(document).on('click', '[data-bs-dismiss="modal"]', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var $modal = $(this).closest('.modal');
            if ($modal.length) {
                if (typeof bootstrap !== 'undefined') {
                    var modalInstance = bootstrap.Modal.getInstance($modal[0]);
                    if (modalInstance) {
                        modalInstance.hide();
                    } else {
                        var newModal = new bootstrap.Modal($modal[0]);
                        newModal.hide();
                    }
                } else if ($.fn.modal) {
                    $modal.modal('hide');
                }
            }
        });

        // Also handle btn-close buttons specifically
        $(document).on('click', '.btn-close', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var $modal = $(this).closest('.modal');
            if ($modal.length) {
                if (typeof bootstrap !== 'undefined') {
                    var modalInstance = bootstrap.Modal.getInstance($modal[0]);
                    if (modalInstance) {
                        modalInstance.hide();
                    } else {
                        var newModal = new bootstrap.Modal($modal[0]);
                        newModal.hide();
                    }
                } else if ($.fn.modal) {
                    $modal.modal('hide');
                }
            }
        });

        if (typeof bootstrap !== 'undefined') {
            if (document.getElementById('editTeacherModal')) {
                editTeacherModal = new bootstrap.Modal(document.getElementById('editTeacherModal'));
            }
            if (document.getElementById('changeRoleModal')) {
                changeRoleModal = new bootstrap.Modal(document.getElementById('changeRoleModal'));
            }
            if (document.getElementById('addRoleModal')) {
                addRoleModal = new bootstrap.Modal(document.getElementById('addRoleModal'));
            }
            if (document.getElementById('addPermissionModal')) {
                addPermissionModal = new bootstrap.Modal(document.getElementById('addPermissionModal'));
            }
            if (document.getElementById('editRoleNameModal')) {
                editRoleNameModal = new bootstrap.Modal(document.getElementById('editRoleNameModal'));
            }
            if (document.getElementById('editRolePermissionsModal')) {
                editRolePermissionsModal = new bootstrap.Modal(document.getElementById('editRolePermissionsModal'));
            }
            if (document.getElementById('teacherAttendanceModal')) {
                teacherAttendanceModal = new bootstrap.Modal(document.getElementById('teacherAttendanceModal'));
            }
        }

        function showTeacherSection(targetId) {
            if (!targetId) {
                return;
            }
            $('.teacher-section, .staff-section').addClass('d-none');
            $('#' + targetId).removeClass('d-none');
            if (targetId === 'section-add-teacher' && typeof goToTeacherWizardStep === 'function') {
                goToTeacherWizardStep(1);
            }
        }

        function initRolesTable() {
            if (rolesTableInitialized || !$('#teachersRolesTable').length) {
                return;
            }
            rolesTable = $('#teachersRolesTable').DataTable({
                "order": [[1, "asc"]],
                "pageLength": 25,
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                "autoWidth": false,
                "responsive": false,
                "language": {
                    "search": "Search:",
                    "lengthMenu": "Show _MENU_ records per page",
                    "info": "Showing _START_ to _END_ of _TOTAL_ records",
                    "infoEmpty": "No records available",
                    "infoFiltered": "(filtered from _MAX_ total records)",
                    "zeroRecords": "No matching records found",
                    "emptyTable": "<div class='text-center py-5'><i class='bi bi-inbox' style='font-size: 48px; color: #940000;'></i><p class='mt-3 mb-0 text-muted'>No teachers with assigned roles found.</p></div>"
                },
                "columnDefs": [
                    { "orderable": false, "targets": [0, 3] }
                ]
            });
            rolesTableInitialized = true;
        }

        $(document).on('click', '.teachers-menu .list-group-item', function(e) {
            e.preventDefault();
            var target = $(this).data('target');
            var permission = $(this).data('permission');

            if (permission && !hasPermission(permission)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Access Denied',
                    text: 'You are not allowed to perform this action. You need the ' + permission + ' permission.'
                });
                return false;
            }

            $('.teachers-menu .list-group-item, .staff-menu .list-group-item').removeClass('active');
            $(this).addClass('active');

            if (target) {
                showTeacherSection(target.replace('#', ''));
                if (target === '#section-view-roles') {
                    setTimeout(initRolesTable, 50);
                }
            }
        });

        $(document).on('click', '.js-teachers-section-link', function(e) {
            e.preventDefault();
            var target = $(this).data('target');
            var $menuItem = $('.teachers-menu .list-group-item[data-target="' + target + '"]');
            if ($menuItem.length) {
                $menuItem.trigger('click');
            } else if (target) {
                showTeacherSection(target.replace('#', ''));
            }
        });

        function showStaffSection(targetId) {
            if (!targetId) {
                return;
            }
            $('.teacher-section, .staff-section').addClass('d-none');
            $('#' + targetId).removeClass('d-none');
            if (targetId === 'section-add-staff' && typeof resetAddStaffPhoneDefault === 'function') {
                resetAddStaffPhoneDefault();
            }
        }

        $(document).on('click', '.staff-menu .list-group-item', function(e) {
            e.preventDefault();
            var target = $(this).data('target');

            $('.teachers-menu .list-group-item, .staff-menu .list-group-item').removeClass('active');
            $(this).addClass('active');

            if (target) {
                showStaffSection(target.replace('#', ''));
            }
        });

        $(document).on('click', '.js-staff-section-link', function(e) {
            e.preventDefault();
            var target = $(this).data('target');
            var $menuItem = $('.staff-menu .list-group-item[data-target="' + target + '"]');
            if ($menuItem.length) {
                $menuItem.trigger('click');
            } else if (target) {
                showStaffSection(target.replace('#', ''));
            }
        });

        window.setActiveTopTab = function(targetId) {
            $('#teachers-tab, #staff-tab').removeClass('active').attr('aria-selected', 'false');
            $('#tab-teachers, #tab-staff').removeClass('show active');
            if (targetId === 'tab-staff') {
                $('#staff-tab').addClass('active').attr('aria-selected', 'true');
                $('#tab-staff').addClass('show active');
            } else {
                $('#teachers-tab').addClass('active').attr('aria-selected', 'true');
                $('#tab-teachers').addClass('show active');
            }
        };

        function openStaffTab() {
            var staffTab = document.getElementById('staff-tab');
            if (!staffTab) {
                return;
            }
            setActiveTopTab('tab-staff');
            if (typeof bootstrap !== 'undefined' && typeof bootstrap.Tab === 'function') {
                var tab = new bootstrap.Tab(staffTab);
                tab.show();
            } else if ($.fn.tab) {
                $('#staff-tab').tab('show');
            }
        }

        // Deep-link: ?tab=staff&section=add-staff&position=watchman
        (function openStaffDeepLink() {
            try {
                var params = new URLSearchParams(window.location.search || '');
                var tab = (params.get('tab') || '').toLowerCase();
                var section = (params.get('section') || '').toLowerCase();
                var position = (params.get('position') || '').toLowerCase();
                if (tab !== 'staff' && section !== 'add-staff' && position !== 'watchman') {
                    return;
                }
                openStaffTab();
                var target = section === 'add-staff' || position === 'watchman'
                    ? '#section-add-staff'
                    : (section ? '#section-' + section : '#section-staff');
                var $menuItem = $('.staff-menu .list-group-item[data-target="' + target + '"]');
                if ($menuItem.length) {
                    $menuItem.trigger('click');
                } else if (typeof showStaffSection === 'function') {
                    showStaffSection(target.replace('#', ''));
                }
                if (position === 'watchman') {
                    var $sel = $('#add_staff_profession_id');
                    var watchmanVal = null;
                    $sel.find('option').each(function () {
                        var name = String($(this).data('position-name') || $(this).text() || '').toLowerCase();
                        if (name.indexOf('watchman') === 0 || name === 'watchman') {
                            watchmanVal = $(this).val();
                            return false;
                        }
                    });
                    if (watchmanVal) {
                        $sel.val(watchmanVal).trigger('change');
                    }
                }
            } catch (e) {}
        })();

        // Tab navigation handled via server-side links.

        function placeActionsMenu($dropdown) {
            var btn = $dropdown.find('.js-actions-toggle')[0];
            var menu = $dropdown.find('.actions-menu')[0];
            if (!btn || !menu) return;
            var rect = btn.getBoundingClientRect();
            var width = Math.max(menu.offsetWidth, 228);
            var height = menu.offsetHeight;
            var left = rect.right - width;
            if (left < 8) left = 8;
            if (left + width > window.innerWidth - 8) left = Math.max(8, window.innerWidth - width - 8);
            var top = rect.bottom + 6;
            if (top + height > window.innerHeight - 8 && rect.top - height - 6 > 8) {
                top = rect.top - height - 6;
            }
            menu.style.left = left + 'px';
            menu.style.top = top + 'px';
        }

        $(document).on('click', '.js-actions-toggle', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var $dropdown = $(this).closest('.actions-dropdown');
            var willOpen = !$dropdown.hasClass('is-open');
            $('.actions-dropdown').removeClass('is-open');
            if (willOpen) {
                $dropdown.addClass('is-open');
                placeActionsMenu($dropdown);
            }
        });

        $(document).on('click', '.actions-menu', function(e) {
            e.stopPropagation();
            if ($(e.target).closest('.dropdown-item').length) {
                $('.actions-dropdown').removeClass('is-open');
            }
        });

        $(document).on('click', function() {
            $('.actions-dropdown').removeClass('is-open');
        });

        $(window).on('scroll resize', function() {
            $('.actions-dropdown').removeClass('is-open');
        });
        $(document).on('scroll', '.table-responsive, .dataTables_scrollBody', function() {
            $('.actions-dropdown').removeClass('is-open');
        });

        // Handle View Teacher Attendance Button Click
        $(document).on('click', '#viewTeacherAttendanceBtn', function(e) {
            e.preventDefault();
            if (typeof bootstrap !== 'undefined' && teacherAttendanceModal) {
                teacherAttendanceModal.show();
            } else if ($('#teacherAttendanceModal').length) {
                $('#teacherAttendanceModal').modal('show');
            }
            // Initialize tabs when modal is shown
            setTimeout(function() {
                // Ensure first tab is active
                $('a#teacher-fingerprint-attendance-tab').tab('show');
            }, 300);
            return false;
        });

        // Ensure initial section is visible
        showTeacherSection('section-teachers');

        // Staff table
        var staffHasData = $('#staffTable tbody tr').filter(function() {
            return $(this).find('td[colspan]').length === 0;
        }).length > 0;
        if (staffHasData) {
            $('#staffTable').DataTable({
                "order": [[1, "asc"]],
                "pageLength": 10,
                "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
                "autoWidth": false,
                "responsive": false,
                "language": {
                    "search": "Search:",
                    "lengthMenu": "Show _MENU_ entries",
                    "info": "Showing _START_ to _END_ of _TOTAL_ staff",
                    "infoEmpty": "No staff found",
                    "infoFiltered": "(filtered from _MAX_ total staff)",
                    "zeroRecords": "No matching staff found"
                },
                "columnDefs": [
                    { "orderable": false, "targets": [0, 5] }
                ]
            });
        }

        function resetAddStaffPhoneDefault() {
            var $phone = $('#staff_phone_number');
            if (!$phone.length) return;
            var current = ($phone.val() || '').toString().replace(/\D/g, '');
            if (!current || current === '255' || !current.startsWith('255')) {
                $phone.val('255');
            }
            $phone.removeClass('is-invalid is-valid');
            $('#staff_phone_error').hide();
        }

        // Staff phone validation (keep 255 prefix)
        $('#staff_phone_number').on('input', function() {
            var $input = $(this);
            var $errorDiv = $('#staff_phone_error');
            var phoneValue = ($input.val() || '').toString().replace(/\D/g, '');

            if (!phoneValue.startsWith('255')) {
                phoneValue = '255' + phoneValue.replace(/^255*/, '');
            }
            if (phoneValue.length > 12) {
                phoneValue = phoneValue.substring(0, 12);
            }
            $input.val(phoneValue);

            if (phoneValue === '255') {
                $input.removeClass('is-invalid is-valid');
                $errorDiv.hide();
                return;
            }

            if (/^255\d{9}$/.test(phoneValue)) {
                $input.removeClass('is-invalid').addClass('is-valid');
                $errorDiv.hide();
            } else {
                $input.removeClass('is-valid').addClass('is-invalid');
                $errorDiv.text('Enter a valid phone number (255 + 9 digits)').show();
            }
        });

        $('#staff_phone_number').on('blur', function() {
            var $input = $(this);
            var phoneValue = ($input.val() || '').toString().replace(/\D/g, '');
            if (!phoneValue.startsWith('255')) {
                $input.val('255');
                $input.removeClass('is-invalid is-valid');
                $('#staff_phone_error').hide();
            }
        });

        // Edit staff phone validation
        $('#edit_staff_phone_number').on('input', function() {
            var phoneValue = $(this).val().replace(/\D/g, '');
            var phoneRegex = /^255\d{9}$/;
            var $input = $(this);
            var $errorDiv = $('#edit_staff_phone_error');
            $input.val(phoneValue);

            if (phoneValue.length === 0) {
                $input.removeClass('is-invalid is-valid');
                $errorDiv.hide();
                return;
            }

            if (phoneRegex.test(phoneValue)) {
                $input.removeClass('is-invalid').addClass('is-valid');
                $errorDiv.hide();
            } else {
                $input.removeClass('is-valid').addClass('is-invalid');
                $errorDiv.show();
            }
        });

        // Add Staff Form Submission
        $(document).on('submit', '#staffForm', function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            var $submitBtn = $(this).find('button[type="submit"]');
            var originalText = $submitBtn.html();
            $submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Saving...');

            $.ajax({
                url: "{{ route('save_other_staff') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $('#staffForm')[0].reset();
                    resetAddStaffPhoneDefault();
                    $submitBtn.prop('disabled', false).html(originalText);
                    Swal.fire({
                        title: 'Staff Registered Successfully!',
                        html: '<div class="text-center">' +
                              '<p class="mb-3">Staff registered successfully</p>' +
                              '<p class="mb-0">Fingerprint ID: <strong style="font-size: 1.1rem; color: #940000;">' + (response.fingerprint_id || 'N/A') + '</strong></p>' +
                              '<p class="mb-0 mt-2 text-muted"><small>Tumia <strong>Send to Fingerprint</strong> ukiwa tayari kusajili kwenye device.</small></p>' +
                              '</div>',
                        icon: 'success',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#940000',
                        width: '500px'
                    }).then(function() {
                        location.reload();
                    });
                },
                error: function(xhr) {
                    $submitBtn.prop('disabled', false).html(originalText);
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON && xhr.responseJSON.errors ? xhr.responseJSON.errors : {};
                        let errorList = '';
                        if (Object.keys(errors).length > 0) {
                            Object.values(errors).forEach(err => {
                                if (Array.isArray(err)) {
                                    errorList += err[0] + '\n';
                                } else {
                                    errorList += err + '\n';
                                }
                            });
                        } else {
                            errorList = 'Validation failed. Please check your input.';
                        }
                Swal.fire({
                    icon: 'error',
                            title: 'Validation Error',
                            text: errorList
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Something went wrong. Please try again.'
                        });
                    }
                }
            });
        });

        // View Staff Details
        $(document).on('click', '.view-staff-btn', function(e) {
            e.preventDefault();
            var staffId = $(this).data('staff-id');
            var $details = $('.staff-full-details[data-staff-id="' + staffId + '"]').html();
            if ($details) {
                $('#staffDetailsContent').html($details);
                if (typeof bootstrap !== 'undefined') {
                    var staffViewModal = new bootstrap.Modal(document.getElementById('viewStaffModal'));
                    staffViewModal.show();
                } else {
                    $('#viewStaffModal').modal('show');
                }
            }
        });

        // Edit Staff
        $(document).on('click', '.edit-staff-btn', function(e) {
            e.preventDefault();
            var staffId = $(this).data('staff-id');
            if (typeof bootstrap !== 'undefined') {
                var editStaffModal = new bootstrap.Modal(document.getElementById('editStaffModal'));
                editStaffModal.show();
            } else {
                $('#editStaffModal').modal('show');
            }

            $.ajax({
                url: "{{ route('get_other_staff', ':id') }}".replace(':id', staffId),
                type: "GET",
                success: function(response) {
                    var staff = response.staff;
                    $('#edit_staff_id').val(staff.id);
                    $('#edit_staff_first_name').val(staff.first_name);
                    $('#edit_staff_middle_name').val(staff.middle_name || '');
                    $('#edit_staff_last_name').val(staff.last_name);
                    $('#edit_staff_gender').val(staff.gender);
                    $('#edit_staff_email').val(staff.email);
                    $('#edit_staff_phone_number').val(staff.phone_number);
                    $('#edit_staff_national_id').val(staff.national_id);
                    $('#edit_staff_employee_number').val(staff.employee_number);
                    $('#edit_staff_profession_id').val(staff.profession_id || '');
                    $('#edit_staff_bank_account_number').val(staff.bank_account_number || '');
                    $('#edit_staff_qualification').val(staff.qualification || '');
                    $('#edit_staff_specialization').val(staff.specialization || '');
                    $('#edit_staff_experience').val(staff.experience || '');
                    $('#edit_staff_date_of_birth').val(staff.date_of_birth || '');
                    $('#edit_staff_date_hired').val(staff.date_hired || '');
                    $('#edit_staff_status').val(staff.status || 'Active');
                    $('#edit_staff_address').val(staff.address || '');
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to load staff data.'
                    });
                }
            });
        });

        // Edit Staff Submission
        $(document).on('submit', '#editStaffForm', function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            var $submitBtn = $(this).find('button[type="submit"]');
            var originalText = $submitBtn.html();
            $submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Updating...');

            $.ajax({
                url: "{{ route('update_other_staff') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $submitBtn.prop('disabled', false).html(originalText);
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.success || 'Staff updated successfully!'
                    }).then(function() {
                        location.reload();
                    });
                },
                error: function(xhr) {
                    $submitBtn.prop('disabled', false).html(originalText);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: xhr.responseJSON?.error || 'Failed to update staff.'
                    });
                }
            });
        });

        // Assign Position
        $(document).on('click', '.assign-position-btn', function(e) {
            e.preventDefault();
            var staffId = $(this).data('staff-id');
            openStaffTab();
            var $menuItem = $('.staff-menu .list-group-item[data-target="#section-assign-position"]');
            if ($menuItem.length) {
                $menuItem.trigger('click');
                } else {
                showStaffSection('section-assign-position');
            }
            $('#assign_staff_id').val(staffId);
        });

        $(document).on('submit', '#assignPositionForm', function(e) {
            e.preventDefault();
            var staffId = $('#assign_staff_id').val();
            var professionId = $('#assign_profession_id').val();
            if (!staffId || !professionId) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Validation Error',
                    text: 'Please select staff and position.'
                });
                return;
            }

            $.ajax({
                url: "{{ route('get_other_staff', ':id') }}".replace(':id', staffId),
                type: "GET",
                success: function(response) {
                    var staff = response.staff;
                    var formData = {
                        _token: $('input[name="_token"]').first().val(),
                        staff_id: staff.id,
                        first_name: staff.first_name,
                        middle_name: staff.middle_name || '',
                        last_name: staff.last_name,
                        gender: staff.gender,
                        national_id: staff.national_id,
                        employee_number: staff.employee_number,
                        email: staff.email,
                        phone_number: staff.phone_number,
                        profession_id: professionId,
                        bank_account_number: staff.bank_account_number || '',
                        qualification: staff.qualification || '',
                        specialization: staff.specialization || '',
                        experience: staff.experience || '',
                        date_of_birth: staff.date_of_birth || '',
                        date_hired: staff.date_hired || '',
                        address: staff.address || '',
                        status: staff.status || 'Active'
                    };

                    $.ajax({
                        url: "{{ route('update_other_staff') }}",
                        type: "POST",
                        data: formData,
                        success: function(updateResponse) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: updateResponse.success || 'Position assigned successfully!'
                            }).then(function() {
                                location.reload();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: xhr.responseJSON?.error || 'Failed to assign position.'
                            });
                        }
                    });
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to load staff data.'
                    });
                }
            });
        });

        // Remove Staff Position
        $(document).on('click', '.remove-position-btn', function(e) {
            e.preventDefault();
            if ($(this).is(':disabled')) {
                return;
            }
            var staffId = $(this).data('staff-id');
            var staffName = $(this).data('staff-name') || 'this staff member';
            var positionName = $(this).data('position-name') || 'current position';

            Swal.fire({
                icon: 'warning',
                title: 'Remove Position?',
                html: 'Remove <strong>' + positionName + '</strong> from <strong>' + staffName + '</strong>?<br><br><small class="text-muted">The staff member will be unassigned from any position.</small>',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, remove'
            }).then(function(result) {
                if (!result.isConfirmed) {
                    return;
                }
                $.ajax({
                    url: "{{ route('get_other_staff', ':id') }}".replace(':id', staffId),
                    type: "GET",
                    success: function(response) {
                        var staff = response.staff;
                        var formData = {
                            _token: $('input[name="_token"]').first().val(),
                            staff_id: staff.id,
                            first_name: staff.first_name,
                            middle_name: staff.middle_name || '',
                            last_name: staff.last_name,
                            gender: staff.gender,
                            national_id: staff.national_id,
                            employee_number: staff.employee_number,
                            email: staff.email,
                            phone_number: staff.phone_number,
                            profession_id: null,
                            bank_account_number: staff.bank_account_number || '',
                            qualification: staff.qualification || '',
                            specialization: staff.specialization || '',
                            experience: staff.experience || '',
                            date_of_birth: staff.date_of_birth || '',
                            date_hired: staff.date_hired || '',
                            address: staff.address || '',
                            status: staff.status || 'Active'
                        };

                        $.ajax({
                            url: "{{ route('update_other_staff') }}",
                            type: "POST",
                            data: formData,
                            success: function(resp) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Removed',
                                    text: resp.success || 'Position removed successfully!'
                                }).then(function() {
                                    location.reload();
                                });
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: xhr.responseJSON?.error || 'Failed to remove position.'
                                });
                            }
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: xhr.responseJSON?.error || 'Failed to load staff.'
                        });
                    }
                });
            });
        });

        // Delete Staff
        $(document).on('click', '.delete-staff-btn', function(e) {
            e.preventDefault();
            var staffId = $(this).data('staff-id');
            Swal.fire({
                title: 'Delete Staff?',
                text: 'This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('delete_other_staff', ':id') }}".replace(':id', staffId),
                        type: "DELETE",
                        data: { _token: $('input[name="_token"]').first().val() || $('meta[name="csrf-token"]').attr('content') || '{{ csrf_token() }}' },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.success || 'Staff deleted successfully.'
                            }).then(function() {
                                location.reload();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: (xhr.responseJSON && (xhr.responseJSON.error || xhr.responseJSON.message)) || 'Failed to delete staff.'
                            });
                        }
                    });
                }
            });
        });

        // Shared: load registered fingerprint devices for send-to-device
        function fetchActiveFingerprintDevices() {
            return $.ajax({
                url: '{{ route("zkteco.devices.index") }}',
                type: 'GET',
                dataType: 'json'
            }).then(function (response) {
                if (!response || !response.success) {
                    return [];
                }
                return (response.devices || []).filter(function (d) {
                    return d.status !== 'inactive';
                });
            });
        }

        function promptSendToFingerprintDevice(personLabel, personName, ajaxFactory) {
            return fetchActiveFingerprintDevices().then(function (devices) {
                if (!devices.length) {
                    Swal.fire({
                        icon: 'error',
                        title: 'No Devices Found',
                        html: 'Hakuna fingerprint device iliyosajiliwa. Ongeza device kwenye <strong>Fingerprint Device Settings</strong> kwanza.'
                    });
                    return null;
                }

                var optionsHtml = '<option value="">-- Chagua device --</option>';
                devices.forEach(function (d) {
                    var location = d.location ? ', ' + d.location : '';
                    optionsHtml += '<option value="' + d.id + '">' + d.label + ' (' + d.ip + ':' + d.port + ')' + location + '</option>';
                });

                return Swal.fire({
                    title: 'Send to Fingerprint Device?',
                    html: 'Tuma <strong>' + personName + '</strong> (' + personLabel + ') kwenye device:<br>' +
                        '<select id="swalFingerprintDeviceSelect" class="form-control mt-3">' + optionsHtml + '</select>' +
                        '<small class="text-muted d-block mt-2">Chagua device uliyosajili kwenye Fingerprint Device Settings.</small>',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '<i class="bi bi-fingerprint"></i> Yes, Send',
                    cancelButtonText: '<i class="bi bi-x-circle"></i> Cancel',
                    showLoaderOnConfirm: true,
                    preConfirm: function () {
                        var deviceId = $('#swalFingerprintDeviceSelect').val();
                        if (!deviceId) {
                            Swal.showValidationMessage('Tafadhali chagua fingerprint device.');
                            return false;
                        }
                        return ajaxFactory(deviceId);
                    },
                    allowOutsideClick: function () { return !Swal.isLoading(); }
                });
            });
        }

        // Send Staff to Fingerprint
        $(document).on('click', '.send-staff-to-fingerprint-btn', function(e) {
            e.preventDefault();
            var staffId = $(this).data('staff-id');
            var staffName = $(this).data('staff-name');
            var $btn = $(this);
            var originalText = $btn.html();

            promptSendToFingerprintDevice('Staff', staffName, function (deviceId) {
                $btn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Sending...');
                return $.ajax({
                    url: "{{ route('send_staff_to_fingerprint') }}",
                    type: "POST",
                    data: {
                        _token: $('input[name="_token"]').first().val(),
                        staff_id: staffId,
                        device_id: deviceId
                    }
                }).catch(function (xhr) {
                    var errorMsg = 'Failed to send staff to fingerprint device.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    Swal.showValidationMessage(errorMsg);
                    $btn.prop('disabled', false).html(originalText);
                });
            }).then(function (result) {
                if (!result) {
                    return;
                }
                if (result.isConfirmed && result.value) {
                    var deviceLabel = (result.value.device_label) ? result.value.device_label : '';
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        html: (result.value.message || 'Staff sent to fingerprint device successfully!') +
                            (result.value.fingerprint_id ? '<br><small>Fingerprint ID: <strong>' + result.value.fingerprint_id + '</strong></small>' : '') +
                            (deviceLabel ? '<br><small>Device: <strong>' + deviceLabel + '</strong></small>' : '')
                    }).then(function() {
                        location.reload();
                    });
                } else {
                    $btn.prop('disabled', false).html(originalText);
                }
            });
        });

        // Add Staff Position
        $(document).on('submit', '#addStaffPositionForm', function(e) {
            e.preventDefault();
            var $form = $(this);
            var formData = {
                _token: $('input[name="_token"]').first().val(),
                name: $('input[name="name"]', $form).val().trim(),
                description: $('input[name="description"]', $form).val().trim(),
                permissions: []
            };

            $('.staff-permission-checkbox:checked', $form).each(function() {
                formData.permissions.push($(this).val());
            });

            if (!formData.name) {
                Swal.fire({ icon: 'error', title: 'Validation Error', text: 'Position name is required.' });
                return;
            }
            if (formData.permissions.length === 0) {
                Swal.fire({ icon: 'error', title: 'Validation Error', text: 'Select at least one permission.' });
                return;
            }

            $.ajax({
                url: "{{ route('save_staff_profession') }}",
                type: "POST",
                data: { _token: formData._token, name: formData.name, description: formData.description },
                success: function(response) {
                    var professionId = response.profession?.id;
                    if (!professionId) {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to create position.' });
                        return;
                    }
                    $.ajax({
                        url: "{{ route('save_staff_permissions') }}",
                        type: "POST",
                        data: { _token: formData._token, profession_id: professionId, permissions: formData.permissions },
                        success: function() {
                            Swal.fire({ icon: 'success', title: 'Success!', text: response.success || 'Position created successfully!' })
                                .then(function() { location.reload(); });
                        },
                        error: function(xhr) {
                            Swal.fire({ icon: 'error', title: 'Error', text: xhr.responseJSON?.error || 'Failed to assign permissions.' });
                        }
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: xhr.responseJSON?.errors?.name || xhr.responseJSON?.error || 'Failed to create position.'
                    });
                }
            });
        });

        // Edit Staff Position Name
        $(document).on('click', '.edit-staff-position-btn', function(e) {
            e.preventDefault();
            $('#edit_staff_position_id').val($(this).data('position-id'));
            $('#edit_staff_position_name').val($(this).data('position-name'));
            $('#edit_staff_position_description').val($(this).data('position-description') || '');
            var modal = new bootstrap.Modal(document.getElementById('editStaffPositionModal'));
            modal.show();
        });

        $(document).on('submit', '#editStaffPositionForm', function(e) {
            e.preventDefault();
            var formData = {
                _token: $('input[name="_token"]').first().val(),
                profession_id: $('#edit_staff_position_id').val(),
                name: $('#edit_staff_position_name').val().trim(),
                description: $('#edit_staff_position_description').val().trim()
            };

            $.ajax({
                url: "{{ route('update_staff_profession') }}",
                type: "POST",
                data: formData,
                success: function(response) {
                    Swal.fire({ icon: 'success', title: 'Success!', text: response.success || 'Position updated.' })
                        .then(function() { location.reload(); });
                },
                error: function(xhr) {
                    Swal.fire({ icon: 'error', title: 'Error', text: xhr.responseJSON?.error || 'Failed to update position.' });
                }
            });
        });

        // Edit Staff Permissions
        $(document).on('click', '.edit-staff-permissions-btn', function(e) {
            e.preventDefault();
            var positionId = $(this).data('position-id');
            var positionName = $(this).data('position-name');
            $('#edit_staff_permissions_id').val(positionId);
            $('#edit_staff_permissions_name').text(positionName);

            $('.staff-edit-permission-checkbox').prop('checked', false);
            $.ajax({
                url: "{{ route('get_staff_profession_with_permissions', ':id') }}".replace(':id', positionId),
                type: "GET",
                success: function(response) {
                    var permissions = response.profession?.permissions || [];
                    permissions.forEach(function(permission) {
                        $('.staff-edit-permission-checkbox[value="' + permission.name + '"]').prop('checked', true);
                    });
                    var modal = new bootstrap.Modal(document.getElementById('editStaffPermissionsModal'));
                    modal.show();
                },
                error: function() {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load permissions.' });
                }
            });
        });

        $(document).on('submit', '#editStaffPermissionsForm', function(e) {
            e.preventDefault();
            var professionId = $('#edit_staff_permissions_id').val();
            var permissions = [];
            $('.staff-edit-permission-checkbox:checked').each(function() {
                permissions.push($(this).val());
            });
            if (permissions.length === 0) {
                Swal.fire({ icon: 'error', title: 'Validation Error', text: 'Select at least one permission.' });
                return;
            }
            $.ajax({
                url: "{{ route('save_staff_permissions') }}",
                type: "POST",
                data: { _token: $('input[name="_token"]').first().val(), profession_id: professionId, permissions: permissions },
                success: function(response) {
                    Swal.fire({ icon: 'success', title: 'Success!', text: response.success || 'Permissions updated.' })
                        .then(function() { location.reload(); });
                },
                error: function(xhr) {
                    Swal.fire({ icon: 'error', title: 'Error', text: xhr.responseJSON?.error || 'Failed to update permissions.' });
                }
            });
        });

        // Delete Staff Position
        $(document).on('click', '.delete-staff-position-btn', function(e) {
            e.preventDefault();
            var positionId = $(this).data('position-id');
            var positionName = $(this).data('position-name');
            Swal.fire({
                title: 'Delete Position?',
                html: 'Delete position <strong>' + positionName + '</strong>?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('delete_staff_profession', ':id') }}".replace(':id', positionId),
                        type: "DELETE",
                        data: { _token: $('input[name="_token"]').first().val() },
                        success: function(response) {
                            Swal.fire({ icon: 'success', title: 'Deleted!', text: response.success || 'Position deleted.' })
                                .then(function() { location.reload(); });
                        },
                        error: function(xhr) {
                            Swal.fire({ icon: 'error', title: 'Error', text: xhr.responseJSON?.error || 'Failed to delete position.' });
                        }
                    });
                }
            });
        });

        // Initialize Teachers List DataTable
        if ($.fn.DataTable.isDataTable('#teachersTable')) {
            $('#teachersTable').DataTable().destroy();
        }
        var table = $('#teachersTable').DataTable({
            order: [[1, 'asc']],
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
            autoWidth: false,
            responsive: false,
            scrollX: true,
            language: {
                search: 'Search:',
                lengthMenu: 'Show _MENU_',
                info: 'Showing _START_ to _END_ of _TOTAL_ teachers',
                infoEmpty: 'No teachers found',
                infoFiltered: '(filtered from _MAX_ total teachers)',
                zeroRecords: 'No matching teachers found',
                emptyTable: "<div class='text-center py-5'><i class='bi bi-inbox' style='font-size: 48px; color: #940000;'></i><p class='mt-3 mb-0 text-muted'>No teachers found. Click 'Add New Teacher' to get started.</p></div>"
            },
            columnDefs: [
                { orderable: false, targets: [0, 5] },
                { className: 'text-nowrap', targets: [2, 3, 5] }
            ]
        });

        // Auto age / experience from TANGE dates
        function tangeYearsFromDate(dateStr) {
            if (!dateStr) return null;
            var d = new Date(dateStr);
            if (isNaN(d.getTime())) return null;
            var now = new Date();
            var years = now.getFullYear() - d.getFullYear();
            var m = now.getMonth() - d.getMonth();
            if (m < 0 || (m === 0 && now.getDate() < d.getDate())) years--;
            return years < 0 ? 0 : years;
        }
        function refreshTangeAutoFields(scope) {
            var $root = scope ? $(scope) : $(document);
            $root.find('.tange-dob').each(function () {
                var target = $(this).data('age-target');
                var y = tangeYearsFromDate($(this).val());
                if (target) $('#' + target).val(y !== null ? y + ' years' : '');
            });
            $root.find('.tange-hired').each(function () {
                var target = $(this).data('exp-target');
                var y = tangeYearsFromDate($(this).val());
                if (target) $('#' + target).val(y !== null ? y + ' years' : '');
            });
        }
        $(document).on('change input', '.tange-dob, .tange-hired', function () {
            refreshTangeAutoFields($(this).closest('form'));
        });
        // Handle View Teacher Button Click
        $(document).on('click', '.view-teacher-btn', function(e) {
            e.preventDefault();
            if (!hasPermission('view_teacher')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Access Denied',
                    text: 'You are not allowed to perform this action. You need the view_teacher permission.'
                });
                return false;
            }
            var teacherId = $(this).data('teacher-id');
            var $details = $('.teacher-full-details[data-teacher-id="' + teacherId + '"]').html();

            if ($details) {
                $('#teacherDetailsContent').html($details);

                if (typeof bootstrap !== 'undefined') {
                    var viewModal = new bootstrap.Modal(document.getElementById('viewTeacherModal'));
                    viewModal.show();
                } else {
                    $('#viewTeacherModal').modal('show');
                }
            }
        });

        // Generate a new login password when someone forgot theirs
        $(document).on('click', '.generate-staff-id-card-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var kind = $(this).data('kind') === 'staff' ? 'staff' : 'teachers';
            var personId = $(this).data('id');
            var personName = $(this).data('name') || 'ID Card';
            if (!personId) return;

            var url = "{{ url('/admin/export-staff-id-card-pdf') }}/" + encodeURIComponent(kind) + "/" + encodeURIComponent(personId);
            var filename = (kind === 'staff' ? 'Staff' : 'Teacher') + '_ID_Card_' + String(personName).replace(/[^A-Za-z0-9_\-]+/g, '_') + '.pdf';

            Swal.fire({
                title: 'Generating ID card…',
                html: 'Please wait while the PDF is prepared for <strong>' + $('<div>').text(personName).html() + '</strong>.',
                allowOutsideClick: false,
                didOpen: function() { Swal.showLoading(); }
            });

            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function(response) {
                    var ct = (response.headers.get('content-type') || '').toLowerCase();
                    if (!response.ok || ct.indexOf('pdf') === -1) {
                        return response.json().catch(function() { return {}; }).then(function(data) {
                            throw new Error((data && data.error) || 'Could not generate ID card PDF.');
                        });
                    }
                    var headerName = response.headers.get('content-disposition') || '';
                    var match = /filename\*?=(?:UTF-8''|")?([^\";]+)/i.exec(headerName);
                    if (match && match[1]) {
                        filename = decodeURIComponent(match[1].replace(/"/g, '').trim());
                    }
                    return response.blob();
                })
                .then(function(blob) {
                    Swal.close();
                    var objectUrl = URL.createObjectURL(blob);
                    var a = document.createElement('a');
                    a.href = objectUrl;
                    a.download = filename;
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                    setTimeout(function() { URL.revokeObjectURL(objectUrl); }, 1500);
                })
                .catch(function(err) {
                    Swal.fire({
                        icon: 'error',
                        title: 'ID card failed',
                        text: err.message || 'Could not generate ID card.',
                        confirmButtonColor: '#940000'
                    });
                });
        });

        $(document).on('click', '.generate-password-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var kind = $(this).data('kind');
            var personId = $(this).data('id');
            var personName = $(this).data('name') || 'user';
            var permission = kind === 'staff' ? 'staff_update' : 'teacher_update';
            $('.actions-dropdown').removeClass('is-open');
            if (!hasPermission(permission)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Access Denied',
                    text: 'You are not allowed to generate a password. You need the ' + permission + ' permission.'
                });
                return false;
            }
            var safeName = $('<div>').text(personName).html();
            Swal.fire({
                title: 'Generate new password?',
                html: 'Password ya <strong>' + safeName + '</strong> itabadilika. Password ya zamani haitaingia tena.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#940000',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Generate'
            }).then(function(result) {
                if (!result.isConfirmed) return;
                $.ajax({
                    url: "{{ route('admin.generate_login_password') }}",
                    type: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        kind: kind,
                        id: personId
                    },
                    success: function(response) {
                        var username = $('<div>').text(response.username || '').html();
                        var password = $('<div>').text(response.password || '').html();
                        var note = $('<div>').text(response.sms_note || '').html();
                        Swal.fire({
                            icon: 'success',
                            title: 'Password mpya',
                            html: '<div style="text-align:left;font-size:14px;">' +
                                '<div style="margin-bottom:8px;"><span style="color:#666;">Username</span><br><strong>' + username + '</strong></div>' +
                                '<div style="margin-bottom:8px;"><span style="color:#666;">Password</span><br><strong style="font-size:18px;letter-spacing:1px;color:#940000;">' + password + '</strong></div>' +
                                '<div style="color:#666;">' + note + '</div></div>',
                            confirmButtonColor: '#940000',
                            confirmButtonText: 'Copy password',
                            showCancelButton: true,
                            cancelButtonText: 'Close'
                        }).then(function(copyResult) {
                            if (copyResult.isConfirmed && navigator.clipboard && response.password) {
                                navigator.clipboard.writeText(response.password);
                            }
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Imeshindikana',
                            text: (xhr.responseJSON && (xhr.responseJSON.error || xhr.responseJSON.message)) || 'Password haikutengenezwa.'
                        });
                    }
                });
            });
        });

        // Delete Teacher
        $(document).on('click', '.delete-teacher-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (!hasPermission('teacher_delete')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Access Denied',
                    text: 'You are not allowed to perform this action. You need the teacher_delete permission.'
                });
                return false;
            }
            var teacherId = $(this).data('teacher-id');
            var teacherName = $(this).data('teacher-name') || 'this teacher';
            $('.actions-dropdown').removeClass('is-open');

            Swal.fire({
                title: 'Delete Teacher?',
                html: 'Are you sure you want to delete <strong>' + $('<div>').text(teacherName).html() + '</strong>?<br><br><small class="text-muted">This will also remove their login account. Related class/subject assignments will be cleared where possible.</small>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete'
            }).then(function(result) {
                if (!result.isConfirmed) return;
                $.ajax({
                    url: "{{ route('delete_teacher', ':id') }}".replace(':id', teacherId),
                    type: 'DELETE',
                    data: { _token: $('input[name="_token"]').first().val() || '{{ csrf_token() }}' },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.success || 'Teacher deleted successfully.'
                        }).then(function() {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: (xhr.responseJSON && xhr.responseJSON.error) || 'Failed to delete teacher.'
                        });
                    }
                });
            });
            return false;
        });

        // Handle Edit Teacher Button Click
        $(document).on('click', '.edit-teacher-btn', function(e) {
            e.preventDefault();
            if (!hasPermission('teacher_update')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Access Denied',
                    text: 'You are not allowed to perform this action. You need the teacher_update permission.'
                });
                return false;
            }
            var teacherId = $(this).data('teacher-id');

            // Show loading state
            if (typeof bootstrap !== 'undefined' && editTeacherModal) {
                editTeacherModal.show();
            } else {
                $('#editTeacherModal').modal('show');
            }

            // Fetch teacher data
            $.ajax({
                url: "{{ route('get_teacher', ':id') }}".replace(':id', teacherId),
                type: "GET",
                success: function(response) {
                    var teacher = response.teacher;

                    // Populate form fields
                    $('#edit_teacher_id').val(teacher.id);
                    $('#edit_first_name').val(teacher.first_name);
                    $('#edit_middle_name').val(teacher.middle_name || '');
                    $('#edit_last_name').val(teacher.last_name);
                    $('#edit_gender').val(teacher.gender);
                    $('#edit_email').val(teacher.email);
                    $('#edit_phone_number').val(teacher.phone_number);
                    $('#edit_national_id').val(teacher.national_id);
                    $('#edit_employee_number').val(teacher.employee_number);
                    $('#edit_tsc_number').val(teacher.tsc_number || '');
                    $('#edit_establishment_rank').val(teacher.establishment_rank || '');
                    $('#edit_salary_scale').val(teacher.salary_scale || '');
                    $('#edit_qualification').val(teacher.qualification || '');
                    $('#edit_specialization').val(teacher.specialization || '');
                    $('#edit_subjects_teaching').val(teacher.subjects_teaching || '');
                    $('#edit_date_of_birth').val(teacher.date_of_birth || '');
                    $('#edit_date_hired').val(teacher.date_hired || '');
                    $('#edit_date_confirmed').val(teacher.date_confirmed || '');
                    $('#edit_date_current_rank').val(teacher.date_current_rank || '');
                    $('#edit_date_of_retirement').val(teacher.date_of_retirement || '');
                    $('#edit_position').val(teacher.position || '');
                    $('#edit_work_station').val(teacher.work_station || '');
                    $('#edit_status').val(teacher.status || 'Active');
                    $('#edit_address').val(teacher.address || '');
                    $('#edit_bank_account_number').val(teacher.bank_account_number || '');
                    refreshTangeAutoFields('#editTeacherForm');

                    // Reset phone validation
                    $('#edit_phone_number').removeClass('is-invalid is-valid');
                    $('#edit_phone_error').hide();
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to load teacher data. Please try again.'
                    });
                    if (typeof bootstrap !== 'undefined' && editTeacherModal) {
                        editTeacherModal.hide();
                    } else {
                        $('#editTeacherModal').modal('hide');
                    }
                }
            });
        });

        // Handle Send to Fingerprint Device Button Click
        $(document).on('click', '.send-to-fingerprint-btn', function(e) {
            e.preventDefault();
            var teacherId = $(this).data('teacher-id');
            var teacherName = $(this).data('teacher-name');
            var $btn = $(this);
            var originalHtml = $btn.html();

            promptSendToFingerprintDevice('Teacher', teacherName, function (deviceId) {
                $btn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Sending...');
                return $.ajax({
                    url: "{{ route('send_teacher_to_fingerprint') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        teacher_id: teacherId,
                        device_id: deviceId
                    }
                }).catch(function (xhr) {
                    var errorMsg = 'Failed to send teacher to fingerprint device.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    Swal.showValidationMessage(errorMsg);
                    $btn.prop('disabled', false).html(originalHtml);
                });
            }).then(function (result) {
                if (!result) {
                    return;
                }
                if (result.isConfirmed && result.value) {
                    var response = result.value;
                    if (response.success) {
                        var deviceInfo = response.device_label ? '<br><small class="text-muted">Device: <strong>' + response.device_label + '</strong></small>' : '';
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            html: 'Teacher <strong>' + teacherName + '</strong> has been successfully sent to the fingerprint device.<br><br><small class="text-muted">Fingerprint ID: <strong>' + (response.fingerprint_id || 'N/A') + '</strong></small>' + deviceInfo,
                            confirmButtonText: 'OK'
                        }).then(function () {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Partial Success',
                            html: response.message || 'Teacher was processed but there may have been issues with the fingerprint device.',
                            confirmButtonText: 'OK'
                        });
                        $btn.prop('disabled', false).html(originalHtml);
                    }
                } else {
                    $btn.prop('disabled', false).html(originalHtml);
                }
            });
        });

        function resetAddTeacherPhoneDefault() {
            var $phone = $('#phone_number');
            if (!$phone.length) return;
            var current = ($phone.val() || '').toString().replace(/\D/g, '');
            if (!current || current === '255' || !current.startsWith('255')) {
                $phone.val('255');
            }
            $phone.removeClass('is-invalid is-valid');
            $('#phone_error').hide();
        }

        // Phone Number Validation - Real-time (keep 255 prefix)
        $('#phone_number').on('input', function() {
            var $input = $(this);
            var $errorDiv = $('#phone_error');
            var phoneValue = ($input.val() || '').toString().replace(/\D/g, '');

            if (!phoneValue.startsWith('255')) {
                phoneValue = '255' + phoneValue.replace(/^255*/, '');
            }
            if (phoneValue.length > 12) {
                phoneValue = phoneValue.substring(0, 12);
            }
            $input.val(phoneValue);

            if (phoneValue === '255') {
                $input.removeClass('is-invalid is-valid');
                $errorDiv.hide();
                return;
            }

            if (/^255\d{9}$/.test(phoneValue)) {
                $input.removeClass('is-invalid').addClass('is-valid');
                $errorDiv.hide();
            } else {
                $input.removeClass('is-valid').addClass('is-invalid');
                $errorDiv.text('Enter a valid phone number (255 + 9 digits)').show();
            }
        });

        // Phone Number Validation on Blur
        $('#phone_number').on('blur', function() {
            var $input = $(this);
            var $errorDiv = $('#phone_error');
            var phoneValue = ($input.val() || '').toString().replace(/\D/g, '');
            if (!phoneValue.startsWith('255')) {
                phoneValue = '255';
                $input.val(phoneValue);
            }
            if (phoneValue === '255') {
                $input.removeClass('is-invalid is-valid');
                $errorDiv.hide();
                return;
            }
            if (!/^255\d{9}$/.test(phoneValue)) {
                $input.addClass('is-invalid').removeClass('is-valid');
                $errorDiv.text('Enter a valid phone number (255 + 9 digits)').show();
            }
        });

        // Phone Number Validation for Edit Form - Real-time
        $('#edit_phone_number').on('input', function() {
            var phoneValue = $(this).val();
            var phoneRegex = /^255\d{9}$/;
            var $input = $(this);
            var $errorDiv = $('#edit_phone_error');

            phoneValue = phoneValue.replace(/\D/g, '');
            $(this).val(phoneValue);

            if (phoneValue.length === 0) {
                $input.removeClass('is-invalid is-valid');
                $errorDiv.hide();
                return;
            }

            if (phoneRegex.test(phoneValue)) {
                $input.removeClass('is-invalid');
                $input.addClass('is-valid');
                $errorDiv.hide();
            } else {
                $input.removeClass('is-valid');
                $input.addClass('is-invalid');
                $errorDiv.show();

                if (!phoneValue.startsWith('255')) {
                    $errorDiv.text('Phone number must start with 255');
                } else if (phoneValue.length < 12) {
                    var remaining = 12 - phoneValue.length;
                    $errorDiv.text('Phone number must have 12 digits. Add ' + remaining + ' more digit(s).');
                } else if (phoneValue.length > 12) {
                    $errorDiv.text('Phone number cannot exceed 12 digits');
                } else {
                    $errorDiv.text('Phone number must have 12 digits: start with 255 followed by 9 digits');
                }
            }
        });

        // Phone Number Validation for Edit Form on Blur
        $('#edit_phone_number').on('blur', function() {
            var phoneValue = $(this).val();
            var phoneRegex = /^255\d{9}$/;
            var $input = $(this);
            var $errorDiv = $('#edit_phone_error');

            if (phoneValue.length > 0 && !phoneRegex.test(phoneValue)) {
                $input.addClass('is-invalid');
                $errorDiv.show();
                if (!phoneValue.startsWith('255')) {
                    $errorDiv.text('Phone number must start with 255');
                } else if (phoneValue.length !== 12) {
                    $errorDiv.text('Phone number must have exactly 12 digits (255 + 9 digits)');
                }
            }
        });

        // Handle Change Role Button Click
        $(document).on('click', '.change-role-btn', function(e) {
            e.preventDefault();
            if (!hasPermission('teacher_update')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Access Denied',
                    text: 'You are not allowed to perform this action. You need the teacher_update permission.'
                });
                return false;
            }
            var roleUserId = $(this).data('role-user-id');
            var roleId = $(this).data('role-id');
            var roleName = $(this).data('role-name');
            var currentTeacherId = $(this).data('current-teacher-id');
            var currentTeacherName = $(this).data('current-teacher-name');

            // Populate form
            $('#change_role_user_id').val(roleUserId);
            $('#change_role_id').val(roleId);
            $('#change_current_role_name').text(roleName);
            $('#change_current_teacher_name').text(currentTeacherName);
            $('#change_new_teacher_select').val('');

            // Remove current teacher from dropdown options
            $('#change_new_teacher_select option').show();
            $('#change_new_teacher_select option[value="' + currentTeacherId + '"]').hide();

            // Show modal
            if (typeof bootstrap !== 'undefined' && changeRoleModal) {
                changeRoleModal.show();
            } else {
                $('#changeRoleModal').modal('show');
            }
        });

        // Handle Change Role Form Submission
        $(document).on('submit', '#changeRoleForm', function(e) {
            e.preventDefault();

            var formData = {
                role_user_id: $('#change_role_user_id').val(),
                new_teacher_id: $('#change_new_teacher_select').val(),
                _token: $('input[name="_token"]').val()
            };

            var $submitBtn = $(this).find('button[type="submit"]');
            var originalText = $submitBtn.html();
            $submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Changing...');

            $.ajax({
                url: "{{ route('change_teacher_role') }}",
                type: "POST",
                data: formData,
                success: function(response) {
                    if (typeof bootstrap !== 'undefined' && changeRoleModal) {
                        changeRoleModal.hide();
                    } else {
                        $('#changeRoleModal').modal('hide');
                    }

                    $('#changeRoleForm')[0].reset();
                    $submitBtn.prop('disabled', false).html(originalText);

                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.success || 'Role changed successfully!',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(function() {
                        location.reload();
                    });
                },
                error: function(xhr, status, error) {
                    $submitBtn.prop('disabled', false).html(originalText);

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON && xhr.responseJSON.errors ? xhr.responseJSON.errors : {};
                        let errorList = '';
                        if (Object.keys(errors).length > 0) {
                            Object.values(errors).forEach(err => {
                                if (Array.isArray(err)) {
                                    errorList += err[0] + '\n';
                                } else {
                                    errorList += err + '\n';
                                }
                            });
                        } else {
                            errorList = 'Validation failed. Please check your input.';
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            text: errorList
                        });
                    } else {
                        let errorMsg = xhr.responseJSON && xhr.responseJSON.error
                            ? xhr.responseJSON.error
                            : (xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Something went wrong. Please try again.');
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMsg
                        });
                    }
                }
            });
        });

        // Handle Remove Role Button Click
        $(document).on('click', '.remove-role-btn', function(e) {
            e.preventDefault();
            if (!hasPermission('teacher_update')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Access Denied',
                    text: 'You are not allowed to perform this action. You need the teacher_update permission.'
                });
                return false;
            }
            var roleUserId = $(this).data('role-user-id');
            var roleId = $(this).data('role-id');
            var roleName = $(this).data('role-name');
            var teacherId = $(this).data('teacher-id');
            var teacherName = $(this).data('teacher-name');

            Swal.fire({
                title: 'Remove Role?',
                html: 'Are you sure you want to remove the role <strong>"' + roleName + '"</strong> from <strong>' + teacherName + '</strong>?<br><br><small class="text-muted">This will unassign the role from the teacher. The role itself will not be deleted.</small>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: '<i class="bi bi-x-circle"></i> Yes, Remove',
                cancelButtonText: '<i class="bi bi-x-circle"></i> Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Removing...',
                        text: 'Please wait while we remove the role.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Remove role via AJAX
                    $.ajax({
                        url: "{{ route('remove_teacher_role', ':id') }}".replace(':id', roleUserId),
                        type: "DELETE",
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Removed!',
                                text: response.success || 'Role removed successfully!',
                                timer: 3000,
                                showConfirmButton: true
                            }).then(function() {
                                location.reload();
                            });
                        },
                        error: function(xhr) {
                            var errorMessage = 'An error occurred while removing the role.';
                            if (xhr.responseJSON && xhr.responseJSON.error) {
                                errorMessage = xhr.responseJSON.error;
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: errorMessage
                            });
                        }
                    });
                }
            });
        });

        // Handle Assign Role Form Submission
        $(document).on('submit', '#assignRoleForm', function(e) {
            e.preventDefault();
            if (!hasPermission('teacher_update')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Access Denied',
                    text: 'You are not allowed to perform this action. You need the teacher_update permission.'
                });
                return false;
            }

            var formData = {
                teacher_id: $('#teacher_select').val(),
                role_id: $('#role_select').val(),
                _token: $('input[name="_token"]').val()
            };

            var $submitBtn = $(this).find('button[type="submit"]');
            var originalText = $submitBtn.html();
            $submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Assigning...');

            $.ajax({
                url: "{{ route('save_teacher_role') }}",
                type: "POST",
                data: formData,
                success: function(response) {
                    $('#assignRoleForm')[0].reset();
                    $submitBtn.prop('disabled', false).html(originalText);

                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.success || 'Role assigned successfully!',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(function() {
                        location.reload();
                    });
                },
                error: function(xhr, status, error) {
                    $submitBtn.prop('disabled', false).html(originalText);

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON && xhr.responseJSON.errors ? xhr.responseJSON.errors : {};
                        let errorList = '';
                        if (Object.keys(errors).length > 0) {
                            Object.values(errors).forEach(err => {
                                if (Array.isArray(err)) {
                                    errorList += err[0] + '\n';
                                } else {
                                    errorList += err + '\n';
                                }
                            });
                        } else {
                            errorList = 'Validation failed. Please check your input.';
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            text: errorList
                        });
                    } else {
                        let errorMsg = xhr.responseJSON && xhr.responseJSON.error
                            ? xhr.responseJSON.error
                            : (xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Something went wrong. Please try again.');
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMsg
                        });
                    }
                }
            });
        });

        // Add New Teacher — step wizard
        var teacherWizardStep = 1;
        var teacherWizardTotal = 4;

        function teacherWizardFieldValue(name) {
            var $form = $('#teacherForm');
            var $radios = $form.find('[name="' + name + '"][type="radio"]');
            if ($radios.length) {
                return ($radios.filter(':checked').val() || '').toString().trim();
            }
            var $el = $form.find('[name="' + name + '"]').first();
            if (!$el.length) return '';
            if ($el.is(':file')) {
                return ($el[0].files && $el[0].files[0]) ? $el[0].files[0].name : '';
            }
            return ($el.val() || '').toString().trim();
        }

        function fillTeacherWizardReview() {
            var empMode = teacherWizardFieldValue('employee_number_mode') || 'auto';
            var empNo = teacherWizardFieldValue('employee_number');
            var rows = [
                ['First Name', teacherWizardFieldValue('first_name')],
                ['Middle Name', teacherWizardFieldValue('middle_name')],
                ['Last Name', teacherWizardFieldValue('last_name')],
                ['Sex', teacherWizardFieldValue('gender')],
                ['National ID', teacherWizardFieldValue('national_id')],
                ['Status', teacherWizardFieldValue('status') || 'Active'],
                ['Email', teacherWizardFieldValue('email')],
                ['Phone Number', teacherWizardFieldValue('phone_number')],
                ['Bank Account', teacherWizardFieldValue('bank_account_number')],
                ['Teacher Image', teacherWizardFieldValue('image') || 'Not selected'],
                ['Employee No Mode', empMode === 'custom' ? 'Custom' : 'Auto (unique)'],
                ['Employee / Check No', empMode === 'custom' ? (empNo || '—') : 'Will be generated'],
                ['TSC Number', teacherWizardFieldValue('tsc_number')],
                ['Establishment Rank', teacherWizardFieldValue('establishment_rank')],
                ['Salary Scale', teacherWizardFieldValue('salary_scale')],
                ['Position', teacherWizardFieldValue('position')],
                ['Work Station', teacherWizardFieldValue('work_station')],
                ['Date of Birth', teacherWizardFieldValue('date_of_birth')],
                ['Age', ($('#age_display').val() || '').toString().trim()],
                ['Date of Employment', teacherWizardFieldValue('date_hired')],
                ['Date of Confirmation', teacherWizardFieldValue('date_confirmed')],
                ['Date of Current Rank', teacherWizardFieldValue('date_current_rank')],
                ['Date of Retirement', teacherWizardFieldValue('date_of_retirement')],
                ['Highest Education', teacherWizardFieldValue('qualification')],
                ['Subjects Studied', teacherWizardFieldValue('specialization')],
                ['Subjects Teaching', teacherWizardFieldValue('subjects_teaching')],
                ['Place of Residence', teacherWizardFieldValue('address')]
            ];
            var html = '';
            rows.forEach(function (row) {
                html += '<div class="sx-review-item">' +
                    '<span class="sx-review-label">' + row[0] + '</span>' +
                    '<span class="sx-review-value">' + (row[1] ? $('<div>').text(row[1]).html() : '—') + '</span>' +
                    '</div>';
            });
            $('#teacherWizardReview').html(html);
        }

        function goToTeacherWizardStep(step) {
            teacherWizardStep = Math.max(1, Math.min(teacherWizardTotal, parseInt(step, 10) || 1));
            $('#teacherForm').attr('data-wizard-step', teacherWizardStep);
            $('#teacherForm .sx-wizard-pane').removeClass('is-active');
            $('#teacherForm .sx-wizard-pane[data-wizard-pane="' + teacherWizardStep + '"]').addClass('is-active');
            $('#teacherForm .sx-wizard-step').each(function () {
                var n = parseInt($(this).data('step-indicator'), 10);
                $(this).toggleClass('is-active', n === teacherWizardStep);
                $(this).toggleClass('is-done', n < teacherWizardStep);
            });
            $('#teacherWizardPrev').toggle(teacherWizardStep > 1);
            $('#teacherWizardNext').toggle(teacherWizardStep < teacherWizardTotal);
            $('#teacherWizardSubmit').toggle(teacherWizardStep === teacherWizardTotal);
            if (teacherWizardStep === teacherWizardTotal) {
                fillTeacherWizardReview();
            }
            if (teacherWizardStep === 1) {
                resetAddTeacherPhoneDefault();
            }
        }

        function validateTeacherWizardStep(step) {
            var $pane = $('#teacherForm .sx-wizard-pane[data-wizard-pane="' + step + '"]');
            var valid = true;
            var $firstInvalid = null;

            $pane.find('input, select, textarea').each(function () {
                var el = this;
                if (el.disabled || el.type === 'hidden' || el.type === 'radio') {
                    return;
                }
                if (typeof el.setCustomValidity === 'function') {
                    el.setCustomValidity('');
                }
                if (!el.checkValidity()) {
                    valid = false;
                    if (!$firstInvalid) $firstInvalid = $(el);
                }
            });

            if (step === 2) {
                var $phone = $('#phone_number');
                var phone = ($phone.val() || '').toString().trim();
                if (!/^255\d{9}$/.test(phone)) {
                    $phone.addClass('is-invalid').removeClass('is-valid');
                    $('#phone_error').show();
                    valid = false;
                    if (!$firstInvalid) $firstInvalid = $phone;
                }
            }

            if (step === 3) {
                var empMode = $('#teacherForm input[name="employee_number_mode"]:checked').val() || 'auto';
                var $emp = $('#employee_number');
                if (empMode === 'custom' && !($emp.val() || '').toString().trim()) {
                    if ($emp[0] && typeof $emp[0].setCustomValidity === 'function') {
                        $emp[0].setCustomValidity('Employee / Check number is required for custom mode.');
                    }
                    valid = false;
                    if (!$firstInvalid) $firstInvalid = $emp;
                }
            }

            if (!valid && $firstInvalid && $firstInvalid.length) {
                try {
                    $firstInvalid[0].reportValidity();
                } catch (err) {
                    $firstInvalid.focus();
                }
            }
            return valid;
        }

        $(document).on('click', '#teacherWizardNext', function () {
            if (!validateTeacherWizardStep(teacherWizardStep)) {
                return;
            }
            goToTeacherWizardStep(teacherWizardStep + 1);
        });

        $(document).on('click', '#teacherWizardPrev', function () {
            goToTeacherWizardStep(teacherWizardStep - 1);
        });

        // Handle Teacher Form Submission
        $(document).on('submit', '#teacherForm', function(e) {
            e.preventDefault();
            if (!hasPermission('teacher_create')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Access Denied',
                    text: 'You are not allowed to perform this action. You need the teacher_create permission.'
                });
                return false;
            }
            e.stopPropagation();

            if (teacherWizardStep !== teacherWizardTotal) {
                goToTeacherWizardStep(teacherWizardTotal);
                return false;
            }
            for (var s = 1; s <= 3; s++) {
                if (!validateTeacherWizardStep(s)) {
                    goToTeacherWizardStep(s);
                    return false;
                }
            }

            let formData = new FormData(this);
            var empMode = $('#teacherForm input[name="employee_number_mode"]:checked').val() || 'auto';
            formData.set('employee_number_mode', empMode);
            if (empMode === 'auto') {
                formData.delete('employee_number');
            }

            var $form = $(this);
            var $submitBtn = $form.find('button[type="submit"]');
            var originalText = $submitBtn.html();
            var $wizardBtns = $form.find('#teacherWizardCancel, #teacherWizardPrev, #teacherWizardNext, #teacherWizardSubmit');
            $wizardBtns.prop('disabled', true);
            $submitBtn.html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Saving...');

            Swal.fire({
                title: 'Saving teacher...',
                html: '<div class="text-center py-2">' +
                      '<div class="spinner-border text-danger mb-3" role="status" style="width:2.4rem;height:2.4rem;color:#940000!important;border-color:#940000;border-right-color:transparent;"></div>' +
                      '<p class="mb-0 text-muted">Please wait while we register this teacher.</p>' +
                      '</div>',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: function () {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "{{ route('save_teachers') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $('#teacherForm')[0].reset();
                    resetAddTeacherPhoneDefault();
                    if (typeof syncAddFormEmpNoMode === 'function') syncAddFormEmpNoMode();
                    goToTeacherWizardStep(1);
                    $wizardBtns.prop('disabled', false);
                    $submitBtn.html(originalText);

                    var smsInfoHtml = '';
                    if (typeof response.sms_success !== 'undefined') {
                        if (response.sms_success) {
                            smsInfoHtml = '<p class="mb-0 text-success"><small>Credentials SMS: Sent</small></p>';
                        } else {
                            smsInfoHtml = '<p class="mb-0 text-danger"><small>Credentials SMS: Failed' + (response.sms_message ? (': ' + response.sms_message) : '') + '</small></p>';
                        }
                    }

                    Swal.fire({
                        title: 'Teacher Registered Successfully!',
                        html: '<div class="text-center">' +
                              '<p class="mb-2">Username (Employee No): <strong>' + (response.employee_number || response.username || 'N/A') + '</strong></p>' +
                              '<p class="mb-2 small text-muted">Password: LastName + staff</p>' +
                              '<p class="mb-0">Fingerprint ID: <strong style="font-size: 1.2rem; color: #940000;">' + (response.fingerprint_id || 'N/A') + '</strong></p>' +
                              '<p class="mb-0 mt-2 text-muted"><small>Tumia <strong>Send to Fingerprint</strong> ukiwa tayari kusajili kwenye device.</small></p>' +
                              smsInfoHtml +
                              '</div>',
                        icon: 'success',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#940000',
                        width: '500px'
                    }).then(function() {
                        location.reload();
                    });
                },
                error: function(xhr, status, error) {
                    Swal.close();
                    $wizardBtns.prop('disabled', false);
                    $submitBtn.html(originalText);

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON && xhr.responseJSON.errors ? xhr.responseJSON.errors : {};
                        let errorList = '';
                        if (Object.keys(errors).length > 0) {
                            Object.values(errors).forEach(err => {
                                if (Array.isArray(err)) {
                                    errorList += err[0] + '\n';
                                } else {
                                    errorList += err + '\n';
                                }
                            });
                        } else {
                            errorList = 'Validation failed. Please check your input.';
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            text: errorList
                        });
                    } else if (xhr.status === 500) {
                        let errorMsg = xhr.responseJSON && xhr.responseJSON.error
                            ? xhr.responseJSON.error
                            : 'Server error occurred. Please check console for details.';
                        Swal.fire({
                            icon: 'error',
                            title: 'Server Error',
                            text: errorMsg
                        });
                    } else if (xhr.status === 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Network Error',
                            text: 'Unable to connect to server. Please check your internet connection.'
                        });
                    } else {
                        let errorMsg = xhr.responseJSON && xhr.responseJSON.error
                            ? xhr.responseJSON.error
                            : (xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Something went wrong. Please try again.');
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMsg
                        });
                    }
                }
            });

            return false;
        });

        // Handle Edit Teacher Form Submission
        $(document).on('submit', '#editTeacherForm', function(e) {
            e.preventDefault();
            if (!hasPermission('teacher_update')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Access Denied',
                    text: 'You are not allowed to perform this action. You need the teacher_update permission.'
                });
                return false;
            }
            e.stopPropagation();

            let formData = new FormData(this);

            var $submitBtn = $(this).find('button[type="submit"]');
            var originalText = $submitBtn.html();
            $submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Updating...');

            $.ajax({
                url: "{{ route('update_teacher') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (typeof bootstrap !== 'undefined' && editTeacherModal) {
                        editTeacherModal.hide();
                    } else {
                        $('#editTeacherModal').modal('hide');
                    }

                    $('#editTeacherForm')[0].reset();
                    $submitBtn.prop('disabled', false).html(originalText);

                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.success || 'Teacher updated successfully!',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(function() {
                        location.reload();
                    });
                },
                error: function(xhr, status, error) {
                    $submitBtn.prop('disabled', false).html(originalText);

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON && xhr.responseJSON.errors ? xhr.responseJSON.errors : {};
                        let errorList = '';
                        if (Object.keys(errors).length > 0) {
                            Object.values(errors).forEach(err => {
                                if (Array.isArray(err)) {
                                    errorList += err[0] + '\n';
                                } else {
                                    errorList += err + '\n';
                                }
                            });
                        } else {
                            errorList = 'Validation failed. Please check your input.';
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            text: errorList
                        });
                    } else if (xhr.status === 500) {
                        let errorMsg = xhr.responseJSON && xhr.responseJSON.error
                            ? xhr.responseJSON.error
                            : 'Server error occurred. Please check console for details.';
                        Swal.fire({
                            icon: 'error',
                            title: 'Server Error',
                            text: errorMsg
                        });
                    } else if (xhr.status === 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Network Error',
                            text: 'Unable to connect to server. Please check your internet connection.'
                        });
                    } else {
                        let errorMsg = xhr.responseJSON && xhr.responseJSON.error
                            ? xhr.responseJSON.error
                            : (xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Something went wrong. Please try again.');
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMsg
                        });
                    }
                }
            });

            return false;
        });

        // Reset forms when modals are closed
        if (document.getElementById('editTeacherModal')) {
            document.getElementById('editTeacherModal').addEventListener('hidden.bs.modal', function() {
                $('#editTeacherForm')[0].reset();
                $('#edit_phone_number').removeClass('is-invalid is-valid');
                $('#edit_phone_error').hide();
            });
        }

        if (document.getElementById('changeRoleModal')) {
            document.getElementById('changeRoleModal').addEventListener('hidden.bs.modal', function() {
                $('#changeRoleForm')[0].reset();
                // Show all options again
                $('#change_new_teacher_select option').show();
            });
        }

        // Handle Add Role Button Click
        $(document).on('click', '#addRoleBtn', function(e) {
            e.preventDefault();
            if (!hasPermission('create_roles')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Access Denied',
                    text: 'You are not allowed to perform this action. You need the create_roles permission.'
                });
                return false;
            }
            if (typeof bootstrap !== 'undefined' && addRoleModal) {
                addRoleModal.show();
            } else if ($('#addRoleModal').length) {
                $('#addRoleModal').modal('show');
            }
            return false;
        });

        // Handle Add Permission Button Click
        $(document).on('click', '#addPermissionBtn', function(e) {
            e.preventDefault();
            if (!hasPermission('create_permission')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Access Denied',
                    text: 'You are not allowed to perform this action. You need the create_permission permission.'
                });
                return false;
            }
            if (typeof bootstrap !== 'undefined' && addPermissionModal) {
                addPermissionModal.show();
            } else if ($('#addPermissionModal').length) {
                $('#addPermissionModal').modal('show');
            }
            return false;
        });

        // Handle Add Role Form Submission
        $(document).on('submit', '#addRoleForm', function(e) {
            e.preventDefault();
            if (!hasPermission('create_roles')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Access Denied',
                    text: 'You are not allowed to perform this action. You need the create_roles permission.'
                });
                return false;
            }

            var roleName = $('input[name="role_name"]', '#addRoleForm').val().trim();
            if (!roleName) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Please enter a role name.'
                });
                return;
            }

            var formData = {
                role_name: roleName,
                permissions: [],
                _token: $('input[name="_token"]', '#addRoleForm').val()
            };

            // Collect selected permissions (now using permission names, not IDs)
            $('input[name="permissions[]"]:checked', '#addRoleForm').each(function() {
                formData.permissions.push($(this).val());
            });

            // Validate at least one permission is selected
            if (formData.permissions.length === 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Please select at least one permission for this role. Example: For "Academic" role, you can select permissions like add_subject, approve_exams, approve_results'
                });
                return;
            }

            var $submitBtn = $(this).find('button[type="submit"]');
            var originalText = $submitBtn.html();
            $submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Creating...');

            $.ajax({
                url: "{{ route('create_role') }}",
                type: "POST",
                data: formData,
                success: function(response) {
                    if (typeof bootstrap !== 'undefined' && addRoleModal) {
                        addRoleModal.hide();
                    } else {
                        $('#addRoleModal').modal('hide');
                    }
                    $('#addRoleForm')[0].reset();
                    $('.permission-checkbox').prop('checked', false);
                    $('#selectAllPermissions').html('<i class="bi bi-check-all"></i> Select All');
                    $submitBtn.prop('disabled', false).html(originalText);

                    var message = response.success || 'Role created successfully!';
                    if (response.permissions && response.permissions.length > 0) {
                        message += '\n\nPermissions assigned:\n' + response.permissions.join(', ');
                    }

                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: message,
                        timer: 4000,
                        showConfirmButton: true
                    }).then(function() {
                        location.reload();
                    });
                },
                error: function(xhr) {
                    $submitBtn.prop('disabled', false).html(originalText);

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON && xhr.responseJSON.errors ? xhr.responseJSON.errors : {};
                        let errorList = '';
                        if (Object.keys(errors).length > 0) {
                            Object.values(errors).forEach(err => {
                                if (Array.isArray(err)) {
                                    errorList += err[0] + '\n';
                                } else {
                                    errorList += err + '\n';
                                }
                            });
                        } else {
                            errorList = 'Validation failed. Please check your input.';
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            text: errorList
                        });
                    } else {
                        let errorMsg = xhr.responseJSON && xhr.responseJSON.error
                            ? xhr.responseJSON.error
                            : 'Something went wrong. Please try again.';
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMsg
                        });
                    }
                }
            });
        });

        // Quick Add Default Permissions
        $(document).on('click', '#quickAddPermissions', function(e) {
            e.preventDefault();
            var defaultPermissions = [
                // Timetable Management
                'create_timetable_category',
                'edit_timetable_category',
                'delete_timetable_category',
                'show_timetable_category',
                'approve_timetable_category',
                'create_timetable',
                'edit_timetable',
                'show_timetable',
                'view_all_timetable',
                'review_timetable',
                'approval_timetable',
                // Class Management
                'create_class_category',
                'edit_class_category',
                'delete_class_category',
                'show_class_category',
                'view_all_class_category',
                'approval_class_category',
                'create_class',
                'edit_class',
                'delete_class',
                'show_class',
                'view_all_class',
                'review_class',
                'approval_class',
                // Examination Management
                'create_examination',
                'edit_exam',
                'delete_exam',
                'view_exam_details',
                'approve_exam',
                'reject_exam',
                'view_exam_papers',
                'approve_exam_paper',
                'reject_exam_paper',
                'toggle_enter_result',
                'toggle_publish_result',
                'toggle_upload_paper',
                'view_exam_results',
                'update_results_status',
                // Subject Management
                'create_subject',
                'edit_subject',
                'update_subject',
                'delete_subject',
                'activate_subject',
                'approve_created_subject',
                'view_class_subjects',
                'create_class_subject',
                'update_class_subject',
                'delete_class_subject',
                'activate_class_subject',
                // Manage Teachers
                'teacher_create',
                'teacher_delete',
                'teacher_update',
                'teacher_read_only',
                // Other
                'register_parents',
                'register_students',
                // New Categories
                'printing_unit_create', 'printing_unit_update', 'printing_unit_delete', 'printing_unit_read_only',
                'watchman_create', 'watchman_update', 'watchman_delete', 'watchman_read_only',
                'school_visitors_create', 'school_visitors_update', 'school_visitors_delete', 'school_visitors_read_only',
                'scheme_of_work_create', 'scheme_of_work_update', 'scheme_of_work_delete', 'scheme_of_work_read_only',
                'lesson_plans_create', 'lesson_plans_update', 'lesson_plans_delete', 'lesson_plans_read_only',
                'academic_years_create', 'academic_years_update', 'academic_years_delete', 'academic_years_read_only'
            ];
            $('#bulkPermissionsText').val(defaultPermissions.join('\n'));
        });

        // Handle Add Permission Form Submission
        $(document).on('submit', '#addPermissionForm', function(e) {
            e.preventDefault();
            if (!hasPermission('create_permission')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Access Denied',
                    text: 'You are not allowed to perform this action. You need the create_permission permission.'
                });
                return false;
            }

            // Check which tab is active
            var activeTab = $('#permissionTabs .nav-link.active').attr('id');
            var formData = {
                _token: $('input[name="_token"]', '#addPermissionForm').val()
            };

            // Handle single permission
            if (activeTab === 'single-tab') {
                var permissionName = $('#singlePermissionName').val().trim();
                if (!permissionName) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        text: 'Please enter a permission name.'
                    });
                    return;
                }
                formData.name = permissionName;
            }
            // Handle bulk permissions
            else if (activeTab === 'bulk-tab') {
                var permissionsText = $('#bulkPermissionsText').val().trim();
                if (!permissionsText) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        text: 'Please enter at least one permission.'
                    });
                    return;
                }

                // Split by newline and filter empty lines
                var permissions = permissionsText.split('\n')
                    .map(function(p) { return p.trim(); })
                    .filter(function(p) { return p.length > 0; });

                if (permissions.length === 0) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        text: 'Please enter at least one valid permission.'
                    });
                    return;
                }

                formData.permissions = permissions;
            }

            var $submitBtn = $(this).find('button[type="submit"]');
            var originalText = $submitBtn.html();
            $submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Creating...');

            $.ajax({
                url: "{{ route('create_permission') }}",
                type: "POST",
                data: formData,
                success: function(response) {
                    if (typeof bootstrap !== 'undefined' && addPermissionModal) {
                        addPermissionModal.hide();
                    } else {
                        $('#addPermissionModal').modal('hide');
                    }
                    $('#addPermissionForm')[0].reset();
                    $submitBtn.prop('disabled', false).html(originalText);

                    var message = response.success || 'Permission(s) created successfully!';
                    if (response.skipped && response.skipped.length > 0) {
                        message += '\n\nSkipped (already exist): ' + response.skipped.join(', ');
                    }

                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: message,
                        timer: 3000,
                        showConfirmButton: true
                    }).then(function() {
                        location.reload();
                    });
                },
                error: function(xhr) {
                    $submitBtn.prop('disabled', false).html(originalText);

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON && xhr.responseJSON.errors ? xhr.responseJSON.errors : {};
                        let errorList = '';
                        if (Object.keys(errors).length > 0) {
                            Object.values(errors).forEach(err => {
                                if (Array.isArray(err)) {
                                    errorList += err[0] + '\n';
                                } else {
                                    errorList += err + '\n';
                                }
                            });
                        } else {
                            errorList = 'Validation failed. Please check your input.';
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            text: errorList
                        });
                    } else {
                        let errorMsg = xhr.responseJSON && xhr.responseJSON.error
                            ? xhr.responseJSON.error
                            : 'Something went wrong. Please try again.';
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMsg
                        });
                    }
                }
            });
        });

        // Handle Edit Role Name Button Click
        $(document).on('click', '.edit-role-name-btn', function(e) {
            e.preventDefault();
            if (!hasPermission('update_role')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Access Denied',
                    text: 'You are not allowed to perform this action. You need the update_role permission.'
                });
                return false;
            }
            var roleId = $(this).data('role-id');
            var roleName = $(this).data('role-name');

            $('#edit_role_name_id').val(roleId);
            $('#edit_role_name_input').val(roleName);

            if (typeof bootstrap !== 'undefined' && editRoleNameModal) {
                editRoleNameModal.show();
            } else if ($('#editRoleNameModal').length) {
                $('#editRoleNameModal').modal('show');
            }
        });

        // Handle Edit Role Name Form Submission
        $(document).on('submit', '#editRoleNameForm', function(e) {
            e.preventDefault();
            if (!hasPermission('update_role')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Access Denied',
                    text: 'You are not allowed to perform this action. You need the update_role permission.'
                });
                return false;
            }

            var formData = {
                role_id: $('#edit_role_name_id').val(),
                role_name: $('#edit_role_name_input').val().trim(),
                _token: $('input[name="_token"]', '#editRoleNameForm').val()
            };

            if (!formData.role_name) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Please enter a role name.'
                });
                return;
            }

            var $submitBtn = $(this).find('button[type="submit"]');
            var originalText = $submitBtn.html();
            $submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Updating...');

            $.ajax({
                url: "{{ route('update_role') }}",
                type: "POST",
                data: formData,
                success: function(response) {
                    if (typeof bootstrap !== 'undefined' && editRoleNameModal) {
                        editRoleNameModal.hide();
                    } else {
                        $('#editRoleNameModal').modal('hide');
                    }
                    $submitBtn.prop('disabled', false).html(originalText);

                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.success || 'Role name updated successfully!',
                        timer: 3000,
                        showConfirmButton: true
                    }).then(function() {
                        location.reload();
                    });
                },
                error: function(xhr) {
                    $submitBtn.prop('disabled', false).html(originalText);

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON && xhr.responseJSON.errors ? xhr.responseJSON.errors : {};
                        let errorList = '';
                        if (Object.keys(errors).length > 0) {
                            Object.values(errors).forEach(err => {
                                if (Array.isArray(err)) {
                                    errorList += err[0] + '\n';
                                } else {
                                    errorList += err + '\n';
                                }
                            });
                        } else {
                            errorList = 'Validation failed. Please check your input.';
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            text: errorList
                        });
                    } else {
                        let errorMsg = xhr.responseJSON && xhr.responseJSON.error
                            ? xhr.responseJSON.error
                            : 'Something went wrong. Please try again.';
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMsg
                        });
                    }
                }
            });
        });

        // Handle Delete Role Button Click
        $(document).on('click', '.delete-role-btn', function(e) {
            e.preventDefault();
            if (!hasPermission('delete_role')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Access Denied',
                    text: 'You are not allowed to perform this action. You need the delete_role permission.'
                });
                return false;
            }
            var roleId = $(this).data('role-id');
            var roleName = $(this).data('role-name');

            Swal.fire({
                title: 'Delete Role?',
                html: 'Are you sure you want to delete the role <strong>"' + roleName + '"</strong>?<br><br><small class="text-muted">This action cannot be undone. All permissions associated with this role will also be deleted.</small>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: '<i class="bi bi-trash"></i> Yes, Delete',
                cancelButtonText: '<i class="bi bi-x-circle"></i> Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Deleting...',
                        text: 'Please wait while we delete the role.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Delete role via AJAX
                    $.ajax({
                        url: "{{ route('delete_role', ':id') }}".replace(':id', roleId),
                        type: "DELETE",
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.success || 'Role deleted successfully!',
                                timer: 3000,
                                showConfirmButton: true
                            }).then(function() {
                                location.reload();
                            });
                        },
                        error: function(xhr) {
                            var errorMessage = 'An error occurred while deleting the role.';
                            if (xhr.responseJSON && xhr.responseJSON.error) {
                                errorMessage = xhr.responseJSON.error;
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: errorMessage
                            });
                        }
                    });
                }
            });
        });

        $(document).on('click', '.edit-role-permissions-btn', function(e) {
            e.preventDefault();
            if (!hasPermission('assign_permission')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Access Denied',
                    text: 'You are not allowed to perform this action. You need the assign_permission permission.'
                });
                return false;
            }
            var roleId = $(this).data('role-id');
            var roleName = $(this).data('role-name');

            $('#edit_role_id').val(roleId);
            $('#edit_role_name').val(roleName);
            $('#editPermissionsContainer').html('<div class="text-center"><div class="spinner-border text-primary-custom" role="status"></div></div>');

            if (typeof bootstrap !== 'undefined' && editRolePermissionsModal) {
                editRolePermissionsModal.show();
            } else if ($('#editRolePermissionsModal').length) {
                $('#editRolePermissionsModal').modal('show');
            }

            // Load role with permissions
            $.ajax({
                url: "{{ route('get_role_with_permissions', ':id') }}".replace(':id', roleId),
                type: "GET",
                success: function(response) {
                    if (response.success && response.role) {
                        var role = response.role;

                        // New permission structure: Each category has 4 actions: create, update, delete, read_only
                        var permissionCategories = {
                            'Examination Management': 'examination',
                            'Classes Management': 'classes',
                            'Subject Management': 'subject',
                            'Result Management': 'result',
                            'Student Attendance': 'student_attendance',
                            'Teacher Attendance': 'teacher_attendance',
                            'Student Management': 'student',
                            'Parent Management': 'parent',
                            'Timetable Management': 'timetable',
                            'Fees Management': 'fees',
                            'Accommodation Management': 'accommodation',
                            'Library Management': 'library',
                            'Calendar Management': 'calendar',
                            'Fingerprint Settings': 'fingerprint',
                            'Task Management': 'task',
                            'SMS Information': 'sms',
                            'Topic Analysis': 'subject_analysis',
                            'Teacher Management': 'teacher',
                            'Printing Unit': 'printing_unit',
                            'Watchman': 'watchman',
                            'School Visitors': 'school_visitors',
                            'Scheme of Work': 'scheme_of_work',
                            'Lesson Plans': 'lesson_plans',
                            'Academic Years': 'academic_years',
                            'School Management': 'school',
                            'Sponsor Management': 'sponsor',
                            'Student ID Card': 'student_id_card',
                            'HR Operations': 'hr',
                            'Teacher Duty': 'teacher_duty',
                            'Feedback Management': 'feedback',
                            'Staff Feedback': 'staff_feedback',
                            'Performance Management': 'performance',
                            'Accountant Module': 'accountant',
                            'Goal Management': 'goal',
                            'Departments Management': 'department',
                            'Staff Management': 'staff',
                            'Black Book': 'black_book',
                            'Inventory': 'inventory',
                            'Transport Management': 'transport',
                        };
                        var permissionActions = ['create', 'update', 'delete', 'read_only'];
                        var actionLabels = {
                            'create': 'Create',
                            'update': 'Update',
                            'delete': 'Delete',
                            'read_only': 'Read Only'
                        };

                        var rolePermissionNames = role.permissions ? role.permissions.map(p => p.name) : [];
                        var html = '';
                        var categoryIndex = 0;

                        $.each(permissionCategories, function(categoryName, categoryKey) {
                            categoryIndex++;
                            html += '<div class="mb-4 edit-permission-category-group" data-category-name="' + categoryKey.toLowerCase() + '">';
                            html += '<div class="d-flex justify-content-between align-items-center mb-3">';
                            html += '<h6 class="text-primary-custom fw-bold mb-0">';
                            html += '<i class="bi bi-folder-fill"></i> ' + categoryIndex + '. ' + categoryName;
                            html += '</h6>';
                            html += '<button type="button" class="btn btn-sm btn-outline-primary edit-category-select-all" data-category="' + categoryIndex + '">';
                            html += '<i class="bi bi-check-square"></i> Select All';
                            html += '</button>';
                            html += '</div>';
                            html += '<div class="row ms-4">';

                            $.each(permissionActions, function(index, action) {
                                var permissionName = categoryKey + '_' + action;
                                // Legacy attendance_* counts for both student + teacher attendance checkboxes
                                var isChecked = rolePermissionNames.includes(permissionName)
                                    || ((categoryKey === 'student_attendance' || categoryKey === 'teacher_attendance')
                                        && rolePermissionNames.includes('attendance_' + action))
                                    ? 'checked' : '';
                                var permId = btoa(permissionName).replace(/[^a-zA-Z0-9]/g, '');
                                html += '<div class="col-md-6 col-lg-3 mb-2">';
                                html += '<div class="form-check">';
                                html += '<input class="form-check-input edit-permission-checkbox" type="checkbox" name="permissions[]" value="' + permissionName + '" id="edit_perm_' + permId + '" data-category="' + categoryIndex + '" ' + isChecked + '>';
                                html += '<label class="form-check-label" for="edit_perm_' + permId + '">';
                                html += '<code class="text-dark" style="font-size: 0.85rem;">' + actionLabels[action] + '</code>';
                                html += '</label>';
                                html += '</div>';
                                html += '</div>';
                            });

                            html += '</div>';
                            html += '</div>';
                            if (categoryIndex < Object.keys(permissionCategories).length) {
                                html += '<hr class="my-3 edit-category-separator">';
                            }
                        });

                        $('#editPermissionsContainer').html(html);
                        $('#selectAllEditPermissions').show();
                        $('#deselectAllEditPermissions').show();

                        // Update Select All button state
                        updateEditSelectAllButton();
                    }
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to load role data.'
                    });
                }
            });
        });

        function renderPermissionsList(permissions) {
            if (!Array.isArray(permissions) || permissions.length === 0) {
                return '<div class="text-muted">No permissions</div>';
            }

            var grouped = {};
            permissions.forEach(function(permission) {
                var rawName = permission && permission.name ? permission.name : (permission || '');
                if (!rawName) {
                    return;
                }
                var parts = rawName.split('_');
                var category = parts[0] || 'other';
                var action = parts.slice(1).join('_') || rawName;
                if (!grouped[category]) {
                    grouped[category] = [];
                }
                grouped[category].push(action);
            });

            var html = '';
            Object.keys(grouped).sort().forEach(function(categoryKey) {
                var title = categoryKey.replace(/_/g, ' ');
                title = title.charAt(0).toUpperCase() + title.slice(1);
                var actions = grouped[categoryKey]
                    .map(function(action) {
                        if (action === 'read_only') return 'Read Only';
                        return action.charAt(0).toUpperCase() + action.slice(1).replace(/_/g, ' ');
                    })
                    .sort();
                html += '<div class="mb-3">';
                html += '<div class="fw-bold mb-1">' + title + '</div>';
                html += '<div class="text-muted small">' + actions.join(', ') + '</div>';
                html += '</div>';
            });

            return html || '<div class="text-muted">No permissions</div>';
        }

        // View Role Permissions
        $(document).on('click', '.view-role-permissions-btn', function(e) {
            e.preventDefault();
            var roleId = $(this).data('role-id');
            var roleName = $(this).data('role-name');

            $('#view_role_permissions_name').text(roleName || 'Role');
            $('#viewRolePermissionsContent').html('<div class="text-center"><div class="spinner-border text-primary-custom" role="status"></div></div>');

            if (typeof bootstrap !== 'undefined') {
                var viewRoleModal = new bootstrap.Modal(document.getElementById('viewRolePermissionsModal'));
                viewRoleModal.show();
            } else {
                $('#viewRolePermissionsModal').modal('show');
            }

            $.ajax({
                url: "{{ route('get_role_with_permissions', ':id') }}".replace(':id', roleId),
                type: "GET",
                success: function(response) {
                    var permissions = [];
                    if (response && response.role && Array.isArray(response.role.permissions)) {
                        permissions = response.role.permissions;
                    }
                    $('#viewRolePermissionsContent').html(renderPermissionsList(permissions));
                },
                error: function() {
                    $('#viewRolePermissionsContent').html('<div class="text-muted">No permissions</div>');
                }
            });
        });

        // View Staff Position Permissions
        $(document).on('click', '.view-staff-permissions-btn', function(e) {
            e.preventDefault();
            var positionId = $(this).data('position-id');
            var positionName = $(this).data('position-name');

            $('#view_staff_permissions_name').text(positionName || 'Position');
            $('#viewStaffPermissionsContent').html('<div class="text-center"><div class="spinner-border text-primary-custom" role="status"></div></div>');

            if (typeof bootstrap !== 'undefined') {
                var viewStaffModal = new bootstrap.Modal(document.getElementById('viewStaffPermissionsModal'));
                viewStaffModal.show();
            } else {
                $('#viewStaffPermissionsModal').modal('show');
            }

            $.ajax({
                url: "{{ route('get_staff_profession_with_permissions', ':id') }}".replace(':id', positionId),
                type: "GET",
                success: function(response) {
                    var permissions = [];
                    if (response && response.profession && Array.isArray(response.profession.permissions)) {
                        permissions = response.profession.permissions;
                    }
                    $('#viewStaffPermissionsContent').html(renderPermissionsList(permissions));
                },
                error: function() {
                    $('#viewStaffPermissionsContent').html('<div class="text-muted">No permissions</div>');
                }
            });
        });

        // Handle Edit Role Permissions Form Submission
        $(document).on('submit', '#editRolePermissionsForm', function(e) {
            e.preventDefault();
            if (!hasPermission('assign_permission')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Access Denied',
                    text: 'You are not allowed to perform this action. You need the assign_permission permission.'
                });
                return false;
            }

            var formData = {
                role_id: $('#edit_role_id').val(),
                permissions: [],
                _token: $('input[name="_token"]', '#editRolePermissionsForm').val()
            };

            // Collect selected permissions
            $('input[name="permissions[]"]:checked', '#editRolePermissionsForm').each(function() {
                formData.permissions.push($(this).val());
            });

            var $submitBtn = $(this).find('button[type="submit"]');
            var originalText = $submitBtn.html();
            $submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Updating...');

            $.ajax({
                url: "{{ route('update_role_permissions') }}",
                type: "POST",
                data: formData,
                success: function(response) {
                    if (typeof bootstrap !== 'undefined' && editRolePermissionsModal) {
                        editRolePermissionsModal.hide();
                    } else {
                        $('#editRolePermissionsModal').modal('hide');
                    }
                    $submitBtn.prop('disabled', false).html(originalText);

                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.success || 'Role permissions updated successfully!',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(function() {
                        location.reload();
                    });
                },
                error: function(xhr) {
                    $submitBtn.prop('disabled', false).html(originalText);

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON && xhr.responseJSON.errors ? xhr.responseJSON.errors : {};
                        let errorList = '';
                        if (Object.keys(errors).length > 0) {
                            Object.values(errors).forEach(err => {
                                if (Array.isArray(err)) {
                                    errorList += err[0] + '\n';
                                } else {
                                    errorList += err + '\n';
                                }
                            });
                        } else {
                            errorList = 'Validation failed. Please check your input.';
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            text: errorList
                        });
                    } else {
                        let errorMsg = xhr.responseJSON && xhr.responseJSON.error
                            ? xhr.responseJSON.error
                            : 'Something went wrong. Please try again.';
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMsg
                        });
                    }
                }
            });
        });

        // Select All / Deselect All Permissions Handler (Add Role Modal) - Toggle behavior
        $(document).on('click', '#selectAllPermissions', function(e) {
            e.preventDefault();
            var $checkboxes = $('.permission-checkbox', '#permissionsContainer');
            var allChecked = $checkboxes.length > 0 && $checkboxes.length === $checkboxes.filter(':checked').length;

            if (allChecked) {
                // Deselect all
                $checkboxes.prop('checked', false);
                $(this).html('<i class="bi bi-check-all"></i> Select All');
                $('.category-select-all').html('<i class="bi bi-check-square"></i> Select Category');
            } else {
                // Select all
            $checkboxes.prop('checked', true);
            $(this).html('<i class="bi bi-x-square"></i> Deselect All');
                $('.category-select-all').html('<i class="bi bi-x-square"></i> Deselect Category');
            }
        });

        // Deselect All Permissions Handler (Add Role Modal)
        $(document).on('click', '#deselectAllPermissions', function(e) {
            e.preventDefault();
            var $checkboxes = $('.permission-checkbox', '#permissionsContainer');
            $checkboxes.prop('checked', false);
            // Update category buttons
            $('.category-select-all').html('<i class="bi bi-check-square"></i> Select Category');
        });

        // Select/Deselect Category Handler (Add Role Modal)
        $(document).on('click', '.category-select-all', function(e) {
            e.preventDefault();
            var category = $(this).data('category');
            var $checkboxes = $('.permission-checkbox[data-category="' + category + '"]', '#permissionsContainer');
            var allChecked = $checkboxes.length > 0 && $checkboxes.length === $checkboxes.filter(':checked').length;

            if (allChecked) {
                $checkboxes.prop('checked', false);
                $(this).html('<i class="bi bi-check-square"></i> Select Category');
            } else {
                $checkboxes.prop('checked', true);
                $(this).html('<i class="bi bi-x-square"></i> Deselect Category');
            }

            // Update main select all button
            updateSelectAllButton();
        });

        // Search Permission Category Handler
        $(document).on('input', '#searchPermissionCategory', function(e) {
            var searchTerm = $(this).val().toLowerCase().trim();
            var $categoryGroups = $('.permission-category-group');
            var $separators = $('.category-separator');
            var visibleCount = 0;

            if (searchTerm === '') {
                // Show all categories if search is empty
                $categoryGroups.show();
                $separators.show();
            } else {
                // Filter categories based on search term
                $categoryGroups.each(function() {
                    var $group = $(this);
                    var categoryName = $group.data('category-name') || '';

                    if (categoryName.includes(searchTerm)) {
                        $group.show();
                        visibleCount++;
                    } else {
                        $group.hide();
                    }
                });

                // Hide separators between hidden categories
                $separators.each(function() {
                    var $separator = $(this);
                    var $prevGroup = $separator.prev('.permission-category-group');
                    var $nextGroup = $separator.next('.permission-category-group');

                    if ($prevGroup.length && $nextGroup.length) {
                        if ($prevGroup.is(':hidden') || $nextGroup.is(':hidden')) {
                            $separator.hide();
                        } else {
                            $separator.show();
                        }
                    } else {
                        $separator.hide();
                    }
                });

                // Show message if no categories found
                if (visibleCount === 0) {
                    if ($('#noCategoryFound').length === 0) {
                        $('#permissionsContainer').append(
                            '<div id="noCategoryFound" class="text-center py-4">' +
                            '<i class="bi bi-search" style="font-size: 48px; color: #940000;"></i>' +
                            '<p class="text-muted mt-3 mb-0">No category found matching "' + searchTerm + '"</p>' +
                            '<small class="text-muted">Try: Timetable, Class, Examination, Subject, Manage Teachers, or Other</small>' +
                            '</div>'
                        );
                    }
                } else {
                    $('#noCategoryFound').remove();
                }
            }
        });

        // Clear search when modal is closed
        $('#addRoleModal').on('hidden.bs.modal', function() {
            $('#searchPermissionCategory').val('');
            $('.permission-category-group').show();
            $('.category-separator').show();
            $('#noCategoryFound').remove();
        });

        // Select All Permissions Handler (Edit Role Modal)
        $(document).on('click', '#selectAllEditPermissions', function(e) {
            e.preventDefault();
            var $checkboxes = $('.edit-permission-checkbox', '#editPermissionsContainer');
            var allChecked = $checkboxes.length > 0 && $checkboxes.length === $checkboxes.filter(':checked').length;

            if (allChecked) {
                $checkboxes.prop('checked', false);
                $(this).html('<i class="bi bi-check-all"></i> Select All');
                $('.edit-category-select-all').html('<i class="bi bi-check-square"></i> Select Category');
            } else {
                $checkboxes.prop('checked', true);
                $(this).html('<i class="bi bi-x-square"></i> Deselect All');
                $('.edit-category-select-all').html('<i class="bi bi-x-square"></i> Deselect Category');
            }
            updateEditSelectAllButton();
        });

        // Deselect All Permissions Handler (Edit Role Modal)
        $(document).on('click', '#deselectAllEditPermissions', function(e) {
            e.preventDefault();
            var $checkboxes = $('.edit-permission-checkbox', '#editPermissionsContainer');
            $checkboxes.prop('checked', false);
            $('#selectAllEditPermissions').html('<i class="bi bi-check-all"></i> Select All');
            $('.edit-category-select-all').html('<i class="bi bi-check-square"></i> Select Category');
            updateEditSelectAllButton();
        });

        // Select/Deselect Category Handler (Edit Role Modal)
        $(document).on('click', '.edit-category-select-all', function(e) {
            e.preventDefault();
            var category = $(this).data('category');
            var $checkboxes = $('.edit-permission-checkbox[data-category="' + category + '"]', '#editPermissionsContainer');
            var allChecked = $checkboxes.length > 0 && $checkboxes.length === $checkboxes.filter(':checked').length;

            if (allChecked) {
                $checkboxes.prop('checked', false);
                $(this).html('<i class="bi bi-check-square"></i> Select Category');
            } else {
                $checkboxes.prop('checked', true);
                $(this).html('<i class="bi bi-x-square"></i> Deselect Category');
            }
            updateEditSelectAllButton();
        });

        // Search Permission Category Handler (Edit Role Modal)
        $(document).on('input', '#searchEditPermissionCategory', function(e) {
            var searchTerm = $(this).val().toLowerCase().trim();
            var $categoryGroups = $('.edit-permission-category-group');
            var $separators = $('.edit-category-separator');
            var visibleCount = 0;

            if (searchTerm === '') {
                $categoryGroups.show();
                $separators.show();
            } else {
                $categoryGroups.each(function() {
                    var $group = $(this);
                    var categoryName = $group.data('category-name') || '';

                    if (categoryName.includes(searchTerm)) {
                        $group.show();
                        visibleCount++;
                    } else {
                        $group.hide();
                    }
                });

                $separators.each(function() {
                    var $separator = $(this);
                    var $prevGroup = $separator.prev('.edit-permission-category-group');
                    var $nextGroup = $separator.next('.edit-permission-category-group');

                    if ($prevGroup.length && $nextGroup.length) {
                        if ($prevGroup.is(':hidden') || $nextGroup.is(':hidden')) {
                            $separator.hide();
                        } else {
                            $separator.show();
                        }
                    } else {
                        $separator.hide();
                    }
                });

                if (visibleCount === 0) {
                    if ($('#noEditCategoryFound').length === 0) {
                        $('#editPermissionsContainer').append(
                            '<div id="noEditCategoryFound" class="text-center py-4">' +
                            '<i class="bi bi-search" style="font-size: 48px; color: #940000;"></i>' +
                            '<p class="text-muted mt-3 mb-0">No category found matching "' + searchTerm + '"</p>' +
                            '<small class="text-muted">Try: Timetable, Class, Examination, Subject, Manage Teachers, or Other</small>' +
                            '</div>'
                        );
                    }
                } else {
                    $('#noEditCategoryFound').remove();
                }
            }
        });

        // Function to update Edit Select All button state
        function updateEditSelectAllButton() {
            var $checkboxes = $('.edit-permission-checkbox', '#editPermissionsContainer');
            var $selectAllBtn = $('#selectAllEditPermissions');
            if ($checkboxes.length > 0) {
                var checkedCount = $checkboxes.filter(':checked').length;
                var allChecked = $checkboxes.length === checkedCount;

                if (allChecked) {
                    $selectAllBtn.html('<i class="bi bi-x-square"></i> Deselect All');
                } else {
                    $selectAllBtn.html('<i class="bi bi-check-all"></i> Select All');
                }

                // Update category buttons
                $('.edit-category-select-all').each(function() {
                    var category = $(this).data('category');
                    var $catCheckboxes = $('.edit-permission-checkbox[data-category="' + category + '"]', '#editPermissionsContainer');
                    var catAllChecked = $catCheckboxes.length > 0 && $catCheckboxes.length === $catCheckboxes.filter(':checked').length;

                    if (catAllChecked) {
                        $(this).html('<i class="bi bi-x-square"></i> Deselect Category');
                    } else {
                        $(this).html('<i class="bi bi-check-square"></i> Select Category');
                    }
                });
            }
        }

        // Update button state when checkbox changes (Edit Role Modal)
        $(document).on('change', '.edit-permission-checkbox', function() {
            updateEditSelectAllButton();
        });

        // Function to update Select All button state
        function updateSelectAllButton() {
            var $checkboxes = $('.permission-checkbox', '#permissionsContainer');
            var $selectAllBtn = $('#selectAllPermissions');
            if ($checkboxes.length > 0) {
                var checkedCount = $checkboxes.filter(':checked').length;
                var allChecked = $checkboxes.length === checkedCount;

                if (allChecked) {
                    $selectAllBtn.html('<i class="bi bi-x-square"></i> Deselect All');
                } else {
                    $selectAllBtn.html('<i class="bi bi-check-all"></i> Select All');
                }
            }

            // Update category buttons
            $('.category-select-all').each(function() {
                var category = $(this).data('category');
                var $catCheckboxes = $('.permission-checkbox[data-category="' + category + '"]', '#permissionsContainer');
                var catAllChecked = $catCheckboxes.length > 0 && $catCheckboxes.length === $catCheckboxes.filter(':checked').length;

                if (catAllChecked) {
                    $(this).html('<i class="bi bi-x-square"></i> Deselect Category');
                } else {
                    $(this).html('<i class="bi bi-check-square"></i> Select Category');
                }
            });
        }

        // Update Select All button text when checkboxes change (Add Role Modal)
        $(document).on('change', '.permission-checkbox', function() {
            updateSelectAllButton();
        });


        // Reset forms when modals are closed
        $('#addRoleModal').on('hidden.bs.modal', function() {
            $('#addRoleForm')[0].reset();
            $('.permission-checkbox').prop('checked', false);
            $('#selectAllPermissions').html('<i class="bi bi-check-all"></i> Select All');
            $('.category-select-all').html('<i class="bi bi-check-square"></i> Select Category');
        });

        $('#addPermissionModal').on('hidden.bs.modal', function() {
            $('#addPermissionForm')[0].reset();
            // Reset to single tab
            $('#single-tab').tab('show');
        });

        $('#editRoleNameModal').on('hidden.bs.modal', function() {
            $('#editRoleNameForm')[0].reset();
        });

        $('#editRolePermissionsModal').on('hidden.bs.modal', function() {
            $('#editRolePermissionsForm')[0].reset();
            $('#searchEditPermissionCategory').val('');
            $('.edit-permission-category-group').show();
            $('.edit-category-separator').show();
            $('#noEditCategoryFound').remove();
        });

        // ==================== TEACHER FINGERPRINT ATTENDANCE ====================
        // When Teacher Fingerprint Attendance tab is shown, load data
        $('a#teacher-fingerprint-attendance-tab').on('shown.bs.tab', function () {
            loadTeacherFingerprintAttendance();
        });

        // When Teacher Fingerprint Attendance Overview tab is shown
        $('a#teacher-fingerprint-attendance-overview-tab').on('shown.bs.tab', function (e) {
            // Tab is now visible
        });

        // Manual click handlers for both tabs to ensure they work properly
        $(document).on('click', '#teacherAttendanceTabs a.nav-link', function(e) {
            var $target = $(this);
            var targetId = $target.attr('href');

            // Remove active from all tabs
            $('#teacherAttendanceTabs a.nav-link').removeClass('active').attr('aria-selected', 'false');
            // Add active to clicked tab
            $target.addClass('active').attr('aria-selected', 'true');

            // Hide all tab panes
            $('#teacherAttendanceTabContent .tab-pane').removeClass('show active');
            // Show target tab pane
            $(targetId).addClass('show active');

            // If it's the first tab, load data
            if (targetId === '#teacher-fingerprint-attendance') {
                loadTeacherFingerprintAttendance();
            }
        });

        // Refresh button inside fingerprint tab
        $('#refreshTeacherFingerprintAttendance').on('click', function() {
            loadTeacherFingerprintAttendance();
        });

        // Filter by date change
        $('#teacherFingerprintAttendanceDateFilter').on('change', function() {
            loadTeacherFingerprintAttendance();
        });

        // Load Teacher Fingerprint Attendance
        function loadTeacherFingerprintAttendance(page = 1) {
            const container = $('#teacherFingerprintAttendanceContent');
            const dateFilter = $('#teacherFingerprintAttendanceDateFilter').val();

            container.html(`
                <div class="text-center py-4">
                    <div class="spinner-border text-primary-custom" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2 mb-0">Syncing from external API...</p>
                </div>
            `);

            // First try to sync from external API (this will save/update records to local database)
            $.ajax({
                url: '{{ url("api/attendance/all-teachers") }}',
                type: 'GET',
                data: {
                    page: page
                },
                dataType: 'json',
                timeout: 15000, // 15 seconds timeout
                success: function(syncResponse) {
                    // After successful sync, load from local database
                    loadTeacherFingerprintAttendanceFromLocal(page, dateFilter);
                },
                error: function(xhr, status, error) {
                    console.log('API sync failed, loading from local database:', error);
                    // If API fails, load from local database
                    loadTeacherFingerprintAttendanceFromLocal(page, dateFilter, true);
                }
            });
        }

        // Load Teacher Fingerprint Attendance from Local Database
        function loadTeacherFingerprintAttendanceFromLocal(page, dateFilter, apiFailed = false) {
            const container = $('#teacherFingerprintAttendanceContent');

            container.html(`
                <div class="text-center py-4">
                    <div class="spinner-border text-primary-custom" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2 mb-0">${apiFailed ? 'Loading from local database (API unavailable)...' : 'Loading attendance records from local database...'}</p>
                </div>
            `);

            $.ajax({
                url: '{{ url("api/attendance/teachers-fingerprint") }}',
                type: 'GET',
                data: {
                    page: page,
                    date: dateFilter
                },
                dataType: 'json',
                success: function(data) {
                    if (!data.success) {
                        container.html(`
                            <div class="alert alert-danger mb-0">
                                <i class="bi bi-exclamation-triangle"></i> ${data.message || 'Failed to load teacher attendance records.'}
                            </div>
                        `);
                        return;
                    }

                    let records = data.data || [];
                    const pagination = data.pagination || null;

                    if (records.length === 0) {
                        const message = 'No teacher attendance records found' + (dateFilter ? ' for the selected date' : '') + '.';
                        container.html(`
                            <div class="alert alert-info mb-0">
                                <i class="bi bi-info-circle"></i> ${message}
                            </div>
                        `);
                        return;
                    }

                    // Function to format datetime to time only (HH:mm:ss)
                    function formatTimeOnly(datetime) {
                        if (!datetime) return '';
                        const parts = datetime.split(' ');
                        if (parts.length === 2) {
                            return parts[1]; // Return time part only
                        }
                        return datetime;
                    }

                    // Calculate statistics for widget
                    const totalRecords = records.length;
                    const presentCount = records.filter(r => r.check_in_time).length;
                    const absentCount = totalRecords - presentCount;
                    const checkedOutCount = records.filter(r => r.check_out_time).length;
                    const today = new Date().toISOString().split('T')[0];
                    const todayRecords = records.filter(r => r.attendance_date === today).length;

                    // Attendance Widget
                    let html = `
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body text-center">
                                        <h3 class="mb-0" style="color: #ffffff; font-weight: bold;">${totalRecords}</h3>
                                        <p class="mb-0 mt-2" style="color: #ffffff;">Total Records</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h3 class="mb-0" style="color: #ffffff; font-weight: bold;">${presentCount}</h3>
                                        <p class="mb-0 mt-2" style="color: #ffffff;">Present</p>
                                        <small style="color: #ffffff;">Checked In</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-danger text-white">
                                    <div class="card-body text-center">
                                        <h3 class="mb-0" style="color: #ffffff; font-weight: bold;">${absentCount}</h3>
                                        <p class="mb-0 mt-2" style="color: #ffffff;">Absent</p>
                                        <small style="color: #ffffff;">No Check In</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <h3 class="mb-0" style="color: #ffffff; font-weight: bold;">${checkedOutCount}</h3>
                                        <p class="mb-0 mt-2" style="color: #ffffff;">Checked Out</p>
                                        <small style="color: #ffffff;">Today: ${todayRecords}</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-sm" id="teacherFingerprintAttendanceTable">
                                <thead class="bg-primary-custom text-white">
                                    <tr>
                                        <th>#</th>
                                        <th>Teacher Name</th>
                                        <th>Position</th>
                                        <th>Employee Number</th>
                                        <th>Fingerprint ID</th>
                                        <th>Attendance Date</th>
                                        <th>Check In Time</th>
                                        <th>Check Out Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                    `;

                    $.each(records, function(index, rec) {
                        const teacherInfo = rec.teacher_info || {};
                        const userData = rec.user || {};
                        const fullName = teacherInfo.full_name || userData.name || 'N/A';
                        const position = teacherInfo.position || 'N/A';
                        const employeeNumber = teacherInfo.employee_number || 'N/A';
                        const fingerprintId = userData.enroll_id || 'N/A';
                        const attendanceDate = rec.attendance_date || '';

                        // Format times to HH:mm:ss only
                        const checkInTime = formatTimeOnly(rec.check_in_time || '');
                        const checkOutTime = formatTimeOnly(rec.check_out_time || '');

                        html += `
                            <tr>
                                <td>${index + 1}</td>
                                <td><strong>${fullName}</strong></td>
                                <td>${position}</td>
                                <td>${employeeNumber}</td>
                                <td>${fingerprintId}</td>
                                <td>${attendanceDate}</td>
                                <td>${checkInTime ? '<span class="badge bg-success text-white">' + checkInTime + '</span>' : '<span class="text-muted">-</span>'}</td>
                                <td>${checkOutTime ? '<span class="badge bg-primary text-white">' + checkOutTime + '</span>' : '<span class="text-muted">-</span>'}</td>
                            </tr>
                        `;
                    });

                    html += `
                                </tbody>
                            </table>
                        </div>
                    `;

                    container.html(html);

                    // Initialize DataTable
                    if ($.fn.DataTable.isDataTable('#teacherFingerprintAttendanceTable')) {
                        $('#teacherFingerprintAttendanceTable').DataTable().destroy();
                    }

                    $('#teacherFingerprintAttendanceTable').DataTable({
                        order: [[5, 'desc']], // Sort by attendance date descending
                        pageLength: 25,
                        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                        language: {
                            search: "Search:",
                            lengthMenu: "Show _MENU_ records per page",
                            info: "Showing _START_ to _END_ of _TOTAL_ records",
                            infoEmpty: "No records available",
                            infoFiltered: "(filtered from _MAX_ total records)",
                            paginate: {
                                first: "First",
                                last: "Last",
                                next: "Next",
                                previous: "Previous"
                            }
                        }
                    });
                },
                error: function(xhr, status, error) {
                    console.error('Error loading teacher attendance:', error);
                    container.html(`
                        <div class="alert alert-danger mb-0">
                            <i class="bi bi-exclamation-triangle"></i> Failed to load teacher attendance records. Please try again.
                            <br><small>Error: ${error}</small>
                        </div>
                    `);
                }
            });
        }

        // Load Teacher Fingerprint Attendance from Local Database
        function loadTeacherFingerprintAttendanceFromLocal(page, dateFilter, apiFailed = false) {
            const container = $('#teacherFingerprintAttendanceContent');

            container.html(`
                <div class="text-center py-4">
                    <div class="spinner-border text-primary-custom" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2 mb-0">${apiFailed ? 'Loading from local database (API unavailable)...' : 'Loading attendance records from local database...'}</p>
                </div>
            `);

            $.ajax({
                url: '{{ url("api/attendance/teachers-fingerprint") }}',
                type: 'GET',
                data: {
                    page: page,
                    date: dateFilter
                },
                dataType: 'json',
                success: function(data) {
                    if (!data.success) {
                        container.html(`
                            <div class="alert alert-danger mb-0">
                                <i class="bi bi-exclamation-triangle"></i> ${data.message || 'Failed to load teacher attendance.'}
                            </div>
                        `);
                        return;
                    }

                    let records = data.data || [];
                    const pagination = data.pagination || null;

                    if (records.length === 0) {
                        const message = 'No teacher attendance records found' + (dateFilter ? ' for the selected date' : '') + '.';
                        container.html(`
                            <div class="alert alert-info mb-0">
                                <i class="bi bi-info-circle"></i> ${message}
                            </div>
                        `);
                        return;
                    }

                    // Function to format datetime to time only (HH:mm:ss)
                    function formatTimeOnly(datetime) {
                        if (!datetime) return '';
                        const parts = datetime.split(' ');
                        if (parts.length === 2) {
                            return parts[1]; // Return time part only
                        }
                        return datetime;
                    }

                    // Calculate statistics for widget
                    const totalRecords = records.length;
                    const presentCount = records.filter(r => r.check_in_time).length;
                    const absentCount = totalRecords - presentCount;
                    const checkedOutCount = records.filter(r => r.check_out_time).length;
                    const today = new Date().toISOString().split('T')[0];
                    const todayRecords = records.filter(r => r.attendance_date === today).length;

                    // Attendance Widget
                    let html = `
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body text-center">
                                        <h3 class="mb-0" style="color: #ffffff; font-weight: bold;">${totalRecords}</h3>
                                        <p class="mb-0 mt-2" style="color: #ffffff;">Total Records</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h3 class="mb-0" style="color: #ffffff; font-weight: bold;">${presentCount}</h3>
                                        <p class="mb-0 mt-2" style="color: #ffffff;">Present</p>
                                        <small style="color: #ffffff;">Checked In</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-danger text-white">
                                    <div class="card-body text-center">
                                        <h3 class="mb-0" style="color: #ffffff; font-weight: bold;">${absentCount}</h3>
                                        <p class="mb-0 mt-2" style="color: #ffffff;">Absent</p>
                                        <small style="color: #ffffff;">No Check In</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <h3 class="mb-0" style="color: #ffffff; font-weight: bold;">${checkedOutCount}</h3>
                                        <p class="mb-0 mt-2" style="color: #ffffff;">Checked Out</p>
                                        <small style="color: #ffffff;">Today: ${todayRecords}</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-sm" id="teacherAttendanceTable">
                                <thead class="bg-primary-custom text-white">
                                    <tr>
                                        <th>#</th>
                                        <th>Teacher Name</th>
                                        <th>Position</th>
                                        <th>Fingerprint ID</th>
                                        <th>Attendance Date</th>
                                        <th>Check In Time</th>
                                        <th>Check Out Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                    `;

                    $.each(records, function(index, rec) {
                        const teacherInfo = rec.teacher_info || {};
                        const fullName = teacherInfo.full_name || (rec.user && rec.user.name) || 'N/A';
                        const position = teacherInfo.position || 'N/A';
                        const fingerprintId = (rec.user && rec.user.enroll_id) || teacherInfo.teacherID || 'N/A';
                        const attendanceDate = rec.attendance_date || '';

                        // Format times to HH:mm:ss only
                        const checkInTime = formatTimeOnly(rec.check_in_time || '');
                        const checkOutTime = formatTimeOnly(rec.check_out_time || '');

                        html += `
                            <tr>
                                <td>${index + 1}</td>
                                <td><strong>${fullName}</strong></td>
                                <td>${position}</td>
                                <td>${fingerprintId}</td>
                                <td>${attendanceDate}</td>
                                <td>${checkInTime ? '<span class="badge bg-success text-white">' + checkInTime + '</span>' : '<span class="text-muted">-</span>'}</td>
                                <td>${checkOutTime ? '<span class="badge bg-primary text-white">' + checkOutTime + '</span>' : '<span class="text-muted">-</span>'}</td>
                            </tr>
                        `;
                    });

                    html += `
                                </tbody>
                            </table>
                        </div>
                    `;

                    // Simple pagination footer
                    if (pagination) {
                        html += `
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <small class="text-muted">
                                    Page ${pagination.current_page} of ${pagination.last_page}, Total: ${pagination.total}
                                </small>
                                <div>
                        `;

                        if (pagination.current_page > 1) {
                            html += `
                                <button class="btn btn-sm btn-outline-secondary me-1" onclick="loadTeacherFingerprintAttendance(${pagination.current_page - 1})">
                                    <i class="bi bi-chevron-left"></i> Prev
                                </button>
                            `;
                        }

                        if (pagination.current_page < pagination.last_page) {
                            html += `
                                <button class="btn btn-sm btn-outline-secondary" onclick="loadTeacherFingerprintAttendance(${pagination.current_page + 1})">
                                    Next <i class="bi bi-chevron-right"></i>
                                </button>
                            `;
                        }

                        html += `
                                </div>
                            </div>
                        `;
                    }

                    container.html(html);
                },
                error: function(xhr, status, error) {
                    console.error('Error loading teacher attendance:', error);
                    container.html(`
                        <div class="alert alert-danger mb-0">
                            <i class="bi bi-exclamation-triangle"></i> Failed to load teacher attendance records. Please try again.
                        </div>
                    `);
                }
            });
        }

        // ==================== ALL ATTENDANCE ====================
        // When All Attendance tab is shown, load data
        $('a#all-attendance-tab').on('shown.bs.tab', function () {
            loadAllAttendance();
        });

        // Refresh button for all attendance
        $('#refreshAllAttendance').on('click', function() {
            loadAllAttendance();
        });

        // Load All Attendance from API (filtered to teachers only)
        function loadAllAttendance(page = 1) {
            const container = $('#allAttendanceContent');

            container.html(`
                <div class="text-center py-4">
                    <div class="spinner-border text-primary-custom" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2 mb-0">Loading teacher attendance records from device...</p>
                </div>
            `);

            $.ajax({
                url: '{{ url("api/attendance/all-teachers") }}',
                type: 'GET',
                data: {
                    page: page
                },
                dataType: 'json',
                timeout: 15000, // 15 seconds timeout
                success: function(data) {
                    if (!data.success) {
                        container.html(`
                            <div class="alert alert-danger mb-0">
                                <i class="bi bi-exclamation-triangle"></i> ${data.message || 'Failed to load attendance records.'}
                            </div>
                        `);
                        return;
                    }

                    let records = data.data || [];
                    const pagination = data.pagination || null;

                    if (records.length === 0) {
                        container.html(`
                            <div class="alert alert-info mb-0">
                                <i class="bi bi-info-circle"></i> No teacher attendance records found.
                            </div>
                        `);
                        return;
                    }

                    // Function to format datetime to time only (HH:mm:ss)
                    function formatTimeOnly(datetime) {
                        if (!datetime) return '';
                        const parts = datetime.split(' ');
                        if (parts.length === 2) {
                            return parts[1]; // Return time part only
                        }
                        return datetime;
                    }

                    let html = `
                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-sm" id="allAttendanceTable">
                                <thead class="bg-primary-custom text-white">
                                    <tr>
                                        <th>#</th>
                                        <th>Teacher Name</th>
                                        <th>Position</th>
                                        <th>Employee Number</th>
                                        <th>Enroll ID</th>
                                        <th>Attendance Date</th>
                                        <th>Check In Time</th>
                                        <th>Check Out Time</th>
                                        <th>Status</th>
                                        <th>Verify Mode</th>
                                        <th>Device IP</th>
                                    </tr>
                                </thead>
                                <tbody>
                    `;

                    $.each(records, function(index, rec) {
                        const teacherInfo = rec.teacher_info || {};
                        const userData = rec.user || {};
                        const fullName = teacherInfo.full_name || userData.name || 'N/A';
                        const position = teacherInfo.position || 'N/A';
                        const employeeNumber = teacherInfo.employee_number || 'N/A';
                        const enrollId = userData.enroll_id || 'N/A';
                        const attendanceDate = rec.attendance_date || '';

                        // Format times to HH:mm:ss only
                        const checkInTime = formatTimeOnly(rec.check_in_time || '');
                        const checkOutTime = formatTimeOnly(rec.check_out_time || '');
                        const status = rec.status === '1' ? '<span class="badge bg-success">Present</span>' : '<span class="badge bg-warning">' + (rec.status || 'N/A') + '</span>';
                        const verifyMode = rec.verify_mode || 'N/A';
                        const deviceIp = rec.device_ip || 'N/A';

                        html += `
                            <tr>
                                <td>${index + 1}</td>
                                <td><strong>${fullName}</strong></td>
                                <td>${position}</td>
                                <td>${employeeNumber}</td>
                                <td>${enrollId}</td>
                                <td>${attendanceDate}</td>
                                <td>${checkInTime ? '<span class="badge bg-success text-white">' + checkInTime + '</span>' : '<span class="text-muted">-</span>'}</td>
                                <td>${checkOutTime ? '<span class="badge bg-primary text-white">' + checkOutTime + '</span>' : '<span class="text-muted">-</span>'}</td>
                                <td>${status}</td>
                                <td>${verifyMode}</td>
                                <td><small>${deviceIp}</small></td>
                            </tr>
                        `;
                    });

                    html += `
                                </tbody>
                            </table>
                        </div>
                    `;

                    // Pagination footer
                    if (pagination) {
                        html += `
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <small class="text-muted">
                                    Page ${pagination.current_page} of ${pagination.last_page}, Total: ${pagination.total} records
                                </small>
                                <div>
                        `;

                        if (pagination.current_page > 1) {
                            html += `
                                <button class="btn btn-sm btn-outline-secondary me-1" onclick="loadAllAttendance(${pagination.current_page - 1})">
                                    <i class="bi bi-chevron-left"></i> Prev
                                </button>
                            `;
                        }

                        if (pagination.current_page < pagination.last_page) {
                            html += `
                                <button class="btn btn-sm btn-outline-secondary" onclick="loadAllAttendance(${pagination.current_page + 1})">
                                    Next <i class="bi bi-chevron-right"></i>
                                </button>
                            `;
                        }

                        html += `</div></div>`;
                    }

                    container.html(html);
                },
                error: function(xhr, status, error) {
                    console.error('Error loading all attendance:', error);
                    container.html(`
                        <div class="alert alert-danger mb-0">
                            <i class="bi bi-exclamation-triangle"></i> Failed to load attendance records from device. Please try again.
                            <br><small>Error: ${error}</small>
                        </div>
                    `);
                }
            });
        }

        // ==================== TEACHER FINGERPRINT ATTENDANCE OVERVIEW ====================
        // Show/hide pickers based on search type
        function toggleSearchPickers() {
            var searchType = $('#teacherFingerprintOverviewSearchType').val();

            // Hide all pickers first
            $('#monthPickerContainer, #yearPickerContainer, #dayPickerContainer').hide();

            // Show relevant picker
            if (searchType === 'month') {
                $('#monthPickerContainer').show();
                $('#exportTeacherAttendanceExcelBtn, #exportTeacherAttendancePdfBtn').show();
            } else if (searchType === 'year') {
                $('#yearPickerContainer').show();
                $('#exportTeacherAttendanceExcelBtn, #exportTeacherAttendancePdfBtn').show();
            } else {
                $('#dayPickerContainer').show();
                $('#exportTeacherAttendanceExcelBtn, #exportTeacherAttendancePdfBtn').hide();
            }
        }

        // Check on page load
        $(document).ready(function() {
            toggleSearchPickers();
        });

        // Check when search type changes
        $('#teacherFingerprintOverviewSearchType').on('change', function() {
            toggleSearchPickers();
        });

        // Generate Teacher Fingerprint Attendance Overview
        $('#generateTeacherFingerprintOverviewBtn').on('click', function() {
            var searchType = $('#teacherFingerprintOverviewSearchType').val();
            var searchDate = null;
            var searchMonth = null;
            var searchYear = null;

            if (searchType === 'month') {
                searchMonth = $('#teacherFingerprintOverviewMonth').val();
                if (!searchMonth) {
                    Swal.fire('Error', 'Please select a month', 'error');
                    return;
                }
                searchDate = searchMonth + '-01'; // First day of month
            } else if (searchType === 'year') {
                searchYear = $('#teacherFingerprintOverviewYear').val();
                if (!searchYear) {
                    Swal.fire('Error', 'Please select a year', 'error');
                    return;
                }
                searchDate = searchYear + '-01-01'; // First day of year
            } else {
                searchDate = $('#teacherFingerprintOverviewSearchDate').val();
                if (!searchDate) {
                    Swal.fire('Error', 'Please select a date', 'error');
                    return;
                }
            }

            $('#teacherFingerprintAttendanceOverviewContent').html('<div class="text-center"><div class="spinner-border text-primary-custom" role="status"></div></div>');

            // Load all attendance records and process them
            loadTeacherFingerprintAttendanceOverview(searchType, searchDate, searchMonth, searchYear);
        });

        // Export User Roles to Excel
        $('#exportUserRolesBtn').on('click', function() {
            if (typeof XLSX === 'undefined') {
                Swal.fire('Error', 'Excel library not loaded', 'error');
                return;
            }

            @php
                $exportList = [];
                // Process Teachers
                foreach($teachers as $t) {
                    $tRoles = $teachersWithRoles->where('teacher_id', $t->id)->pluck('role_name')->unique()->toArray();
                    $rolesString = empty($tRoles) ? 'Teacher' : implode(', ', $tRoles);
                    $fullName = implode(' ', array_filter([$t->first_name, $t->middle_name, $t->last_name]));
                    $exportList[] = [
                        'NAME' => strtoupper($fullName),
                        'ROLE' => strtoupper($rolesString)
                    ];
                }
                // Process Staff
                foreach($otherStaff as $os) {
                    $roleName = $os->profession->name ?? 'Staff';
                    $fullName = implode(' ', array_filter([$os->first_name, $os->last_name]));
                    $exportList[] = [
                        'NAME' => strtoupper($fullName),
                        'ROLE' => strtoupper($roleName)
                    ];
                }
            @endphp

            var exportData = @json($exportList);

            if (exportData.length === 0) {
                Swal.fire('Info', 'No users found to export.', 'info');
                return;
            }

            // Create workbook and worksheet
            var wb = XLSX.utils.book_new();
            var ws = XLSX.utils.json_to_sheet(exportData);

            // Set column widths
            var wscols = [
                {wch: 40}, // Name
                {wch: 30}  // Role
            ];
            ws['!cols'] = wscols;

            XLSX.utils.book_append_sheet(wb, ws, "User Roles");

            // Write and download
            var schoolName = '{{ $school->school_name ?? "School" }}';
            var safeSchoolName = schoolName.replace(/[^a-z0-9]/gi, '_').toLowerCase();
            var filename = safeSchoolName + "_user_roles_" + new Date().toISOString().slice(0, 10) + ".xlsx";

            XLSX.writeFile(wb, filename);

            Swal.fire({
                icon: 'success',
                title: 'Exported!',
                text: 'User roles list has been downloaded.',
                timer: 2000,
                showConfirmButton: false
            });
        });

        // ---------------------------
        // Bulk Teacher Excel Template + Import
        // ---------------------------
        function normalizeHeader(h) {
            return String(h || '')
                .trim()
                .toLowerCase()
                .replace(/\s+/g, '_')
                .replace(/[^a-z0-9_]/g, '');
        }

        function normalizeGender(val) {
            var v = String(val || '').trim().toLowerCase();
            if (v === 'm' || v === 'male') return 'Male';
            if (v === 'f' || v === 'female') return 'Female';
            return '';
        }

        function normalizePhone(val) {
            var v = String(val || '').replace(/\s+/g, '').replace(/^\+/, '');
            // allow 0XXXXXXXXX -> 255XXXXXXXXX
            if (/^0\d{9}$/.test(v)) return '255' + v.slice(1);
            if (/^255\d{9}$/.test(v)) return v;
            return v;
        }

        function requiredMissing(row) {
            var missing = [];
            var mode = $('#teacherImportEmpMode').val() || window.teacherQuickImportEmpMode || 'auto';
            ['first_name', 'last_name', 'phone_number'].forEach(function (k) {
                if (!row[k]) missing.push(k);
            });
            if (mode === 'custom' && !row.employee_number) {
                missing.push('employee_number');
            }
            return missing;
        }

        function setImportProgress(pct, label, meta) {
            pct = Math.max(0, Math.min(100, pct));
            $('#teacherImportProgressBar').css('width', pct + '%');
            $('#teacherImportProgressPercent').text(pct + '%');
            if (label) $('#teacherImportProgressLabel').text(label);
            if (meta !== undefined) $('#teacherImportProgressMeta').text(meta || '');
        }

        function renderPreview(rows) {
            var $body = $('#teacherImportPreviewBody');
            $body.empty();
            var max = Math.min(rows.length, 20);
            for (var i = 0; i < max; i++) {
                var r = rows[i] || {};
                $body.append(
                    '<tr>' +
                    '<td>' + (i + 1) + '</td>' +
                    '<td>' + (r.first_name || '') + '</td>' +
                    '<td>' + (r.middle_name || '') + '</td>' +
                    '<td>' + (r.last_name || '') + '</td>' +
                    '<td>' + (r.phone_number || '') + '</td>' +
                    '<td>' + (r.employee_number || '') + '</td>' +
                    '</tr>'
                );
            }
            $('#teacherImportRowCount').text(rows.length);
            $('#teacherImportModeLabel').text($('#teacherImportEmpMode').val() || 'auto');
            $('#teacherImportPreviewWrap').removeClass('d-none');
            setImportProgress(0, 'Ready', '');
        }

        var teacherImportRows = [];
        var staffImportRows = [];
        window.teacherQuickImportEmpMode = 'auto';

        function syncAddFormEmpNoMode() {
            var mode = $('input[name="employee_number_mode"]:checked').val() || 'auto';
            var $inp = $('#employee_number');
            if (!$inp.length) return;
            if (mode === 'auto') {
                $inp.prop('disabled', true).prop('required', false).val('');
                $('.emp-no-required-star').addClass('d-none');
            } else {
                $inp.prop('disabled', false).prop('required', true);
                $('.emp-no-required-star').removeClass('d-none');
            }
        }
        $(document).on('change', '.js-emp-no-mode', syncAddFormEmpNoMode);
        syncAddFormEmpNoMode();

        $(document).on('change', '.js-quick-emp-mode', function () {
            var mode = $('#quickTeacherRegForm input[name="employee_number_mode"]:checked').val();
            if (mode === 'custom') {
                $('#quickEmpNoWrap').show();
                $('#quick_employee_number').prop('required', true);
            } else {
                $('#quickEmpNoWrap').hide();
                $('#quick_employee_number').prop('required', false).val('');
            }
        });

        function validateTeacherPhoneInput($input, $errorDiv) {
            var phoneRegex = /^255\d{9}$/;
            var phoneValue = String($input.val() || '').replace(/\D/g, '');
            if (phoneValue.length > 12) phoneValue = phoneValue.substring(0, 12);
            $input.val(phoneValue);

            if (phoneValue.length === 0) {
                $input.removeClass('is-invalid is-valid');
                $errorDiv.hide();
                return false;
            }

            if (phoneRegex.test(phoneValue)) {
                $input.removeClass('is-invalid').addClass('is-valid');
                $errorDiv.hide();
                return true;
            }

            $input.removeClass('is-valid').addClass('is-invalid');
            if (!phoneValue.startsWith('255')) {
                $errorDiv.text('Phone number must start with 255').show();
            } else if (phoneValue.length < 12) {
                $errorDiv.text('Phone number must have 12 digits. Add ' + (12 - phoneValue.length) + ' more digit(s).').show();
            } else {
                $errorDiv.text('Phone number must have 12 digits: start with 255 followed by 9 digits').show();
            }
            return false;
        }

        $(document).on('input blur', '#quick_phone_number', function () {
            validateTeacherPhoneInput($(this), $('#quick_phone_error'));
        });

        $('#openQuickTeacherRegBtn').on('click', function () {
            if (!hasPermission('teacher_create')) {
                Swal.fire('Access Denied', 'Huna ruhusa ya kusajili walimu (teacher_create).', 'error');
                return;
            }
            $('#quickTeacherRegForm')[0].reset();
            $('#quickTeacherRegForm input[name="employee_number_mode"][value="auto"]').prop('checked', true).trigger('change');
            $('#quick_phone_number').removeClass('is-invalid is-valid');
            $('#quick_phone_error').hide();
            $('#quickTeacherRegErrors').addClass('d-none').empty();
            $('#quickTeacherRegModal').modal('show');
        });

        $('#quickTeacherRegForm').on('submit', function (e) {
            e.preventDefault();
            var phoneOk = validateTeacherPhoneInput($('#quick_phone_number'), $('#quick_phone_error'));
            if (!phoneOk) {
                $('#quick_phone_number').focus();
                return false;
            }
            var $btn = $('#quickTeacherRegSubmitBtn');
            var original = $btn.html();
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Saving...');
            $('#quickTeacherRegErrors').addClass('d-none').empty();

            var fd = new FormData(this);
            fd.set('quick_reg', '1');
            var mode = $('#quickTeacherRegForm input[name="employee_number_mode"]:checked').val() || 'auto';
            fd.set('employee_number_mode', mode);
            if (mode === 'auto') {
                fd.delete('employee_number');
            }

            $.ajax({
                url: "{{ route('save_teachers') }}",
                method: 'POST',
                data: fd,
                processData: false,
                contentType: false,
                success: function (res) {
                    $btn.prop('disabled', false).html(original);
                    $('#quickTeacherRegModal').modal('hide');
                    var smsLine = res.sms_success ? 'SMS sent.' : ('SMS: ' + (res.sms_message || 'not sent'));
                    Swal.fire({
                        icon: 'success',
                        title: 'Teacher registered',
                        html: 'Employee No / Username: <strong>' + (res.employee_number || '') + '</strong><br>Password: LastName + staff<br>' + smsLine,
                        confirmButtonColor: '#940000'
                    }).then(function () { location.reload(); });
                },
                error: function (xhr) {
                    $btn.prop('disabled', false).html(original);
                    var msg = (xhr.responseJSON && xhr.responseJSON.error) ? xhr.responseJSON.error : 'Failed to register teacher.';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        msg = Object.values(xhr.responseJSON.errors).join('<br>');
                    }
                    $('#quickTeacherRegErrors').removeClass('d-none').html(msg);
                }
            });
        });

        $('#downloadTeacherImportTemplateBtn').on('click', function () {
            if (!hasPermission('teacher_create')) {
                Swal.fire('Access Denied', 'Huna ruhusa ya kusajili walimu (teacher_create).', 'error');
                return;
            }
            if (typeof XLSX === 'undefined') {
                Swal.fire('Error', 'Excel library not loaded', 'error');
                return;
            }

            Swal.fire({
                title: 'Export template with',
                html: `
                    <p class="mb-2 text-start small">Default is Auto (no employee_number column). Custom includes employee_number.</p>
                    <div class="text-start" style="line-height:1.9;">
                        <label class="d-block"><input type="radio" name="qe_emp_mode" value="auto" checked> Auto employee no (unique on import)</label>
                        <label class="d-block"><input type="radio" name="qe_emp_mode" value="custom"> Custom employee no (column in Excel)</label>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: 'Export',
                confirmButtonColor: '#940000',
                preConfirm: function () {
                    var el = document.querySelector('input[name="qe_emp_mode"]:checked');
                    return el ? el.value : 'auto';
                }
            }).then(function (result) {
                if (!result.isConfirmed) return;
                var mode = result.value || 'auto';
                window.teacherQuickImportEmpMode = mode;

                var headers = ['first_name', 'middle_name', 'last_name', 'phone_number'];
                var example = ['John', 'A', 'Doe', '255612345678'];
                if (mode === 'custom') {
                    headers.push('employee_number');
                    example.push('EMP001');
                }

                var notes = [
                    ['NOTES'],
                    ['- Employee mode: ' + mode],
                    ['- phone_number: 255XXXXXXXXX (12 digits), unique'],
                    ['- Username = employee_number (auto-generated if Auto)'],
                    ['- Password = last_name + staff (e.g. Doestaff)'],
                    ['- Duplicate phone / employee_number will be rejected']
                ];

                var wsData = [headers, example, [], ...notes];
                var wb = XLSX.utils.book_new();
                var ws = XLSX.utils.aoa_to_sheet(wsData);
                ws['!cols'] = headers.map(function () { return { wch: 18 }; });
                XLSX.utils.book_append_sheet(wb, ws, 'Quick Teachers');
                XLSX.utils.book_append_sheet(wb, XLSX.utils.aoa_to_sheet([
                    ['employee_number_mode', mode],
                    ['Note', 'Import uses this mode. Auto = server generates unique employee numbers.']
                ]), 'Export Info');

                var schoolName = '{{ $school->school_name ?? "School" }}';
                var safeSchoolName = schoolName.replace(/[^a-z0-9]/gi, '_').toLowerCase();
                XLSX.writeFile(wb, safeSchoolName + '_teachers_quick_' + mode + '.xlsx');
            });
        });

        $('#openTeacherImportModalBtn').on('click', function () {
            if (!hasPermission('teacher_create')) {
                Swal.fire('Access Denied', 'Huna ruhusa ya kusajili walimu (teacher_create).', 'error');
                return;
            }

            Swal.fire({
                title: 'Import with',
                html: `
                    <p class="mb-2 text-start small">Must match the template you exported.</p>
                    <div class="text-start" style="line-height:1.9;">
                        <label class="d-block"><input type="radio" name="qi_emp_mode" value="auto" checked> Auto employee no</label>
                        <label class="d-block"><input type="radio" name="qi_emp_mode" value="custom"> Custom employee no</label>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: 'Continue',
                confirmButtonColor: '#940000',
                preConfirm: function () {
                    var el = document.querySelector('input[name="qi_emp_mode"]:checked');
                    return el ? el.value : 'auto';
                }
            }).then(function (result) {
                if (!result.isConfirmed) return;
                var mode = result.value || 'auto';
                window.teacherQuickImportEmpMode = mode;
                $('#teacherImportEmpMode').val(mode);
                $('#teacherImportModeLabel').text(mode);
                teacherImportRows = [];
                $('#teacherImportFile').val('');
                $('#teacherImportPreviewWrap').addClass('d-none');
                $('#teacherImportPreviewBody').empty();
                $('#teacherImportRowCount').text('0');
                setImportProgress(0, 'Ready', '');
                $('#teacherImportModal').modal('show');
            });
        });

        $('#resetTeacherImportBtn').on('click', function () {
            teacherImportRows = [];
            $('#teacherImportFile').val('');
            $('#teacherImportPreviewWrap').addClass('d-none');
            $('#teacherImportPreviewBody').empty();
            $('#teacherImportRowCount').text('0');
            setImportProgress(0, 'Ready', '');
        });

        $('#parseTeacherImportBtn').on('click', function () {
            if (typeof XLSX === 'undefined') {
                Swal.fire('Error', 'Excel library not loaded', 'error');
                return;
            }
            var input = document.getElementById('teacherImportFile');
            if (!input || !input.files || !input.files[0]) {
                Swal.fire('Error', 'Chagua file kwanza.', 'error');
                return;
            }

            var file = input.files[0];
            var reader = new FileReader();
            reader.onload = function (e) {
                try {
                    var data = new Uint8Array(e.target.result);
                    var wb = XLSX.read(data, { type: 'array' });
                    var sheetName = wb.SheetNames[0];
                    var ws = wb.Sheets[sheetName];
                    var aoa = XLSX.utils.sheet_to_json(ws, { header: 1, blankrows: false });
                    if (!aoa || aoa.length < 2) {
                        Swal.fire('Error', 'File haina data ya kutosha.', 'error');
                        return;
                    }

                    var rawHeaders = aoa[0] || [];
                    var headers = rawHeaders.map(normalizeHeader);

                    var idx = {};
                    headers.forEach(function (h, i) { if (h) idx[h] = i; });

                    var rows = [];
                    for (var r = 1; r < aoa.length; r++) {
                        var line = aoa[r];
                        if (!line || !line.length) continue;

                        // stop when first 7 required columns are empty
                        var isEmpty = true;
                        for (var c = 0; c < Math.min(line.length, 7); c++) {
                            if (String(line[c] || '').trim() !== '') { isEmpty = false; break; }
                        }
                        if (isEmpty) continue;

                        function col(name) {
                            var i = idx[name];
                            if (i === undefined) return '';
                            return String(line[i] ?? '').trim();
                        }

                        var row = {
                            first_name: col('first_name'),
                            middle_name: col('middle_name') || col('surname') || col('sname'),
                            last_name: col('last_name'),
                            phone_number: normalizePhone(col('phone_number')),
                            employee_number: col('employee_number')
                        };

                        rows.push(row);
                    }

                    if (!rows.length) {
                        Swal.fire('Error', 'Hakuna rows zilizopatikana.', 'error');
                        return;
                    }

                    // Validate required fields
                    var bad = rows.find(function (rr) { return requiredMissing(rr).length; });
                    if (bad) {
                        Swal.fire('Error', 'Kuna row ina missing fields: ' + requiredMissing(bad).join(', '), 'error');
                        return;
                    }

                    teacherImportRows = rows;
                    renderPreview(rows);
                    Swal.fire('Ready', 'Preview imekamilika. Bonyeza Import & Create Accounts kuanza.', 'success');
                } catch (err) {
                    Swal.fire('Error', 'Imeshindikana kusoma file: ' + (err.message || err), 'error');
                }
            };
            reader.onerror = function () {
                Swal.fire('Error', 'Imeshindikana kusoma file.', 'error');
            };
            reader.readAsArrayBuffer(file);
        });

        $('#startTeacherImportBtn').on('click', function () {
            if (!teacherImportRows.length) {
                Swal.fire('Error', 'Preview file kwanza.', 'error');
                return;
            }

            var total = teacherImportRows.length;
            var ok = 0;
            var fail = 0;
            var failures = [];

            $('#startTeacherImportBtn').prop('disabled', true);
            $('#parseTeacherImportBtn').prop('disabled', true);
            $('#resetTeacherImportBtn').prop('disabled', true);

            function postRow(i) {
                if (i >= total) {
                    setImportProgress(100, 'Done', 'Success: ' + ok + ' | Failed: ' + fail);
                    $('#startTeacherImportBtn').prop('disabled', false);
                    $('#parseTeacherImportBtn').prop('disabled', false);
                    $('#resetTeacherImportBtn').prop('disabled', false);

                    if (failures.length) {
                        var msg = failures.slice(0, 15).map(function (f) {
                            return 'Row ' + f.row + ': ' + f.msg;
                        }).join('<br>');
                        Swal.fire({
                            icon: fail ? 'warning' : 'success',
                            title: 'Import Completed',
                            html: 'Success: <b>' + ok + '</b>, Failed: <b>' + fail + '</b><br><br>' + msg
                        }).then(function () { location.reload(); });
                    } else {
                        Swal.fire('Success', 'All teachers registered successfully.', 'success').then(function () {
                            location.reload();
                        });
                    }
                    return;
                }

                var row = teacherImportRows[i];
                var pct = Math.round((i / total) * 100);
                setImportProgress(pct, 'Registering...', 'Row ' + (i + 1) + ' of ' + total + ', ' + (row.first_name || '') + ' ' + (row.last_name || ''));

                var mode = $('#teacherImportEmpMode').val() || window.teacherQuickImportEmpMode || 'auto';
                var payload = {
                    _token: $('meta[name="csrf-token"]').attr('content') || '{{ csrf_token() }}',
                    quick_reg: 1,
                    employee_number_mode: mode,
                    first_name: row.first_name,
                    middle_name: row.middle_name || '',
                    last_name: row.last_name,
                    phone_number: row.phone_number
                };
                if (mode === 'custom') {
                    payload.employee_number = row.employee_number;
                }

                $.ajax({
                    url: '{{ route("save_teachers") }}',
                    type: 'POST',
                    dataType: 'json',
                    data: payload
                }).done(function (res) {
                    if (res && res.success) ok++;
                    else {
                        fail++;
                        failures.push({ row: i + 1, msg: (res && (res.error || res.message)) ? (res.error || res.message) : 'Failed' });
                    }
                }).fail(function (xhr) {
                    fail++;
                    var msg = 'Failed';
                    if (xhr && xhr.responseJSON) {
                        if (xhr.responseJSON.error) msg = xhr.responseJSON.error;
                        else if (xhr.responseJSON.message) msg = xhr.responseJSON.message;
                        else if (xhr.responseJSON.errors) msg = Object.values(xhr.responseJSON.errors).flat()[0] || msg;
                    }
                    failures.push({ row: i + 1, msg: msg });
                }).always(function () {
                    postRow(i + 1);
                });
            }

            postRow(0);
        });

        // ---------------------------
        // Bulk STAFF Excel Template + Import
        // ---------------------------
        function staffRequiredMissing(row) {
            var missing = [];
            ['first_name', 'last_name', 'gender', 'national_id', 'employee_number', 'email', 'phone_number'].forEach(function (k) {
                if (!row[k]) missing.push(k);
            });
            return missing;
        }

        function setStaffImportProgress(pct, label, meta) {
            pct = Math.max(0, Math.min(100, pct));
            $('#staffImportProgressBar').css('width', pct + '%');
            $('#staffImportProgressPercent').text(pct + '%');
            if (label) $('#staffImportProgressLabel').text(label);
            if (meta !== undefined) $('#staffImportProgressMeta').text(meta || '');
        }

        function renderStaffPreview(rows) {
            var $body = $('#staffImportPreviewBody');
            $body.empty();
            var max = Math.min(rows.length, 20);
            for (var i = 0; i < max; i++) {
                var r = rows[i] || {};
                $body.append(
                    '<tr>' +
                    '<td>' + (i + 1) + '</td>' +
                    '<td>' + (r.first_name || '') + '</td>' +
                    '<td>' + (r.last_name || '') + '</td>' +
                    '<td>' + (r.gender || '') + '</td>' +
                    '<td>' + (r.national_id || '') + '</td>' +
                    '<td>' + (r.employee_number || '') + '</td>' +
                    '<td>' + (r.email || '') + '</td>' +
                    '<td>' + (r.phone_number || '') + '</td>' +
                    '<td>' + (r.profession_id || '') + '</td>' +
                    '</tr>'
                );
            }
            $('#staffImportRowCount').text(rows.length);
            $('#staffImportPreviewWrap').removeClass('d-none');
            setStaffImportProgress(0, 'Ready', '');
        }

        $('#downloadStaffImportTemplateBtn').on('click', function () {
            if (typeof XLSX === 'undefined') {
                Swal.fire('Error', 'Excel library not loaded', 'error');
                return;
            }

            var headers = [
                'first_name', 'middle_name', 'last_name', 'gender',
                'national_id', 'employee_number', 'email', 'phone_number',
                'profession_id',
                'qualification', 'specialization', 'experience',
                'date_of_birth', 'date_hired', 'address',
                'bank_account_number', 'position', 'status'
            ];

            var example = [
                'Jane', '', 'Doe', 'Female',
                '1999010100010002', 'STF001', 'jane.doe@example.com', '255612345679',
                '',
                '', '', '',
                '2000-01-01', '2026-01-01', '',
                '', '', 'Active'
            ];

            var notes = [
                ['NOTES'],
                ['- gender: Male/Female'],
                ['- phone_number: 255XXXXXXXXX (12 digits)'],
                ['- profession_id: required (id ya position kwenye Staff Professions).'],
                ['- status: Active/Inactive (optional, default Active)'],
                ['- Mfumo utatengeneza fingerprint_id automatically, na password itakuwa first_name.']
            ];

            var wsData = [headers, example, [], ...notes];
            var wb = XLSX.utils.book_new();
            var ws = XLSX.utils.aoa_to_sheet(wsData);
            ws['!cols'] = headers.map(function () { return { wch: 20 }; });
            XLSX.utils.book_append_sheet(wb, ws, 'Staff Template');

            var schoolName = '{{ $school->school_name ?? "School" }}';
            var safeSchoolName = schoolName.replace(/[^a-z0-9]/gi, '_').toLowerCase();
            XLSX.writeFile(wb, safeSchoolName + '_staff_import_template.xlsx');
        });

        $('#openStaffImportModalBtn').on('click', function () {
            if (!hasPermission('staff_create')) {
                Swal.fire('Access Denied', 'Huna ruhusa ya kusajili staff (staff_create).', 'error');
                return;
            }
            staffImportRows = [];
            $('#staffImportFile').val('');
            $('#staffImportPreviewWrap').addClass('d-none');
            $('#staffImportPreviewBody').empty();
            $('#staffImportRowCount').text('0');
            setStaffImportProgress(0, 'Ready', '');
            $('#staffImportModal').modal('show');
        });

        $('#resetStaffImportBtn').on('click', function () {
            staffImportRows = [];
            $('#staffImportFile').val('');
            $('#staffImportPreviewWrap').addClass('d-none');
            $('#staffImportPreviewBody').empty();
            $('#staffImportRowCount').text('0');
            setStaffImportProgress(0, 'Ready', '');
        });

        $('#parseStaffImportBtn').on('click', function () {
            if (typeof XLSX === 'undefined') {
                Swal.fire('Error', 'Excel library not loaded', 'error');
                return;
            }
            var input = document.getElementById('staffImportFile');
            if (!input || !input.files || !input.files[0]) {
                Swal.fire('Error', 'Chagua file kwanza.', 'error');
                return;
            }

            var file = input.files[0];
            var reader = new FileReader();
            reader.onload = function (e) {
                try {
                    var data = new Uint8Array(e.target.result);
                    var wb = XLSX.read(data, { type: 'array' });
                    var sheetName = wb.SheetNames[0];
                    var ws = wb.Sheets[sheetName];
                    var aoa = XLSX.utils.sheet_to_json(ws, { header: 1, blankrows: false });
                    if (!aoa || aoa.length < 2) {
                        Swal.fire('Error', 'File haina data ya kutosha.', 'error');
                        return;
                    }

                    var rawHeaders = aoa[0] || [];
                    var headers = rawHeaders.map(normalizeHeader);

                    var idx = {};
                    headers.forEach(function (h, i) { if (h) idx[h] = i; });

                    var rows = [];
                    for (var r = 1; r < aoa.length; r++) {
                        var line = aoa[r];
                        if (!line || !line.length) continue;

                        var isEmpty = true;
                        for (var c = 0; c < Math.min(line.length, 7); c++) {
                            if (String(line[c] || '').trim() !== '') { isEmpty = false; break; }
                        }
                        if (isEmpty) continue;

                        function col(name) {
                            var i = idx[name];
                            if (i === undefined) return '';
                            return String(line[i] ?? '').trim();
                        }

                        var row = {
                            first_name: col('first_name'),
                            middle_name: col('middle_name'),
                            last_name: col('last_name'),
                            gender: normalizeGender(col('gender')),
                            national_id: col('national_id'),
                            employee_number: col('employee_number'),
                            email: col('email'),
                            phone_number: normalizePhone(col('phone_number')),
                            profession_id: col('profession_id'),
                            qualification: col('qualification'),
                            specialization: col('specialization'),
                            experience: col('experience'),
                            date_of_birth: col('date_of_birth'),
                            date_hired: col('date_hired'),
                            address: col('address'),
                            bank_account_number: col('bank_account_number'),
                            position: col('position'),
                            status: col('status') || 'Active'
                        };

                        rows.push(row);
                    }

                    if (!rows.length) {
                        Swal.fire('Error', 'Hakuna rows zilizopatikana.', 'error');
                        return;
                    }

                    var bad = rows.find(function (rr) { return staffRequiredMissing(rr).length; });
                    if (bad) {
                        Swal.fire('Error', 'Kuna row ina missing fields: ' + staffRequiredMissing(bad).join(', '), 'error');
                        return;
                    }

                    staffImportRows = rows;
                    renderStaffPreview(rows);
                    Swal.fire('Ready', 'Preview imekamilika. Bonyeza Register Staff kuanza.', 'success');
                } catch (err) {
                    Swal.fire('Error', 'Imeshindikana kusoma file: ' + (err.message || err), 'error');
                }
            };
            reader.onerror = function () {
                Swal.fire('Error', 'Imeshindikana kusoma file.', 'error');
            };
            reader.readAsArrayBuffer(file);
        });

        $('#startStaffImportBtn').on('click', function () {
            if (!staffImportRows.length) {
                Swal.fire('Error', 'Preview file kwanza.', 'error');
                return;
            }

            var total = staffImportRows.length;
            var ok = 0;
            var fail = 0;
            var failures = [];

            $('#startStaffImportBtn').prop('disabled', true);
            $('#parseStaffImportBtn').prop('disabled', true);
            $('#resetStaffImportBtn').prop('disabled', true);

            function postRow(i) {
                if (i >= total) {
                    setStaffImportProgress(100, 'Done', 'Success: ' + ok + ' | Failed: ' + fail);
                    $('#startStaffImportBtn').prop('disabled', false);
                    $('#parseStaffImportBtn').prop('disabled', false);
                    $('#resetStaffImportBtn').prop('disabled', false);

                    if (failures.length) {
                        var msg = failures.slice(0, 15).map(function (f) {
                            return 'Row ' + f.row + ': ' + f.msg;
                        }).join('<br>');
                        Swal.fire({
                            icon: fail ? 'warning' : 'success',
                            title: 'Import Completed',
                            html: 'Success: <b>' + ok + '</b>, Failed: <b>' + fail + '</b><br><br>' + msg
                        }).then(function () { location.reload(); });
                    } else {
                        Swal.fire('Success', 'All staff registered successfully.', 'success').then(function () {
                            location.reload();
                        });
                    }
                    return;
                }

                var row = staffImportRows[i];
                var pct = Math.round((i / total) * 100);
                setStaffImportProgress(pct, 'Registering...', 'Row ' + (i + 1) + ' of ' + total + ', ' + (row.first_name || '') + ' ' + (row.last_name || ''));

                $.ajax({
                    url: '{{ route("save_other_staff") }}',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        _token: $('meta[name=\"csrf-token\"]').attr('content') || '{{ csrf_token() }}',
                        first_name: row.first_name,
                        middle_name: row.middle_name,
                        last_name: row.last_name,
                        gender: row.gender,
                        national_id: row.national_id,
                        employee_number: row.employee_number,
                        email: row.email,
                        phone_number: row.phone_number,
                        profession_id: row.profession_id || '',
                        qualification: row.qualification,
                        specialization: row.specialization,
                        experience: row.experience,
                        date_of_birth: row.date_of_birth,
                        date_hired: row.date_hired,
                        address: row.address,
                        bank_account_number: row.bank_account_number,
                        position: row.position,
                        status: row.status
                    }
                }).done(function (res) {
                    if (res && res.success) ok++;
                    else {
                        fail++;
                        failures.push({ row: i + 1, msg: (res && (res.error || res.message)) ? (res.error || res.message) : 'Failed' });
                    }
                }).fail(function (xhr) {
                    fail++;
                    var msg = 'Failed';
                    if (xhr && xhr.responseJSON) {
                        if (xhr.responseJSON.error) msg = xhr.responseJSON.error;
                        else if (xhr.responseJSON.message) msg = xhr.responseJSON.message;
                        else if (xhr.responseJSON.errors) msg = Object.values(xhr.responseJSON.errors).flat()[0] || msg;
                    }
                    failures.push({ row: i + 1, msg: msg });
                }).always(function () {
                    postRow(i + 1);
                });
            }

            postRow(0);
        });

        // Export to Excel (JavaScript only)
        $('#exportTeacherAttendanceExcelBtn').on('click', function() {
            if (!currentFilteredRecords || currentFilteredRecords.length === 0) {
                Swal.fire('Error', 'No data to export. Please generate overview first.', 'error');
                return;
            }
            exportTeacherAttendanceToExcel();
        });

        // Export to PDF (JavaScript only)
        $('#exportTeacherAttendancePdfBtn').on('click', function() {
            if (!currentFilteredRecords || currentFilteredRecords.length === 0) {
                Swal.fire('Error', 'No data to export. Please generate overview first.', 'error');
                return;
            }
            exportTeacherAttendanceToPdf();
        });

        // Load Teacher Fingerprint Attendance Overview
        function loadTeacherFingerprintAttendanceOverview(searchType, searchDate, searchMonth, searchYear) {
            // Show loading message
            $('#teacherFingerprintAttendanceOverviewContent').html(`
                <div class="text-center py-4">
                    <div class="spinner-border text-primary-custom" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2 mb-0">Loading attendance records from device...</p>
                </div>
            `);

            // Load all records from API (filtered to teachers only)
            var allRecords = [];
            var currentPage = 1;
            var totalPages = null;

            function fetchPage(page) {
                $.ajax({
                    url: '{{ url("api/attendance/all-teachers") }}',
                    type: 'GET',
                    data: {
                        page: page
                    },
                    dataType: 'json',
                    timeout: 15000,
                    success: function(data) {
                        if (data.success && data.data) {
                            allRecords = allRecords.concat(data.data);

                            if (data.pagination && data.pagination.current_page < data.pagination.last_page) {
                                fetchPage(page + 1);
                            } else {
                                // All pages loaded, now process the data
                                // Get total teachers count from database (all teachers, not just with fingerprint_id)
                                var totalTeachers = {{ \App\Models\Teacher::count() }};
                                processTeacherFingerprintOverview(allRecords, searchType, searchDate, totalTeachers, false, searchMonth, searchYear);
                            }
                        } else {
                            $('#teacherFingerprintAttendanceOverviewContent').html(`
                                <div class="alert alert-danger">
                                    <i class="bi bi-exclamation-triangle"></i> Failed to load attendance data.
                                </div>
                            `);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('API failed, trying local database:', error);
                        // If API fails, try local database
                        var totalTeachers = {{ \App\Models\Teacher::count() }};
                        loadFromLocalDatabaseForTeachers(searchType, searchDate, totalTeachers, true, searchMonth, searchYear);
                    }
                });
            }

            fetchPage(1);
        }

        // Load from Local Database for Teachers
        function loadFromLocalDatabaseForTeachers(searchType, searchDate, totalTeachers, apiFailed = false, searchMonth, searchYear) {
            var allRecords = [];
            var currentPage = 1;

            // Show loading message
            $('#teacherFingerprintAttendanceOverviewContent').html(`
                <div class="text-center py-4">
                    <div class="spinner-border text-primary-custom" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2 mb-0">${apiFailed ? 'Loading from local database (API unavailable)...' : 'Loading attendance records from local database...'}</p>
                </div>
            `);

            function fetchPage(page) {
                $.ajax({
                    url: '{{ url("api/attendance/teachers-fingerprint") }}',
                    type: 'GET',
                    data: {
                        page: page,
                        date: searchDate
                    },
                    dataType: 'json',
                    success: function(data) {
                        if (data.success && data.data) {
                            allRecords = allRecords.concat(data.data);

                            if (data.pagination && data.pagination.current_page < data.pagination.last_page) {
                                fetchPage(page + 1);
                            } else {
                                // All pages loaded, now process the data
                                processTeacherFingerprintOverview(allRecords, searchType, searchDate, totalTeachers, apiFailed, null, null);
                            }
                        } else {
                            const message = apiFailed
                                ? 'No attendance data found in local database.'
                                : 'Failed to load attendance data';
                            $('#teacherFingerprintAttendanceOverviewContent').html(`<div class="alert ${apiFailed ? 'alert-warning' : 'alert-danger'}">${message}</div>`);
                        }
                    },
                    error: function(xhr) {
                        $('#teacherFingerprintAttendanceOverviewContent').html('<div class="alert alert-danger">Error loading attendance data from local database</div>');
                    }
                });
            }

            fetchPage(1);
        }

        // Process Teacher Fingerprint Attendance Overview Data
        function processTeacherFingerprintOverview(records, searchType, searchDate, totalTeachers, apiFailed = false, searchMonth, searchYear) {
            // Filter records by date based on searchType
            var filteredRecords = filterTeacherRecordsByDate(records, searchType, searchDate, searchMonth, searchYear);

            // Calculate statistics
            var stats = calculateTeacherFingerprintStats(filteredRecords, totalTeachers);

            // Store for export
            currentFilteredRecords = filteredRecords;
            currentSearchType = searchType;
            currentSearchMonth = searchMonth;
            currentSearchYear = searchYear;
            currentTotalTeachers = totalTeachers;

            // Display overview
            displayTeacherFingerprintAttendanceOverview(stats, searchType, apiFailed, filteredRecords, totalTeachers, searchMonth, searchYear);

            // Generate charts
            generateTeacherFingerprintAttendanceCharts(filteredRecords, searchType, totalTeachers);
        }

        // Filter Teacher Records by Date
        function filterTeacherRecordsByDate(records, searchType, searchDate, searchMonth, searchYear) {
            var filtered = [];
            var searchDateObj = new Date(searchDate);

            records.forEach(function(rec) {
                if (!rec.attendance_date) return;

                var recordDate = new Date(rec.attendance_date);
                var match = false;

                if (searchType === 'day') {
                    match = recordDate.toDateString() === searchDateObj.toDateString();
                } else if (searchType === 'month') {
                    if (searchMonth) {
                        var monthParts = searchMonth.split('-');
                        var monthYear = parseInt(monthParts[0]);
                        var monthMonth = parseInt(monthParts[1]) - 1; // JavaScript months are 0-indexed
                        match = recordDate.getMonth() === monthMonth &&
                                recordDate.getFullYear() === monthYear;
                    } else {
                        match = recordDate.getMonth() === searchDateObj.getMonth() &&
                                recordDate.getFullYear() === searchDateObj.getFullYear();
                    }
                } else if (searchType === 'year') {
                    var year = searchYear ? parseInt(searchYear) : searchDateObj.getFullYear();
                    match = recordDate.getFullYear() === year;
                }

                if (match) {
                    filtered.push(rec);
                }
            });

            return filtered;
        }

        // Calculate Teacher Fingerprint Statistics
        function calculateTeacherFingerprintStats(records, totalTeachers) {
            var stats = {
                total_records: records.length,
                checked_in: 0,
                checked_out: 0,
                both: 0,
                unique_teachers: new Set(),
                total_teachers: totalTeachers || 0,
                chart_data: {
                    labels: [],
                    checked_in: [],
                    checked_out: [],
                    total_teachers: []
                }
            };

            records.forEach(function(rec) {
                var hasCheckIn = rec.check_in_time && rec.check_in_time.trim() !== '';
                var hasCheckOut = rec.check_out_time && rec.check_out_time.trim() !== '';
                var fingerprintId = (rec.user && rec.user.enroll_id) || (rec.teacher_info && rec.teacher_info.teacherID) || '';

                if (fingerprintId) {
                    stats.unique_teachers.add(fingerprintId);
                }

                if (hasCheckIn && hasCheckOut) {
                    stats.both++;
                } else if (hasCheckIn) {
                    stats.checked_in++;
                } else if (hasCheckOut) {
                    stats.checked_out++;
                }

                // Chart data by date
                if (rec.attendance_date) {
                    var dateLabel = rec.attendance_date;
                    var dateIndex = stats.chart_data.labels.indexOf(dateLabel);

                    if (dateIndex === -1) {
                        dateIndex = stats.chart_data.labels.length;
                        stats.chart_data.labels.push(dateLabel);
                        stats.chart_data.checked_in.push(0);
                        stats.chart_data.checked_out.push(0);
                        stats.chart_data.total_teachers.push(totalTeachers || 0);
                    }

                    if (hasCheckIn) stats.chart_data.checked_in[dateIndex]++;
                    if (hasCheckOut) stats.chart_data.checked_out[dateIndex]++;
                }
            });

            stats.unique_teachers_count = stats.unique_teachers.size;
            stats.teachers_with_attendance = stats.unique_teachers_count;
            stats.teachers_without_attendance = Math.max(0, stats.total_teachers - stats.teachers_with_attendance);
            stats.attendance_rate = stats.total_teachers > 0 ?
                ((stats.teachers_with_attendance / stats.total_teachers) * 100).toFixed(1) : 0;
            stats.present_rate = stats.total_teachers > 0 ?
                (((stats.checked_in + stats.both) / stats.total_teachers) * 100).toFixed(1) : 0;

            return stats;
        }

        // Display Teacher Fingerprint Attendance Overview
        function displayTeacherFingerprintAttendanceOverview(stats, searchType, apiFailed = false, filteredRecords = [], totalTeachers = 0, searchMonth = null, searchYear = null) {
            var html = '';

            if (apiFailed) {
                html += `
                    <div class="alert alert-warning alert-dismissible fade show mb-3" role="alert">
                        <i class="bi bi-exclamation-triangle"></i> <strong>Note:</strong> External API is unavailable. Showing data from local database.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
            }

            // Check if no attendance was collected
            if (stats.total_records === 0 || stats.teachers_with_attendance === 0) {
                html += '<div class="alert alert-info text-center" role="alert">';
                html += '<i class="bi bi-info-circle"></i> <strong>No attendance collected</strong>';
                html += '</div>';
                $('#teacherFingerprintAttendanceOverviewContent').html(html);
                // Hide export buttons
                $('#exportTeacherAttendanceExcelBtn, #exportTeacherAttendancePdfBtn').hide();
                return;
            }

            // Show export buttons if search type is month or year
            if (searchType === 'month' || searchType === 'year') {
                $('#exportTeacherAttendanceExcelBtn, #exportTeacherAttendancePdfBtn').show();
            } else {
                $('#exportTeacherAttendanceExcelBtn, #exportTeacherAttendancePdfBtn').hide();
            }

            // Only show summary cards for day view
            if (searchType === 'day') {
                html += '<div class="row mb-3">';
                html += '<div class="col-md-3"><div class="card bg-success"><div class="card-body text-center" style="color: #ffffff;"><h4 style="color: #ffffff;">' + (stats.checked_in + stats.both) + '</h4><p class="mb-0" style="color: #ffffff;">Checked In</p><small style="color: #ffffff;">out of ' + stats.total_teachers + ' teachers</small></div></div></div>';
                html += '<div class="col-md-3"><div class="card bg-primary"><div class="card-body text-center" style="color: #ffffff;"><h4 style="color: #ffffff;">' + (stats.checked_out + stats.both) + '</h4><p class="mb-0" style="color: #ffffff;">Checked Out</p><small style="color: #ffffff;">out of ' + stats.total_teachers + ' teachers</small></div></div></div>';
                html += '<div class="col-md-3"><div class="card bg-info"><div class="card-body text-center" style="color: #ffffff;"><h4 style="color: #ffffff;">' + stats.teachers_with_attendance + '</h4><p class="mb-0" style="color: #ffffff;">Present</p><small style="color: #ffffff;">out of ' + stats.total_teachers + ' teachers</small></div></div></div>';
                html += '<div class="col-md-3"><div class="card bg-warning"><div class="card-body text-center" style="color: #ffffff;"><h4 style="color: #ffffff;">' + stats.teachers_without_attendance + '</h4><p class="mb-0" style="color: #ffffff;">Absent</p><small style="color: #ffffff;">out of ' + stats.total_teachers + ' teachers</small></div></div></div>';
                html += '</div>';

                html += '<div class="card mb-3">';
                html += '<div class="card-header bg-primary-custom text-white"><h6 class="mb-0">Summary & Comparison</h6></div>';
                html += '<div class="card-body">';
                html += '<div class="row">';
                html += '<div class="col-md-6">';
                html += '<p><strong>Total Teachers:</strong> ' + stats.total_teachers + '</p>';
                html += '<p><strong>Present:</strong> ' + stats.teachers_with_attendance + '</p>';
                html += '<p><strong>Absent:</strong> ' + stats.teachers_without_attendance + '</p>';
                html += '</div>';
                html += '<div class="col-md-6">';
                html += '<p><strong>Total Checked In:</strong> ' + (stats.checked_in + stats.both) + ' / ' + stats.total_teachers + '</p>';
                html += '<p><strong>Total Checked Out:</strong> ' + (stats.checked_out + stats.both) + ' / ' + stats.total_teachers + '</p>';
                html += '<p><strong>Attendance Rate:</strong> <span class="badge bg-success">' + stats.attendance_rate + '%</span></p>';
                html += '<p><strong>Present Rate (Checked In):</strong> <span class="badge bg-info">' + stats.present_rate + '%</span></p>';
                html += '</div>';
                html += '</div>';
                html += '</div></div>';
            }

            $('#teacherFingerprintAttendanceOverviewContent').html(html);
        }

        // Generate Teacher Fingerprint Attendance Charts
        var teacherFingerprintAttendanceChart = null;
        var teacherFingerprintStatusChart = null;

        function generateTeacherFingerprintAttendanceCharts(records, searchType, totalTeachers) {
            // Destroy existing charts if they exist
            if (teacherFingerprintAttendanceChart) {
                teacherFingerprintAttendanceChart.destroy();
            }
            if (teacherFingerprintStatusChart) {
                teacherFingerprintStatusChart.destroy();
            }

            // Check if Chart.js is available
            if (typeof Chart === 'undefined') {
                console.warn('Chart.js is not loaded. Please include Chart.js library.');
                return;
            }

            var ctx1 = document.getElementById('teacherFingerprintAttendanceChart');
            var ctx2 = document.getElementById('teacherFingerprintStatusChart');

            if (!ctx1 || !ctx2) return;

            // Calculate chart data
            var stats = calculateTeacherFingerprintStats(records, totalTeachers);

            // For month/year, show bar chart and pie chart
            if (searchType === 'month' || searchType === 'year') {
                var presentPercent = stats.total_teachers > 0 ? ((stats.teachers_with_attendance / stats.total_teachers) * 100).toFixed(1) : 0;
                var absentPercent = stats.total_teachers > 0 ? ((stats.teachers_without_attendance / stats.total_teachers) * 100).toFixed(1) : 0;

                // Show both charts
                if (ctx1 && ctx1.parentElement) {
                    ctx1.parentElement.parentElement.style.display = 'block';
                }
                if (ctx2 && ctx2.parentElement) {
                    ctx2.parentElement.parentElement.style.display = 'block';
                }

                // Bar Chart - Present vs Absent (count)
                teacherFingerprintAttendanceChart = new Chart(ctx1, {
                    type: 'bar',
                    data: {
                        labels: ['Present', 'Absent'],
                        datasets: [{
                            label: 'Number of Teachers',
                            data: [stats.teachers_with_attendance, stats.teachers_without_attendance],
                            backgroundColor: ['#28a745', '#dc3545']
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.parsed.y + ' teachers';
                                    }
                                }
                            }
                        }
                    }
                });

                // Status Distribution Chart (Pie Chart) - Present vs Absent
                teacherFingerprintStatusChart = new Chart(ctx2, {
                    type: 'pie',
                    data: {
                        labels: ['Present (' + presentPercent + '%)', 'Absent (' + absentPercent + '%)'],
                        datasets: [{
                            data: [stats.teachers_with_attendance, stats.teachers_without_attendance],
                            backgroundColor: [
                                '#28a745',
                                '#dc3545'
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        var label = context.label || '';
                                        var value = context.parsed || 0;
                                        var total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        var percentage = ((value / total) * 100).toFixed(1);
                                        return label + ': ' + value + ' (' + percentage + '%)';
                                    }
                                }
                            }
                        }
                    }
                });
            } else {
                // For day view, show both charts
                if (ctx1 && ctx1.parentElement) {
                    ctx1.parentElement.parentElement.style.display = 'block';
                }
                if (ctx2 && ctx2.parentElement) {
                    ctx2.parentElement.parentElement.style.display = 'block';
                }

                // Attendance Chart (Bar Chart)
                teacherFingerprintAttendanceChart = new Chart(ctx1, {
                    type: 'bar',
                    data: {
                        labels: stats.chart_data.labels || [],
                        datasets: [{
                            label: 'Checked In',
                            data: stats.chart_data.checked_in || [],
                            backgroundColor: '#28a745'
                        }, {
                            label: 'Checked Out',
                            data: stats.chart_data.checked_out || [],
                            backgroundColor: '#007bff'
                        }, {
                            label: 'Total Teachers',
                            data: stats.chart_data.total_teachers || [],
                            backgroundColor: '#ffc107',
                            type: 'line',
                            borderColor: '#ffc107',
                            borderWidth: 2,
                            fill: false,
                            pointRadius: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: Math.max(totalTeachers || 0, ...(stats.chart_data.checked_in || []), ...(stats.chart_data.checked_out || []))
                            }
                        }
                    }
                });

                // Status Distribution Chart (Pie Chart)
                teacherFingerprintStatusChart = new Chart(ctx2, {
                    type: 'pie',
                    data: {
                        labels: ['Present', 'Absent'],
                        datasets: [{
                            data: [stats.teachers_with_attendance, stats.teachers_without_attendance],
                            backgroundColor: [
                                '#28a745',
                                '#dc3545'
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        var label = context.label || '';
                                        var value = context.parsed || 0;
                                        var total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        var percentage = ((value / total) * 100).toFixed(1);
                                        return label + ': ' + value + ' (' + percentage + '%)';
                                    }
                                }
                            }
                        }
                    }
                });
            }
        }

        // Display Teacher Attendance Table
        function displayTeacherAttendanceTable(records, totalTeachers, searchMonth, searchYear) {
            // Calculate working days (excluding weekends)
            var startDate, endDate;
            if (searchMonth) {
                var monthParts = searchMonth.split('-');
                startDate = new Date(parseInt(monthParts[0]), parseInt(monthParts[1]) - 1, 1);
                endDate = new Date(parseInt(monthParts[0]), parseInt(monthParts[1]), 0);
                if (endDate > new Date()) endDate = new Date();
            } else if (searchYear) {
                startDate = new Date(parseInt(searchYear), 0, 1);
                endDate = new Date(parseInt(searchYear), 11, 31);
                if (endDate > new Date()) endDate = new Date();
            } else {
                return ''; // No table for day view
            }

            // Calculate working days
            var workingDays = 0;
            var current = new Date(startDate);
            while (current <= endDate) {
                if (current.getDay() !== 0 && current.getDay() !== 6) { // Not Sunday or Saturday
                    workingDays++;
                }
                current.setDate(current.getDate() + 1);
            }

            // Group records by teacher
            var teacherMap = {};
            records.forEach(function(rec) {
                var teacherId = (rec.teacher_info && rec.teacher_info.teacherID) || (rec.user && rec.user.enroll_id) || '';
                if (!teacherId) return;

                if (!teacherMap[teacherId]) {
                    teacherMap[teacherId] = {
                        id: teacherId,
                        name: (rec.teacher_info && rec.teacher_info.full_name) || (rec.user && rec.user.name) || 'N/A',
                        position: (rec.teacher_info && rec.teacher_info.position) || 'N/A',
                        presentDates: new Set()
                    };
                }

                if (rec.check_in_time && rec.check_in_time.trim() !== '') {
                    teacherMap[teacherId].presentDates.add(rec.attendance_date);
                }
            });

            // Get all teachers from blade (passed from controller)
            var allTeachers = @json($teachers ?? []);

            // Build complete teacher list
            var completeTeacherList = [];
            allTeachers.forEach(function(teacher) {
                var teacherId = teacher.id || teacher.fingerprint_id || '';
                var fullName = (teacher.first_name || '') + ' ' + (teacher.middle_name ? teacher.middle_name + ' ' : '') + (teacher.last_name || '');
                fullName = fullName.trim() || 'N/A';

                var teacherData = teacherMap[teacherId] || {
                    id: teacherId,
                    name: fullName,
                    position: teacher.position || 'N/A',
                    presentDates: new Set()
                };

                completeTeacherList.push(teacherData);
            });

            // Sort by name
            completeTeacherList.sort(function(a, b) {
                return a.name.localeCompare(b.name);
            });

            var html = '<div class="card mt-4">';
            html += '<div class="card-header bg-primary-custom text-white d-flex justify-content-between align-items-center">';
            html += '<h6 class="mb-0"><i class="bi bi-table"></i> Teacher Attendance Records</h6>';
            html += '</div>';
            html += '<div class="card-body">';
            html += '<div class="table-responsive">';
            html += '<table class="table table-striped table-hover" id="teacherAttendanceOverviewTable">';
            html += '<thead class="bg-light">';
            html += '<tr>';
            html += '<th>#</th>';
            html += '<th>Teacher Name</th>';
            html += '<th>Position</th>';
            html += '<th>Days Present</th>';
            html += '<th>Days Absent</th>';
            html += '<th>Working Days</th>';
            html += '</tr>';
            html += '</thead>';
            html += '<tbody>';

            completeTeacherList.forEach(function(teacher, index) {
                var daysPresent = teacher.presentDates.size;
                var daysAbsent = Math.max(0, workingDays - daysPresent);

                html += '<tr>';
                html += '<td>' + (index + 1) + '</td>';
                html += '<td><strong>' + teacher.name + '</strong></td>';
                html += '<td>' + teacher.position + '</td>';
                html += '<td><span class="badge bg-success">' + daysPresent + '</span></td>';
                html += '<td><span class="badge bg-danger">' + daysAbsent + '</span></td>';
                html += '<td>' + workingDays + '</td>';
                html += '</tr>';
            });

            html += '</tbody>';
            html += '</table>';
            html += '</div>';
            html += '</div>';
            html += '</div>';

            // Add attendance records table
            if (attendanceRecordsList.length > 0) {
                html += '<div class="card mt-4">';
                html += '<div class="card-header bg-primary-custom text-white d-flex justify-content-between align-items-center">';
                html += '<h6 class="mb-0"><i class="bi bi-list-check"></i> Attendance Records</h6>';
                html += '</div>';
                html += '<div class="card-body">';
                html += '<div class="table-responsive">';
                html += '<table class="table table-striped table-hover" id="teacherAttendanceRecordsTable">';
                html += '<thead class="bg-light">';
                html += '<tr>';
                html += '<th>#</th>';
                html += '<th>Teacher Name</th>';
                html += '<th>Date</th>';
                html += '<th>Check In</th>';
                html += '<th>Check Out</th>';
                html += '<th>Status</th>';
                html += '</tr>';
                html += '</thead>';
                html += '<tbody>';

                attendanceRecordsList.forEach(function(record, index) {
                    html += '<tr>';
                    html += '<td>' + (index + 1) + '</td>';
                    html += '<td><strong>' + record.teacherName + '</strong></td>';
                    html += '<td>' + record.date + '</td>';
                    html += '<td>' + (record.checkIn || '-') + '</td>';
                    html += '<td>' + (record.checkOut || '-') + '</td>';
                    html += '<td><span class="badge bg-info">' + (record.status || '-') + '</span></td>';
                    html += '</tr>';
                });

                html += '</tbody>';
                html += '</table>';
                html += '</div>';
                html += '</div>';
                html += '</div>';
            }

            return html;
        }

        // Export Teacher Attendance to Excel (JavaScript)
        function exportTeacherAttendanceToExcel() {
            if (typeof XLSX === 'undefined') {
                Swal.fire('Error', 'Excel export library not loaded', 'error');
                return;
            }

            // Get school name and build title (caps)
            var schoolName = '{{ $school->school_name ?? "School" }}';
            var reportTitle = '';
            if (currentSearchType === 'month' && currentSearchMonth) {
                var monthParts = currentSearchMonth.split('-');
                var monthNames = ['JANUARY', 'FEBRUARY', 'MARCH', 'APRIL', 'MAY', 'JUNE', 'JULY', 'AUGUST', 'SEPTEMBER', 'OCTOBER', 'NOVEMBER', 'DECEMBER'];
                reportTitle = 'TEACHER ATTENDANCE IN ' + monthNames[parseInt(monthParts[1]) - 1] + ' ' + monthParts[0];
            } else if (currentSearchType === 'year' && currentSearchYear) {
                reportTitle = 'TEACHER ATTENDANCE IN ' + currentSearchYear;
            } else {
                reportTitle = 'TEACHER ATTENDANCE';
            }

            // Calculate working days
            var startDate, endDate;
            if (currentSearchMonth) {
                var monthParts = currentSearchMonth.split('-');
                startDate = new Date(parseInt(monthParts[0]), parseInt(monthParts[1]) - 1, 1);
                endDate = new Date(parseInt(monthParts[0]), parseInt(monthParts[1]), 0);
                if (endDate > new Date()) endDate = new Date();
            } else if (currentSearchYear) {
                startDate = new Date(parseInt(currentSearchYear), 0, 1);
                endDate = new Date(parseInt(currentSearchYear), 11, 31);
                if (endDate > new Date()) endDate = new Date();
            }

            var workingDays = 0;
            var current = new Date(startDate);
            while (current <= endDate) {
                if (current.getDay() !== 0 && current.getDay() !== 6) {
                    workingDays++;
                }
                current.setDate(current.getDate() + 1);
            }

            // Group records by teacher
            var teacherMap = {};
            currentFilteredRecords.forEach(function(rec) {
                var teacherId = (rec.teacher_info && rec.teacher_info.teacherID) || (rec.user && rec.user.enroll_id) || '';
                if (!teacherId) return;

                if (!teacherMap[teacherId]) {
                    teacherMap[teacherId] = {
                        name: (rec.teacher_info && rec.teacher_info.full_name) || (rec.user && rec.user.name) || 'N/A',
                        position: (rec.teacher_info && rec.teacher_info.position) || 'N/A',
                        presentDates: new Set()
                    };
                }

                if (rec.check_in_time && rec.check_in_time.trim() !== '') {
                    teacherMap[teacherId].presentDates.add(rec.attendance_date);
                }
            });

            // Get all teachers from blade
            var allTeachers = @json($teachers ?? []);

            // Build complete teacher list
            var completeTeacherList = [];
            allTeachers.forEach(function(teacher) {
                var teacherId = teacher.id || teacher.fingerprint_id || '';
                var fullName = (teacher.first_name || '') + ' ' + (teacher.middle_name ? teacher.middle_name + ' ' : '') + (teacher.last_name || '');
                fullName = fullName.trim() || 'N/A';

                var teacherData = teacherMap[teacherId] || {
                    name: fullName,
                    position: teacher.position || 'N/A',
                    presentDates: new Set()
                };

                completeTeacherList.push(teacherData);
            });

            // Sort by name
            completeTeacherList.sort(function(a, b) {
                return a.name.localeCompare(b.name);
            });

            // Create workbook
            var wb = XLSX.utils.book_new();
            var wsData = [];

            // Header rows
            wsData.push([schoolName]);
            wsData.push([reportTitle]);
            wsData.push([]);
            wsData.push(['Teacher Name', 'Position', 'Days Present', 'Days Absent', 'Working Days']);

            // Teacher summary data
            completeTeacherList.forEach(function(teacher) {
                var daysPresent = teacher.presentDates.size;
                var daysAbsent = Math.max(0, workingDays - daysPresent);
                wsData.push([teacher.name, teacher.position, daysPresent, daysAbsent, workingDays]);
            });

            var ws = XLSX.utils.aoa_to_sheet(wsData);

            // Merge header cells
            if (!ws['!merges']) ws['!merges'] = [];
            ws['!merges'].push({s: {r: 0, c: 0}, e: {r: 0, c: 4}});
            ws['!merges'].push({s: {r: 1, c: 0}, e: {r: 1, c: 4}});

            XLSX.utils.book_append_sheet(wb, ws, 'Teacher Attendance');
            XLSX.writeFile(wb, 'Teacher_Attendance_' + (currentSearchMonth || currentSearchYear || 'Report') + '_' + new Date().toISOString().split('T')[0] + '.xlsx');
        }

        // Export Teacher Attendance to PDF (JavaScript)
        function exportTeacherAttendanceToPdf() {
            if (typeof window.jspdf === 'undefined') {
                Swal.fire('Error', 'PDF export library not loaded', 'error');
                return;
            }

            var { jsPDF } = window.jspdf;
            var doc = new jsPDF('landscape');

            // Get school name and build title (caps) - avoid repeating school name
            var schoolName = '{{ $school->school_name ?? "School" }}';
            var reportTitle = '';
            if (currentSearchType === 'month' && currentSearchMonth) {
                var monthParts = currentSearchMonth.split('-');
                var monthNames = ['JANUARY', 'FEBRUARY', 'MARCH', 'APRIL', 'MAY', 'JUNE', 'JULY', 'AUGUST', 'SEPTEMBER', 'OCTOBER', 'NOVEMBER', 'DECEMBER'];
                reportTitle = 'TEACHER ATTENDANCE IN ' + monthNames[parseInt(monthParts[1]) - 1] + ' ' + monthParts[0];
            } else if (currentSearchType === 'year' && currentSearchYear) {
                reportTitle = 'TEACHER ATTENDANCE IN ' + currentSearchYear;
            } else {
                reportTitle = 'TEACHER ATTENDANCE';
            }

            // Calculate working days
            var startDate, endDate;
            if (currentSearchMonth) {
                var monthParts = currentSearchMonth.split('-');
                startDate = new Date(parseInt(monthParts[0]), parseInt(monthParts[1]) - 1, 1);
                endDate = new Date(parseInt(monthParts[0]), parseInt(monthParts[1]), 0);
                if (endDate > new Date()) endDate = new Date();
            } else if (currentSearchYear) {
                startDate = new Date(parseInt(currentSearchYear), 0, 1);
                endDate = new Date(parseInt(currentSearchYear), 11, 31);
                if (endDate > new Date()) endDate = new Date();
            }

            var workingDays = 0;
            var current = new Date(startDate);
            while (current <= endDate) {
                if (current.getDay() !== 0 && current.getDay() !== 6) {
                    workingDays++;
                }
                current.setDate(current.getDate() + 1);
            }

            // Group records by teacher
            var teacherMap = {};
            currentFilteredRecords.forEach(function(rec) {
                var teacherId = (rec.teacher_info && rec.teacher_info.teacherID) || (rec.user && rec.user.enroll_id) || '';
                if (!teacherId) return;

                if (!teacherMap[teacherId]) {
                    teacherMap[teacherId] = {
                        name: (rec.teacher_info && rec.teacher_info.full_name) || (rec.user && rec.user.name) || 'N/A',
                        position: (rec.teacher_info && rec.teacher_info.position) || 'N/A',
                        presentDates: new Set()
                    };
                }

                if (rec.check_in_time && rec.check_in_time.trim() !== '') {
                    teacherMap[teacherId].presentDates.add(rec.attendance_date);
                }
            });

            // Get all teachers from blade
            var allTeachers = @json($teachers ?? []);

            // Build complete teacher list
            var completeTeacherList = [];
            allTeachers.forEach(function(teacher) {
                var teacherId = teacher.id || teacher.fingerprint_id || '';
                var fullName = (teacher.first_name || '') + ' ' + (teacher.middle_name ? teacher.middle_name + ' ' : '') + (teacher.last_name || '');
                fullName = fullName.trim() || 'N/A';

                var teacherData = teacherMap[teacherId] || {
                    name: fullName,
                    position: teacher.position || 'N/A',
                    presentDates: new Set()
                };

                completeTeacherList.push(teacherData);
            });

            // Sort by name
            completeTeacherList.sort(function(a, b) {
                return a.name.localeCompare(b.name);
            });

            // Add header with logo and centered titles (like student PDF)
            var pageWidth = doc.internal.pageSize.getWidth();
            var centerX = pageWidth / 2;
            var schoolLogoUrl = '{{ $school->school_logo ? asset($school->school_logo) : "" }}';

            function drawTeacherHeaderAndTable(logoImg) {
                // Logo on the left if available
                if (logoImg) {
                    try {
                        doc.addImage(logoImg, 'PNG', 14, 10, 24, 24);
                    } catch (e) {
                        console.warn('Failed to add logo to teacher PDF:', e);
                    }
                }

                // School name and report title centered
                doc.setFontSize(16);
                doc.text(schoolName.toUpperCase(), centerX, 18, { align: 'center' });
                doc.setFontSize(12);
                doc.text(reportTitle, centerX, 26, { align: 'center' });

                // Prepare summary table data
                var summaryTableData = [];
                completeTeacherList.forEach(function(teacher) {
                    var daysPresent = teacher.presentDates.size;
                    var daysAbsent = Math.max(0, workingDays - daysPresent);
                    summaryTableData.push([teacher.name, teacher.position, daysPresent, daysAbsent, workingDays]);
                });

                // Add summary table and footer
                doc.autoTable({
                    startY: 34,
                    head: [['Teacher Name', 'Position', 'Days Present', 'Days Absent', 'Working Days']],
                    body: summaryTableData,
                    theme: 'striped',
                    headStyles: { fillColor: [148, 0, 0] },
                    didDrawPage: function (data) {
                        var pageHeight = doc.internal.pageSize.getHeight();
                        doc.setFontSize(9);
                        doc.text('Powered by: EmCa Technologies LTD', centerX, pageHeight - 8, { align: 'center' });
                    }
                });

                // Save PDF
                doc.save('Teacher_Attendance_' + (currentSearchMonth || currentSearchYear || 'Report') + '_' + new Date().toISOString().split('T')[0] + '.pdf');
            }

            if (schoolLogoUrl) {
                var img = new Image();
                img.crossOrigin = 'Anonymous';
                img.onload = function() {
                    drawTeacherHeaderAndTable(img);
                };
                img.onerror = function() {
                    console.warn('Failed to load school logo image for teacher PDF header.');
                    drawTeacherHeaderAndTable(null);
                };
                img.src = schoolLogoUrl;
            } else {
                drawTeacherHeaderAndTable(null);
            }
        }
        // Handle Inner Edit Teacher Button Click
        $(document).on('click', '.inner-edit-teacher-btn', function(e) {
            e.preventDefault();
            var teacherId = $(this).data('teacher-id');
            // Find and click the original edit button for this teacher to reuse logic
            $('.edit-teacher-btn[data-teacher-id="' + teacherId + '"]').first().click();
        });

        // Handle Profile Image Upload via AJAX (Facebook style)
        $(document).on('change', '.profile-image-input', function() {
            var file = this.files[0];
            if (!file) return;

            var teacherId = $(this).data('teacher-id');
            var formData = new FormData();
            formData.append('image', file);
            formData.append('teacher_id', teacherId);
            formData.append('_token', '{{ csrf_token() }}');

            // Show loading
            Swal.fire({
                title: 'Updating photo...',
                html: 'Please wait while we upload the new profile picture.',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            $.ajax({
                url: "{{ route('admin.teacher.profile.update_image') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: 'Profile image updated successfully!',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    
                    // Update the image preview in modal
                    $('#profileImageShow-' + teacherId).attr('src', response.image_url);
                    
                    // Also update in the main table if possible
                    $('table#teachersTable tbody tr').each(function() {
                        var $row = $(this);
                        if ($row.find('.view-teacher-btn').data('teacher-id') == teacherId) {
                            $row.find('img').attr('src', response.image_url);
                        }
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Upload Failed',
                        text: xhr.responseJSON ? xhr.responseJSON.error : 'An error occurred during upload.'
                    });
                }
            });
        });

    });
})(jQuery);
</script>
@endpush
