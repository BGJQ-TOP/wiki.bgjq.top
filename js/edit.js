let simplemde = null;

document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const articleId = urlParams.get('id');
    
    simplemde = new SimpleMDE({
        element: document.getElementById('content'),
        spellChecker: false,
        toolbar: ['bold', 'italic', 'heading', '|', 'quote', 'unordered-list', 'ordered-list', '|', 'link', 'image', 'code', 'table', '|', 'preview', 'side-by-side', 'fullscreen', '|', 'guide'],
        placeholder: '在这里输入Markdown内容...'
    });
    
    if (articleId) {
        document.getElementById('articleId').value = articleId;
        loadArticle(articleId);
    } else {
        document.getElementById('message').innerHTML = '<div class="notification is-danger">缺少文章ID</div>';
        return;
    }
    
    document.getElementById('editForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const id = document.getElementById('articleId').value;
        const title = document.getElementById('title').value.trim();
        const summary = document.getElementById('summary').value.trim();
        const content = simplemde.value().trim();
        const editSummary = document.getElementById('editSummary').value.trim();
        const messageDiv = document.getElementById('message');
        
        if (!title || !content) {
            messageDiv.innerHTML = '<div class="notification is-danger">请填写标题和内容</div>';
            return;
        }
        
        try {
            const response = await fetch(`../api/articles.php?id=${encodeURIComponent(id)}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json'
                },
                credentials: 'include',
                body: JSON.stringify({
                    title: title,
                    summary: summary,
                    content: content,
                    edit_summary: editSummary
                })
            });
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const text = await response.text();
            let result;
            try {
                result = JSON.parse(text);
            } catch (parseError) {
                throw new Error('Invalid JSON response: ' + text);
            }
            
            if (result.success) {
                messageDiv.innerHTML = '<div class="notification is-success">保存成功！即将跳转...</div>';
                setTimeout(() => {
                    window.location.href = '/';
                }, 1500);
            } else {
                messageDiv.innerHTML = `<div class="notification is-danger">${result.message || '保存失败'}</div>`;
            }
        } catch (error) {
            console.error('Error updating article:', error);
            messageDiv.innerHTML = `<div class="notification is-danger">保存失败：${error.message || '请稍后重试'}</div>`;
        }
    });

    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', async function() {
            try {
                await fetch('../api/auth.php?action=logout', {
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

async function loadArticle(id) {
    try {
        const response = await fetch(`../api/articles.php?id=${encodeURIComponent(id)}&raw=1`, { credentials: 'include' });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const text = await response.text();
        let result;
        try {
            result = JSON.parse(text);
        } catch (parseError) {
            throw new Error('Invalid JSON response: ' + text);
        }
        
        if (result.success) {
            const article = result.data;
            document.getElementById('title').value = article.title;
            document.getElementById('summary').value = article.summary || '';
            simplemde.value(article.content);
            document.getElementById('cancelBtn').href = `/pages/view/${encodeURIComponent(article.slug)}`;
            
            // 更新面包屑导航
            const articleLink = document.getElementById('articleLink');
            articleLink.href = `/pages/view/${encodeURIComponent(article.slug)}`;
            articleLink.textContent = article.title;
        } else {
            document.getElementById('message').innerHTML = '<div class="notification is-danger">文章不存在</div>';
        }
    } catch (error) {
        console.error('Error loading article:', error);
        document.getElementById('message').innerHTML = `<div class="notification is-danger">加载文章失败：${error.message || '请稍后重试'}</div>`;
    }
}
