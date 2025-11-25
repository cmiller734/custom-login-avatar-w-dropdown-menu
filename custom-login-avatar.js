document.addEventListener('DOMContentLoaded', function() {
    var initials = document.querySelector('.header-user-initials');
    var accountLink = document.querySelector('#menu-item-8207 > .hfe-has-submenu-container > a.hfe-menu-item');
    var menuItemLi = document.getElementById('menu-item-8207');
    if (initials && accountLink && initials.textContent.trim() !== '') {
        accountLink.textContent = initials.textContent.trim();
        accountLink.classList.add('avatar-initials');
        if (menuItemLi) menuItemLi.classList.add('avatar-has-dropdown');
    } else if (accountLink) {
        accountLink.textContent = 'Log In';
        accountLink.classList.remove('avatar-initials');
        if (menuItemLi) menuItemLi.classList.remove('avatar-has-dropdown');
    }
});