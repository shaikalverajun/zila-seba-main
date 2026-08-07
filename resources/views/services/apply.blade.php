@extends('layouts.app')
@section('custom_alerts', true)

@section('content')
<style>
/* ── Base Reset ─────────────────────────────── */
.sp-wrap { background: linear-gradient(135deg,#f0fdf4 0%,#f8fafc 50%,#eff6ff 100%); min-height:100vh; padding: 1.5rem 1rem 2rem; }
.sp-container { max-width: 860px; margin: 0 auto; }

/* ── Header ──────────────────────────────────── */
.sp-header {
    background: linear-gradient(135deg, #0a0f1e 0%, #0d1f3c 50%, #052e16 100%);
    border-radius: 1.25rem;
    padding: 1.75rem;
    margin-bottom: 1rem;
    position: relative;
    overflow: hidden;
}
.sp-header::before {
    content:''; position:absolute; top:-60px; right:-60px;
    width:220px; height:220px;
    background: radial-gradient(circle, rgba(16,185,129,0.18) 0%, transparent 70%);
    border-radius:50%;
}
.sp-header h1 { color:#fff; font-size:1.6rem; font-weight:900; margin:0 0 0.3rem; }
.sp-header p  { color:#94a3b8; font-size:0.875rem; margin:0; }
.sp-steps { display:flex; flex-wrap:wrap; gap:0.4rem; margin-top:1rem; }
.sp-step {
    display:flex; align-items:center; gap:0.4rem;
    background:rgba(255,255,255,0.07); border:1px solid rgba(255,255,255,0.12);
    border-radius:999px; padding:0.25rem 0.65rem;
}
.sp-step-num {
    width:1.25rem; height:1.25rem; border-radius:50%;
    color:#fff; font-size:0.65rem; font-weight:700;
    display:flex; align-items:center; justify-content:center; flex-shrink:0;
}
.sp-step span { color:#e2e8f0; font-size:0.72rem; font-weight:600; }

/* ── Card ───────────────────────────────────── */
.sp-card {
    background:#fff; border:1px solid #f1f5f9;
    border-radius:1rem; padding:1.25rem;
    margin-bottom:0.75rem;
    box-shadow:0 2px 8px rgba(0,0,0,0.04);
}
.sp-card-head { display:flex; align-items:center; gap:0.75rem; margin-bottom:1rem; padding-bottom:0.75rem; border-bottom:1px solid #f1f5f9; }
.sp-card-icon {
    width:2.25rem; height:2.25rem; border-radius:0.6rem;
    display:flex; align-items:center; justify-content:center;
    color:#fff; font-size:0.9rem; flex-shrink:0;
}
.sp-section-tag { font-size:0.65rem; font-weight:700; text-transform:uppercase; letter-spacing:0.07em; margin-bottom:0.1rem; }
.sp-card-head h2 { font-size:1rem; font-weight:700; color:#1e293b; margin:0; }

/* ── Grid ───────────────────────────────────── */
.sp-grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:0.9rem; }
.sp-grid-3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:0.9rem; }
@media(max-width:640px) {
    .sp-grid-2 { grid-template-columns:1fr; }
    .sp-grid-3 { grid-template-columns:1fr; }
    .sp-header { padding:1.25rem; }
    .sp-header h1 { font-size:1.3rem; }
}

/* ── Label ──────────────────────────────────── */
.sp-label {
    display:block; font-size:0.8rem; font-weight:600;
    color:#475569; margin-bottom:0.4rem;
}
.sp-label .req { color:#ef4444; margin-left:2px; }

/* ── Input ──────────────────────────────────── */
.sp-input {
    width:100%; padding:0.7rem 1rem;
    border:1.5px solid #e2e8f0; border-radius:0.75rem;
    background:#f8fafc; color:#1e293b; font-size:0.875rem;
    outline:none; transition:all 0.2s; box-sizing:border-box;
}
.sp-input::placeholder { color:#94a3b8; }
.sp-input:hover { border-color:#cbd5e1; background:#fff; }
.sp-input:focus { border-color:#34d399; background:#fff; box-shadow:0 0 0 3px rgba(52,211,153,0.12); }
.sp-input:disabled { opacity:0.45; cursor:not-allowed; }

/* ── Input with Icon ────────────────────────── */
.sp-input-wrap { position:relative; }
.sp-input-wrap .sp-icon {
    position:absolute; left:0.875rem; top:50%; transform:translateY(-50%);
    color:#94a3b8; font-size:0.8rem; pointer-events:none; z-index:1;
}
.sp-input-wrap .sp-input { padding-left:2.25rem !important; }

/* ── Textarea ───────────────────────────────── */
.sp-textarea {
    width:100%; padding:0.75rem 1rem;
    border:1.5px solid #e2e8f0; border-radius:0.75rem;
    background:#f8fafc; color:#1e293b; font-size:0.875rem;
    outline:none; transition:all 0.2s; box-sizing:border-box;
    resize:none; font-family:inherit;
}
.sp-textarea::placeholder { color:#94a3b8; }
.sp-textarea:focus { border-color:#34d399; background:#fff; box-shadow:0 0 0 3px rgba(52,211,153,0.12); }

/* ── Error text ─────────────────────────────── */
.sp-err { font-size:0.75rem; color:#ef4444; margin-top:0.25rem; display:block; }

/* ── File Upload ────────────────────────────── */
.sp-file-label {
    display:flex; flex-direction:column; align-items:center; justify-content:center;
    height:7rem; border:2px dashed #cbd5e1; border-radius:0.875rem;
    background:#f8fafc; cursor:pointer; transition:all 0.2s;
    gap:0.4rem;
}
.sp-file-label:hover { border-color:#6ee7b7; background:#f0fdf4; }
.sp-file-label i { font-size:1.5rem; color:#94a3b8; transition:color 0.2s; }
.sp-file-label:hover i { color:#10b981; }
.sp-file-label p { font-size:0.8rem; color:#64748b; margin:0; font-weight:600; }
.sp-file-label span { font-size:0.7rem; color:#94a3b8; }

/* ── Checkbox Card ──────────────────────────── */
.sp-check-card {
    display:flex; align-items:flex-start; gap:0.875rem;
    padding:1.1rem 1.25rem; background:#f8fafc;
    border:2px solid transparent; border-radius:1rem;
    cursor:pointer; transition:all 0.2s;
}
.sp-check-card:hover { background:#f0fdf4; border-color:#a7f3d0; }
.sp-check-card input[type=checkbox] { margin-top:0.125rem; flex-shrink:0; cursor:pointer; }
.sp-check-icon {
    width:2rem; height:2rem; border-radius:0.5rem;
    display:flex; align-items:center; justify-content:center; flex-shrink:0;
}

/* ── Terms Box ──────────────────────────────── */
.sp-terms {
    display:flex; align-items:flex-start; gap:0.875rem;
    padding:1.25rem; background:linear-gradient(135deg,#fffbeb,#fefce8);
    border:1.5px solid #fde68a; border-radius:1rem;
    cursor:pointer;
}
.sp-terms input[type=checkbox] { margin-top:0.2rem; flex-shrink:0; cursor:pointer; }

/* ── Submit Button ──────────────────────────── */
.sp-submit {
    width:100%; padding:1.1rem;
    background:linear-gradient(135deg, #059669, #0d9488);
    color:#fff; font-weight:800; font-size:1.05rem;
    border:none; border-radius:1rem; cursor:pointer;
    transition:all 0.25s; display:flex; align-items:center; justify-content:center; gap:0.6rem;
    box-shadow: 0 8px 24px rgba(5,150,105,0.25);
}
.sp-submit:hover { transform:translateY(-2px); box-shadow:0 12px 32px rgba(5,150,105,0.35); background:linear-gradient(135deg,#047857,#0f766e); }
.sp-submit:active { transform:translateY(0); }

/* ── Hint Text ──────────────────────────────── */
.sp-hint { font-size:0.73rem; color:#94a3b8; margin-top:0.3rem; }

/* ── Category Dropdown ──────────────────────── */
.sp-cat-btn {
    width:100%; text-align:left; padding:0.7rem 1rem;
    border:1.5px solid #e2e8f0; border-radius:0.75rem;
    background:#f8fafc; cursor:pointer; display:flex;
    align-items:center; justify-content:space-between;
    font-size:0.875rem; color:#1e293b; transition:all 0.2s;
}
.sp-cat-btn:hover { border-color:#cbd5e1; background:#fff; }
.sp-cat-dd {
    position:absolute; z-index:100; left:0; right:0; top:calc(100% + 6px);
    background:#fff; border:1.5px solid #e2e8f0; border-radius:1rem;
    box-shadow:0 16px 40px rgba(0,0,0,0.1); overflow:hidden;
}
.sp-cat-search {
    padding:0.6rem; border-bottom:1px solid #f1f5f9; background:#f8fafc;
}
.sp-cat-search input {
    width:100%; padding:0.55rem 0.875rem 0.55rem 2.25rem;
    border:1.5px solid #e2e8f0; border-radius:0.625rem;
    font-size:0.825rem; outline:none; background:#fff; box-sizing:border-box;
    transition:border-color 0.2s;
}
.sp-cat-search input:focus { border-color:#34d399; box-shadow:0 0 0 3px rgba(52,211,153,0.1); }
.sp-cat-list { max-height:13rem; overflow-y:auto; }
.sp-cat-item {
    width:100%; text-align:left; padding:0.7rem 1rem;
    border:none; background:none; cursor:pointer; font-size:0.85rem;
    color:#334155; display:flex; align-items:center; justify-content:space-between;
    transition:background 0.15s;
}
.sp-cat-item:hover { background:#f0fdf4; color:#059669; }
.sp-cat-add {
    width:100%; text-align:left; padding:0.8rem 1rem;
    border:none; border-top:1.5px dashed #d1fae5;
    background:linear-gradient(135deg,#f0fdf4,#ecfdf5);
    cursor:pointer; font-size:0.85rem; font-weight:700; color:#059669;
    display:flex; align-items:center; gap:0.5rem; transition:background 0.15s;
}
.sp-cat-add:hover { background:linear-gradient(135deg,#d1fae5,#a7f3d0); }
.sp-cat-new {
    margin-top:0.75rem; padding:1rem;
    background:linear-gradient(135deg,#f0fdf4,#ecfdf5);
    border:1.5px dashed #6ee7b7; border-radius:0.875rem;
}

/* ── Success Alert ──────────────────────────── */
.sp-success {
    display:flex; align-items:flex-start; gap:1rem;
    background:#f0fdf4; border:1.5px solid #86efac;
    border-radius:1rem; padding:1.1rem 1.25rem; margin-bottom:1.5rem;
}

/* ── Security note ──────────────────────────── */
.sp-security { text-align:center; font-size:0.75rem; color:#94a3b8; padding:0.5rem 0 1rem; }
</style>

<div class="sp-wrap">
<div class="sp-container">

    {{-- Success --}}
    @if (session('success'))
    <div class="sp-success">
        <div style="width:2.25rem;height:2.25rem;background:#10b981;border-radius:0.625rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="fas fa-check" style="color:#fff;font-size:0.875rem;"></i>
        </div>
        <div>
            <p style="font-weight:700;color:#065f46;margin:0 0 0.2rem;">আবেদন সফল হয়েছে!</p>
            <p style="color:#047857;font-size:0.875rem;margin:0;">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    {{-- Header --}}
    <div class="sp-header">

        <h1>Join as Service Provider</h1>
        <p>আপনার সেবা অনলাইনে প্রসারিত করতে আজই যুক্ত হোন</p>
        <div class="sp-steps">
            <div class="sp-step"><div class="sp-step-num" style="background:#10b981;">1</div><span>সেবার বিবরণ</span></div>
            <div class="sp-step"><div class="sp-step-num" style="background:#3b82f6;">2</div><span>প্রদানকারীর তথ্য</span></div>
            <div class="sp-step"><div class="sp-step-num" style="background:#8b5cf6;">3</div><span>অবস্থান</span></div>
            <div class="sp-step"><div class="sp-step-num" style="background:#f59e0b;">4</div><span>অতিরিক্ত তথ্য</span></div>
        </div>
    </div>

    <form action="{{ route('services.apply.store') }}" method="POST" enctype="multipart/form-data" x-data="locationData()">
    @csrf

    {{-- SECTION 1: Service Details --}}
    <div class="sp-card">
        <div class="sp-card-head">
            <div class="sp-card-icon" style="background:linear-gradient(135deg,#10b981,#0d9488);">
                <i class="fas fa-concierge-bell"></i>
            </div>
            <div>
                <div class="sp-section-tag" style="color:#059669;">Section 01</div>
                <h2>Service Details (সেবার বিবরণ)</h2>
            </div>
        </div>

        <div class="sp-grid-2">
            {{-- Service Title --}}
            <div>
                <label class="sp-label">Service Title (সেবার নাম) <span class="req">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    placeholder="যেমন: ইলেকট্রিশিয়ান সেবা" class="sp-input">
                @error('name')<span class="sp-err">{{ $message }}</span>@enderror
            </div>

            {{-- Category Dropdown --}}
            <div x-data="categoryDropdown()" x-init="init()" style="position:relative;">
                <label class="sp-label">Service Category (সেবার ধরন) <span class="req">*</span></label>
                <button type="button" @click="open = !open" @click.away="open = false" class="sp-cat-btn">
                    <span x-text="selectedName || 'ক্যাটাগরি নির্বাচন করুন...'"
                        :style="selectedName ? 'color:#1e293b;font-weight:600;' : 'color:#94a3b8;'"></span>
                    <i class="fas fa-chevron-down" style="font-size:0.7rem;color:#94a3b8;transition:transform 0.2s;"
                        :style="open ? 'transform:rotate(180deg)' : ''"></i>
                </button>
                <input type="hidden" name="category_id" x-model="selectedId" required>
                @error('category_id')<span class="sp-err">{{ $message }}</span>@enderror

                <div x-show="open" x-transition class="sp-cat-dd" style="display:none;">
                    <div class="sp-cat-search" style="position:relative;">
                        <i class="fas fa-search" style="position:absolute;left:1.1rem;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:0.75rem;pointer-events:none;z-index:1;"></i>
                        <input type="text" x-model="search" @keydown.escape="open=false" placeholder="ক্যাটাগরি খুঁজুন..." style="padding-left:2rem !important;">
                    </div>
                    <div class="sp-cat-list">
                        <template x-for="cat in filteredCategories" :key="cat.id">
                            <button type="button" @click="selectCategory(cat)" class="sp-cat-item">
                                <span x-text="cat.name"></span>
                                <i class="fas fa-check" style="font-size:0.7rem;color:#10b981;" x-show="selectedId == cat.id"></i>
                            </button>
                        </template>
                        <div x-show="filteredCategories.length === 0" style="text-align:center;padding:1.5rem;color:#94a3b8;font-size:0.82rem;">
                            <i class="fas fa-inbox" style="font-size:1.5rem;display:block;margin-bottom:0.4rem;color:#cbd5e1;"></i>
                            কোনো ক্যাটাগরি পাওয়া যায়নি
                        </div>
                    </div>
                    <button type="button" @click="selectCategory('other')" class="sp-cat-add">
                        <i class="fas fa-plus-circle"></i> নতুন ক্যাটাগরি যোগ করুন
                    </button>
                </div>

                <div x-show="selectedId === 'other'" x-transition class="sp-cat-new" style="display:none;">
                    <label class="sp-label" style="color:#059669;">নতুন ক্যাটাগরির নাম <span class="req">*</span></label>
                    <input type="text" name="new_category_name" value="{{ old('new_category_name') }}"
                        placeholder="নতুন ক্যাটাগরির নাম লিখুন..." class="sp-input"
                        :required="selectedId === 'other'">
                    @error('new_category_name')<span class="sp-err">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        {{-- Description --}}
        <div style="margin-top:1.1rem;">
            <label class="sp-label">Brief Description (সেবার সংক্ষিপ্ত বিবরণ) <span class="req">*</span></label>
            <textarea name="description" rows="4" required class="sp-textarea"
                placeholder="আপনার সেবা সম্পর্কে বিস্তারিত লিখুন...">{{ old('description') }}</textarea>
            @error('description')<span class="sp-err">{{ $message }}</span>@enderror
        </div>

        <div class="sp-grid-2" style="margin-top:1.1rem;">
            {{-- Photo --}}
            <div>
                <label class="sp-label">Profile Photo / Logo (ছবি/লোগো)</label>
                <div class="sp-file-label" x-data="{ preview: null }" @click="$refs.fileInput.click()">
                    <i class="fas fa-cloud-upload-alt" x-show="!preview"></i>
                    <p x-show="!preview">ছবি আপলোড করুন</p>
                    <span x-show="!preview">JPG, PNG (max 2MB)</span>
                    <template x-if="preview">
                        <img :src="preview" alt="Preview" class="sp-preview-img" style="max-height:100%; max-width:100%; object-fit:contain;">
                    </template>
                    <input type="file" name="image" accept="image/*" x-ref="fileInput" style="display:none;" @click.stop @change="const file=$event.target.files[0]; if(file){ const reader=new FileReader(); reader.onload=e=>preview=e.target.result; reader.readAsDataURL(file); }">
                </div>
                @error('image')<span class="sp-err">{{ $message }}</span>@enderror
            </div>

            {{-- Experience --}}
            <div>
                <label class="sp-label">Years of Experience (অভিজ্ঞতা - বছর) <span class="req">*</span></label>
                <input type="number" name="experience_years" value="{{ old('experience_years') }}"
                    min="0" required placeholder="0" class="sp-input">
                @error('experience_years')<span class="sp-err">{{ $message }}</span>@enderror
                <p class="sp-hint">আপনার মোট কত বছরের অভিজ্ঞতা আছে</p>
            </div>
        </div>
    </div>

    {{-- SECTION 2: Provider Details --}}
    <div class="sp-card">
        <div class="sp-card-head">
            <div class="sp-card-icon" style="background:linear-gradient(135deg,#3b82f6,#6366f1);">
                <i class="fas fa-user-tie"></i>
            </div>
            <div>
                <div class="sp-section-tag" style="color:#3b82f6;">Section 02</div>
                <h2>Provider Details (প্রদানকারীর তথ্য)</h2>
            </div>
        </div>

        <div class="sp-grid-2">
            <div>
                <label class="sp-label">Provider Name (আপনার নাম) <span class="req">*</span></label>
                <input type="text" name="contact_person" value="{{ old('contact_person') }}" required
                    placeholder="আপনার পুরো নাম" class="sp-input">
                @error('contact_person')<span class="sp-err">{{ $message }}</span>@enderror
            </div>
            <div>
                <label class="sp-label">NID Number (এনআইডি নম্বর) <span class="req">*</span></label>
                <input type="text" name="nid_number" value="{{ old('nid_number') }}" required
                    placeholder="১০ বা ১৭ ডিজিটের NID নম্বর" class="sp-input">
                @error('nid_number')<span class="sp-err">{{ $message }}</span>@enderror
            </div>
            <div>
                <label class="sp-label">Mobile Number (মোবাইল নম্বর) <span class="req">*</span></label>
                <input type="tel" name="phone" value="{{ old('phone') }}" required
                    placeholder="017XXXXXXXX" class="sp-input">
                @error('phone')<span class="sp-err">{{ $message }}</span>@enderror
            </div>
            <div>
                <label class="sp-label">Email Address (ইমেইল)</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    placeholder="optional@email.com" class="sp-input">
                @error('email')<span class="sp-err">{{ $message }}</span>@enderror
                <p class="sp-hint">ঐচ্ছিক (Optional)</p>
            </div>
        </div>
    </div>

    {{-- SECTION 3: Location --}}
    <div class="sp-card">
        <div class="sp-card-head">
            <div class="sp-card-icon" style="background:linear-gradient(135deg,#8b5cf6,#a855f7);">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <div>
                <div class="sp-section-tag" style="color:#8b5cf6;">Section 03</div>
                <h2>Location & Coverage (অবস্থান)</h2>
            </div>
        </div>

        <div class="sp-grid-3">
            <div>
                <label class="sp-label">Division (বিভাগ) <span class="req">*</span></label>
                <select name="division_id" x-model="selectedDivision" @change="fetchDistricts" required class="sp-input">
                    <option value="">বিভাগ নির্বাচন করুন</option>
                    @foreach($divisions as $division)
                        <option value="{{ $division->id }}">{{ $division->name }}</option>
                    @endforeach
                </select>
                @error('division_id')<span class="sp-err">{{ $message }}</span>@enderror
            </div>
            <div>
                <label class="sp-label">District (জেলা) <span class="req">*</span></label>
                <select name="district_id" x-model="selectedDistrict" @change="fetchUpazilas" required class="sp-input" :disabled="districts.length === 0">
                    <option value="">জেলা নির্বাচন করুন</option>
                    <template x-for="dist in districts" :key="dist.id">
                        <option :value="dist.id" x-text="dist.name" :selected="dist.id == '{{ old('district_id') }}'"></option>
                    </template>
                </select>
                @error('district_id')<span class="sp-err">{{ $message }}</span>@enderror
            </div>
            <div>
                <label class="sp-label">Upazila (উপজেলা) <span class="req">*</span></label>
                <select name="upazila_id" required class="sp-input" :disabled="upazilas.length === 0">
                    <option value="">উপজেলা নির্বাচন করুন</option>
                    <template x-for="upa in upazilas" :key="upa.id">
                        <option :value="upa.id" x-text="upa.name" :selected="upa.id == '{{ old('upazila_id') }}'"></option>
                    </template>
                </select>
                @error('upazila_id')<span class="sp-err">{{ $message }}</span>@enderror
            </div>
        </div>

        <div style="margin-top:1.1rem;">
            <label class="sp-label">Full Address (পূর্ণাঙ্গ ঠিকানা) <span class="req">*</span></label>
            <input type="text" name="address" value="{{ old('address') }}" required
                placeholder="গ্রাম/পাড়া, রোড, বিস্তারিত ঠিকানা" class="sp-input">
            @error('address')<span class="sp-err">{{ $message }}</span>@enderror
        </div>
    </div>

    {{-- SECTION 4: Features --}}
    <div class="sp-card">
        <div class="sp-card-head">
            <div class="sp-card-icon" style="background:linear-gradient(135deg,#f59e0b,#f97316);">
                <i class="fas fa-cog"></i>
            </div>
            <div>
                <div class="sp-section-tag" style="color:#d97706;">Section 04</div>
                <h2>Features & Policies (সেবার ধরন)</h2>
            </div>
        </div>

        <div class="sp-grid-2" style="margin-bottom:1.25rem;">
            {{-- Emergency --}}
            <label x-data="{on: {{ old('has_emergency_service') ? 'true':'false' }}}"
                class="sp-check-card" :style="on ? 'border-color:#fca5a5;background:#fff1f2;' : ''">
                <input type="checkbox" name="has_emergency_service" value="1"
                    {{ old('has_emergency_service') ? 'checked' : '' }}
                    @change="on = $event.target.checked"
                    style="width:1.15rem;height:1.15rem;accent-color:#ef4444;cursor:pointer;flex-shrink:0;margin-top:0.1rem;">
                <div>
                    <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:0.3rem;">
                        <div class="sp-check-icon" style="background:#fee2e2;">
                            <i class="fas fa-ambulance" style="color:#ef4444;font-size:0.8rem;"></i>
                        </div>
                        <strong style="font-size:0.875rem;color:#1e293b;">Emergency Services</strong>
                    </div>
                    <p style="font-size:0.75rem;color:#64748b;margin:0;">জরুরি সেবা প্রদান করা হয়</p>
                </div>
            </label>

            {{-- 24/7 --}}
            <label x-data="{on: {{ old('is_24_7') ? 'true':'false' }}}"
                class="sp-check-card" :style="on ? 'border-color:#93c5fd;background:#eff6ff;' : ''">
                <input type="checkbox" name="is_24_7" value="1"
                    {{ old('is_24_7') ? 'checked' : '' }}
                    @change="on = $event.target.checked"
                    style="width:1.15rem;height:1.15rem;accent-color:#3b82f6;cursor:pointer;flex-shrink:0;margin-top:0.1rem;">
                <div>
                    <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:0.3rem;">
                        <div class="sp-check-icon" style="background:#dbeafe;">
                            <i class="fas fa-clock" style="color:#3b82f6;font-size:0.8rem;"></i>
                        </div>
                        <strong style="font-size:0.875rem;color:#1e293b;">24/7 Available</strong>
                    </div>
                    <p style="font-size:0.75rem;color:#64748b;margin:0;">দিন-রাত সার্বক্ষণিক সেবা</p>
                </div>
            </label>
        </div>

        {{-- Terms --}}
        <label class="sp-terms">
            <input type="checkbox" name="terms_accepted" required
                style="width:1.15rem;height:1.15rem;accent-color:#059669;cursor:pointer;flex-shrink:0;margin-top:0.15rem;">
            <div>
                <p style="font-size:0.875rem;font-weight:600;color:#44403c;margin:0 0 0.25rem;">
                    আমি Zila Seba BD এর <a href="/terms" style="color:#059669;font-weight:700;">Terms &amp; Conditions</a>
                    পড়েছি এবং সম্পূর্ণরূপে মেনে নিচ্ছি। <span style="color:#ef4444;">*</span>
                </p>
                <p style="font-size:0.75rem;color:#78716c;margin:0;">আবেদন জমা দিতে অবশ্যই এতে সম্মতি দিতে হবে।</p>
            </div>
        </label>
        @error('terms_accepted')<span class="sp-err" style="margin-top:0.5rem;">{{ $message }}</span>@enderror
    </div>

    {{-- Submit --}}
    <button type="submit" class="sp-submit">
        <i class="fas fa-paper-plane"></i>
        আবেদন জমা দিন (Submit Application)
    </button>

    <p class="sp-security">
        <i class="fas fa-shield-alt" style="color:#10b981;"></i>
        আপনার তথ্য সম্পূর্ণ নিরাপদ ও গোপনীয়। সফল আবেদনের ২৪-৭২ ঘণ্টার মধ্যে যোগাযোগ করা হবে।
    </p>

    </form>
</div>
</div>

<script>
function locationData() {
    return {
        selectedDivision: '{{ old('division_id') }}',
        selectedDistrict: '{{ old('district_id') }}',
        districts: [], upazilas: [],
        async init() {
            if (this.selectedDivision) {
                await this.fetchDistricts();
                if (this.selectedDistrict) await this.fetchUpazilas();
            }
        },
        async fetchDistricts() {
            this.selectedDistrict = ''; this.upazilas = [];
            if (!this.selectedDivision) { this.districts = []; return; }
            const r = await fetch('/api/districts/' + this.selectedDivision);
            this.districts = await r.json();
        },
        async fetchUpazilas() {
            if (!this.selectedDistrict) { this.upazilas = []; return; }
            const r = await fetch('/api/upazilas/' + this.selectedDistrict);
            this.upazilas = await r.json();
        }
    }
}

function categoryDropdown() {
    return {
        open: false, search: '',
        selectedId: '{{ old('category_id') }}',
        selectedName: '',
        categories: [
            @foreach($categories as $cat)
                { id: '{{ $cat->id }}', name: '{!! addslashes($cat->name) !!}' },
            @endforeach
        ],
        init() {
            if (this.selectedId) {
                if (this.selectedId === 'other') {
                    this.selectedName = 'নতুন ক্যাটাগরি যোগ করুন';
                } else {
                    const m = this.categories.find(c => c.id == this.selectedId);
                    if (m) this.selectedName = m.name;
                }
            }
        },
        get filteredCategories() {
            if (!this.search) return this.categories;
            return this.categories.filter(c => c.name.toLowerCase().includes(this.search.toLowerCase()));
        },
        selectCategory(cat) {
            if (cat === 'other') {
                this.selectedId = 'other';
                this.selectedName = 'নতুন ক্যাটাগরি যোগ করুন';
            } else {
                this.selectedId = cat.id;
                this.selectedName = cat.name;
            }
            this.open = false; this.search = '';
        }
    }
}
</script>
@endsection
