<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Customer;
use App\Models\Barber;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PosController extends Controller
{
    public function index()
    {
        $services = Service::where('status', 'active')->get();
        $customers = Customer::all();
        $barbers = Barber::where('status', 'active')->get();
        return view('pos.index', compact('services', 'customers', 'barbers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'total' => 'required|numeric',
            'payment' => 'required|numeric|min:' . $request->total,
            'barber_id' => 'required|exists:barbers,id',
        ]);

        DB::beginTransaction();
        try {
            $invoice = 'INV-' . strtoupper(Str::random(8));

            $transaction = Transaction::create([
                'invoice_number' => $invoice,
                'customer_id' => $request->customer_id,
                'barber_id' => $request->barber_id,
                'user_id' => auth()->id() ?? 1,
                'transaction_date' => now(),
                'subtotal' => $request->subtotal,
                'discount' => $request->discount ?? 0,
                'total' => $request->total,
                'payment' => $request->payment,
                'change' => $request->payment - $request->total,
                'payment_method' => $request->payment_method ?? 'Cash',
                'status' => 'success',
            ]);

            foreach ($request->items as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'service_id' => $item['id'],
                    'quantity' => $item['qty'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['qty'],
                ]);
            }

            DB::commit();
            return response()->json(['success' => true, 'invoice' => $invoice, 'id' => $transaction->id]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function receipt($id)
    {
        $transaction = Transaction::with(['customer', 'barber', 'details.service', 'user'])->findOrFail($id);
        return view('pos.receipt', compact('transaction'));
    }
}