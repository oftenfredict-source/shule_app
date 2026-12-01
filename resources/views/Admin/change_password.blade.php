@extends('layouts.admin_corp')
@section('title', 'Change Password - ShuleXpert')
@section('page_title', 'Change Password')
@section('page_breadcrumb', 'Account')

@push('styles')
<style>
    .sx-pw-page,
    .sx-pw-page .btn,
    .sx-pw-page .form-control {
        font-family: "Century Gothic", Arial, sans-serif;
    }
    .sx-pw-page .fa { font-family: FontAwesome !important; }
    .sx-pw-page,
    .sx-pw-page label,
    .sx-pw-page p,
    .sx-pw-page small,
    .sx-pw-page .text-muted,
    .sx-pw-page strong,
    .sx-pw-page h2,
    .sx-pw-page h6,
    .sx-pw-page li { color: #000; }
    .sx-pw-page .btn,
    .sx-pw-page .form-control,
    .sx-pw-page .alert { border-radius: 0 !important; }

    .sx-pw-toolbar,
    .sx-pw-panel {
        background: #fff;
        border: 1px solid #f0e4e4;
        border-top: 4px solid #940000;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        border-radius: 0;
        margin-bottom: 1.25rem;
    }
    .sx-pw-toolbar { padding: 1rem 1.15rem; }
    .sx-pw-toolbar-row {
        display: flex; flex-wrap: wrap; align-items: flex-start;
        justify-content: space-between; gap: 0.85rem;
    }
    .sx-pw-toolbar .section-title {
        font-weight: 700; font-size: 1.05rem; margin: 0 0 0.2rem; color: #000 !important;
    }
    .sx-pw-toolbar .section-hint { font-size: 0.82rem; margin: 0; color: #000 !important; }
    .sx-pw-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; }
    .sx-pw-panel-body { padding: 1.15rem 1.25rem 1.35rem; max-width: 640px; }

    .sx-pw-page .btn-primary-custom,
    .sx-pw-page .btn-primary {
        background: #940000 !important;
        border-color: #940000 !important;
        color: #fff !important;
        -webkit-text-fill-color: #fff !important;
        border-radius: 0;
        font-weight: 700;
    }
    .sx-pw-page .btn-primary-custom:disabled,
    .sx-pw-page .btn-primary:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }
    .sx-pw-page .btn-outline-secondary {
        background: #fff !important;
        border: 1px solid #ddd !important;
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        border-radius: 0 !important;
        font-weight: 700;
    }
    .sx-pw-page label {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 0.35rem;
        display: block;
        color: #000;
    }
    .sx-pw-page .form-control {
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        min-height: 42px;
        border: 1px solid #d4caca;
        font-weight: 600;
    }
    .sx-pw-page .sx-field { margin-bottom: 1rem; }
    .sx-pw-reqs {
        margin-top: 0.85rem;
        padding: 0.85rem 1rem;
        border: 1px solid #f0e4e4;
        background: #fcf7f7;
    }
    .sx-pw-reqs h6 {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #940000 !important;
        margin: 0 0 0.55rem;
    }
    .sx-pw-page .requirement-item.text-danger,
    .sx-pw-page .requirement-item.text-danger i {
        color: #940000 !important;
        -webkit-text-fill-color: #940000 !important;
    }
    .sx-pw-page .requirement-item.text-success,
    .sx-pw-page .requirement-item.text-success i {
        color: #198754 !important;
        -webkit-text-fill-color: #198754 !important;
    }
    .sx-pw-page .text-success { color: #198754 !important; -webkit-text-fill-color: #198754 !important; }
    .sx-pw-page .text-danger { color: #940000 !important; -webkit-text-fill-color: #940000 !important; }
    .sx-pw-page .progress { height: 8px; border-radius: 0; background: #f0e4e4; }
    .sx-pw-page .progress-bar { border-radius: 0; }
    .sx-pw-page .alert {
        border: 1px solid #f0caca;
        background: #fff5f5;
        color: #000;
    }
    .sx-pw-page .alert-success {
        border-color: #c6e6d3;
        background: #f0fff5;
    }
    .swal2-container { z-index: 30000 !important; }
</style>
@endpush

@section('content')
<div class="sx-pw-page">
    <div class="sx-pw-toolbar">
        <div class="sx-pw-toolbar-row">
            <div>
                <h2 class="section-title">Change Password</h2>
                <p class="section-hint">Update your account password. New password must meet all security requirements.</p>
            </div>
            <div class="sx-pw-btns">
                <a href="{{ route('AdminDashboard') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i> Back
                </a>
            </div>
        </div>
    </div>

    <div class="sx-pw-panel">
        <div class="sx-pw-panel-body">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" data-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" data-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" data-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form id="adminChangePasswordForm" method="POST" action="{{ route('admin.change_password.store') }}">
                @csrf

                <div class="sx-field">
                    <label for="current_password">Current Password</label>
                    <input type="password" name="current_password" id="current_password" class="form-control" placeholder="Enter your current password" required>
                </div>

                <div class="sx-field">
                    <label for="admin_new_password">New Password</label>
                    <input type="password" name="new_password" id="admin_new_password" class="form-control" placeholder="Enter new password" required autocomplete="new-password">
                    <div class="mt-2">
                        <div class="progress">
                            <div id="admin_pw_bar" class="progress-bar" role="progressbar" style="width: 0%;"></div>
                        </div>
                        <small id="admin_pw_label" class="text-muted">Strength: 0%</small>
                    </div>

                    <div class="sx-pw-reqs" id="admin_requirements_card">
                        <h6>Password requirements</h6>
                        <ul class="list-unstyled mb-0 small">
                            <li class="requirement-item text-danger" id="req_len">
                                <i class="fa fa-times-circle me-2" id="icon_len"></i> At least 8 characters
                            </li>
                            <li class="requirement-item text-danger" id="req_upper">
                                <i class="fa fa-times-circle me-2" id="icon_upper"></i> At least one uppercase letter (A-Z)
                            </li>
                            <li class="requirement-item text-danger" id="req_lower">
                                <i class="fa fa-times-circle me-2" id="icon_lower"></i> At least one lowercase letter (a-z)
                            </li>
                            <li class="requirement-item text-danger" id="req_num">
                                <i class="fa fa-times-circle me-2" id="icon_num"></i> At least one number (0-9)
                            </li>
                            <li class="requirement-item text-danger" id="req_spec">
                                <i class="fa fa-times-circle me-2" id="icon_spec"></i> At least one special character (@, $, !, %, etc.)
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="sx-field mb-4">
                    <label for="admin_confirm_password">Confirm New Password</label>
                    <input type="password" name="new_password_confirmation" id="admin_confirm_password" class="form-control" placeholder="Confirm new password" required autocomplete="new-password">
                    <div class="mt-2 small" id="admin_confirm_feedback" style="display: none;">
                        <span id="admin_confirm_status"></span>
                    </div>
                </div>

                <button type="submit" id="adminSubmitBtn" class="btn btn-primary-custom w-100 py-2" disabled>Update Password</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    if (typeof jQuery === 'undefined') return;
    var $ = jQuery;

    $(document).ready(function () {
        var newPasswordInput = $('#admin_new_password');
        var confirmPasswordInput = $('#admin_confirm_password');
        var submitBtn = $('#adminSubmitBtn');

        var state = {
            length: false,
            upper: false,
            lower: false,
            number: false,
            special: false,
            match: false
        };

        function updateRequirementUI(elementId, iconId, isMet) {
            var element = $(elementId);
            var icon = $(iconId);
            if (isMet) {
                element.removeClass('text-danger').addClass('text-success');
                icon.removeClass('fa-times-circle text-danger').addClass('fa-check-circle text-success');
            } else {
                element.removeClass('text-success').addClass('text-danger');
                icon.removeClass('fa-check-circle text-success').addClass('fa-times-circle text-danger');
            }
        }

        function checkPassword() {
            var pw = newPasswordInput.val();

            state.length = pw.length >= 8;
            updateRequirementUI('#req_len', '#icon_len', state.length);

            state.upper = /[A-Z]/.test(pw);
            updateRequirementUI('#req_upper', '#icon_upper', state.upper);

            state.lower = /[a-z]/.test(pw);
            updateRequirementUI('#req_lower', '#icon_lower', state.lower);

            state.number = /[0-9]/.test(pw);
            updateRequirementUI('#req_num', '#icon_num', state.number);

            state.special = /[^a-zA-Z0-9]/.test(pw);
            updateRequirementUI('#req_spec', '#icon_spec', state.special);

            var score = 0;
            if (pw) {
                if (state.length) score += 25;
                if (state.upper) score += 15;
                if (state.lower) score += 15;
                if (state.number) score += 15;
                if (state.special) score += 15;
                if (pw.length >= 12) score += 15;
            }

            var p = Math.min(100, score);
            $('#admin_pw_bar').css('width', p + '%');
            $('#admin_pw_label').text('Strength: ' + p + '%');

            if (p < 35) {
                $('#admin_pw_bar').removeClass('bg-warning bg-success').addClass('bg-danger');
            } else if (p < 70) {
                $('#admin_pw_bar').removeClass('bg-danger bg-success').addClass('bg-warning');
            } else {
                $('#admin_pw_bar').removeClass('bg-danger bg-warning').addClass('bg-success');
            }

            checkMatch();
        }

        function checkMatch() {
            var pw = newPasswordInput.val();
            var confirm = confirmPasswordInput.val();
            var feedback = $('#admin_confirm_feedback');
            var statusSpan = $('#admin_confirm_status');

            if (!confirm) {
                feedback.hide();
                state.match = false;
                toggleSubmit();
                return;
            }

            feedback.show();
            if (pw === confirm) {
                state.match = true;
                statusSpan.html('<i class="fa fa-check-circle text-success me-2"></i> Passwords match').removeClass('text-danger').addClass('text-success');
            } else {
                state.match = false;
                statusSpan.html('<i class="fa fa-times-circle text-danger me-2"></i> Passwords do not match').removeClass('text-success').addClass('text-danger');
            }

            toggleSubmit();
        }

        function toggleSubmit() {
            var allPassed = state.length && state.upper && state.lower && state.number && state.special && state.match;
            submitBtn.prop('disabled', !allPassed);
        }

        newPasswordInput.on('input', checkPassword);
        confirmPasswordInput.on('input', checkMatch);

        $('#adminChangePasswordForm').on('submit', function (e) {
            e.preventDefault();

            var form = $(this);
            var btn = $('#adminSubmitBtn');
            var originalBtnHtml = btn.html();

            $('.alert-dynamic').remove();
            btn.html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Updating...').attr('disabled', true);

            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: form.serialize(),
                dataType: 'json',
                success: function (response) {
                    btn.html(originalBtnHtml).attr('disabled', false);

                    if (response.success) {
                        Swal.fire({
                            title: 'Success!',
                            text: response.message,
                            icon: 'success',
                            confirmButtonColor: '#940000',
                            timer: 3000,
                            timerProgressBar: true
                        }).then(function () {
                            form.find('input[type="password"]').val('');
                            $('#admin_pw_bar').css('width', '0%');
                            $('#admin_pw_label').text('Strength: 0%');
                            $('#admin_confirm_feedback').hide();
                            $('.requirement-item').removeClass('text-success').addClass('text-danger');
                            $('.requirement-item i').removeClass('fa-check-circle text-success').addClass('fa-times-circle text-danger');
                            state = {
                                length: false,
                                upper: false,
                                lower: false,
                                number: false,
                                special: false,
                                match: false
                            };
                            toggleSubmit();
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: response.message || 'Something went wrong.',
                            icon: 'error',
                            confirmButtonColor: '#940000'
                        });
                        toggleSubmit();
                    }
                },
                error: function (xhr) {
                    btn.html(originalBtnHtml).attr('disabled', false);

                    var errorMsg = 'Failed to change password. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }

                    var alertHtml =
                        '<div class="alert alert-danger alert-dismissible fade show alert-dynamic" role="alert">' +
                            '<strong>Error:</strong> ' + errorMsg +
                            '<button type="button" class="btn-close" data-bs-dismiss="alert" data-dismiss="alert" aria-label="Close"></button>' +
                        '</div>';
                    form.before(alertHtml);

                    Swal.fire({
                        title: 'Error!',
                        text: errorMsg,
                        icon: 'error',
                        confirmButtonColor: '#940000'
                    });
                    toggleSubmit();
                }
            });
        });
    });
})();
</script>
@endpush
