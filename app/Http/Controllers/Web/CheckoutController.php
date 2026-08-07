<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if(empty($cart)) {
            return redirect('/shop')->with('error', 'Your cart is empty.');
        }

        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        
        $shipping = 0;
        $hasDeliveryFeeProduct = false;
        $maxDeliveryFee = 0;

        foreach ($cart as $item) {
            $product = \App\Models\Product::find($item['product_id']);
            if ($product) {
                if (!$product->free_delivery) {
                    $hasDeliveryFeeProduct = true;
                    $itemFee = floatval($product->delivery_fee ?? 50);
                    if ($itemFee > $maxDeliveryFee) {
                        $maxDeliveryFee = $itemFee;
                    }
                }
            } else {
                if (empty($item['free_delivery'])) {
                    $hasDeliveryFeeProduct = true;
                    $itemFee = floatval($item['delivery_fee'] ?? 50);
                    if ($itemFee > $maxDeliveryFee) {
                        $maxDeliveryFee = $itemFee;
                    }
                }
            }
        }

        if ($hasDeliveryFeeProduct) {
            $shipping = $maxDeliveryFee > 0 ? $maxDeliveryFee : 50;
        } else {
            $shipping = 0;
        }
        
        $paymentMethods = [
            'cod' => \App\Models\Setting::get('payment_method_cod', true) !== '0',
            'bkash' => \App\Models\Setting::get('payment_method_bkash', true) !== '0',
            'nagad' => \App\Models\Setting::get('payment_method_nagad', true) !== '0',
            'rocket' => \App\Models\Setting::get('payment_method_rocket', true) !== '0',
            'bank' => \App\Models\Setting::get('payment_method_bank', true) !== '0',
            'card' => \App\Models\Setting::get('payment_method_card', true) !== '0',
            'manual' => \App\Models\Setting::get('payment_method_manual', true) !== '0',
            'epspg' => \App\Models\Setting::get('payment_method_epspg', true) !== '0',
        ];

        return view('checkout.index', compact('cart', 'total', 'shipping', 'paymentMethods'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'payment_method' => 'required|string',
            'division_id' => 'nullable|integer',
            'division_name' => 'nullable|string',
            'district_name' => 'nullable|string',
            'upazila_name' => 'nullable|string',
            'pathao_city_id' => 'nullable|integer',
            'pathao_zone_id' => 'nullable|integer',
            'pathao_area_id' => 'nullable|integer',
            'pathao_city_name' => 'nullable|string',
            'pathao_zone_name' => 'nullable|string',
            'pathao_area_name' => 'nullable|string',
            'notes' => 'nullable|string|max:1000',
        ]);

        $cart = session()->get('cart', []);
        if(empty($cart)) return redirect('/shop');

        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        
        $shipping = 0;
        $hasDeliveryFeeProduct = false;
        $maxDeliveryFee = 0;

        foreach ($cart as $item) {
            $product = \App\Models\Product::find($item['product_id']);
            if ($product) {
                if (!$product->free_delivery) {
                    $hasDeliveryFeeProduct = true;
                    $itemFee = floatval($product->delivery_fee ?? 50);
                    if ($itemFee > $maxDeliveryFee) {
                        $maxDeliveryFee = $itemFee;
                    }
                }
            } else {
                if (empty($item['free_delivery'])) {
                    $hasDeliveryFeeProduct = true;
                    $itemFee = floatval($item['delivery_fee'] ?? 50);
                    if ($itemFee > $maxDeliveryFee) {
                        $maxDeliveryFee = $itemFee;
                    }
                }
            }
        }

        if ($hasDeliveryFeeProduct) {
            $shipping = $maxDeliveryFee > 0 ? $maxDeliveryFee : 50;
        } else {
            $shipping = 0;
        }

        $isOnlinePayment = in_array($request->payment_method, ['bkash', 'nagad', 'rocket', 'card', 'bank', 'epspg']);

        $divisionId = $request->input('division_id');
        $districtName = $request->input('district_name') ?? $request->input('pathao_city_name');
        $upazilaName = $request->input('upazila_name') ?? $request->input('pathao_zone_name');

        $districtId = $request->input('district_id');
        if (!$districtId && $divisionId && $districtName) {
            $districtId = $this->fuzzyMatchDistrict($divisionId, $districtName);
        }

        $upazilaId = $request->input('upazila_id');
        if (!$upazilaId && $districtId && $upazilaName) {
            $upazilaId = $this->fuzzyMatchUpazila($districtId, $upazilaName);
        }

        try {
            DB::beginTransaction();

            $order = Order::create([
                'user_id' => auth()->id(),
                'total_amount' => $total + $shipping,
                'status' => 'pending',
                'payment_status' => 'pending',
                'payment_method' => $request->payment_method,
                'shipping_address' => "Recipient: " . $request->customer_name . "\n" . $request->shipping_address,
                'phone' => $request->customer_phone,
                'notes' => $request->input('notes'),
                'division_id' => $divisionId,
                'district_id' => $districtId,
                'upazila_id' => $upazilaId,
                'pathao_city_id' => $request->input('pathao_city_id'),
                'pathao_zone_id' => $request->input('pathao_zone_id'),
                'pathao_area_id' => $request->input('pathao_area_id'),
                'division_name' => $request->input('division_name'),
                'district_name' => $districtName,
                'upazila_name' => $upazilaName,
                'pathao_city_name' => $request->input('pathao_city_name'),
                'pathao_zone_name' => $request->input('pathao_zone_name'),
                'pathao_area_name' => $request->input('pathao_area_name'),
            ]);

            foreach($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'variant_id' => $item['variant_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            DB::commit();

            if ($isOnlinePayment) {
                // Initialize EPS online transaction
                $trxId = "TXN-ORD-" . $order->id . "-" . time();
                $order->update([
                    'eps_merchant_transaction_id' => $trxId
                ]);

                $epsService = new \App\Services\EpsPaymentService();
                $initRes = $epsService->initializePayment($order, $trxId);

                if (!empty($initRes['RedirectURL'])) {
                    return redirect($initRes['RedirectURL']);
                }

                // If initialization failed, rollback or mark order failed
                $order->update(['payment_status' => 'failed']);
                return back()->with('error', 'Unable to initialize online payment gateway. Please try Cash on Delivery or contact support.');
            }

            // Normal offline COD/Manual payment processing
            try {
                $order->load('items.product');
                
                // Get all admins
                $admins = \App\Models\User::where('user_type', 'admin')
                    ->orWhereHas('roles', fn($q) => $q->where('name', 'super_admin'))
                    ->orWhere('email', 'like', '%@admin.com')
                    ->get();
                
                // Get involved merchants
                $merchantUserIds = $order->items->pluck('product.user_id')->filter()->unique();
                $merchants = \App\Models\User::whereIn('id', $merchantUserIds)->get();

                // Notify Customer
                if ($order->user) {
                    $order->user->notify(new \App\Notifications\OrderPlacedNotification($order));
                }

                // Notify Merchants
                foreach ($merchants as $merchant) {
                    $merchant->notify(new \App\Notifications\OrderPlacedNotification($order));
                }

                // Notify Admins
                foreach ($admins as $admin) {
                    $admin->notify(new \App\Notifications\OrderPlacedNotification($order));
                }
            } catch (\Exception $notificationEx) {
                \Illuminate\Support\Facades\Log::error('Order placed notification error: ' . $notificationEx->getMessage());
            }

            session()->forget('cart');

            return redirect()->route('checkout.success', ['order' => $order->id]);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong. Please try again. ' . $e->getMessage());
        }
    }

    public function successCallback(Request $request)
    {
        $merchantTransactionId = $request->query('MerchantTransactionId') ?? $request->query('MerchantTransactionId_');
        $status = strtoupper($request->query('Status', ''));

        if (!$merchantTransactionId) {
            return redirect('/shop')->with('error', 'Invalid payment response.');
        }

        $order = Order::where('eps_merchant_transaction_id', $merchantTransactionId)->first();
        if (!$order) {
            return redirect('/shop')->with('error', 'Order not found.');
        }

        // Verify status securely with EPS API
        $epsService = new \App\Services\EpsPaymentService();
        $verify = $epsService->checkTransactionStatus($merchantTransactionId);

        $verifiedStatus = 'UNKNOWN';
        $epsTrxId = $request->query('EPSTransactionId_') ?? $request->query('EPSTransactionId');

        if ($verify) {
            if (isset($verify['transactionStatus'])) {
                $verifiedStatus = strtoupper($verify['transactionStatus']);
            } elseif (isset($verify['status'])) {
                $verifiedStatus = strtoupper($verify['status']);
            } elseif (isset($verify['data']['transactionStatus'])) {
                $verifiedStatus = strtoupper($verify['data']['transactionStatus']);
            } elseif (isset($verify['data']['status'])) {
                $verifiedStatus = strtoupper($verify['data']['status']);
            }
            
            if (isset($verify['epsTransactionId']) || isset($verify['transactionId'])) {
                $epsTrxId = $verify['epsTransactionId'] ?? $verify['transactionId'];
            }
        }

        if ($verifiedStatus === 'SUCCESS' || $verifiedStatus === 'COMPLETED' || $status === 'SUCCESS' || $status === 'COMPLETED') {
            $order->update([
                'payment_status' => 'paid',
                'status' => 'confirmed',
                'eps_transaction_id' => $epsTrxId,
                'eps_payment_details' => $verify ?: ['status' => $status]
            ]);

            // Clear the cart on successful payment
            session()->forget('cart');

            // Send notification
            try {
                $order->load('items.product');
                
                $admins = \App\Models\User::where('user_type', 'admin')
                    ->orWhereHas('roles', fn($q) => $q->where('name', 'super_admin'))
                    ->orWhere('email', 'like', '%@admin.com')
                    ->get();
                
                $merchantUserIds = $order->items->pluck('product.user_id')->filter()->unique();
                $merchants = \App\Models\User::whereIn('id', $merchantUserIds)->get();

                if ($order->user) {
                    $order->user->notify(new \App\Notifications\OrderPlacedNotification($order));
                }

                foreach ($merchants as $merchant) {
                    $merchant->notify(new \App\Notifications\OrderPlacedNotification($order));
                }

                foreach ($admins as $admin) {
                    $admin->notify(new \App\Notifications\OrderPlacedNotification($order));
                }
            } catch (\Exception $notificationEx) {
                \Illuminate\Support\Facades\Log::error('Order success callback notification error: ' . $notificationEx->getMessage());
            }

            return redirect()->route('checkout.success', ['order' => $order->id])
                ->with('success', 'Online payment completed successfully.');
        }

        $order->update([
            'payment_status' => 'failed',
            'eps_payment_details' => $verify ?: ['status' => $status]
        ]);

        return redirect()->route('payment.eps.fail', ['MerchantTransactionId' => $merchantTransactionId]);
    }

    public function failCallback(Request $request)
    {
        $merchantTransactionId = $request->query('MerchantTransactionId') ?? $request->query('EPSTransactionId_');
        $order = null;
        if ($merchantTransactionId) {
            $order = Order::where('eps_merchant_transaction_id', $merchantTransactionId)->first();
            if ($order) {
                $order->update(['payment_status' => 'failed']);
            }
        }
        return view('payment.fail', compact('order', 'merchantTransactionId'));
    }

    public function cancelCallback(Request $request)
    {
        $merchantTransactionId = $request->query('MerchantTransactionId') ?? $request->query('EPSTransactionId_');
        $order = null;
        if ($merchantTransactionId) {
            $order = Order::where('eps_merchant_transaction_id', $merchantTransactionId)->first();
            if ($order) {
                $order->update(['payment_status' => 'cancelled']);
            }
        }
        return view('payment.cancel', compact('order', 'merchantTransactionId'));
    }

    public function success(Order $order)
    {
        // Ensure user is authorized to view this order
        if(auth()->check() && $order->user_id !== auth()->id() && auth()->user()->user_type !== 'admin' && !auth()->user()->hasRole('super_admin')) {
            abort(403);
        }
        $order->load(['items.product', 'items.variant']);
        return view('checkout.success', compact('order'));
    }

    private function fuzzyMatchDistrict($divisionId, $cityName)
    {
        if (!$cityName || !$divisionId) return null;
        $districts = \App\Models\District::where('division_id', $divisionId)->get();
        
        $cleanCity = strtolower(trim($cityName));
        
        if (in_array($cleanCity, ['savar', 'tongi', 'keraniganj', 'gazipur', 'narayanganj'])) {
            $dhaka = \App\Models\District::where('division_id', $divisionId)
                ->where(function($q) {
                    $q->where('name', 'like', '%Dhaka%')
                      ->orWhere('bn_name', 'like', '%ঢাকা%');
                })->first();
            if ($dhaka) return $dhaka->id;
        }
        
        foreach ($districts as $district) {
            $name = strtolower($district->name);
            if (str_contains($cleanCity, $name) || str_contains($name, $cleanCity)) {
                return $district->id;
            }
        }
        
        $bestDist = -1;
        $bestId = null;
        foreach ($districts as $district) {
            $dist = levenshtein($cleanCity, strtolower($district->name));
            if ($bestDist === -1 || $dist < $bestDist) {
                $bestDist = $dist;
                $bestId = $district->id;
            }
        }
        
        return $bestDist < 5 ? $bestId : ($districts->first()?->id ?? null);
    }

    private function fuzzyMatchUpazila($districtId, $zoneName)
    {
        if (!$zoneName || !$districtId) return null;
        $upazilas = \App\Models\Upazila::where('district_id', $districtId)->get();
        
        $cleanZone = strtolower(trim($zoneName));
        
        foreach ($upazilas as $upazila) {
            $name = strtolower($upazila->name);
            if (str_contains($cleanZone, $name) || str_contains($name, $cleanZone)) {
                return $upazila->id;
            }
        }
        
        $bestDist = -1;
        $bestId = null;
        foreach ($upazilas as $upazila) {
            $dist = levenshtein($cleanZone, strtolower($upazila->name));
            if ($bestDist === -1 || $dist < $bestDist) {
                $bestDist = $dist;
                $bestId = $upazila->id;
            }
        }
        
        return $bestDist < 5 ? $bestId : ($upazilas->first()?->id ?? null);
    }
}
