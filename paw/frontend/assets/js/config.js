/**
 * Application Configuration
 * Change these values based on your environment (WAMP/XAMPP/etc.)
 */

const CONFIG = {
    // Base URL for API calls
    // For WAMP/XAMPP: '/paw/backend/api'
    // For PHP built-in server: '/backend/api'
    API_BASE: '/backend/api',
    
    // Application name
    APP_NAME: 'Student Attendance System',
    
    // Debug mode
    DEBUG: true
};

/**
 * Helper function to build API URL
 * @param {string} endpoint - API endpoint (e.g., 'auth.php', 'students.php')
 * @returns {string} Full API URL
 */
function apiUrl(endpoint) {
    return CONFIG.API_BASE + '/' + endpoint;
}

// For backward compatibility with existing code using relative paths
// This calculates the correct path based on current page location
function getApiBasePath() {
    const depth = window.location.pathname.split('/').filter(p => p).length;
    let basePath = '';
    
    // If using CONFIG.API_BASE as absolute path
    if (CONFIG.API_BASE.startsWith('/')) {
        return CONFIG.API_BASE;
    }
    
    // Calculate relative path
    for (let i = 1; i < depth; i++) {
        basePath += '../';
    }
    return basePath + 'backend/api';
}
