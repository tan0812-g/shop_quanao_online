document.addEventListener('DOMContentLoaded', function () {
    const currentUrl = window.location.href;
    const menuLinks = document.querySelectorAll('.menu a');

    menuLinks.forEach(link => {
        if (currentUrl.includes(link.getAttribute('href'))) {
            link.style.background = '#4b5563';
        }
    });
});