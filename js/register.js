document.addEventListener('DOMContentLoaded', function() {
    const registerForm = document.getElementById('registerForm');
    const messageDiv = document.getElementById('message');

    registerForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const username = document.getElementById('username').value;
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirmPassword').value;
        const inviteCode = document.getElementById('inviteCode').value;

        if (password !== confirmPassword) {
            showMessage('两次输入的密码不一致', 'danger');
            return;
        }

        try {
            const response = await fetch('../api/auth.php?action=register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ username, email, password, invite_code: inviteCode })
            });

            const result = await response.json();

            if (result.success) {
                showMessage('注册成功，正在跳转到登录页...', 'success');
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 1500);
            } else {
                showMessage(result.message, 'danger');
            }
        } catch (error) {
            showMessage('网络错误，请稍后重试', 'danger');
        }
    });

    function showMessage(text, type) {
        messageDiv.innerHTML = `<div class="notification is-${type}">${text}</div>`;
    }
});
