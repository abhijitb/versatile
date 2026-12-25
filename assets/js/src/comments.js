/**
 * Comments: share/copy a comment link, focus the textarea after "Leave a Comment".
 */

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.js-share-comment').forEach(function (button) {
        button.addEventListener('click', function () {
            const url = button.dataset.url;

            if (navigator.share) {
                navigator.share({ url: url }).catch(function () {});
                return;
            }
            if (!navigator.clipboard) {
                return;
            }
            navigator.clipboard.writeText(url).then(function () {
                const label = button.querySelector('.share-btn__label');
                const original = label.textContent;
                label.textContent = button.dataset.copied;
                window.setTimeout(function () {
                    label.textContent = original;
                }, 2000);
            });
        });
    });

    // The scroll itself is handled by the smooth-scroll handler in main.js.
    document.querySelectorAll('.scroll-to-form').forEach(function (link) {
        link.addEventListener('click', function () {
            window.setTimeout(function () {
                const textarea = document.getElementById('comment');
                if (textarea) {
                    textarea.focus({ preventScroll: true });
                }
            }, 500);
        });
    });
});
