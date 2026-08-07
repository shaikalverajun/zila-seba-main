<x-filament-panels::page>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@300;400;500;600;700;800;900&family=Outfit:wght@300;400;500;600;700;800&display=swap');
        
        .mg-hero-title, .mg-hero-desc, .mg-card-title, .mg-card-content, .mg-warning-title, .mg-warning-content, .mg-help-title, .mg-help-desc, .mg-help-btn {
            font-family: 'Noto Sans Bengali', 'Outfit', sans-serif !important;
        }

        .mg-hero {
            position: relative;
            overflow: hidden;
            border-radius: 1.5rem;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 60%, #042f2e 100%);
            padding: 2.25rem 2rem;
            color: #ffffff;
            border: 1px solid rgba(20, 184, 166, 0.15);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }
        
        /* Premium Dot Grid Pattern for Hero */
        .mg-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.15) 1px, transparent 1px);
            background-size: 16px 16px;
            opacity: 0.7;
            pointer-events: none;
        }

        .mg-hero-title {
            font-size: 2.25rem;
            font-weight: 800;
            letter-spacing: -0.025em;
            color: #ffffff;
            margin: 0;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }
        .mg-hero-desc {
            margin-top: 0.75rem;
            max-width: 44rem;
            font-size: 1.15rem;
            line-height: 1.75;
            color: #cbd5e1; /* slate-300 */
            font-weight: 505;
        }
        .mg-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        @media (min-width: 1024px) {
            .mg-grid {
                grid-template-columns: 2fr 1fr;
            }
        }
        
        /* Premium Cards Design */
        .mg-card {
            border-radius: 1.25rem;
            border: 1px solid #f1f5f9;
            background-color: #ffffff;
            padding: 1.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.02);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            margin-bottom: 1.5rem;
        }
        .fi-layout-dark .mg-card,
        .dark .mg-card {
            background-color: #1e293b;
            border-color: #334155;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .mg-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
            border-color: #e2e8f0;
        }
        .fi-layout-dark .mg-card:hover,
        .dark .mg-card:hover {
            border-color: #475569;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2);
        }
        .mg-card-header {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            margin-bottom: 1.25rem;
            border-bottom: 1px solid #f8fafc;
            padding-bottom: 0.75rem;
        }
        .fi-layout-dark .mg-card-header,
        .dark .mg-card-header {
            border-bottom-color: #334155;
        }
        .mg-icon-box {
            border-radius: 0.75rem;
            padding: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: inset 0 -1px 0 rgba(0,0,0,0.05);
        }
        .mg-card-title {
            font-size: 1.35rem;
            font-weight: 800;
            color: #0f172a; /* slate-900 */
            margin: 0;
            letter-spacing: -0.01em;
        }
        .fi-layout-dark .mg-card-title,
        .dark .mg-card-title {
            color: #f8fafc;
        }
        .mg-card-content {
            font-size: 0.95rem;
            color: #475569; /* slate-600 */
            line-height: 1.7;
        }
        .fi-layout-dark .mg-card-content,
        .dark .mg-card-content {
            color: #94a3b8;
        }
        .mg-card-content ul {
            margin-bottom: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
            padding-left: 0;
            list-style: none !important;
        }
        .mg-card-content li {
            position: relative;
            padding-left: 2rem;
            font-size: 1rem;
            font-weight: 700;
            color: #334155; /* slate-700 */
            line-height: 1.6;
        }
        .fi-layout-dark .mg-card-content li,
        .dark .mg-card-content li {
            color: #cbd5e1;
        }
        .mg-card-content li::before {
            content: "\f00c";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            position: absolute;
            left: 0.15rem;
            top: 0.2rem;
            color: #10b981;
            font-size: 0.9rem;
        }
        .mg-card-content p {
            font-size: 0.925rem;
            line-height: 1.7;
            color: #475569;
            background-color: #f8fafc; /* slate-50 */
            padding: 0.85rem 1.15rem;
            border-left: 4px solid #3b82f6;
            border-radius: 0.75rem;
            margin-top: 1rem;
            font-weight: 500;
            box-shadow: 0 1px 2px rgba(0,0,0,0.02);
        }
        .fi-layout-dark .mg-card-content p,
        .dark .mg-card-content p {
            background-color: rgba(30, 41, 59, 0.5);
            color: #94a3b8;
            border-left-color: #3b82f6;
        }
        
        /* Premium Warning Cards */
        .mg-warning-card {
            border-radius: 1.25rem;
            border: 1px solid #fee2e2;
            background-color: #fff5f5;
            padding: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(220, 38, 38, 0.02);
            margin-bottom: 1.5rem;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .fi-layout-dark .mg-warning-card,
        .dark .mg-warning-card {
            background-color: rgba(127, 29, 29, 0.15);
            border-color: rgba(220, 38, 38, 0.25);
        }
        .mg-warning-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 25px -5px rgba(220, 38, 38, 0.05);
            border-color: #fca5a5;
        }
        .mg-warning-title {
            font-size: 1.2rem;
            font-weight: 800;
            color: #b91c1c;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            margin-top: 0;
            border-bottom: 1px solid rgba(220, 38, 38, 0.1);
            padding-bottom: 0.5rem;
        }
        .fi-layout-dark .mg-warning-title,
        .dark .mg-warning-title {
            color: #fca5a5;
            border-bottom-color: rgba(220, 38, 38, 0.2);
        }
        .mg-warning-content {
            font-size: 0.95rem;
            color: #b91c1c;
            line-height: 1.7;
        }
        .fi-layout-dark .mg-warning-content,
        .dark .mg-warning-content {
            color: #fca5a5;
        }
        .mg-warning-content ul {
            margin-bottom: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
            padding-left: 0;
            list-style: none !important;
        }
        .mg-warning-content li {
            position: relative;
            padding-left: 2rem;
            font-size: 0.95rem;
            font-weight: 750;
            color: #991b1b;
            line-height: 1.6;
        }
        .fi-layout-dark .mg-warning-content li,
        .dark .mg-warning-content li {
            color: #fca5a5;
        }
        .mg-warning-content li::before {
            content: "\f071";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            position: absolute;
            left: 0.15rem;
            top: 0.2rem;
            color: #dc2626;
            font-size: 0.9rem;
        }
        .mg-warning-content p {
            font-size: 0.925rem;
            line-height: 1.625;
            color: #b91c1c;
            background-color: rgba(220, 38, 38, 0.04);
            padding: 0.85rem 1.15rem;
            border-left: 4px solid #dc2626;
            border-radius: 0.75rem;
            margin-top: 1rem;
            font-weight: 500;
        }
        .fi-layout-dark .mg-warning-content p,
        .dark .mg-warning-content p {
            background-color: rgba(220, 38, 38, 0.08);
            color: #fca5a5;
        }

        /* Help Card (Deep Blue glassmorphism theme) */
        .mg-help-card {
            border-radius: 1.25rem;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            padding: 1.75rem;
            text-align: center;
            color: #ffffff;
            box-shadow: 0 20px 25px -5px rgba(49, 46, 129, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .mg-help-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 25px 30px -5px rgba(49, 46, 129, 0.4);
        }
        .mg-help-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 0.5rem;
            margin-top: 0;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }
        .mg-help-desc {
            font-size: 0.925rem;
            color: #c7d2fe; /* indigo-200 */
            margin-bottom: 1.25rem;
            line-height: 1.6;
        }
        .mg-help-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 0.85rem 1.25rem;
            border-radius: 0.85rem;
            background-color: #ffffff;
            color: #312e81;
            font-weight: 800;
            font-size: 0.95rem;
            transition: all 0.25s ease;
            text-decoration: none;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        .mg-help-btn:hover {
            background-color: #f8fafc;
            color: #1e1b4b;
            transform: scale(1.02);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        /* Dynamic Icon Colors Mapping with high-contrast soft gradients */
        .color-user { background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); color: #1d4ed8; border: 1px solid #bfdbfe; }
        .fi-layout-dark .color-user, .dark .color-user { background: linear-gradient(135deg, rgba(29, 78, 216, 0.2) 0%, rgba(30, 58, 138, 0.3) 100%); color: #60a5fa; border-color: rgba(96, 165, 250, 0.2); }
        
        .color-shield-check { background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%); color: #047857; border: 1px solid #a7f3d0; }
        .fi-layout-dark .color-shield-check, .dark .color-shield-check { background: linear-gradient(135deg, rgba(4, 120, 87, 0.2) 0%, rgba(6, 78, 59, 0.3) 100%); color: #34d399; border-color: rgba(52, 211, 153, 0.2); }
        
        .color-document-text { background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); color: #b45309; border: 1px solid #fde68a; }
        .fi-layout-dark .color-document-text, .dark .color-document-text { background: linear-gradient(135deg, rgba(180, 83, 9, 0.2) 0%, rgba(120, 53, 4, 0.3) 100%); color: #fbbf24; border-color: rgba(251, 191, 36, 0.2); }
        
        .color-shopping-bag { background: linear-gradient(135deg, #faf5ff 0%, #f3e8ff 100%); color: #6d28d9; border: 1px solid #e9d5ff; }
        .fi-layout-dark .color-shopping-bag, .dark .color-shopping-bag { background: linear-gradient(135deg, rgba(109, 40, 217, 0.2) 0%, rgba(90, 24, 154, 0.3) 100%); color: #a78bfa; border-color: rgba(167, 139, 250, 0.2); }
        
        .color-truck { background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%); color: #c2410c; border: 1px solid #fed7aa; }
        .fi-layout-dark .color-truck, .dark .color-truck { background: linear-gradient(135deg, rgba(194, 65, 12, 0.2) 0%, rgba(124, 45, 18, 0.3) 100%); color: #ff9d5c; border-color: rgba(255, 157, 92, 0.2); }
        
        .color-arrow-path { background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 100%); color: #0f766e; border: 1px solid #99f6e4; }
        .fi-layout-dark .color-arrow-path, .dark .color-arrow-path { background: linear-gradient(135deg, rgba(15, 118, 110, 0.2) 0%, rgba(19, 78, 74, 0.3) 100%); color: #2dd4bf; border-color: rgba(45, 212, 191, 0.2); }
        
        .color-banknotes { background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); color: #15803d; border: 1px solid #bbf7d0; }
        .fi-layout-dark .color-banknotes, .dark .color-banknotes { background: linear-gradient(135deg, rgba(21, 128, 61, 0.2) 0%, rgba(20, 83, 45, 0.3) 100%); color: #4ade80; border-color: rgba(74, 222, 128, 0.2); }
        
        .color-user-group { background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%); color: #4338ca; border: 1px solid #c7d2fe; }
        .fi-layout-dark .color-user-group, .dark .color-user-group { background: linear-gradient(135deg, rgba(67, 56, 202, 0.2) 0%, rgba(49, 46, 129, 0.3) 100%); color: #818cf8; border-color: rgba(129, 140, 248, 0.2); }
        
        .color-clipboard-document-list { background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); color: #0369a1; border: 1px solid #bae6fd; }
        .fi-layout-dark .color-clipboard-document-list, .dark .color-clipboard-document-list { background: linear-gradient(135deg, rgba(3, 105, 161, 0.2) 0%, rgba(8, 47, 73, 0.3) 100%); color: #38bdf8; border-color: rgba(56, 189, 248, 0.2); }

        .color-default { background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); color: #15803d; border: 1px solid #bbf7d0; }
        .fi-layout-dark .color-default, .dark .color-default { background: linear-gradient(135deg, rgba(21, 128, 61, 0.2) 0%, rgba(20, 83, 45, 0.3) 100%); color: #4ade80; border-color: rgba(74, 222, 128, 0.2); }
    </style>

    <div class="space-y-5">
        <!-- Hero Section -->
        <div class="mg-hero">
            <div style="position: relative; z-index: 10;">
                <h2 class="mg-hero-title">Official Merchant Guidelines</h2>
                <p class="mg-hero-desc">
                    Follow these operational rules and best practices to ensure a smooth, high-quality experience for you and your customers on Zila-Seba.
                </p>
            </div>
            <!-- Decorative circle -->
            <div style="position: absolute; right: -40px; top: -40px; height: 16rem; width: 16rem; border-radius: 9999px; background-color: rgba(255,255,255,0.1); filter: blur(40px);"></div>
        </div>

        @php
            $latestVersion = \App\Models\MerchantGuidelineVersion::orderBy('version', 'desc')->first();
            $guidelines = $latestVersion ? ($latestVersion->guidelines_snapshot ?? []) : [];
            if (empty($guidelines)) {
                $guidelines = \App\Models\MerchantGuideline::active()->ordered()->get([
                    'title', 'content', 'icon', 'sort_order'
                ])->toArray();
            }

            // Map common icon names to Heroicons
            $heroicons = [
                'user' => 'heroicon-o-user',
                'shield-check' => 'heroicon-o-shield-check',
                'document-text' => 'heroicon-o-document-text',
                'no-symbol' => 'heroicon-o-no-symbol',
                'shopping-bag' => 'heroicon-o-shopping-bag',
                'truck' => 'heroicon-o-truck',
                'arrow-path' => 'heroicon-o-arrow-path',
                'banknotes' => 'heroicon-o-banknotes',
                'exclamation-triangle' => 'heroicon-o-exclamation-triangle',
                'user-group' => 'heroicon-o-users',
                'clipboard-document-list' => 'heroicon-o-clipboard-document-list',
                'check-badge' => 'heroicon-o-check-badge',
                'book-open' => 'heroicon-o-book-open',
            ];

            $warnings = [];
            $general = [];
            foreach ($guidelines as $g) {
                $icon = trim($g['icon'] ?? '');
                if (in_array($icon, ['exclamation-triangle', 'no-symbol']) || str_contains(strtolower($g['title'] ?? ''), 'policy') || str_contains(strtolower($g['title'] ?? ''), 'violation') || str_contains(strtolower($g['title'] ?? ''), 'suspension')) {
                    $warnings[] = $g;
                } else {
                    $general[] = $g;
                }
            }
        @endphp

        <div class="mg-grid">
            <!-- Left Area (General Guidelines) -->
            <div>
                @if(!empty($general))
                    @foreach($general as $guideline)
                        <div class="mg-card">
                            <div class="mg-card-header">
                                @php
                                    $icon = trim($guideline['icon'] ?? 'book-open');
                                    $colorClass = isset($heroicons[$icon]) ? 'color-' . $icon : 'color-default';
                                    $heroicon = $heroicons[$icon] ?? 'heroicon-o-book-open';
                                @endphp
                                <div class="mg-icon-box {{ $colorClass }}">
                                    <x-dynamic-component :component="$heroicon" style="width: 24px; height: 24px;" />
                                </div>
                                <h3 class="mg-card-title">{{ $guideline['title'] ?? '' }}</h3>
                            </div>
                            <div class="mg-card-content prose dark:prose-invert max-w-none">
                                {!! $guideline['content'] ?? '' !!}
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="mg-card" style="text-align: center; color: #9ca3af; padding: 3rem;">
                        No general guidelines published yet.
                    </div>
                @endif
            </div>

            <!-- Right Area (Warnings & Help Contact) -->
            <div>
                <!-- Warnings & Penalties -->
                @foreach($warnings as $guideline)
                    <div class="mg-warning-card">
                        <h3 class="mg-warning-title">
                            @php
                                $icon = trim($guideline['icon'] ?? 'exclamation-triangle');
                                $heroicon = $heroicons[$icon] ?? 'heroicon-o-exclamation-triangle';
                            @endphp
                            <x-dynamic-component :component="$heroicon" style="width: 24px; height: 24px;" />
                            {{ $guideline['title'] ?? '' }}
                        </h3>
                        <div class="mg-warning-content prose prose-sm prose-red max-w-none">
                            {!! $guideline['content'] ?? '' !!}
                        </div>
                    </div>
                @endforeach

                <!-- Help Banner -->
                <div class="mg-help-card">
                    <div style="margin: 0 auto 1rem auto; display: flex; height: 3rem; width: 3rem; items-center; justify-content: center; border-radius: 9999px; background-color: rgba(255,255,255,0.2); align-items: center;">
                        <x-heroicon-o-question-mark-circle style="width: 24px; height: 24px;" />
                    </div>
                    <h3 class="mg-help-title">Need Clarification?</h3>
                    <p class="mg-help-desc">
                        If you are unsure about any of these guidelines, please contact our support team immediately.
                    </p>
                    <a href="/merchant/merchant-help-line" class="mg-help-btn font-sans">
                        Contact Support
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
