<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use App\Models\User;
use App\Models\Donor;
use App\Models\MarketplacePost;
use App\Models\JobPost;
use App\Models\BloodRequest;
use App\Models\Merchant;
use App\Models\Product;
use App\Models\Order;
use App\Models\ProductReview;
use App\Models\JobReport;
use Illuminate\Support\Facades\Auth;

class ModeratorDashboard extends BaseDashboard
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';
    protected static ?string $title = 'Moderator Dashboard';
    protected string $view = 'filament.pages.moderator-dashboard';

    public array $stats = [];
    public array $recentPosts = [];
    public array $recentBloodRequests = [];
    public array $chartData = [];

    public static function canAccess(): bool
    {
        $user = Auth::user();
        return $user && ($user->user_type === 'moderator' || $user->hasRole('moderator'));
    }

    public function mount(): void
    {
        $user = Auth::user();
        $districtId = $user?->district_id;

        if (!$districtId) {
            $this->stats = [
                'total_business'     => 0,
                'pending_business'   => 0,
                'approved_business'  => 0,
                'rejected_business'  => 0,
                'total_users'        => 0,
                'total_products'     => 0,
                'total_orders'       => 0,
                'total_reviews'      => 0,
                'total_reports'      => 0,
                'total_tickets'      => 0,
                'total_earnings'     => 0,
                'district_name'      => 'Your District',
            ];
            $this->recentPosts = [];
            $this->recentBloodRequests = [];
            $this->chartData = [];
            return;
        }

        // Compute district statistics (global scope handles the district_id filtering automatically)
        $totalBusiness = Merchant::count();
        $pendingBusiness = Merchant::where('verification_status', 'pending')->count();
        $approvedBusiness = Merchant::where('verification_status', 'verified')->count();
        $rejectedBusiness = Merchant::where('verification_status', 'rejected')->count();
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalReviews = ProductReview::whereHas('product')->count();
        $totalReports = JobReport::whereHas('jobPost')->count();
        $totalTickets = 0; // Placeholder - no support ticket system exists in models
        
        $totalEarnings = Order::whereIn('status', ['completed', 'delivered', 'shipped'])->sum('total_amount');

        $this->stats = [
            'total_business'     => $totalBusiness,
            'pending_business'   => $pendingBusiness,
            'approved_business'  => $approvedBusiness,
            'rejected_business'  => $rejectedBusiness,
            'total_users'        => $totalUsers,
            'total_products'     => $totalProducts,
            'total_orders'       => $totalOrders,
            'total_reviews'      => $totalReviews,
            'total_reports'      => $totalReports,
            'total_tickets'      => $totalTickets,
            'total_earnings'     => $totalEarnings,
            'district_name'      => $user->district?->name ?? 'Your District',
        ];

        // Chart: Earnings over the last 6 months in this district
        $this->chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthStart = now()->subMonths($i)->startOfMonth();
            $monthEnd = now()->subMonths($i)->endOfMonth();
            $monthName = $monthStart->format('M');
            
            $monthEarnings = Order::whereIn('status', ['completed', 'delivered', 'shipped'])
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->sum('total_amount');
            
            $this->chartData[] = [
                'month' => $monthName,
                'earnings' => (float) $monthEarnings,
            ];
        }

        // Recent activity lists
        $this->recentPosts = MarketplacePost::with('user')
            ->latest()
            ->take(5)
            ->get()
            ->toArray();
        
        $this->recentBloodRequests = BloodRequest::with('user')
            ->latest()
            ->take(5)
            ->get()
            ->map(function($req) {
                return [
                    'id'              => $req->id,
                    'requester_name'  => $req->user?->name ?? 'Unknown',
                    'blood_group'     => $req->blood_group,
                    'hospital_name'   => $req->hospital_name,
                    'urgency'         => $req->urgency,
                    'status'          => $req->status,
                    'created_at'      => $req->created_at->format('d M Y, h:i A'),
                ];
            })->toArray();
    }
}
