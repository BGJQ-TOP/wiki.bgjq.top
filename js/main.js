document.addEventListener('DOMContentLoaded', function() {
    // 初始化汉堡菜单
    initBurgerMenu();
    
    // 搜索功能
    const searchForm = document.getElementById('searchForm');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const query = document.getElementById('searchInput').value.trim();
            if (query) {
                window.location.href = '/pages/search.php?q=' + encodeURIComponent(query);
            }
        });
    }

    // 退出登录功能
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', async function() {
            try {
                await fetch('api/auth.php?action=logout', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });
                window.location.reload();
            } catch (error) {
                console.error('退出失败', error);
            }
        });
    }
});

// 初始化汉堡菜单
function initBurgerMenu() {
    // 获取导航栏切换按钮
    const navbarToggle = document.getElementById('navbarToggle');
    const navbarMenu = document.getElementById('navbarMenu');
    
    // 为切换按钮添加点击事件
    if (navbarToggle && navbarMenu) {
        navbarToggle.addEventListener('click', function() {
            // 切换菜单的状态
            navbarMenu.classList.toggle('active');
        });
    }
    
    // 添加移动端菜单切换事件
    addMobileMenuToggle();
}

// 添加移动端菜单切换事件
function addMobileMenuToggle() {
    const menuTitles = document.querySelectorAll('.menu-group-title');
    menuTitles.forEach(title => {
        title.addEventListener('click', function() {
            const content = this.nextElementSibling;
            if (content && content.classList.contains('menu-group-content')) {
                content.style.display = content.style.display === 'block' ? 'none' : 'block';
            }
        });
    });
}

