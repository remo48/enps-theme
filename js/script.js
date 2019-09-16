/* toggle navbar */

let mainNav = document.getElementById('js-menu');
let navBarToggle = document.getElementById('js-navbar-toggle');
let background = document.getElementById('js-background');

navBarToggle.addEventListener('click', function () {
    mainNav.classList.toggle('active');
    navBarToggle.classList.toggle('active');
    background.classList.toggle('active');
});