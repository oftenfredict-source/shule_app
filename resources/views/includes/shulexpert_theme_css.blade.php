{!! \App\Support\ThemeStylesheet::linkTag() !!}
<style id="sx-modal-form-text">
    /*
     * Forms everywhere (light theme): what the user types/selects must read as real text (pure black),
     * not like a faint placeholder (GXON's default control colour is rgb(151,161,192)).
     *
     * Empty fields that are still showing their placeholder (input/textarea :placeholder-shown,
     * selects on the empty "choose" option, empty bootstrap-select) are intentionally left alone,
     * so placeholders keep their original look. Dark theme is untouched.
     * Opt out for a field/container that sits on a dark surface with the class .sx-keep-field-color.
     */
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) :is(
        input:not([type="checkbox"]):not([type="radio"]):not([type="range"]):not([type="color"]):not([type="submit"]):not([type="button"]):not([type="file"]):not([type="hidden"]):not([type="image"]):not([type="reset"]):not(:placeholder-shown),
        textarea:not(:placeholder-shown),
        select:not(:has(option:checked[value=""])),
        .bootstrap-select:not(:has(select option:checked[value=""])) > .dropdown-toggle:not(.bs-placeholder),
        .bootstrap-select:not(:has(select option:checked[value=""])) > .dropdown-toggle:not(.bs-placeholder) .filter-option-inner-inner,
        .select2-selection__rendered:not(:empty),
        .select2-search__field:not(:placeholder-shown)
    ):not(.text-success):not(.text-danger):not(.text-primary-custom):not(.text-warning):not(.text-info):not(.text-white):not(.sx-keep-field-color):not(.sx-keep-field-color *):not(#sx-none) {
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        opacity: 1;
    }
    /* Read-only / disabled fields that already hold a value */
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) :is(
        input:not(:placeholder-shown),
        textarea:not(:placeholder-shown),
        select
    ):is(.form-control, .form-select, .custom-select):is(:disabled, [readonly]):not(.sx-keep-field-color):not(.sx-keep-field-color *) {
        background-color: #f4f1f1 !important;
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        opacity: 1 !important;
    }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) select option:not(.sx-keep-field-color),
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) select optgroup:not(.sx-keep-field-color) {
        color: #000;
        background: #fff;
    }
    /* Labels and field captions (not on coloured headers / buttons) */
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) :is(label, .form-label, .col-form-label, legend, .form-check-label, .input-group-text):not(.card-header *):not(.modal-header *):not(.btn *):not(.btn):not(.navbar *):not([class*="bg-primary"] *):not(.bg-dark *):not(.bg-danger *):not(.bg-success *):not(.sx-keep-field-color):not(.sx-keep-field-color *) {
        color: #000 !important;
        -webkit-text-fill-color: #000 !important;
        opacity: 1;
    }
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) :is(label, .form-label) :is(.text-danger, .required, .sx-rec-req):not(.card-header *) {
        color: #b3001b !important;
        -webkit-text-fill-color: #b3001b !important;
    }
    /* Helper text inside modals */
    html:not([data-sx-theme="dark"]):not([data-bs-theme="dark"]) .modal :is(.form-text, small.text-muted, .text-muted, .help-block):not(.sx-keep-field-color):not(.sx-keep-field-color *) {
        color: #262626 !important;
        -webkit-text-fill-color: #262626 !important;
        opacity: 1 !important;
    }
</style>
