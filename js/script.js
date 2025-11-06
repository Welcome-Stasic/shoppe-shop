document.addEventListener("DOMContentLoaded", () => {
    $(document).ready(() => {
        $('.burder-btn').click(function () {
            $(".header-menu-item").toggleClass("active", "");
            $(this).toggleClass("active", "");
        });
    });
});