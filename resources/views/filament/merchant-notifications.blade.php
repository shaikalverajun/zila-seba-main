@auth
@if(!request()->is('*/login') && !request()->routeIs('filament.merchant.auth.login'))
<!-- Real-time Polling & Toast Notification System -->
<div id="toast-container" class="fixed top-6 right-6 z-[9999] flex flex-col gap-3 w-80 sm:w-96 pointer-events-none"></div>

<script>
    function initNotifications() {
        let lastUnreadCount = 0;
        let isInitialLoad = true;
        
        // Sound chime setup
        const notificationAudio = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-100.wav');
        notificationAudio.volume = 0.8;

        let zsAudioContext = null;

        // Dynamic Chime Synthesizer using Web Audio API (CORS & network proof)
        function playChimeSound() {
            try {
                // Check if we have an unlocked global AudioContext
                if (zsAudioContext) {
                    if (zsAudioContext.state === 'suspended') {
                        zsAudioContext.resume();
                    }
                    
                    const ctx = zsAudioContext;
                    const now = ctx.currentTime + 0.02; // Small offset to prevent browser thread delays/clipping
                    
                    // Helper to play a single bell note with a warm musical envelope
                    const playNote = (freq, startTime, duration) => {
                        const osc = ctx.createOscillator();
                        const gainNode = ctx.createGain();
                        
                        osc.connect(gainNode);
                        gainNode.connect(ctx.destination);
                        
                        // Mix of warm triangle and smooth sine harmonics
                        osc.type = 'triangle';
                        osc.frequency.setValueAtTime(freq, startTime);
                        
                        // Volume envelope: soft attack (to avoid harsh clicks), smooth decay
                        gainNode.gain.setValueAtTime(0, startTime);
                        gainNode.gain.linearRampToValueAtTime(0.18, startTime + 0.02); // Soft attack
                        gainNode.gain.exponentialRampToValueAtTime(0.001, startTime + duration); // Smooth decay
                        
                        osc.start(startTime);
                        osc.stop(startTime + duration + 0.1);
                    };

                    // Premium cascading glass harp chime arpeggio (A Major chord - E6, A6, C#7)
                    playNote(1318.51, now, 0.65);        // E6 note
                    playNote(1760.00, now + 0.08, 0.75); // A6 note
                    playNote(2217.46, now + 0.16, 0.95); // C#7 note
                } else {
                    notificationAudio.play();
                }
            } catch (e) {
                try {
                    notificationAudio.play();
                } catch(err) {}
            }
        }

        // Autoplay bypass: unlock audio on first interaction (capturing phase to bypass stopPropagation)
        let audioUnlocked = false;
        const unlockAudio = () => {
            if (audioUnlocked) return;
            try {
                // Initialize/Unlock AudioContext directly inside click call stack
                const AudioContext = window.AudioContext || window.webkitAudioContext;
                if (AudioContext && !zsAudioContext) {
                    zsAudioContext = new AudioContext();
                    // Play a quick silent oscillator to activate the context
                    const osc = zsAudioContext.createOscillator();
                    const gain = zsAudioContext.createGain();
                    osc.connect(gain);
                    gain.connect(zsAudioContext.destination);
                    gain.gain.setValueAtTime(0, zsAudioContext.currentTime);
                    osc.start(0);
                    osc.stop(0.01);
                }

                notificationAudio.play().then(() => {
                    notificationAudio.pause();
                    notificationAudio.currentTime = 0;
                }).catch(() => {});

                audioUnlocked = true;
                
                // Must specify capture option to successfully remove listener
                document.removeEventListener('click', unlockAudio, { capture: true });
                document.removeEventListener('keydown', unlockAudio, { capture: true });
                document.removeEventListener('touchstart', unlockAudio, { capture: true });
            } catch(e) {}
        };
        document.addEventListener('click', unlockAudio, { capture: true, passive: true });
        document.addEventListener('keydown', unlockAudio, { capture: true, passive: true });
        document.addEventListener('touchstart', unlockAudio, { capture: true, passive: true });

        function showToast(order) {
            const toast = document.createElement('div');
            toast.className = 'pointer-events-auto bg-slate-900 dark:bg-slate-800 border border-slate-800 dark:border-slate-700 text-white p-4.5 rounded-2xl shadow-xl flex items-start gap-3.5 transform translate-x-12 opacity-0 transition-all duration-500 hover:scale-[1.02] cursor-pointer';
            toast.style.boxShadow = '0 20px 40px -15px rgba(0,0,0,0.5)';
            toast.style.padding = '1.125rem';
            toast.onclick = () => {
                window.location.href = '/merchant/orders/' + order.order_id + '/edit';
            };

            toast.innerHTML = `
                <div class="w-9 h-9 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center shrink-0 border border-emerald-500/20 shadow-inner">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <div class="flex-grow min-w-0">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-black text-emerald-400 uppercase tracking-widest">New Order Placed!</span>
                        <span class="text-[10px] text-slate-500 font-bold">${order.created_at}</span>
                    </div>
                    <h4 class="text-sm font-extrabold text-white mt-1 leading-snug truncate">#ORD-${String(order.order_id).padStart(5, '0')} — ৳${Number(order.amount).toFixed(0)}</h4>
                    <p class="text-xs text-slate-400 font-medium mt-0.5 truncate font-sans">From: ${order.customer_name} (${order.customer_phone})</p>
                </div>
            `;

            const container = document.getElementById('toast-container');
            if (container) {
                container.appendChild(toast);
                // Animate entrance
                setTimeout(() => {
                    toast.classList.remove('translate-x-12', 'opacity-0');
                }, 100);

                // Auto dismiss after 7s
                setTimeout(() => {
                    toast.classList.add('translate-x-12', 'opacity-0');
                    setTimeout(() => toast.remove(), 500);
                }, 7000);
            }
        }

        async function checkNotifications() {
            try {
                const res = await fetch('/merchant/notifications/poll');
                if (!res.ok) return;
                const data = await res.json();
                
                const count = data.unread_count || 0;
                
                // Update badge in traditional custom merchant layout sidebar
                const ordersBadge = document.getElementById('merchant-orders-badge');
                if (ordersBadge) {
                    if (count > 0) {
                        ordersBadge.textContent = count;
                        ordersBadge.classList.remove('hidden');
                    } else {
                        ordersBadge.classList.add('hidden');
                    }
                }

                // Update badge in Filament sidebar if present
                updateFilamentSidebarBadge(count);

                // If not initial load and there are more notifications, play sound & show toasts
                if (!isInitialLoad && count > lastUnreadCount) {
                    // Play chime
                    playChimeSound();

                    // Get newest notifications
                    const newItems = data.notifications.slice(0, count - lastUnreadCount);
                    newItems.forEach(showToast);

                    // Dispatch custom event for real-time table swap in custom view
                    window.dispatchEvent(new CustomEvent('new-order-received'));
                    
                    // Dispatch Filament browser event if in Filament context to refresh table
                    if (window.Livewire) {
                        window.Livewire.dispatch('refresh-orders-table');
                    }
                }
                
                lastUnreadCount = count;
                isInitialLoad = false;
            } catch(err) {
                console.error('Notification poll error:', err);
            }
        }

        function updateFilamentSidebarBadge(count) {
            const labels = document.querySelectorAll('.fi-sidebar-item-label');
            labels.forEach(label => {
                if (label.textContent.trim().toLowerCase() === 'orders') {
                    const itemBtn = label.closest('.fi-sidebar-item-btn');
                    if (!itemBtn) return;

                    let badgeCtn = itemBtn.querySelector('.fi-sidebar-item-badge-ctn');
                    
                    if (count > 0) {
                        if (!badgeCtn) {
                            badgeCtn = document.createElement('span');
                            badgeCtn.className = 'fi-sidebar-item-badge-ctn';
                            badgeCtn.innerHTML = `
                                <span class="fi-badge flex items-center justify-center gap-x-1 rounded-md px-1.5 py-0.5 text-xs font-medium ring-1 ring-inset bg-danger-500/10 text-danger-700 ring-danger-700/10 dark:bg-danger-400/10 dark:text-danger-400 dark:ring-danger-400/20">
                                    <span class="fi-badge-label truncate">${count}</span>
                                </span>
                            `;
                            itemBtn.appendChild(badgeCtn);
                        } else {
                            const labelEl = badgeCtn.querySelector('.fi-badge-label') || badgeCtn.querySelector('.fi-badge');
                            if (labelEl) {
                                labelEl.textContent = count;
                            }
                            badgeCtn.style.display = '';
                        }
                    } else {
                        if (badgeCtn) {
                            badgeCtn.remove();
                        }
                    }
                }
            });
        }

        // Poll every 10 seconds
        setInterval(checkNotifications, 10000);
        
        // Initial run
        checkNotifications();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initNotifications);
    } else {
        initNotifications();
    }
</script>
@endif
@endauth
