import './bootstrap';
import React from 'react';
import { createRoot } from 'react-dom/client';
import App from './components/App';

// Function to render React app
function renderApp() {
    const appContainer = document.getElementById('react-root-navbar-hero');
    if (appContainer) {
        try {
            // Clear any existing content (except noscript)
            const noscript = appContainer.querySelector('noscript');
            const tempContent = noscript ? noscript.outerHTML : '';
            appContainer.innerHTML = '';
            if (noscript) {
                // Keep noscript for fallback
                appContainer.insertAdjacentHTML('afterbegin', tempContent);
            }
            
            const root = createRoot(appContainer);
            root.render(
                <React.StrictMode>
                    <App />
                </React.StrictMode>
            );
            console.log('React components rendered successfully');
        } catch (error) {
            console.error('Error rendering React app:', error);
        }
    } else {
        console.error('Container #react-root-navbar-hero not found');
    }
}

// Try multiple ways to ensure DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', renderApp);
} else {
    // DOM is already ready
    setTimeout(renderApp, 0);
}

// Fallback: also try on window load
window.addEventListener('load', () => {
    setTimeout(() => {
        const appContainer = document.getElementById('react-root-navbar-hero');
        if (appContainer) {
            // Check if React has rendered (has react root)
            const hasReactContent = appContainer.querySelector('[data-reactroot]') || 
                                   appContainer.querySelector('header#header') ||
                                   appContainer.querySelector('section#hero');
            if (!hasReactContent) {
                console.log('React not rendered yet, trying again...');
                renderApp();
            }
        }
    }, 100);
});
