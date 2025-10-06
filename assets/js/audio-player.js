/**
 * Audio Player for Dynah Music
 * Handles song previews and playback controls
 */

class DynahAudioPlayer {
    constructor() {
        this.currentAudio = null;
        this.currentButton = null;
        this.isPlaying = false;
        this.init();
    }

    init() {
        // Add event listeners to all play buttons
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('play-btn') || e.target.closest('.play-btn')) {
                e.preventDefault();
                const button = e.target.classList.contains('play-btn') ? e.target : e.target.closest('.play-btn');
                this.handlePlayButton(button);
            }
        });

        // Add global audio ended event listener
        document.addEventListener('ended', (e) => {
            if (e.target.tagName === 'AUDIO') {
                this.stopPlayback();
            }
        }, true);
    }

    handlePlayButton(button) {
        const songId = button.dataset.songId;
        
        if (!songId) {
            console.error('No song ID found');
            return;
        }

        // If currently playing the same song, stop it
        if (this.currentAudio && this.currentButton === button && this.isPlaying) {
            this.stopPlayback();
            return;
        }

        // Stop any currently playing audio
        if (this.currentAudio) {
            this.stopPlayback();
        }

        // Start new playback
        this.startPlayback(button, songId);
    }

    startPlayback(button, songId) {
        // Create audio element
        this.currentAudio = new Audio(`preview.php?id=${songId}`);
        this.currentButton = button;
        
        // Set up audio event listeners
        this.currentAudio.addEventListener('loadstart', () => {
            this.setButtonState(button, 'loading');
        });

        this.currentAudio.addEventListener('canplay', () => {
            this.setButtonState(button, 'playing');
            this.isPlaying = true;
        });

        this.currentAudio.addEventListener('ended', () => {
            this.stopPlayback();
        });

        this.currentAudio.addEventListener('error', (e) => {
            console.error('Audio error:', e);
            this.setButtonState(button, 'error');
            this.stopPlayback();
        });

        // Start playing
        this.currentAudio.play().catch(error => {
            console.error('Play failed:', error);
            this.setButtonState(button, 'error');
        });
    }

    stopPlayback() {
        if (this.currentAudio) {
            this.currentAudio.pause();
            this.currentAudio.currentTime = 0;
            this.currentAudio = null;
        }

        if (this.currentButton) {
            this.setButtonState(this.currentButton, 'stopped');
            this.currentButton = null;
        }

        this.isPlaying = false;
    }

    setButtonState(button, state) {
        // Remove all state classes
        button.classList.remove('playing', 'loading', 'error');
        
        // Find icon element
        const icon = button.querySelector('i') || button.querySelector('.icon');
        
        if (!icon) return;

        // Reset icon classes
        icon.className = icon.className.replace(/fa-[a-z-]+/g, '');

        switch (state) {
            case 'loading':
                button.classList.add('loading');
                icon.classList.add('fa-spinner', 'fa-spin');
                break;
            case 'playing':
                button.classList.add('playing');
                icon.classList.add('fa-pause');
                break;
            case 'error':
                button.classList.add('error');
                icon.classList.add('fa-exclamation-triangle');
                break;
            case 'stopped':
            default:
                icon.classList.add('fa-play');
                break;
        }
    }

    // Public method to stop all playback
    stopAll() {
        this.stopPlayback();
    }
}

// Initialize audio player when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.dynahPlayer = new DynahAudioPlayer();
});

// Export for use in other scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = DynahAudioPlayer;
}
