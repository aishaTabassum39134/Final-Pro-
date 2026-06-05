// API configuration - Change this to your live PHP hosting URL later
const API_BASE_URL = '';

// Auth management
const Auth = {
    getUser: () => JSON.parse(localStorage.getItem('user')),
    setUser: (user) => localStorage.setItem('user', JSON.stringify(user)),
    logout: () => {
        localStorage.removeItem('user');
        window.location.href = 'login.html';
    },
    isLoggedIn: () => !!localStorage.getItem('user'),
    isAdmin: () => {
        const user = Auth.getUser();
        return user && user.role === 'admin';
    }
};

// API calls wrapper
const apiCall = async (endpoint, options = {}) => {
    try {
        const response = await fetch(`${API_BASE_URL}${endpoint}`, {
            ...options,
            headers: {
                'Content-Type': 'application/json',
                ...options.headers
            }
        });
        return await response.json();
    } catch (error) {
        console.error('API Error:', error);
        return { status: 'error', message: 'Network error occurred' };
    }
};

// UI Helpers
const UI = {
    showError: (msg) => {
        const el = document.getElementById('errorMsg');
        if(el) { el.textContent = msg; el.style.display = 'block'; }
    },
    showSuccess: (msg) => {
        const el = document.getElementById('successMsg');
        if(el) { el.textContent = msg; el.style.display = 'block'; }
    },
    hideAlerts: () => {
        const err = document.getElementById('errorMsg');
        const succ = document.getElementById('successMsg');
        if(err) err.style.display = 'none';
        if(succ) succ.style.display = 'none';
    },
    updateNav: () => {
        const navLinks = document.getElementById('navLinks');
        if(!navLinks) return;
        
        if(Auth.isLoggedIn()) {
            if(Auth.isAdmin()) {
                navLinks.innerHTML = `
                    <a href="index.html">Home</a>
                    <a href="dashboard.html">Dashboard</a>
                    <a href="#" onclick="Auth.logout()">Logout</a>
                `;
            } else {
                navLinks.innerHTML = `
                    <a href="index.html">Home</a>
                    <a href="about.html">About</a>
                    <a href="contact.html">Contact</a>
                    <a href="#" onclick="Auth.logout()">Logout</a>
                `;
            }
        } else {
            navLinks.innerHTML = `
                <a href="index.html">Home</a>
                <a href="about.html">About</a>
                <a href="contact.html">Contact</a>
                <a href="login.html">Login</a>
            `;
        }
    }
};

document.addEventListener('DOMContentLoaded', () => {
    UI.updateNav();
});
