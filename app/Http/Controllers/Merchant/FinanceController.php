<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\WithdrawRequest;

class FinanceController extends Controller
{
    /* ─────────────────────────────────────────────────────────────
     * Shared helper: compute all finance stats for the merchant
     * ───────────────────────────────────────────────────────────── */
    private function getFinanceStats(): array
    {
        $user     = Auth::user();
        $merchant = $user->merchant;

        // Get product IDs that belong to this merchant's user_id
        $productIds = Product::where('user_id', $user->id)->pluck('id');

        // Total earned from paid/delivered orders
        $totalEarned = (float) OrderItem::whereIn('product_id', $productIds)
            ->whereHas('order', fn($q) =>
                $q->whereIn('payment_status', ['paid', 'completed'])
                  ->orWhereIn('status', ['delivered', 'completed'])
            )
            ->selectRaw('SUM(price * quantity) as total')
            ->value('total') ?? 0;

        // Withdraw breakdowns (null-safe if no merchant)
        $totalApproved = $merchant
            ? (float) $merchant->withdrawRequests()->whereIn('status', ['approved', 'completed'])->sum('amount')
            : 0;

        $totalPending = $merchant
            ? (float) $merchant->withdrawRequests()->where('status', 'pending')->sum('amount')
            : 0;

        $totalRejected = $merchant
            ? (float) $merchant->withdrawRequests()->where('status', 'rejected')->sum('amount')
            : 0;

        // Available balance = earned - (approved + pending withdrawals)
        // Pending is locked but not paid yet, so we subtract it to prevent double-withdrawal
        $availableBalance = max(0.0, $totalEarned - $totalApproved - $totalPending);

        // Active processing lock (3-hour cooldown)
        $activeLock = $merchant
            ? $merchant->withdrawRequests()
                ->where('status', 'pending')
                ->where('processing_until', '>', now())
                ->first()
            : null;

        return compact(
            'totalEarned',
            'totalApproved',
            'totalPending',
            'totalRejected',
            'availableBalance',
            'activeLock'
        );
    }

    /* ─────────────────────────────────────────────────────────────
     * Sales page
     * ───────────────────────────────────────────────────────────── */
    public function sales()
    {
        $userId     = Auth::id();
        $productIds = Product::where('user_id', $userId)->pluck('id');

        $orderItems = OrderItem::whereIn('product_id', $productIds)
            ->with(['order', 'product'])
            ->whereHas('order', fn($q) =>
                $q->whereIn('payment_status', ['paid', 'completed'])
                  ->orWhereIn('status', ['delivered', 'completed'])
            )
            ->latest()
            ->paginate(15);

        return view('merchant.finance.sales', compact('orderItems'));
    }

    /* ─────────────────────────────────────────────────────────────
     * Withdraw page
     * ───────────────────────────────────────────────────────────── */
    public function withdraw()
    {
        $user     = Auth::user();
        $merchant = $user->merchant;

        if (!$merchant) {
            return redirect()->route('merchant.dashboard')
                ->with('error', 'Merchant profile not found.');
        }

        $stats = $this->getFinanceStats();

        // Paginated history
        $withdrawRequests = $merchant->withdrawRequests()->latest()->paginate(10);

        // Recent 5 transactions for quick view
        $recentWithdraws = $merchant->withdrawRequests()->latest()->take(5)->get();

        return view('merchant.finance.withdraw', array_merge(
            compact('merchant', 'withdrawRequests', 'recentWithdraws'),
            $stats
        ));
    }

    /* ─────────────────────────────────────────────────────────────
     * Store withdraw request
     * ───────────────────────────────────────────────────────────── */
    public function storeWithdraw(Request $request)
    {
        $merchant = Auth::user()->merchant;

        if (!$merchant) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Merchant profile not found.'], 404);
            }
            return back()->with('error', 'Merchant profile not found.');
        }

        $stats = $this->getFinanceStats();

        // Check 3-hour cooldown
        if ($stats['activeLock']) {
            $msg = 'A withdraw request is already processing. Please wait 3 hours before submitting another.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return back()->with('error', $msg);
        }

        // Validate input based on payment method
        $rules = [
            'amount'          => 'required|numeric|min:1',
            'payment_method'  => 'required|in:bkash,nagad,rocket,upay,bank',
            'notes'           => 'nullable|string|max:500',
        ];

        if ($request->payment_method === 'bank') {
            $rules['bank_name']      = 'required|string|max:100';
            $rules['account_name']   = 'required|string|max:100';
            $rules['account_number'] = 'required|string|max:50';
            $rules['branch_name']    = 'required|string|max:100';
        } else {
            $rules['account_number'] = 'required|string|regex:/^(?:\+88|88)?01[3-9]\d{8}$/';
            $rules['account_type']   = 'required|in:personal,agent';
        }

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), $rules, [
            'account_number.regex' => 'Please enter a valid 11-digit mobile number (e.g. 017XXXXXXXX).',
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'errors'  => $validator->errors()
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        // Check available balance
        if ($request->amount > $stats['availableBalance']) {
            $msg = 'Requested amount (৳' . number_format($request->amount, 0) .
                   ') exceeds your available balance (৳' . number_format($stats['availableBalance'], 0) . ').';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return back()->withInput()->with('error', $msg);
        }

        // Compile payment details
        if ($request->payment_method === 'bank') {
            $paymentDetails = "Bank: {$request->bank_name} | A/C Name: {$request->account_name} | A/C No: {$request->account_number} | Branch: {$request->branch_name}";
        } else {
            $paymentDetails = ucfirst($request->payment_method) . " (" . ucfirst($request->account_type) . "): {$request->account_number}";
        }

        // Create the request
        WithdrawRequest::create([
            'merchant_id'      => $merchant->id,
            'amount'           => $request->amount,
            'payment_method'   => $request->payment_method,
            'payment_details'  => $paymentDetails,
            'status'           => 'pending',
            'notes'            => $request->notes,
            'processing_until' => now()->addHours(3),
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Withdraw request submitted successfully!'
            ]);
        }

        return back()->with('withdraw_success', true);
    }
}
