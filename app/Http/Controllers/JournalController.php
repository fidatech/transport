<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\ExpenseCategory;
use App\Models\Roznamcha;
use App\Models\TransactionHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JournalController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:admin']);
    }

    public function index()
    {
        $expense_categories = ExpenseCategory::all();
        $currencies = Currency::all();
        return view('roznamcha/index', compact('expense_categories', 'currencies'));
    }

    public function create()
    {
        $currencies = Currency::all();
        $customers = Customer::all();
        $payment_customers = Customer::where('type', '!=', 'agent')->get();
        return view('roznamcha/create', compact('currencies','customers', 'payment_customers'));

    }


    public function store(Request $request)
    {
        //
        $date = $request->date;
        $r_account = $request->r_account;
        $p_account = $request->p_account;
        $r_currency = $request->r_currency_id;
        $p_currency = $request->p_currency_id;
        $r_amount = $request->r_amount;
        $p_amount = $request->p_amount;
        $r_details = $request->r_details;
        $p_details = $request->p_details;
        $uniqueId = strtoupper(Str::random(10));

        //Credit

        $account = new Account();
        $account['date'] = $date;
        $account['debit'] = $r_amount;
        $account['credit'] = 0;
        $account['currency_id'] = $r_currency;
        $account['description'] = $r_details;
        $account['status'] = 'debit';
        $account['customer_id'] = $r_account;
        $account['code'] = $uniqueId;
        $account->save();

        // Debit

        $account1 = new Account();
        $account1['date'] = $date;
        $account1['credit'] = $p_amount;
        $account1['debit'] = 0;
        $account1['currency_id'] = $p_currency;
        $account1['description'] = $p_details;
        $account1['status'] = 'credit';
        $account1['customer_id'] = $p_account;
        $account1['code'] = $uniqueId;
        $account1->save();

        $transaction = new TransactionHistory();
        $transaction['currency_id'] = $p_currency;
        $transaction['date'] = $date;
        $transaction['paid'] = $p_amount;
        $transaction['customer_id'] = $p_account;
        $transaction['description'] = $p_details;
        $transaction['balance'] =  $p_amount;
        $transaction['table_id'] = $account1->id;
        $transaction['table_name'] = 'accounts';
        $transaction->save();


        if($request->p_account == 0) {
            $customer = Customer::where('id', $request->r_account)->first();
            $whatsapp = $customer->whatsapp;
            $lastPayment = Account::find($account1->id);
            $break = "\n";
            $head = 'Dear ';
            $thankYouMessage = [
                'en' => 'Thank you for your business!',
                'ps' => 'له موږ سره د سوداګرۍ کولو لپاره مننه!',
                'fa' => 'از اینکه با ما تجارت کردید متشکریم!'
            ];

            $message = '*'.'ERG POWER TRADING'.'*'. $break .
            $head . ' '. '*' .$customer->name . '*,' . $break . $break .
            'Your account has been ' .'*'. 'CREDITED.'. '*'. $break. $break.
            'AMOUNT: '. '*' .number_format($request->r_amount, 2).'* '. $lastPayment->_currency->name. $break.
            'BALANCE: '. '*' .number_format($request->r_amount, 2).'* '. $lastPayment->_currency->name. $break.
            'DATE: '. $transaction->created_at->format('Y-m-d h:i:s A'). $break.
            $break .  $break . $thankYouMessage['en'];

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://whatsapp.fida.af/api/create-message',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => array(
                    'appkey' => 'ea51a981-e941-4681-8fe6-8cfde264bbcb',
                    'authkey' => 'q2QDEReYSISaZ89kLsrmSbSUt1dcDOOzIRG9SFoIoBZ3uMic1H',
                    'to' => $whatsapp,
                    'message' => $message,
                    'sandbox' => 'false'
                ),
            ));

            $response = curl_exec($curl);

            curl_close($curl);
        }
        else{
            $customer = Customer::where('id', $request->p_account)->first();
            $whatsapp = $customer->whatsapp;
            $lastPayment = Account::find($account->id);
            $break = "\n";
            $head = 'Dear ';
            $headenglish = 'Dear';
            $thankYouMessage = [
                'en' => 'Thank you for your business!',
                'ps' => 'له موږ سره د سوداګرۍ کولو لپاره مننه!',
                'fa' => 'از اینکه با ما تجارت کردید متشکریم!'
            ];


            $message = '*'.'ERG POWER TRADING'.'*'. $break .
            $head . ' '. '*' .$customer->name . '*,' . $break . $break .
            'Your account has been ' .'*'. 'CREDITED.'. '*'. $break. $break.
            'AMOUNT: '. '*' .number_format($request->r_amount, 2).'* '. $lastPayment->_currency->name. $break.
            'BALANCE: '. '*' .number_format($request->r_amount, 2).'* '. $lastPayment->_currency->name. $break.
            'DATE: '. $transaction->created_at->format('Y-m-d h:i:s A'). $break.
            $break .  $break . $thankYouMessage['en'];

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://whatsapp.fida.af/api/create-message',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => array(
                    'appkey' => 'ea51a981-e941-4681-8fe6-8cfde264bbcb',
                    'authkey' => 'q2QDEReYSISaZ89kLsrmSbSUt1dcDOOzIRG9SFoIoBZ3uMic1H',
                    'to' => $whatsapp,
                    'message' => $message,
                    'sandbox' => 'false'
                ),
            ));

            $response = curl_exec($curl);

            curl_close($curl);
        }


        return back()->with('success','Operation Performed successfully');
    }

    public function edit($id){

        $accounts = Account::where('code',$id)->get();
        $credit = Account::where('code',$id)->where('debit',0)->first();
        $debit = Account::where('code',$id)->where('credit',0)->first();
        $currencies = Currency::all();
        $customers = Customer::all();
        return view('roznamcha.edit',compact('accounts','currencies','customers','debit','credit'));
    }

    public function update(Request $request, $id)
    {
        //Debit
        $date = $request->date;
        $r_account = $request->r_account;
        $p_account = $request->p_account;
        $r_currency = $request->r_currency_id;
        $p_currency = $request->p_currency_id;
        $r_amount = $request->r_amount;
        $p_amount = $request->p_amount;
        $r_details = $request->r_details;
        $p_details = $request->p_details;
        $c_id = $request->credit_id;
        $d_id = $request->debit_id;
//Credit
        $account = [];
        $account['date'] = $date;
        $account['debit'] = $r_amount;
        $account['credit'] = 0;
        $account['currency_id'] = $r_currency;
        $account['description'] = $r_details;
        $account['status'] = 'credit';
        $account['customer_id'] = $r_account;
        Account::find($d_id)->update($account);

// Debit
        $account1 = [];
        $account1['date'] = $date;
        $account1['credit'] = $p_amount;
        $account1['debit'] = 0;
        $account1['currency_id'] = $p_currency;
        $account1['description'] = $p_details;
        $account1['status'] = 'debit';
        $account1['customer_id'] = $p_account;
        Account::find($c_id)->update($account1);

        $transaction = TransactionHistory::where('table_id',$c_id)->where('table_name','accounts')->first();

        $transaction['currency_id'] = $p_currency;
        $transaction['paid'] = $p_amount;
        $transaction['customer_id'] = $p_account;
        $transaction['description'] = $p_details;
        $transaction['balance'] =  $p_amount;
        $transaction->save();

        $accounts = Account::all();
        return back()->with('success', 'Record Updated.');

    }

    public function destroy($id)
    {
        //
     $code = Account::where('code',$id)->first();

        Account::where('code',$id)->delete();
        TransactionHistory::where('table_id',$code->id)->where('table_name','=','accounts')->delete();
        return back()->with('error', 'Record deleted.');
    }
}
