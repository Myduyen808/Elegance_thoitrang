<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CheckoutController extends Controller
{
    public function momo_payment(Request $request)
    {
        $endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";

        // Lấy thông tin từ file .env
        $partnerCode = env('MOMO_PARTNER_CODE');
        $accessKey = env('MOMO_ACCESS_KEY');
        $secretKey = env('MOMO_SECRET_KEY');

        // Nhận dữ liệu từ form
        $amount = $request->input('total_momo');
        $orderInfo = "Thanh toán qua MoMo";
        $orderId = time() . "";
        $redirectUrl = route('checkout.success'); // Chuyển về trang thành công
        $ipnUrl = route('checkout.ipn');         // IPN: notify về server
        $extraData = "";

        $requestId = time() . "";
        $requestType = "payWithATM";

        // Tạo chữ ký
        $rawHash = "accessKey=$accessKey&amount=$amount&extraData=$extraData&ipnUrl=$ipnUrl&orderId=$orderId&orderInfo=$orderInfo&partnerCode=$partnerCode&redirectUrl=$redirectUrl&requestId=$requestId&requestType=$requestType";
        $signature = hash_hmac("sha256", $rawHash, $secretKey);

        // Chuẩn bị dữ liệu gửi đi
        $data = [
            'partnerCode' => $partnerCode,
            'partnerName' => "Test",
            'storeId' => "MomoTestStore",
            'requestId' => $requestId,
            'amount' => $amount,
            'orderId' => $orderId,
            'orderInfo' => $orderInfo,
            'redirectUrl' => $redirectUrl,
            'ipnUrl' => $ipnUrl,
            'lang' => 'vi',
            'extraData' => $extraData,
            'requestType' => $requestType,
            'signature' => $signature
        ];

        // Gửi request đến MoMo bằng Laravel HTTP Client
        $response = Http::timeout(10)->post($endpoint, $data);

        // Xử lý kết quả
        if ($response->successful() && isset($response['payUrl'])) {
            return redirect()->to($response['payUrl']);
        }

        return back()->withErrors(['msg' => 'Không thể tạo thanh toán MoMo.']);
    }

    public function showCheckout()
    {
        $subtotal = 499.00;
        $vat = 104.79;
        $total_after = $subtotal + $vat;

        return view('checkout', compact('total_after'));
    }

    public function checkoutSuccess()
    {
        return view('checkout_success');
    }

    public function checkoutIpn(Request $request)
    {
        // Xử lý notify IPN từ MoMo tại đây (nếu cần)
        return response()->json(['message' => 'OK'], 200);
    }
}
