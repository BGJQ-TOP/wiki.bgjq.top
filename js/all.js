document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const searchQuery = urlParams.get('search');
    const categorySlug = urlParams.get('category');
    
    if (searchQuery) {
        searchArticles(searchQuery);
    } else if (categorySlug) {
        loadCategoryArticles(categorySlug);
    } else {
        loadArticles();
    }

    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', async function() {
            try {
                await fetch('/api/auth.php?action=logout', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });
                window.location.href = '/';
            } catch (error) {
                console.error('退出失败', error);
            }
        });
    }
});

async function loadArticles() {
    try {
        const response = await fetch('/api/articles.php');
        const result = await response.json();
        
        if (result.success) {
            renderArticles(result.data);
        }
    } catch (error) {
        console.error('Error loading articles:', error);
    }
}

async function searchArticles(query) {
    try {
        const response = await fetch(`/api/articles.php?search=${encodeURIComponent(query)}`);
        const result = await response.json();
        
        if (result.success) {
            renderArticles(result.data);
            document.querySelector('.pagination').style.display = 'none';
        }
    } catch (error) {
        console.error('Error searching articles:', error);
    }
}

function renderArticles(articles) {
    const container = document.getElementById('articlesList');
    if (articles.length === 0) {
        container.innerHTML = '<div class="notification is-info">暂无条目</div>';
        return;
    }
    
    container.innerHTML = articles.map(article => `
        <a href="/pages/view/${encodeURIComponent(article.slug)}" class="card mb-4 article-card-link">
            <div class="card-content">
                <h3 class="title is-4">
                    ${article.title}
                </h3>
                <p class="mb-4">${article.summary || '暂无摘要'}</p>
                <div class="tags">
                    <span class="tag is-light">
                        <span class="icon is-small"><i class="fas fa-eye"></i></span>
                        <span>${article.views} 浏览</span>
                    </span>
                    <span class="tag is-light">
                        <span class="icon is-small"><i class="fas fa-sync-alt"></i></span>
                        <span>${new Date(article.updated_at).toLocaleDateString('zh-CN')}</span>
                    </span>
                </div>
            </div>
        </a>
    `).join('');
}



async function loadCategoryArticles(slug) {
    try {
        const response = await fetch(`/api/categories.php?slug=${encodeURIComponent(slug)}`);
        const result = await response.json();
        
        if (result.success) {
            document.querySelector('h1').textContent = result.data.category.name;
            renderArticles(result.data.articles);
            // 更新面包屑导航
            const breadcrumb = document.querySelector('.breadcrumb');
            if (breadcrumb) {
                breadcrumb.innerHTML = `<a href="/">首页</a><span>/</span><a href="all.php">所有条目</a><span>/</span><span>${result.data.category.name}</span>`;
            }
        }
    } catch (error) {
        console.error('Error loading category articles:', error);
    }
}
