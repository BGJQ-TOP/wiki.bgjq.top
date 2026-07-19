document.addEventListener('DOMContentLoaded', function() {
    const generateCodeBtn = document.getElementById('generateCodeBtn');
    const newCodeDisplay = document.getElementById('newCodeDisplay');
    const newCodeEl = document.getElementById('newCode');
    const inviteCodesTable = document.getElementById('inviteCodesTable');
    const articleSelect = document.getElementById('articleSelect');
    const versionHistory = document.getElementById('versionHistory');
    const versionsTable = document.getElementById('versionsTable');
    const versionDetail = document.getElementById('versionDetail');
    const versionId = document.getElementById('versionId');
    const versionEditor = document.getElementById('versionEditor');
    const versionTime = document.getElementById('versionTime');
    const versionSummary = document.getElementById('versionSummary');
    const versionTitle = document.getElementById('versionTitle');
    const versionContent = document.getElementById('versionContent');
    const rollbackBtn = document.getElementById('rollbackBtn');

    loadInviteCodes();

    // 版本管理事件监听
    if (articleSelect) {
        articleSelect.addEventListener('change', function() {
            const articleId = this.value;
            if (articleId) {
                loadVersions(articleId);
                versionHistory.style.display = 'block';
                versionDetail.style.display = 'none';
            } else {
                versionHistory.style.display = 'none';
                versionDetail.style.display = 'none';
            }
        });
    }

    // 回滚按钮事件
    if (rollbackBtn) {
        rollbackBtn.addEventListener('click', function() {
            const versionId = document.getElementById('versionId').textContent;
            if (confirm('确定要回滚到此版本吗？这将覆盖当前文章内容。')) {
                rollbackVersion(versionId);
            }
        });
    }

    generateCodeBtn.addEventListener('click', async function() {
        try {
            const response = await fetch('../api/auth.php?action=generate_invite', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                }
            });

            const result = await response.json();

            if (result.success) {
                newCodeEl.textContent = result.code;
                newCodeDisplay.style.display = 'block';
                loadInviteCodes();
            } else {
                alert(result.message);
            }
        } catch (error) {
            alert('网络错误，请稍后重试');
        }
    });

    async function loadInviteCodes() {
        try {
            const response = await fetch('../api/auth.php?action=invite_codes');
            const result = await response.json();

            if (result.success) {
                renderInviteCodes(result.data);
            }
        } catch (error) {
            console.error('加载邀请码失败', error);
        }
    }

    function renderInviteCodes(codes) {
        if (codes.length === 0) {
            inviteCodesTable.innerHTML = '<tr><td colspan="6" class="has-text-centered">暂无邀请码</td></tr>';
            return;
        }

        inviteCodesTable.innerHTML = codes.map(code => `
            <tr>
                <td><code>${code.code}</code></td>
                <td>${code.creator_name || '-'}</td>
                <td>
                    <span class="tag ${code.is_used ? 'is-danger' : 'is-success'}">
                        ${code.is_used ? '已使用' : '未使用'}
                    </span>
                </td>
                <td>${code.used_by_name || '-'}</td>
                <td>${formatDate(code.created_at)}</td>
                <td>${code.used_at ? formatDate(code.used_at) : '-'}</td>
            </tr>
        `).join('');
    }

    async function loadVersions(articleId) {
        try {
            const response = await fetch('../api/articles.php?action=get_revisions&article_id=' + articleId);
            const result = await response.json();

            if (result.success) {
                renderVersions(result.data);
            } else {
                versionsTable.innerHTML = '<tr><td colspan="5" class="has-text-centered">加载版本失败</td></tr>';
            }
        } catch (error) {
            console.error('加载版本失败', error);
            versionsTable.innerHTML = '<tr><td colspan="5" class="has-text-centered">网络错误</td></tr>';
        }
    }

    function renderVersions(versions) {
        if (versions.length === 0) {
            versionsTable.innerHTML = '<tr><td colspan="5" class="has-text-centered">暂无版本历史</td></tr>';
            return;
        }

        versionsTable.innerHTML = versions.map(version => `
            <tr>
                <td>${version.id}</td>
                <td>${version.editor_name || '-'}</td>
                <td>${version.edit_summary || '-'}</td>
                <td>${formatDate(version.created_at)}</td>
                <td>
                    <button class="button is-small is-info" onclick="showVersionDetail(${version.id})")">查看</button>
                </td>
            </tr>
        `).join('');
    }

    window.showVersionDetail = async function(versionId) {
        try {
            const response = await fetch('../api/articles.php?action=get_revision&revision_id=' + versionId);
            const result = await response.json();

            if (result.success) {
                const version = result.data;
                document.getElementById('versionId').textContent = version.id;
                document.getElementById('versionEditor').textContent = version.editor_name || '-';
                document.getElementById('versionTime').textContent = formatDate(version.created_at);
                document.getElementById('versionSummary').textContent = version.edit_summary || '-';
                document.getElementById('versionTitle').textContent = version.title;
                document.getElementById('versionContent').textContent = version.content;
                versionDetail.style.display = 'block';
            } else {
                alert('加载版本详情失败');
            }
        } catch (error) {
            console.error('加载版本详情失败', error);
            alert('网络错误');
        }
    }

    async function rollbackVersion(versionId) {
        try {
            const response = await fetch('../api/articles.php?action=restore_revision', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ revision_id: versionId })
            });

            const result = await response.json();

            if (result.success) {
                alert('回滚成功');
                // 重新加载版本历史
                const articleId = articleSelect.value;
                if (articleId) {
                    loadVersions(articleId);
                }
            } else {
                alert('回滚失败: ' + (result.message || '未知错误'));
            }
        } catch (error) {
            console.error('回滚失败', error);
            alert('网络错误，请稍后重试');
        }
    }

    function formatDate(dateStr) {
        if (!dateStr) return '-';
        const date = new Date(dateStr);
        return date.toLocaleString('zh-CN');
    }

    // 权限管理功能
    const permissionArticleSelect = document.getElementById('permissionArticleSelect');
    const permissionManagement = document.getElementById('permissionManagement');
    const userSelect = document.getElementById('userSelect');
    const grantPermissionBtn = document.getElementById('grantPermissionBtn');
    const revokePermissionBtn = document.getElementById('revokePermissionBtn');
    const permissionsTable = document.getElementById('permissionsTable');

    if (permissionArticleSelect) {
        permissionArticleSelect.addEventListener('change', function() {
            const articleId = this.value;
            if (articleId) {
                loadPermissions(articleId);
                permissionManagement.style.display = 'block';
            } else {
                permissionManagement.style.display = 'none';
            }
        });
    }

    if (grantPermissionBtn) {
        grantPermissionBtn.addEventListener('click', function() {
            const articleId = permissionArticleSelect.value;
            const userId = userSelect.value;
            if (!articleId || !userId) {
                alert('请选择文章和用户');
                return;
            }
            grantPermission(articleId, userId);
        });
    }

    if (revokePermissionBtn) {
        revokePermissionBtn.addEventListener('click', function() {
            const articleId = permissionArticleSelect.value;
            const userId = userSelect.value;
            if (!articleId || !userId) {
                alert('请选择文章和用户');
                return;
            }
            revokePermission(articleId, userId);
        });
    }

    async function loadPermissions(articleId) {
        try {
            const response = await fetch('../api/articles.php?action=get_permissions&article_id=' + articleId);
            const result = await response.json();

            if (result.success) {
                renderPermissions(result.data);
            } else {
                permissionsTable.innerHTML = '<tr><td colspan="4" class="has-text-centered">加载权限失败</td></tr>';
            }
        } catch (error) {
            console.error('加载权限失败', error);
            permissionsTable.innerHTML = '<tr><td colspan="4" class="has-text-centered">网络错误</td></tr>';
        }
    }

    function renderPermissions(permissions) {
        if (permissions.length === 0) {
            permissionsTable.innerHTML = '<tr><td colspan="4" class="has-text-centered">暂无用户拥有编辑权限</td></tr>';
            return;
        }

        permissionsTable.innerHTML = permissions.map(permission => `
            <tr>
                <td>${permission.user_id}</td>
                <td>${permission.username}</td>
                <td>${formatDate(permission.created_at)}</td>
                <td>
                    <button class="button is-small is-danger" onclick="revokePermission(${permission.article_id}, ${permission.user_id})">撤销</button>
                </td>
            </tr>
        `).join('');
    }

    async function grantPermission(articleId, userId) {
        try {
            const response = await fetch('../api/articles.php?action=grant_permission', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ article_id: articleId, user_id: userId })
            });

            const result = await response.json();

            if (result.success) {
                alert('权限授予成功');
                loadPermissions(articleId);
            } else {
                alert('权限授予失败: ' + (result.message || '未知错误'));
            }
        } catch (error) {
            console.error('授予权限失败', error);
            alert('网络错误，请稍后重试');
        }
    }

    window.revokePermission = async function(articleId, userId) {
        if (!confirm('确定要撤销该用户的编辑权限吗？')) {
            return;
        }

        try {
            const response = await fetch('../api/articles.php?action=revoke_permission', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ article_id: articleId, user_id: userId })
            });

            const result = await response.json();

            if (result.success) {
                alert('权限撤销成功');
                loadPermissions(articleId);
            } else {
                alert('权限撤销失败: ' + (result.message || '未知错误'));
            }
        } catch (error) {
            console.error('撤销权限失败', error);
            alert('网络错误，请稍后重试');
        }
    }
});
