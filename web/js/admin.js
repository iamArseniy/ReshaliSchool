function toggleAdminMenu() {
    const menu = document.getElementById('adminMenu');
    menu.classList.toggle('show');
}

window.addEventListener('click', function(event) {
    const button = document.querySelector('.admin-button');
    const menu = document.getElementById('adminMenu');

    if (!button.contains(event.target) && !menu.contains(event.target)) {
        menu.classList.remove('show');
    }
});