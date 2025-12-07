/**
 * Global Error Handler
 * Suppresses Chrome extension errors that don't affect the application
 */

// Suppress Chrome extension connection errors
window.addEventListener('error', function(event) {
    // Check if error is from Chrome extension (polyfill.js)
    if (event.message && (
        event.message.includes('Could not establish connection') ||
        event.message.includes('Receiving end does not exist') ||
        event.message.includes('polyfill.js') ||
        event.message.includes('Extension context invalidated')
    )) {
        event.preventDefault();
        event.stopPropagation();
        console.warn('Suppressed Chrome extension error:', event.message);
        return true;
    }
}, true);

// Suppress unhandled promise rejections from Chrome extensions
window.addEventListener('unhandledrejection', function(event) {
    const errorMessage = event.reason?.message || event.reason?.toString() || '';
    
    // Check if error is from Chrome extension
    if (errorMessage.includes('Could not establish connection') ||
        errorMessage.includes('Receiving end does not exist') ||
        errorMessage.includes('polyfill.js') ||
        errorMessage.includes('Extension context invalidated')) {
        event.preventDefault();
        console.warn('Suppressed Chrome extension promise rejection:', errorMessage);
        return true;
    }
});

// Safe wrapper for chrome.runtime if it exists
if (typeof chrome !== 'undefined' && chrome.runtime) {
    const originalSendMessage = chrome.runtime.sendMessage;
    if (originalSendMessage) {
        chrome.runtime.sendMessage = function(...args) {
            try {
                return originalSendMessage.apply(this, args);
            } catch (error) {
                // Silently handle connection errors
                if (error.message && (
                    error.message.includes('Could not establish connection') ||
                    error.message.includes('Receiving end does not exist')
                )) {
                    console.warn('Chrome extension connection error suppressed');
                    return Promise.reject(new Error('Extension not available'));
                }
                throw error;
            }
        };
    }
}

console.log('Error handler initialized - Chrome extension errors will be suppressed');

