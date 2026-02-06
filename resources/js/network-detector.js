// resources/js/network-detector.js
class NetworkDetector {
    constructor() {
        this.init();
    }

    init() {
        window.addEventListener('online', () => this.handleOnline());
        window.addEventListener('offline', () => this.handleOffline());
        
        // Initial check
        if (navigator.onLine) {
            this.syncData();
        }
    }

    handleOnline() {
        console.log('Network connection restored');
        this.syncData();
    }

    handleOffline() {
        console.log('Network connection lost');
    }

    async syncData() {
        try {
            const response = await fetch('/api/sync/manual', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            if (response.ok) {
                console.log('Sync completed successfully');
            } else {
                console.error('Sync failed');
            }
        } catch (error) {
            console.error('Sync error:', error);
        }
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new NetworkDetector();
});