<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Container;
use App\Models\ContainerItem;
use App\Models\Customer;
use App\Models\CustomExpense;
use App\Models\OtherExpense;
use App\Models\Transaction;
use App\Models\TransactionHistory;
use App\Models\TransportExpense;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Str;

class ContainerItemsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:admin']);
    }

    public function index()
    {
        //
    }
    public function printItemsReport($code)
    {
        $inputFileName = 'assets/sample.xlsx';
        $inputFileType = IOFactory::identify($inputFileName);
        $objReader = IOFactory::createReader($inputFileType);
        $objPHPExcel = $objReader->load($inputFileName);
        $objPHPExcel->setActiveSheetIndex(0);
        $activeSheet = $objPHPExcel->getActiveSheet();
        $input['name'] = 'print';
        $container = Container::select('*')->where('id', $code)->first();
        $activeSheet->setCellValue('B7', $container->shipping_date);
        $activeSheet->setCellValue('H7', $container->container_type);
        $activeSheet->setCellValue('B9', $container->container_number);
        $activeSheet->setCellValue('H9', $container->ship_line);
        $activeSheet->setCellValue('D7', $container->_port->port_name);
        $activeSheet->setCellValue('D9', $container->b_l);


        $items = ContainerItem::select('container_items.*', 'container_items.id as item_id', 'customers.name as customer_name', 'customers.customer_code')
            ->join('customers', 'customers.id', 'container_items.customer_id')
            ->where('container_items.container_id', $code)
            ->where('container_items.status', '!=', 'Warehouse')
            ->whereNull('container_items.deleted_at')
            ->orderBy('container_items.created_at', 'ASC')->get();

        $i = 1;
        $row_to_insert = 14;
        $sumTotal = 0;
        $sumPaid = 0;
        $balances = [];
        foreach ($items as $item) {
            $activeSheet->insertNewRowBefore($row_to_insert, 1);
            $activeSheet->setCellValue('A' . $row_to_insert, $item->customer_code)
                ->setCellValue('B' . $row_to_insert, $item->description)
                ->setCellValue('C' . $row_to_insert, $item->cortons)
                ->setCellValue('D' . $row_to_insert, $item->quantity)
                ->setCellValue('E' . $row_to_insert, $item->measure_type)
                ->setCellValue('F' . $row_to_insert, $item->price)
                ->setCellValue('G' . $row_to_insert, $item->total_rent + $item->extra_rent)
                ->setCellValue('H' . $row_to_insert, $item->cbm)
                ->setCellValue('I' . $row_to_insert, $item->weight);
            // Calculate balance based on transaction type and currency
            $currencyId = $item->currency->id;
            if (!isset($balances[$currencyId])) {
                $balances[$currencyId] = 0;
            }

            $balances[$currencyId] += $item->total_price - $item->paid;

            ++$row_to_insert;
            ++$i;
            $sumTotal += (float) $item->total_rent;
            $curr = $container->currency->symbol;
        }
        $activeSheet->removeRow($row_to_insert);
        $transport_expense = TransportExpense::where('container_id', $code)->sum('amount');
        $custom_expense = CustomExpense::where('container_id', $code)->sum('amount');
        $other_expense = OtherExpense::where('container_id', $code)->sum('amount');

        $total_expense = $transport_expense + $custom_expense + $other_expense;
        $activeSheet->setCellValue('G' . $row_to_insert + 1, $total_expense);
        //Remove First Row
        $activeSheet->removeRow(13);
        // $activeSheet->removeRow($row_to_insert + 1);
        // $activeSheet->removeRow($row_to_insert - 1);
        // $objPHPExcel->getActiveSheet()->getProtection()->setSort(true);
        // $objPHPExcel->getActiveSheet()->getProtection()->setInsertRows(true);
        // $objPHPExcel->getActiveSheet()->getProtection()->setFormatCells(true);
        // $objPHPExcel->getSecurity()->setLockWindows(true);
        // $objPHPExcel->getSecurity()->setLockStructure(true);
        // $objPHPExcel->getSecurity()->setWorkbookPassword("password");
        // $objPHPExcel->getActiveSheet()->getProtection()->setSheet(true);

        $objWriter = new Xlsx($objPHPExcel, 'Excel2007');
        $dir = 'customer';
        $filename = $container->container_number . ' -SAMPLE-LIST.xlsx';
        $objWriter->save($dir . '/' . $filename);
        //$invoice_path = $container->container_code.'.xlsx';
        //        return response()->json($invoice_name);
        return response()->download($dir . '/' . $filename);
    }

    public function store(Request $request)
    {
        $input = $request->all();
        $lastId = null;

        if ($request->has('update_id')) {
            $updateId = $request->input('update_id');
            $containerItem = ContainerItem::findOrFail($updateId);
            $containerItem->update($input);
            $lastId = $containerItem->id;
        } else {
            $containerItem = ContainerItem::create($input);
            $lastId = $containerItem->id;
        }

        $transaction = new TransactionHistory();
        $transaction['currency_id'] = $request->currency_id;
        $transaction['customer_id'] = $request->customer_id;
        $transaction['item'] = $request->description;
        $transaction['description'] = '-';
        $transaction['table_id'] = $lastId;
        $transaction['table_name'] = 'container_item';
        $transaction['qty'] = $request->cortons;

        if ($request->cortons == 0) {
            $transaction['item_weight'] = $request->weight;
        } else {
            $transaction['item_weight'] = $request->weight / $request->cortons;
        }

        $transaction['weight'] = $request->weight;
        $transaction['item_price'] = $request->price;
        $transaction['total_price'] = $request->total_rent;
        $transaction['balance'] = $request->total_rent + $request->extra_rent;

        if ($request->has('update_id')) {
            $existingTransaction = TransactionHistory::where('table_id', $lastId)
                ->where('table_name', 'container_item')
                ->firstOrFail();

            $existingTransaction->update($transaction->toArray());
        } else {
            $transaction->save();
        }

        $account = new Account();
        $account['date'] = Carbon::now()->toDateString();
        $account['customer_id'] = $request->customer_id;
        $account['description'] = $request->description;
        $account['currency_id'] = $request->currency_id;
        $account['debit'] = $request->total_rent + $request->extra_rent;
        $account['credit'] = 0;
        $account['table_id'] = $lastId;
        $account['table_name'] = 'container_item';
        $account['status'] = 'debit';
        $account['operation_type'] = 'rent';
        $account['code'] = strtoupper(Str::random(10));

        if ($request->has('update_id')) {
            $existingAccount = Account::where('table_id', $lastId)
                ->where('table_name', 'container_item')
                ->firstOrFail();

            $existingAccount->update($account->toArray());
        } else {
            $account->save();
        }

        return response()->json($input);
    }

    public function viewitem($id)
    {
        $item = ContainerItem::select('container_items.*', 'customers.name', 'customers.customer_code', 'currencies.name as currency_name')->join('customers', 'customers.id', 'container_items.customer_id')->join('currencies', 'currencies.id', 'container_items.currency_id')->findOrFail($id);
        return response()->json($item);
    }

    public function show($id)
    {
        //
    }
    public function update(Request $request, $id)
    {
        $input = $request->all();
        $lastId = null;

        if ($request->has('update_id')) {
            $updateId = $request->input('update_id');
            $containerItem = ContainerItem::findOrFail($updateId);
            $containerItem->update($input);
            $lastId = $containerItem->id;
        } else {
            $containerItem = ContainerItem::create($input);
            $lastId = $containerItem->id;
        }

        $transaction = new TransactionHistory();
        $transaction['currency_id'] = $request->currency_id;
        $transaction['customer_id'] = $request->customer_id;
        $transaction['item'] = $request->description;
        $transaction['description'] = '-';
        $transaction['table_id'] = $lastId;
        $transaction['table_name'] = 'container_item';
        $transaction['qty'] = $request->cortons;

        if ($request->cortons == 0) {
            $transaction['item_weight'] = $request->weight;
        } else {
            $transaction['item_weight'] = $request->weight / $request->cortons;
        }

        $transaction['weight'] = $request->weight;
        $transaction['item_price'] = $request->price;
        $transaction['total_price'] = $request->total_rent;
        $transaction['balance'] = $request->total_rent + $request->extra_rent;

        if ($request->has('update_id')) {
            $existingTransaction = TransactionHistory::where('table_id', $lastId)
                ->where('table_name', 'container_item')
                ->firstOrFail();

            $existingTransaction->update($transaction->toArray());
        } else {
            $transaction->save();
        }

        $account = new Account();
        $account['date'] = Carbon::now()->toDateString();
        $account['customer_id'] = $request->customer_id;
        $account['description'] = $request->description;
        $account['currency_id'] = $request->currency_id;
        $account['debit'] = $request->total_rent + $request->extra_rent;
        $account['credit'] = 0;
        $account['table_id'] = $lastId;
        $account['table_name'] = 'container_item';
        $account['status'] = 'debit';
        $account['operation_type'] = 'rent';
        $account['code'] = strtoupper(Str::random(10));

        if ($request->has('update_id')) {
            $existingAccount = Account::where('table_id', $lastId)
                ->where('table_name', 'container_item')
                ->firstOrFail();

            $existingAccount->update($account->toArray());
        } else {
            $account->save();
        }

        return redirect()->back()->with('success', 'Item updated successfully');
    }

    public function edit($id)
    {
        $input['status'] = 'Approved';
        ContainerItem::find($id)->update($input);
        return back()->with('info', 'Item approved.');
    }

    public function approveAll($id)
    {
        $input['status'] = 'Approved';
        ContainerItem::where('container_id', $id)->update($input);
        return back()->with('info', 'All Items Approved.');
    }

    public function destroy($id)
    {
        TransactionHistory::where('table_id', $id)->where('table_name', '=', 'container_item')->Delete();
        Account::where('table_id', $id)->where('table_name', '=', 'container_item')->Delete();
        ContainerItem::find($id)->forceDelete();
        return response()->json(['status' => "success"]);
    }

    public function updateItems(Request $request)
    {
        $updateId = $request->input('update_id');
        // Retrieve the remaining data from the request
        $customerId = $request->input('customer_id');
        $currencyId = $request->input('currency_id');
        $description = $request->input('description');
        $cortons = $request->input('cortons');
        $quantity = $request->input('quantity');
        $warehouseId = $request->input('warehouse_id');
        $measureType = $request->input('measure_type');
        $price = $request->input('price');
        $weight = $request->input('weight');
        $cbm = $request->input('cbm');
        $totalRent = $request->input('total_rent');
        $extraRent = $request->input('extra_rent');

        //        Update Transaction

        $item = TransactionHistory::where('table_id', $updateId)->where('table_name', '=', 'container_item')->first();
        $account = Account::where('table_id', $updateId)->where('table_name', '=', 'container_item')->first();
        if (!$item && !$account) {
            $transaction = new TransactionHistory();
        } else {
            $transaction = TransactionHistory::where('table_id', $updateId)->where('table_name', '=', 'container_item')->first();
            $accountTrx = Account::where('table_id', $updateId)->where('table_name', '=', 'container_item')->first();
        }

        $transaction['currency_id'] = $currencyId;
        $transaction['customer_id'] = $customerId;
        $transaction['item'] = $description;
        $transaction['description'] = '-';
        $transaction['qty'] = $cortons;
        $transaction['item_weight'] = $weight / $cortons;
        $transaction['weight'] = $weight;
        $transaction['item_price'] = $price;
        $transaction['total_price'] = $totalRent;
        $transaction['balance'] = $totalRent;
        $transaction->save();

        $accountTrx['currency_id'] = $currencyId;
        $accountTrx['customer_id'] = $customerId;
        $accountTrx['description'] = $description;
        $accountTrx['debit'] = $totalRent;
        $accountTrx->save();


        // Perform the update operation using the retrieved data
        // Replace 'YourModel' with your actual model name and adjust the update logic accordingly
        $item = ContainerItem::find($updateId);
        $item->customer_id = $customerId;
        $item->currency_id = $currencyId;
        $item->description = $description;
        $item->cortons = $cortons;
        $item->quantity = $quantity;
        $item->warehouse_id = $warehouseId;
        $item->measure_type = $measureType;
        $item->price = $price;
        $item->weight = $weight;
        $item->cbm = $cbm;
        $item->total_rent = $totalRent;
        $item->extra_rent = $extraRent;
        $item->save();

        // Return a response indicating the success of the update operation
        return response()->json(['success' => true]);
    }
}
