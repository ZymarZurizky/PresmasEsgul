const API_URL = 'http://localhost/Magang/api';

function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.textContent = 'visibility';
    } else {
        passwordInput.type = 'password';
        toggleIcon.textContent = 'visibility_off';
    }
}

function showAlert(message, type = 'error') {
    const alertDiv = document.getElementById('alertMessage');
    const bgColor = type === 'success' ? 'bg-green-100 text-green-800 border-green-300' : 'bg-red-100 text-red-800 border-red-300';
    
    alertDiv.className = `${bgColor} border rounded-2xl p-4 mb-4`;
    alertDiv.textContent = message;
    alertDiv.classList.remove('hidden');
    
    // Auto hide after 5 seconds
    setTimeout(() => {
        alertDiv.classList.add('hidden');
    }, 5000);
}

async function handleLogin(event) {
    event.preventDefault();
    
    const submitBtn = document.getElementById('submitBtn');
    const nim = document.getElementById('nim').value;
    const password = document.getElementById('password').value;
    
    // Disable button
    submitBtn.disabled = true;
    submitBtn.textContent = 'Memproses...';
    
    try {
        const response = await fetch(`${API_URL}/auth/login.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ nim, password })
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Save token and user data
            localStorage.setItem('token', data.token);
            localStorage.setItem('user', JSON.stringify(data.user));
            
            showAlert('Login berhasil! Mengalihkan...', 'success');
            
            // Redirect to dashboard
            setTimeout(() => {
                window.location.href = 'dashboard.html';
            }, 1000);
        } else {
            showAlert(data.message || 'Login gagal. Silakan coba lagi.');
        }
    } catch (error) {
        console.error('Login error:', error);
        showAlert('Terjadi kesalahan koneksi. Pastikan server backend berjalan.');
    } finally {
        // Re-enable button
        submitBtn.disabled = false;
        submitBtn.textContent = 'Masuk Sekarang';
    }
}

// Check if already logged in
window.addEventListener('DOMContentLoaded', () => {
    const token = localStorage.getItem('token');
    if (token) {
        // Verify token
        fetch(`${API_URL}/auth/verify.php`, {
            headers: {
                'Authorization': `Bearer ${token}`
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Already logged in, redirect
                window.location.href = 'index.html';
            } else {
                // Invalid token, clear storage
                localStorage.removeItem('token');
                localStorage.removeItem('user');
            }
        })
        .catch(err => console.error('Token verification error:', err));
    }
});