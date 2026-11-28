<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\ContainerItem;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\TransactionHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class PaymentsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:admin']);
    }

    public function index(Request $request)
    {
        $customers = Customer::all();
        $currencies = Currency::all();
        if ($request->ajax()) {
            $payments = Payment::all();
            return DataTables::of($payments)
                ->addIndexColumn()
                ->addColumn('number', function ($container) {
                    static $count = 0;
                    $count++;
                    return $count;
                })
                ->addColumn('customer_name', function ($payment) {
                    $customer_name = $payment->customer->name ?? $payment->customer_id;
                    $customer_code = $payment->customer->customer_code ?? $payment->customer_id;
                    $customer_name1 = '<span class="fw-bold text-primary">' . $customer_name . ' [' . $customer_code . ']' ?? '--' . ']</span>';
                    return $customer_name1;
                })
                ->addColumn('description', function ($payment) {
                    $description = '<span class="fw-bold ms-1">' . $payment->description . '</span>';
                    return $description;
                })
                ->addColumn('amount', function ($payment) {
                    $amount = '<span class="fw-bold fs-9">' . $payment->amount . ' $</span>';
                    return $amount;
                })
                ->addColumn('action', function ($payment) {
                    $action = '<div class="btn-group" role="group" aria-label="Basic outlined example">'.
                        '<a href="' . url('print-payment', $payment->id) . '" class="btn btn-outline-info"><i class="icofont-printer text-primary"></i></a>'.
                        '<button type="button" class="btn btn-outline-info mx-2" onclick="editPayment(' . $payment->id . ')"><i class="icofont-edit text-success"></i></button>' .
                        '<button data-payment-id="{{ $payment->id }}" class="btn btn-outline-danger delete-payment" onclick="deletePayment(' . $payment->id . ')">
                            <i class="icofont-ui-delete text-danger"></i>'.
                        '</button>'.
                    '</div>';

                    return $action;
                })
                ->rawColumns(['action', 'customer_name', 'description', 'amount'])
                ->make(true);
        }

        return view('payments', compact('currencies', 'customers'));
    }
    public function store(Request $request)
    {
        $input = $request->all();
        $lastId = null;
        $uniqueId = strtoupper(Str::random(10));

        if ($request->has('update_id')) {
            $input['customer_id'] = $request->customer_id;
            $input['description'] = $request->description;
            $input['amount'] = $request->amount;
            $input['currency_id'] = $request->currency_id;
            $input['date'] = $request->date;
            $input['code'] = $uniqueId;
            $updateId = $request->input('update_id');
            $payment = Payment::findOrFail($updateId);
            $payment->update($input);
            $lastId = $payment->id;
        } else {
            $input['customer_id'] = $request->customer_id;
            $input['description'] = $request->description;
            $input['amount'] = $request->amount;
            $input['currency_id'] = $request->currency_id;
            $input['date'] = $request->date;
            $input['code'] = $uniqueId;
            $payment = Payment::create($input);
            $lastId = $payment->id;
        }

        $account = new Account();
        $account['date'] = $request->date;
        $account['credit'] = $request->amount;
        $account['debit'] = 0;
        $account['currency_id'] = $request->currency_id;
        $account['description'] = $request->description;
        $account['status'] = 'credit';
        $account['customer_id'] = $request->customer_id;
        $account['code'] = $uniqueId;
        $account['table_id'] = $lastId;
        $account['table_name'] = 'payments';
        $account['operation_type'] = 'payment';

        if ($request->has('update_id')) {
            $existingAccount = Account::where('table_id', $lastId)
                ->where('table_name', 'payments')
                ->firstOrFail();

            $existingAccount->update($account->toArray());
        } else {
            $account->save();
        }

        $transaction = new TransactionHistory();
        $transaction['currency_id'] = $request->currency_id;
        $transaction['date'] = $request->date;
        $transaction['paid'] = $request->amount;
        $transaction['customer_id'] = $request->customer_id;
        $transaction['description'] = $request->description;
        $transaction['balance'] =  $request->amount;
        $transaction['table_id'] = $lastId;
        $transaction['table_name'] = 'payments';

        if ($request->has('update_id')) {
            $existingTransaction = TransactionHistory::where('table_id', $lastId)
                ->where('table_name', 'payments')
                ->firstOrFail();

            $existingTransaction->update($transaction->toArray());
        } else {
            $transaction->save();
        }

        //     $lastPayment = Payment::find($input->id);
        //     $break = "\n";
        //     $head = 'محترم ';

        //     $message1 = 'ستاسو حساب ته '. '*'. number_format($request->amount, 2).'*'. $lastPayment->currency->name.' ' .'جمع شول.';

        //     $message = '*'.'ERG POWER TRADING'.'*'. $break . $break .
        //     $head . ' '. '*' .$lastPayment->customer->name . '*' . $break .
        //    'تفصیل: ' . $request->description . $break .
        //    $message1. $break;

        //     $curl = curl_init();
        //     curl_setopt_array($curl, array(
        //         CURLOPT_URL => 'https://whatsapp.fida.af/api/create-message',
        //         CURLOPT_RETURNTRANSFER => true,
        //         CURLOPT_ENCODING => '',
        //         CURLOPT_MAXREDIRS => 10,
        //         CURLOPT_TIMEOUT => 0,
        //         CURLOPT_FOLLOWLOCATION => true,
        //         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        //         CURLOPT_CUSTOMREQUEST => 'POST',
        //         CURLOPT_POSTFIELDS => array(
        //             'appkey' => 'ea51a981-e941-4681-8fe6-8cfde264bbcb',
        //             'authkey' => 'q2QDEReYSISaZ89kLsrmSbSUt1dcDOOzIRG9SFoIoBZ3uMic1H',
        //         'to' => $lastPayment->customer->whatsapp,
        //         'message' => $message,
        //         'sandbox' => 'false'
        //         ),
        //     ));

        //     $response = curl_exec($curl);

        //     curl_close($curl);

        return response()->json($input);
    }

    public function printPayment($id)
    {
        $payment = Payment::find($id);
        return view('print-payment', compact('payment'));
    }

    public function viewPayment($id)
    {
        $payment = Payment::with(['customer' => function($query) {
            $query->select('customers.id', 'customers.name as customer_name', 'customers.customer_code');
        }])
        ->where('payments.id', $id)
        ->first();
        return response()->json($payment);
    }

    public function update(Request $request, $id)
    {
        $input = $request->all();
        Payment::find($id)->update($input);
        return back()->with('success', 'Payment updated.');
    }

    public function destroy($id)
    {
        // Delete the payment from the Payment model
        $payment = Payment::find($id);
        $payment->delete();

        // Delete the corresponding record from the Account model
        $account = Account::where('table_name', 'payments')->where('table_id', $id)->first();
        if ($account) {
            $account->delete();
        }

        // Delete the corresponding record from the TransactionHistory model
        $transaction = TransactionHistory::where('table_name', 'payments')->where('table_id', $id)->first();
        if ($transaction) {
            $transaction->delete();
        }

        return response()->json([
            'message' => 'Payment deleted.'
        ], 200);
    }
}
