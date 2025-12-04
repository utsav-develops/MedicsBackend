<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use Redirect;
use URL;
use Illuminate\Support\Str;

class EsewaController extends Controller
{
    private $secret_key = '8gBm/:&EnhH.1/q'; // Your eSewa secret key

    public function payWithEsewa($amount)
    {
        $esewa_url = 'https://rc-epay.esewa.com.np/api/epay/main/v2/form';
        $success_url = 'https://medics.infistaff.com/esewa_success'; // Your success URL
        $failure_url = 'https://medics.infistaff.com/esewa_failed'; // Your failure URL
        $tax_amount = 0; // Set tax amount if any
        $total_amount = $amount + $tax_amount;
        $transaction_uuid = Str::uuid()->toString(); // Generate unique transaction ID
        $product_code = 'EPAYTEST'; // Set your product code
        $product_service_charge = 0;
        $product_delivery_charge = 0;
        $signed_field_names = 'total_amount,transaction_uuid,product_code';

        // Generate signature
        $message = "total_amount=$total_amount,transaction_uuid=$transaction_uuid,product_code=$product_code";
        $signature = base64_encode(hash_hmac('sha256', $message, $this->secret_key, true));

        return view('paywithesewa', compact(
            'esewa_url',
            'amount',
            'tax_amount',
            'total_amount',
            'transaction_uuid',
            'product_code',
            'product_service_charge',
            'product_delivery_charge',
            'success_url',
            'failure_url',
            'signed_field_names',
            'signature'
        ));
    }

    public function postPaymentWithEsewa(Request $request)
    {
        $success_url = 'https://medics.infistaff.com/esewa_success'; // Your success URL
        $failure_url = 'https://medics.infistaff.com/esewa_failed'; // Your failure URL
        $amount = $request->get('amount');
        $tax_amount = 0; // Set tax amount if any
        $total_amount = $amount + $tax_amount;
        $transaction_uuid = Str::uuid()->toString(); // Generate unique transaction ID
        $product_code = 'EPAYTEST'; // Set your product code
        $product_service_charge = 0;
        $product_delivery_charge = 0;
        $signed_field_names = 'total_amount,transaction_uuid,product_code';

        // Generate signature
        $message = "total_amount=$total_amount,transaction_uuid=$transaction_uuid,product_code=$product_code";
        $signature = base64_encode(hash_hmac('sha256', $message, $this->secret_key, true));

        return view('esewa_redirect', compact(
            'amount',
            'tax_amount',
            'total_amount',
            'transaction_uuid',
            'product_code',
            'product_service_charge',
            'product_delivery_charge',
            'signed_field_names',
            'signature',
            'success_url',
            'failure_url'
        ));
    }

    public function getPaymentStatus(Request $request)
    {
        $status = $request->input('status');
        $transaction_uuid = $request->input('transaction_uuid');

        if ($status == 'Success') {
            // Payment success
            return redirect('esewa_success');
        } else {
            // Payment failed
            return redirect('esewa_failed');
        }
    }

    public function success()
    {
        return view('esewa_success');
    }

    public function failed()
    {
        return view('esewa_failed');
    }
}
