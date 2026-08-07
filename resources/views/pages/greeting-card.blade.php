@extends('layouts.app')

@section('title', ($settings['occasion'] ?? 'Greeting Card') . ' — ' . ($settings['site_name'] ?? 'Zila Seba BD'))
@section('no_footer_margin', true)

@section('content')
@php
    $siteLogo = $settings['logo'] ?? null;
    $frameSrc = $settings['frame_image'] ?? null;
    $occasion = $settings['occasion'] ?? 'শুভেচ্ছা';
    $overlayText = $settings['overlay_text'] ?? 'জেলা সেবার পক্ষ থেকে শুভেচ্ছা';
    $siteName = $settings['site_name'] ?? 'Zila Seba BD';
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=Noto+Serif+Bengali:wght@400;600;700;800&family=Inter:wght@400;500;600;700;800;900&display=swap');

    .gc-page { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #0f172a 0%, #0c1a2e 40%, #071723 100%); position: relative; overflow: hidden; }

    /* Ambient blobs */
    .gc-blob-1 { position: fixed; top: -200px; right: -200px; width: 700px; height: 700px; border-radius: 50%; background: radial-gradient(circle, rgba(16,185,129,0.12) 0%, transparent 70%); pointer-events: none; z-index: 0; }
    .gc-blob-2 { position: fixed; bottom: -150px; left: -150px; width: 500px; height: 500px; border-radius: 50%; background: radial-gradient(circle, rgba(99,102,241,0.10) 0%, transparent 70%); pointer-events: none; z-index: 0; }

    /* Glass card */
    .gc-card { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); backdrop-filter: blur(24px); border-radius: 2rem; }

    /* Upload zone */
    .upload-zone { border: 2px dashed rgba(16,185,129,0.35); border-radius: 1.5rem; transition: all 0.3s ease; cursor: pointer; background: rgba(16,185,129,0.03); }
    .upload-zone:hover, .upload-zone.drag-over { border-color: #10b981; background: rgba(16,185,129,0.08); }

    /* Card canvas wrapper */
    #card-canvas { border-radius: 1rem; box-shadow: 0 25px 60px rgba(0,0,0,0.5); }

    /* Primary button */
    .btn-primary { background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 8px 24px rgba(16,185,129,0.35); transition: all 0.3s ease; }
    .btn-primary:hover { background: linear-gradient(135deg, #059669, #047857); box-shadow: 0 12px 30px rgba(16,185,129,0.45); transform: translateY(-2px); }
    .btn-download { background: linear-gradient(135deg, #6366f1, #4f46e5); box-shadow: 0 8px 24px rgba(99,102,241,0.35); transition: all 0.3s ease; }
    .btn-download:hover { background: linear-gradient(135deg, #4f46e5, #4338ca); transform: translateY(-2px); }

    /* Label */
    .field-label { font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.15em; color: #6ee7b7; margin-bottom: 8px; }

    /* Input */
    .gc-input { background: rgba(255,255,255,0.06); border: 1.5px solid rgba(255,255,255,0.12); border-radius: 14px; color: #f1f5f9; padding: 14px 16px; font-size: 15px; font-weight: 600; width: 100%; outline: none; transition: all 0.25s; }
    .gc-input:focus { border-color: #10b981; box-shadow: 0 0 0 3px rgba(16,185,129,0.15); background: rgba(255,255,255,0.08); }
    .gc-input::placeholder { color: #475569; }

    /* Pulse animation */
    @keyframes gc-pulse { 0%,100%{transform:scale(1);opacity:1} 50%{transform:scale(1.05);opacity:.85} }
    .gc-pulse { animation: gc-pulse 2.5s ease-in-out infinite; }

    /* Step indicator */
    .step-num { width: 28px; height: 28px; border-radius: 50%; background: linear-gradient(135deg, #10b981, #059669); display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 900; color: white; flex-shrink: 0; }
    .step-done { background: linear-gradient(135deg, #6366f1, #4f46e5); }

    /* Confetti */
    @keyframes confetti-fall { 0%{transform:translateY(-100px) rotate(0deg);opacity:1} 100%{transform:translateY(100vh) rotate(720deg);opacity:0} }
    .confetti-piece { position:fixed;top:-10px;pointer-events:none;z-index:9999;border-radius:2px;animation:confetti-fall linear forwards; }

    /* Share row */
    .share-btn { width: 42px; height: 42px; border-radius: 12px; display:flex; align-items:center; justify-content:center; transition: all 0.25s; }
    .share-btn:hover { transform: scale(1.15); }
</style>

<div class="gc-page">
    <div class="gc-blob-1"></div>
    <div class="gc-blob-2"></div>

    <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8">

        {{-- Hero Header --}}
        <div class="text-center mb-6">
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white leading-tight tracking-tight"
                style="font-family:'Noto Serif Bengali',serif;">
                {{ $settings['title'] ?? 'আপনার শুভেচ্ছা কার্ড' }}
            </h1>
            <p class="text-slate-400 mt-2 text-base font-medium max-w-2xl mx-auto leading-relaxed">
                {{ $settings['subtitle'] ?? 'ছবি আপলোড করুন এবং আপনার নাম দিন — ব্র্যান্ডেড কার্ড নামিয়ে নিন!' }}
            </p>
        </div>

        {{-- Main Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

            {{-- LEFT: Controls --}}
            <div class="gc-card p-5 space-y-4">

                {{-- Step 1: Upload Photo --}}
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <div class="step-num">১</div>
                        <div>
                            <p class="text-white font-extrabold text-sm">আপনার ছবি আপলোড করুন</p>
                            <p class="text-slate-500 text-[11px] font-medium mt-0.5">JPG, PNG, WEBP — যেকোনো ছবি চলবে</p>
                        </div>
                    </div>

                    <div id="upload-zone" class="upload-zone p-5 text-center" onclick="document.getElementById('photo-input').click()">
                        <div id="upload-placeholder">
                            <div class="w-12 h-12 rounded-xl mx-auto mb-3 flex items-center justify-center"
                                 style="background:rgba(16,185,129,0.12); border:1px solid rgba(16,185,129,0.25);">
                                <i class="fas fa-camera text-xl text-emerald-400"></i>
                            </div>
                            <p class="text-slate-300 font-extrabold text-xs">ছবি ড্র্যাগ করুন বা ক্লিক করুন</p>
                            <p class="text-slate-500 text-[10px] mt-1">সুন্দর কার্ড পেতে মুখের ছবি আপলোড দিন</p>
                        </div>
                        <div id="upload-preview" class="hidden">
                            <img id="preview-thumb" src="" alt="preview"
                                 class="w-16 h-16 rounded-full mx-auto mb-2 object-cover border-4"
                                 style="border-color:#10b981; box-shadow:0 0 15px rgba(16,185,129,0.4);">
                            <p class="text-emerald-400 font-extrabold text-xs">ছবি নির্বাচন হয়েছে ✓</p>
                            <p class="text-slate-500 text-[10px] mt-1">পরিবর্তন করতে আবার ক্লিক করুন</p>
                        </div>
                    </div>
                    <input id="photo-input" type="file" accept="image/*" class="hidden" onchange="handlePhotoUpload(event)">
                </div>

                {{-- Step 2: Name --}}
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <div class="step-num" id="step2-num">২</div>
                        <div>
                            <p class="text-white font-extrabold text-sm">আপনার নাম লিখুন</p>
                            <p class="text-slate-500 text-[11px] font-medium mt-0.5">কার্ডে যে নাম দেখাবে</p>
                        </div>
                    </div>
                    <input type="text" id="user-name" class="gc-input"
                           placeholder="আপনার নাম এখানে লিখুন..."
                           oninput="regenerateCard()" maxlength="50">
                </div>

                {{-- Photo Adjustments (Visible after uploading) --}}
                <div id="photo-adjust-section" class="hidden space-y-3 pt-3" style="border-top:1px solid rgba(255,255,255,0.06);">
                    <p class="text-emerald-400 font-extrabold text-xs uppercase tracking-wider mb-1">ছবি অ্যাডজাস্ট করুন (Zoom/Move)</p>
                    
                    {{-- Zoom --}}
                    <div>
                        <div class="flex justify-between text-slate-400 text-[11px] font-bold mb-0.5">
                            <span>জুম (Zoom)</span>
                            <span id="zoom-val">100%</span>
                        </div>
                        <input type="range" id="photo-zoom" min="0.8" max="3.0" step="0.02" value="1.0" 
                               class="w-full accent-emerald-500 h-1 bg-slate-800 rounded-lg cursor-pointer"
                               oninput="updateZoomVal(this.value); regenerateCard();">
                    </div>

                    {{-- Offset X --}}
                    <div>
                        <div class="flex justify-between text-slate-400 text-[11px] font-bold mb-0.5">
                            <span>ডানে/বামে সরান (Move X)</span>
                            <span id="offset-x-val">0px</span>
                        </div>
                        <input type="range" id="photo-offset-x" min="-180" max="180" step="1" value="0" 
                               class="w-full accent-emerald-500 h-1 bg-slate-800 rounded-lg cursor-pointer"
                               oninput="updateOffsetXVal(this.value); regenerateCard();">
                    </div>

                    {{-- Offset Y --}}
                    <div>
                        <div class="flex justify-between text-slate-400 text-[11px] font-bold mb-0.5">
                            <span>উপরে/নিচে সরান (Move Y)</span>
                            <span id="offset-y-val">0px</span>
                        </div>
                        <input type="range" id="photo-offset-y" min="-180" max="180" step="1" value="0" 
                               class="w-full accent-emerald-500 h-1 bg-slate-800 rounded-lg cursor-pointer"
                               oninput="updateOffsetYVal(this.value); regenerateCard();">
                    </div>
                </div>



                {{-- Download + Share --}}
                <div id="action-row" class="hidden pt-3" style="border-top:1px solid rgba(255,255,255,0.07);">
                    <button onclick="downloadCard()"
                            class="btn-download w-full py-3.5 rounded-xl text-white font-extrabold text-sm flex items-center justify-center gap-3 cursor-pointer mb-3">
                        <i class="fas fa-download text-xs"></i>
                        কার্ড ডাউনলোড করুন
                    </button>

                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 text-[10px] font-bold uppercase tracking-widest">শেয়ার করুন</span>
                        <div class="flex gap-2">
                            <button onclick="shareCard('facebook')" title="Facebook"
                                    class="share-btn cursor-pointer !w-9 !h-9" style="background:#1877f2;">
                                <i class="fab fa-facebook-f text-white text-xs"></i>
                            </button>
                            <button onclick="shareCard('whatsapp')" title="WhatsApp"
                                    class="share-btn cursor-pointer !w-9 !h-9" style="background:#25d366;">
                                <i class="fab fa-whatsapp text-white text-xs"></i>
                            </button>
                            <button onclick="shareCard('copy')" id="copy-btn" title="Copy Link"
                                    class="share-btn cursor-pointer !w-9 !h-9" style="background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.15);">
                                <i class="fas fa-link text-slate-300 text-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT: Canvas Preview --}}
            <div class="flex flex-col items-center gap-4">
                {{-- Preview Card --}}
                <div class="gc-card p-4 w-full">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">প্রিভিউ</span>
                        <span id="preview-badge" class="hidden px-2 py-0.5 rounded text-[8px] font-black uppercase"
                              style="background:rgba(16,185,129,0.15); color:#34d399; border:1px solid rgba(16,185,129,0.2);">রেডি</span>
                    </div>

                    {{-- Canvas --}}
                    <div class="relative flex items-center justify-center" style="min-height:280px;">
                        {{-- Placeholder --}}
                        <div id="canvas-placeholder" class="text-center p-6">
                            <div class="w-16 h-16 rounded-2xl mx-auto mb-3 flex items-center justify-center gc-pulse"
                                 style="background:linear-gradient(135deg,rgba(16,185,129,0.15),rgba(99,102,241,0.15)); border:1px solid rgba(16,185,129,0.2);">
                                <i class="fas fa-image text-2xl text-emerald-500 opacity-50"></i>
                            </div>
                            <p class="text-slate-500 font-bold text-xs">ছবি দিন ও কার্ড তৈরি করুন</p>
                            <p class="text-slate-600 text-[10px] mt-1">প্রিভিউ এখানে দেখাবে</p>
                        </div>

                        {{-- Canvas (size set by JS when rendering) --}}
                        <canvas id="card-canvas"
                                class="hidden w-full max-w-md rounded-xl shadow-2xl"></canvas>
                    </div>
                </div>

                {{-- Info Card --}}
                <div class="gc-card p-4 w-full">
                    <div class="grid grid-cols-3 gap-3">
                        <div class="text-center">
                            <div class="w-8 h-8 rounded-lg mx-auto mb-1 flex items-center justify-center"
                                 style="background:rgba(16,185,129,0.12); border:1px solid rgba(16,185,129,0.2);">
                                <i class="fas fa-upload text-emerald-400 text-xs"></i>
                            </div>
                            <p class="text-white font-black text-[10px]">আপলোড</p>
                            <p class="text-slate-500 text-[8px] font-medium mt-0.5">ছবি নির্বাচন</p>
                        </div>
                        <div class="text-center">
                            <div class="w-8 h-8 rounded-lg mx-auto mb-1 flex items-center justify-center"
                                 style="background:rgba(99,102,241,0.12); border:1px solid rgba(99,102,241,0.2);">
                                <i class="fas fa-edit text-indigo-400 text-xs"></i>
                            </div>
                            <p class="text-white font-black text-[10px]">কাস্টমাইজ</p>
                            <p class="text-slate-500 text-[8px] font-medium mt-0.5">নাম যোগ করুন</p>
                        </div>
                        <div class="text-center">
                            <div class="w-8 h-8 rounded-lg mx-auto mb-1 flex items-center justify-center"
                                 style="background:rgba(245,158,11,0.12); border:1px solid rgba(245,158,11,0.2);">
                                <i class="fas fa-download text-amber-400 text-xs"></i>
                            </div>
                            <p class="text-white font-black text-[10px]">ডাউনলোড</p>
                            <p class="text-slate-500 text-[8px] font-medium mt-0.5">ফ্রি ডাউনলোড</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // ── Config ──────────────────────────────────────
    const CONFIG = {
        overlayText:  "{{ addslashes($overlayText) }}",
        occasion:     "{{ addslashes($occasion) }}",
        siteName:     "{{ addslashes($siteName) }}",
        frameSrc:     "{{ $frameSrc ?? '' }}",
        logoSrc:      "{{ $siteLogo ?? '' }}",
    };

    let userPhotoSrc = null;
    let frameImg = null;
    let logoImg = null;
    let cardGenerated = false;

    // Preload frame
    if (CONFIG.frameSrc) {
        frameImg = new Image();
        frameImg.crossOrigin = 'anonymous';
        frameImg.onload = () => {
            // If user already uploaded a photo, re-render now that frame is ready
            if (userPhotoSrc) regenerateCard();
        };
        frameImg.src = CONFIG.frameSrc;
    }
    // Preload logo
    if (CONFIG.logoSrc) {
        logoImg = new Image();
        logoImg.crossOrigin = 'anonymous';
        logoImg.src = CONFIG.logoSrc;
    }

    // Slider display update helpers
    function updateZoomVal(val) {
        document.getElementById('zoom-val').innerText = Math.round(val * 100) + '%';
    }
    function updateOffsetXVal(val) {
        document.getElementById('offset-x-val').innerText = val + 'px';
    }
    function updateOffsetYVal(val) {
        document.getElementById('offset-y-val').innerText = val + 'px';
    }

    // ── Photo Upload ─────────────────────────────────
    function handlePhotoUpload(event) {
        const file = event.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (e) => {
            userPhotoSrc = e.target.result;
            document.getElementById('preview-thumb').src = userPhotoSrc;
            document.getElementById('upload-placeholder').classList.add('hidden');
            document.getElementById('upload-preview').classList.remove('hidden');
            document.getElementById('photo-adjust-section').classList.remove('hidden'); // Show controls
            regenerateCard();
        };
        reader.readAsDataURL(file);
    }

    // Drag & Drop
    const zone = document.getElementById('upload-zone');
    zone.addEventListener('dragover', (e) => { e.preventDefault(); zone.classList.add('drag-over'); });
    zone.addEventListener('dragleave', () => zone.classList.remove('drag-over'));
    zone.addEventListener('drop', (e) => {
        e.preventDefault(); zone.classList.remove('drag-over');
        const file = e.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) {
            const dt = new DataTransfer();
            dt.items.add(file);
            const input = document.getElementById('photo-input');
            input.files = dt.files;
            handlePhotoUpload({ target: { files: [file] } });
        }
    });

    // ── Generate Card ────────────────────────────────
    function regenerateCard() {
        if (userPhotoSrc) generateCard();
    }

    function generateCard() {
        if (!userPhotoSrc) {
            alert('অনুগ্রহ করে প্রথমে একটি ছবি আপলোড করুন।');
            return;
        }

        const canvas = document.getElementById('card-canvas');
        const ctx = canvas.getContext('2d');
        const W = 800, H = 800;
        canvas.width = W; canvas.height = H;

        const userName = document.getElementById('user-name').value.trim() || 'আপনার নাম';
        const zoom = parseFloat(document.getElementById('photo-zoom').value) || 1.0;
        const xOffset = parseInt(document.getElementById('photo-offset-x').value) || 0;
        const yOffset = parseInt(document.getElementById('photo-offset-y').value) || 0;

        // Hide placeholder, show canvas
        document.getElementById('canvas-placeholder').classList.add('hidden');
        canvas.classList.remove('hidden');

        // ── Draw background gradient ──
        const bgGrad = ctx.createLinearGradient(0, 0, W, H);
        bgGrad.addColorStop(0, '#0f172a');
        bgGrad.addColorStop(0.5, '#1a2744');
        bgGrad.addColorStop(1, '#0c1a2e');
        ctx.fillStyle = bgGrad;
        ctx.fillRect(0, 0, W, H);

        // ── Corner decorations ──
        const corners = [ {x:0,y:0}, {x:W,y:0}, {x:0,y:H}, {x:W,y:H} ];
        corners.forEach(c => {
            const g = ctx.createRadialGradient(c.x, c.y, 0, c.x, c.y, 280);
            g.addColorStop(0, 'rgba(16,185,129,0.15)');
            g.addColorStop(1, 'transparent');
            ctx.fillStyle = g;
            ctx.fillRect(0, 0, W, H);
        });

        // ── Center glow ──
        const cg = ctx.createRadialGradient(W/2, H/2, 0, W/2, H/2, 350);
        cg.addColorStop(0, 'rgba(99,102,241,0.08)');
        cg.addColorStop(1, 'transparent');
        ctx.fillStyle = cg;
        ctx.fillRect(0, 0, W, H);

        // ── Load user photo ──
        const photo = new Image();
        photo.onload = () => {
            drawCard(ctx, W, H, photo, userName, zoom, xOffset, yOffset);
        };
        photo.src = userPhotoSrc;
    }

    function drawCard(ctx, W, H, photo, userName, zoom, xOffset, yOffset) {
        // ── 1. Draw fallback background gradient ──
        const bgGrad = ctx.createLinearGradient(0, 0, W, H);
        bgGrad.addColorStop(0, '#0f172a');
        bgGrad.addColorStop(0.5, '#1a2744');
        bgGrad.addColorStop(1, '#0c1a2e');
        ctx.fillStyle = bgGrad;
        ctx.fillRect(0, 0, W, H);

        // ── 2. Draw circular user photo (Aligned to card.png cutout & Custom Adjustments) ──
        const cx = W / 2;
        const cy = 310; // Exact center of user uploaded card.png cutout circle
        const r = 178;  // Perfect radius to fit card.png circle

        // Clip user photo to the circle cutout area
        ctx.save();
        ctx.beginPath();
        ctx.arc(cx, cy, r, 0, Math.PI * 2);
        ctx.clip();

        // Calculate dynamic dimensions for zooming & pan offsets
        const drawW = r * 2 * zoom;
        const drawH = r * 2 * zoom;
        const drawX = cx - (drawW / 2) + xOffset;
        const drawY = cy - (drawH / 2) + yOffset;

        // Base image square cropping
        const sz = Math.min(photo.width, photo.height);
        const sx = (photo.width - sz) / 2;
        const sy = (photo.height - sz) / 2;
        ctx.drawImage(photo, sx, sy, sz, sz, drawX, drawY, drawW, drawH);
        ctx.restore();

        // ── 3. Draw frame overlay ON TOP of user photo ──
        if (frameImg && frameImg.complete && frameImg.naturalHeight !== 0) {
            ctx.drawImage(frameImg, 0, 0, W, H);
        }

        // ── 4. Draw User Name below 'শুভ উদ্বোধনে শুভকামনা' ──
        ctx.save();
        ctx.textAlign = 'center';
        ctx.font = 'bold 30px "Noto Serif Bengali", sans-serif';
        ctx.fillStyle = '#ffffff'; // white
        ctx.shadowColor = 'rgba(0,0,0,0.85)';
        ctx.shadowBlur = 8;
        ctx.fillText(userName, W/2, 655);
        ctx.restore();

        // ── Done! ──
        cardGenerated = true;
        document.getElementById('preview-badge').classList.remove('hidden');
        document.getElementById('action-row').classList.remove('hidden');
    }

    // Rounded rect helper
    function roundRect(ctx, x, y, w, h, r) {
        ctx.beginPath();
        ctx.moveTo(x + r, y);
        ctx.arcTo(x + w, y, x + w, y + h, r);
        ctx.arcTo(x + w, y + h, x, y + h, r);
        ctx.arcTo(x, y + h, x, y, r);
        ctx.arcTo(x, y, x + w, y, r);
        ctx.closePath();
    }

    // ── Download ─────────────────────────────────────
    function downloadCard() {
        if (!cardGenerated) return;
        const canvas = document.getElementById('card-canvas');
        const link = document.createElement('a');
        link.download = 'zila-seba-greeting-card.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
        launchConfetti();
    }

    // ── Share ─────────────────────────────────────────
    function shareCard(platform) {
        const url = encodeURIComponent(window.location.href);
        const text = encodeURIComponent(CONFIG.occasion + ' | ' + CONFIG.siteName + ' — বিনামূল্যে কার্ড তৈরি করুন!');
        if (platform === 'facebook') {
            window.open('https://www.facebook.com/sharer/sharer.php?u=' + url, '_blank');
        } else if (platform === 'whatsapp') {
            window.open('https://wa.me/?text=' + text + '%20' + url, '_blank');
        } else if (platform === 'copy') {
            navigator.clipboard.writeText(window.location.href).then(() => {
                const btn = document.getElementById('copy-btn');
                btn.style.background = '#10b981';
                btn.innerHTML = '<i class="fas fa-check text-white text-xs"></i>';
                setTimeout(() => {
                    btn.style.background = 'rgba(255,255,255,0.1)';
                    btn.innerHTML = '<i class="fas fa-link text-slate-300 text-xs"></i>';
                }, 2500);
            });
        }
    }

    // ── Confetti ──────────────────────────────────────
    function launchConfetti() {
        const colors = ['#10b981','#6366f1','#f59e0b','#ec4899','#34d399','#a78bfa'];
        for (let i = 0; i < 60; i++) {
            const el = document.createElement('div');
            el.className = 'confetti-piece';
            el.style.cssText = `
                left:${Math.random()*100}vw;
                width:${6 + Math.random()*8}px;
                height:${6 + Math.random()*8}px;
                background:${colors[Math.floor(Math.random()*colors.length)]};
                animation-duration:${2 + Math.random()*2}s;
                animation-delay:${Math.random()*0.5}s;
            `;
            document.body.appendChild(el);
            el.addEventListener('animationend', () => el.remove());
        }
    }
</script>
@endsection
