/**
 * 404 page: focus the search field and wire the "Go Back" button.
 */

document.addEventListener('DOMContentLoaded', function () {
    const searchField = document.querySelector('.error-search-form .search-field');
    if (searchField) {
        searchField.focus({ preventScroll: true });
    }

    document.querySelectorAll('.js-history-back').forEach(function (button) {
        button.addEventListener('click', function () {
            window.history.back();
        });
    });
});
