<x-filament::icon-button
    :badge="$unreadNotificationsCount ? $unreadNotificationsCount : null"
    color="gray"
    icon="heroicon-o-bell"
    icon-alias="panels::topbar.open-database-notifications-button"
    icon-size="lg"
    :label="__('filament-panels::layout.actions.open_database_notifications.label')"
    x-data="{
        audio: null,
        zsCtx: null,
        unlocked: false,
        init() {
            // Sound setup
            this.audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-100.wav');
            this.audio.volume = 0.8;

            const unlock = () => {
                if (this.unlocked) return;
                try {
                    const AudioCtx = window.AudioContext || window.webkitAudioContext;
                    if (AudioCtx && !this.zsCtx) {
                        this.zsCtx = new AudioCtx();
                    }
                    this.audio.play().then(() => {
                        this.audio.pause();
                        this.audio.currentTime = 0;
                    }).catch(() => {});
                    this.unlocked = true;
                    document.removeEventListener('click', unlock, { capture: true });
                    document.removeEventListener('keydown', unlock, { capture: true });
                } catch(e) {}
            };
            document.addEventListener('click', unlock, { capture: true, passive: true });
            document.addEventListener('keydown', unlock, { capture: true, passive: true });

            // Initialize and compare count using localStorage
            let prevCount = parseInt(localStorage.getItem('zs_admin_unread_count'));
            let newCount = {{ $unreadNotificationsCount }};
            
            if (!isNaN(prevCount) && newCount > prevCount) {
                this.playChime();
            }
            localStorage.setItem('zs_admin_unread_count', newCount);
        },
        playChime() {
            try {
                if (this.zsCtx) {
                    if (this.zsCtx.state === 'suspended') {
                        this.zsCtx.resume();
                    }
                    const now = this.zsCtx.currentTime + 0.02;
                    const playNote = (freq, startTime, duration) => {
                        const osc = this.zsCtx.createOscillator();
                        const gain = this.zsCtx.createGain();
                        osc.connect(gain);
                        gain.connect(this.zsCtx.destination);
                        osc.type = 'triangle';
                        osc.frequency.setValueAtTime(freq, startTime);
                        gain.gain.setValueAtTime(0, startTime);
                        gain.gain.linearRampToValueAtTime(0.18, startTime + 0.02);
                        gain.gain.exponentialRampToValueAtTime(0.001, startTime + duration);
                        osc.start(startTime);
                        osc.stop(startTime + duration + 0.1);
                    };
                    // A Major chord chime arpeggio
                    playNote(1318.51, now, 0.65);
                    playNote(1760.00, now + 0.08, 0.75);
                    playNote(2217.46, now + 0.16, 0.95);
                } else {
                    this.audio.play();
                }
            } catch(e) {
                try { this.audio.play(); } catch(err) {}
            }
        }
    }"
/>
