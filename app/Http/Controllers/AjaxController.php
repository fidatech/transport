<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Currency;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class AjaxController extends Controller
{
    //
    public function customerAjax($id)
    {

        $options = Customer::where('id', $id)->first();
        return response()->json($options);
    }
    public function agentAjax()
    {

        $options = Customer::where('type', '!=', 'customer')->get();
        return response()->json($options);
    }
    public function allCustomerAjax()
    {
        $options = Customer::where('type', 'customer')->get();
        return response()->json($options);
    }
    public function getSafeAjax()
    {
        $options = Customer::where('id', '0')->get();
        return response()->json($options);
    }
    public function paymentExchangeAjax($id)
    {

        $options = Currency::where('id', $id)->get();
        return response()->json($options);
    }
    public function receivingExchangeAjax($id)
    {

        $options = Currency::where('id', $id)->get();
        return response()->json($options);
    }
    public function filterDate(Request $request)
    {
        $query = new Account();
        $columns = [
            'customer_name',
            'date',
            'description',
            'credit',
            'debit',
            'currency',
            'action'
        ];
        // Total records count (without filtering)
        $totalRecords = $query->count();

        // Apply searching/filtering
        if ($request->has('search') && !empty($request->input('search')['value'])) {
            $searchValue = $request->input('search')['value'];
            $query->where(function ($q) use ($searchValue) {
                $q->where('description', 'like', "%$searchValue%")
                    ->orWhere('email', 'like', "%$searchValue%");
            });
        }

        // Apply date filtering
        if ($request->has('start_date') && !empty($request->input('start_date'))) {
            $startDate = Carbon::parse($request->input('start_date'))->startOfDay();
            $endDate = Carbon::parse($request->input('start_date'))->endOfDay();
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        // Filtered records count (after filtering)
        $filteredRecords = $query->count();

        // Apply ordering/sorting
        if ($request->has('order')) {
            $orderColumn = $request->input('order')[0]['column'];
            $orderDirection = $request->input('order')[0]['dir'];

            if ($orderColumn < count($columns)) {
                $column = $columns[$orderColumn];
                $query->orderBy($column, $orderDirection);
            }
        }

        // Apply pagination
        $start = $request->input('start');
        $length = $request->input('length');
        $query->skip($start)->take($length);

        // Fetch the data
        if ($request->has('start_date') && !empty($request->input('start_date'))) {
            $startDate = Carbon::parse($request->input('start_date'))->format('Y-m-d');
            $endDate = Carbon::parse($request->input('end_date'))->format('Y-m-d');
            $users = Account::whereBetween('date', [$startDate, $endDate])->get();
        } else {
            $users = Account::orderBy('id', 'desc')
            ->where(function ($query) {
                $query->where('debit', '!=', 0)
                    ->orWhere('credit', '!=', 0);
            })
            ->get();
        }
        // Prepare the data to be returned in the required format
        $data = [];
        $i = 1;
        foreach ($users as $transaction) {
            if ($transaction->table_name != 'expense') {
                $url = '<a href="' . route('roznamcha.edit', $transaction->code) . '" class="btn btn-outline-secondary"><i class="icofont-edit text-success"></i></a>';
            } else {
                $url = '';
            }
            $data[] = [
                '#' => $i,
                'customer_name' => isset($transaction->_customer->name) ? $transaction->_customer->name . " [" . $transaction->_customer->type . "]" : $transaction->customer_id,
                'date' => $transaction->date,
                'description' => $transaction->description,
                'credit' => $transaction->credit,
                'debit' => $transaction->debit,
                'currency' => $transaction->_currency->name,
                'action' => $url . '
                    <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#deleteAccount' . $transaction->id . '"><i class="icofont-ui-delete text-danger"></i></button>
                    <div class="modal fade" id="deleteAccount' . $transaction->id . '" tabindex="-1"  aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                            <div class="modal-content">
                                <form id="delete-form-' . $transaction->id . '" action="' . route('roznamcha.destroy', $transaction->code) . '" method="POST">
                                    ' . csrf_field() . '
                                    ' . method_field('DELETE') . '
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold" id="deletePackageLabel">Delete Record Permanently?</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body justify-content-center flex-column d-flex">
                                        <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                        <p class="mt-4 fs-5 text-center">You can only delete this Record Permanently</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-danger color-fff">Delete</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </form>'
                // Add more columns as needed
            ];
            $i++;
        }

        // Build the JSON response
        $response = [
            'draw' => $request->input('draw'),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
        ];
        return response()->json($response);
    }
}
