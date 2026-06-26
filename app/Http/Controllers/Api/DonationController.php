<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Payment;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    public function index()
    {
        $donations = Donation::orderBy('date', 'desc')->get();
        return response()->json(['success' => true, 'message' => 'Donations retrieved', 'data' => $donations]);
    }

    public function stats()
    {
        $donations = Donation::where('status', 'completed')->get();
        $totalAmount = $donations->sum('amount');
        $totalCount = $donations->count();

        return response()->json(['success' => true, 'message' => 'Donation stats retrieved', 'data' => compact('totalAmount', 'totalCount')]);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'donorName' => 'required',
            'email' => 'required|email',
            'amount' => 'required|numeric|min:1',
            'paymentMethod' => 'required|in:bKash,Nagad,SSLCommerz,Bank',
        ]);

        $transactionId = 'TXN-' . strtoupper(substr(md5(uniqid()), 0, 9));

        $donorName = $request->donorName;
        if (is_string($donorName)) {
            $donorName = ['en' => $donorName, 'bn' => ''];
        }

        $donation = Donation::create([
            'donor_name' => $donorName,
            'email' => $request->email,
            'amount' => $request->amount,
            'payment_method' => $request->paymentMethod,
            'transaction_id' => $transactionId,
            'is_anonymous' => $request->boolean('isAnonymous'),
            'status' => 'completed',
            'date' => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Checkout successful. Payment received.', 'data' => $donation], 201);
    }

    public function receipt($id, Request $request)
    {
        $donation = Donation::find($id);
        if (!$donation) return response()->json(['success' => false, 'message' => 'Donation not found'], 404);

        $secret = config('app.key', 'fallback');
        $payload = implode('|', [$donation->id, $donation->amount, $donation->transaction_id, $secret]);
        $signature = strtoupper(hash('sha256', $payload));

        $donorName = $donation->donor_name;
        $donorEn = is_array($donorName) ? ($donorName['en'] ?? 'Donor') : $donorName;

        $html = "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Donation Receipt</title></head><body style='font-family:sans-serif;padding:40px;'>";
        $html .= "<div style='max-width:600px;margin:0 auto;background:white;border:1px solid #e0e0e0;border-radius:12px;padding:40px;'>";
        $html .= "<h2 style='text-align:center;color:#003B73;'>Practon Alumni Association</h2>";
        $html .= "<h3 style='text-align:center;'>Verified Donation Receipt</h3>";
        $html .= "<hr>";
        $html .= "<p><strong>Donor:</strong> {$donorEn}</p>";
        $html .= "<p><strong>Email:</strong> {$donation->email}</p>";
        $html .= "<p><strong>Amount:</strong> ৳{$donation->amount} BDT</p>";
        $html .= "<p><strong>Method:</strong> {$donation->payment_method}</p>";
        $html .= "<p><strong>Transaction ID:</strong> {$donation->transaction_id}</p>";
        $html .= "<p><strong>Date:</strong> {$donation->date}</p>";
        $html .= "<hr>";
        $html .= "<p style='font-size:11px;color:#999;'>Signature: {$signature}</p>";
        $html .= "</div></body></html>";

        return response($html)->header('Content-Type', 'text/html')
            ->header('Content-Disposition', "attachment; filename=receipt_{$donation->transaction_id}.html");
    }
}
