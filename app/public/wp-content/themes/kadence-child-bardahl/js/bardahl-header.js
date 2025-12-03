document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('bardahl-mobile-toggle');
    const mobileMenu = document.getElementById('bardahl-mobile-menu');

    if (!toggle || !mobileMenu) return;

    // Открытие/закрытие меню
    toggle.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        
        const isActive = mobileMenu.classList.contains('active');
        
        if (isActive) {
            closeMobileMenu();
        } else {
            openMobileMenu();
        }
    });

    function openMobileMenu() {
        mobileMenu.classList.add('active');
        toggle.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeMobileMenu() {
        mobileMenu.classList.remove('active');
        toggle.classList.remove('active');
        document.body.style.overflow = '';
    }

    // Закрываем при клике на ссылку внутри меню
    mobileMenu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            closeMobileMenu();
        });
    });

    // Закрываем при клике на фон
    mobileMenu.addEventListener('click', function(e) {
        if (e.target === mobileMenu) {
            closeMobileMenu();
        }
    });

    // Закрываем при нажатии Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && mobileMenu.classList.contains('active')) {
            closeMobileMenu();
        }
    });

    // Подменю в десктопном меню - раскрытие по клику
    const menuItemsWithChildren = document.querySelectorAll('.bardahl-menu .menu-item-has-children');
    
    menuItemsWithChildren.forEach(item => {
        const link = item.querySelector('a');
        
        link.addEventListener('click', function(e) {
            // Если есть подменю, переключаем его при клике
            const subMenu = item.querySelector('.sub-menu');
            if (subMenu) {
                e.preventDefault();
                
                // Закрываем все другие открытые подменю
                menuItemsWithChildren.forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.classList.remove('active');
                    }
                });
                
                // Переключаем текущее
                item.classList.toggle('active');
            }
        });
    });

    // Закрываем подменю при клике вне его
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.bardahl-menu')) {
            menuItemsWithChildren.forEach(item => {
                item.classList.remove('active');
            });
        }
    });
});