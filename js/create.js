let simplemde = null;

document.addEventListener('DOMContentLoaded', function() {
    simplemde = new SimpleMDE({
        element: document.getElementById('content'),
        spellChecker: false,
        toolbar: ['bold', 'italic', 'heading', '|', 'quote', 'unordered-list', 'ordered-list', '|', 'link', 'image', 'code', 'table', '|', 'preview', 'side-by-side', 'fullscreen', '|', 'guide'],
        placeholder: '在这里输入Markdown内容...'
    });

    document.getElementById('createForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const title = document.getElementById('title').value.trim();
        const summary = document.getElementById('summary').value.trim();
        const content = simplemde.value().trim();
        const messageDiv = document.getElementById('message');
        
        if (!title || !content) {
            messageDiv.innerHTML = '<div class="notification is-danger">请填写标题和内容</div>';
            return;
        }
        
        // 移除原始 textarea 的 required 属性，因为它被 SimpleMDE 隐藏了
        const contentTextarea = document.getElementById('content');
        if (contentTextarea) {
            contentTextarea.removeAttribute('required');
        }
        
        try {
            const response = await fetch('../api/articles.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    title: title,
                    summary: summary,
                    content: content
                })
            });
            
            const result = await response.json();
            
            if (result.success) {
                messageDiv.innerHTML = '<div class="notification is-success">创建成功！即将跳转...</div>';
                setTimeout(() => {
                    window.location.href = '/';
                }, 1500);
            } else {
                messageDiv.innerHTML = `<div class="notification is-danger">${result.message || '创建失败'}</div>`;
            }
        } catch (error) {
            console.error('Error creating article:', error);
            messageDiv.innerHTML = '<div class="notification is-danger">创建失败，请稍后重试</div>';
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
