/**
 * Student Project Collaboration Hub - Global JS Interface
 */

document.addEventListener('DOMContentLoaded', () => {
    console.log('Premium UI Engine active.');
    initToastDismissers();
});

/**
 * Handle auto-dismissal of notification alert flags.
 */
function initToastDismissers() {
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(alert => {
        setTimeout(() => {
            // Smoothly fade out using bootstrap utilities
            alert.classList.remove('show');
            alert.classList.add('fade');
            setTimeout(() => {
                alert.remove();
            }, 300);
        }, 5000); // 5 seconds display
    });
}

/**
 * Client AJAX helper wrap utilizing Fetch API for handling JSON exchanges.
 * 
 * @param {string} url 
 * @param {object} data 
 * @returns {Promise<object>}
 */
async function apiPost(url, data = {}) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    
    const headers = {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
    };
    
    if (csrfToken) {
        headers['X-CSRF-TOKEN'] = csrfToken;
    }
    
    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: headers,
            body: JSON.stringify(data)
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        return await response.json();
    } catch (error) {
        console.error('API Call Failed:', error);
        return { success: false, message: error.message };
    }
}
