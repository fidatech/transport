<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\ContainerItem;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\CustomerCategory;
use App\Models\PrintCount;
use App\Models\TransactionHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Yajra\DataTables\Facades\DataTables;

class CustomersController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:admin|warehouse']);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $customer_categories = CustomerCategory::all();
        $currencies = Currency::all();
        if ($request->ajax()) {
            $customers = Customer::select('*')->where('type', 'customer');

            return DataTables::of($customers)
                ->addIndexColumn()
                ->addColumn('customer_name', function ($customer) {
                    $customer_name = '<img class="avatar rounded-circle" src="assets/images/xs/avatar2.svg" alt=""><a href="view-customer/' . $customer->id . '"><span class="fw-bold text-primary ms-1">' . $customer->name . '</span></a>';
                    return $customer_name;
                })
                ->addColumn('whatsapp', function ($customer) {
                    $whatsapp = '<i class="icofont-brand-whatsapp fs-6"></i> <a onclick="sendWA(' . $customer->id . ')" href="#">' . $customer->whatsapp . '</a>';
                    return $whatsapp;
                })
                ->addColumn('action', function ($customer) {
                    $action = '<div class="btn-group" role="group" aria-label="Basic outlined example">' .
                        '<a href="#" class="btn btn-outline-warning mx-1" onclick="printCustomerReport(\'' . $customer->id . '\')"><i class="icofont-download text-dark"></i></a>' .
                        '<a href="view-customer/' . $customer->id . '" class="btn btn-outline-info mx-1"><i class="icofont-chart-histogram text-info"></i></a>' .
                        '<button type="button" class="btn btn-outline-success mx-1" onclick="showCustomer(\'' . $customer->id . '\')"><i class="icofont-eye text-success"></i></button>' .
                        '<button type="button" class="btn btn-outline-info mx-1" onclick="editCustomer(\'' . $customer->id . '\')"><i class="icofont-edit text-success"></i></button>' .
                        '<button type="button" class="btn btn-outline-danger mx-1" onclick="deleteCustomer(\'' . $customer->id . '\')"><i class="icofont-ui-delete text-danger"></i></button>' .
                        '</div>';

                    return $action;
                })
                ->filter(function ($query) {
                    if (request()->has('search') && request()->get('search')['value'] !== '') {
                        $value = request()->get('search')['value'];
                        $query->where(function ($q) use ($value) {
                            $q->where('customers.name', 'like', '%' . $value . '%')
                                ->orWhere('customers.customer_code', 'like', '%' . $value . '%')
                                ->orWhere('customers.whatsapp', 'like', '%' . $value . '%');
                        });
                    }
                })
                ->rawColumns(['customer_name', 'whatsapp', 'action'])
                ->make(true, true);
        }

        return view('customers', compact('customer_categories', 'currencies'));
    }



    public function debitors(Request $request)
    {
        $transactions = TransactionHistory::with('customer')->get();

        // Fetch pending_rent where container.status != 'Arrived'
        $pendingRents = DB::table('container_items')
            ->join('containers', 'container_items.container_id', '=', 'containers.id')
            ->where('containers.status', '!=', 'Arrived')
            ->select('container_items.customer_id', DB::raw('SUM(container_items.total_rent) as pending_rent'))
            ->groupBy('container_items.customer_id')
            ->pluck('pending_rent', 'customer_id'); // [customer_id => pending_rent]

        $grouped = $transactions->groupBy('customer_id');

        $balances = collect();
        $totalDebit = 0;
        $totalCredit = 0;
        $totalBalance = 0;

        foreach ($grouped as $customerId => $rows) {
            $rawDebit = $rows->where('table_name', 'container_item')->sum('balance');
            $credit = $rows->where('table_name', 'payments')->sum('balance');
            $pendingRent = $pendingRents[$customerId] ?? 0;

            $debit = $rawDebit - $pendingRent;
            $balance = $debit - $credit;

            $customer = $rows->first()->customer;
            if (!$customer) continue;

            $balances->push([
                'customer_id'    => $customer->id,
                'customer_code'  => $customer->customer_code ?? '-',
                'customer_name'  => $customer->name ?? '-',
                'total_debit'    => number_format($debit, 2),
                'total_credit'   => number_format($credit, 2),
                'amount'         => number_format($balance, 2),
                'pending_rent'   => number_format($pendingRent, 2),
            ]);

            $totalDebit += $debit;
            $totalCredit += $credit;
            $totalBalance += $balance;
        }

        if ($request->ajax()) {
            return datatables()->of($balances)->make(true);
        }

        return view('debitors', [
            'totalDebit' => $totalDebit,
            'totalCredit' => $totalCredit,
            'totalBalance' => $totalBalance,
        ]);
    }


    public function printDebitorsReportExcel()
    {
        $inputFileName = 'assets/debitors.xlsx';
        $inputFileType = IOFactory::identify($inputFileName);
        $objReader = IOFactory::createReader($inputFileType);
        $spreadsheet = $objReader->load($inputFileName);
        $spreadsheet->setActiveSheetIndex(0);
        $activeSheet = $spreadsheet->getActiveSheet();
        $activeSheet->setCellValue('C4', date('Y-m-d'));

        // Fetch pending rents per customer where containers.status != 'Arrived'
        $pendingRents = DB::table('container_items')
            ->join('containers', 'container_items.container_id', '=', 'containers.id')
            ->where('containers.status', '!=', 'Arrived')
            ->select('container_items.customer_id', DB::raw('SUM(container_items.total_rent) as pending_rent'))
            ->groupBy('container_items.customer_id')
            ->pluck('pending_rent', 'customer_id');

        // Load transaction data grouped by customer
        $transactions = TransactionHistory::with('customer')->get()->groupBy('customer_id');

        $balances = $transactions->map(function ($rows, $customerId) use ($pendingRents) {
            $rawDebit = $rows->where('table_name', 'container_item')->sum('balance');
            $totalCredit = $rows->where('table_name', 'payments')->sum('balance');
            $pendingRent = $pendingRents[$customerId] ?? 0;

            $totalDebit = $rawDebit - $pendingRent;
            $balance = $totalDebit - $totalCredit;

            $customer = $rows->first()->customer;
            if (!$customer) return null;

            return [
                'customer_id'    => $customer->id,
                'customer_code'  => $customer->customer_code ?? '-',
                'customer_name'  => $customer->name ?? '-',
                'balance'        => $balance,
            ];
        })->filter(fn ($item) => $item)->values();

        $total_balance = 0;
        $i = 1;
        $row_to_insert = 8;

        if ($balances->isEmpty()) {
            return response()->json('null');
        }

        foreach ($balances as $item) {
            $activeSheet->insertNewRowBefore($row_to_insert, 1);
            $activeSheet->setCellValue('A' . $row_to_insert, $i)
                ->setCellValue('B' . $row_to_insert, $item['customer_code'])
                ->setCellValue('C' . $row_to_insert, $item['customer_name'])
                ->setCellValue('D' . $row_to_insert, number_format($item['balance'], 2));

            $total_balance += $item['balance'];
            ++$row_to_insert;
            ++$i;
        }

        $activeSheet->setCellValue('D' . ($row_to_insert + 2), number_format($total_balance, 2));

        // Remove last extra inserted row (optional)
        $activeSheet->removeRow($row_to_insert);

        $objWriter = new Xlsx($spreadsheet);
        $dir = 'customer';
        $invoice_name = 'Debitors Report for ' . date('Y-m-d') . '.xlsx';
        $objWriter->save($dir . '/' . $invoice_name);

        return response()->json($invoice_name);
    }


    public function viewcustomer($id)
    {
        $customer = Customer::select('*')->findOrFail($id);
        return response()->json($customer);
    }

    public function view($id)
    {
        $customer_items = ContainerItem::select(
            'container_items.*',
            'container_items.id as item_id',
            'ports.port_name',
            'containers.port',
            'containers.free_time',
            'containers.shipping_date'
        )
            ->join('containers', 'containers.id', 'container_items.container_id')
            ->join('ports', 'ports.id', 'containers.port')
            ->where('container_items.customer_id', $id)
            ->where('container_items.status', 'Approved')
            ->orderBy('container_items.container_id', 'ASC')
            ->get();

        $customer = Customer::where('id', $id)->first();
        $total_rents = ContainerItem::join('containers', 'container_items.container_id', '=', 'containers.id')
            ->join('currencies', 'container_items.currency_id', '=', 'currencies.id')
            ->where('container_items.customer_id', $id)
            ->where('container_items.status', 'Approved')
            ->where('containers.status', 'Arrived')
            ->selectRaw('SUM(container_items.total_rent) as customer_rent')
            ->selectRaw('currencies.symbol')
            ->first();
        $total_payments = Account::join('currencies', 'accounts.currency_id', '=', 'currencies.id')
            ->where('accounts.customer_id', $id)
            ->selectRaw('SUM(accounts.credit) as total_amount')
            ->selectRaw('currencies.symbol')
            ->first();
        $total_payments_debit = Account::join('currencies', 'accounts.currency_id', '=', 'currencies.id')
            ->where('accounts.customer_id', $id)
            ->selectRaw('SUM(accounts.debit) as total_amount')
            ->selectRaw('currencies.symbol')
            ->first();
        $total_cortons_in = ContainerItem::select(DB::raw('SUM(cortons) as total_cortons'))->where('customer_id', $id)->where('in_out', 'IN')->where('status', '!=', 'Pending')->first();
        $total_cortons_out = ContainerItem::select(DB::raw('SUM(cortons) as total_cortons'))->where('customer_id', $id)->where('in_out', 'OUT')->where('status', '!=', 'Pending')->first();
        //        $currencies = Currency::find($total_rent->currency_id);
        $total_rent = $total_rents->customer_rent;

        //        $total_payment = $total_payment->total_amount;
        $total_cortons_in = $total_cortons_in->total_cortons;
        $total_cortons_out = $total_cortons_out->total_cortons;

        return view('view-customer', compact('customer_items', 'total_payments_debit', 'customer', 'total_rent', 'total_rents', 'total_payments', 'total_cortons_in', 'total_cortons_out'));
    }

    public function edit($id)
    {
        $input['in_out'] = 'OUT';
        ContainerItem::find($id)->update($input);

        $item_details = ContainerItem::find($id);


        return back()->with('info', 'Item is OUT.');
    }


    public function printCustomerReport($code)
    {
        $inputFileName = 'assets/customer.xlsx';
        $inputFileType = IOFactory::identify($inputFileName);
        $objReader = IOFactory::createReader($inputFileType);
        $objPHPExcel = $objReader->load($inputFileName);
        $objPHPExcel->setActiveSheetIndex(0);
        $activeSheet = $objPHPExcel->getActiveSheet();
        $input['name'] = 'print';
        $count = PrintCount::create($input);
        $customer = Customer::select('*')->where('id', $code)->first();
        $activeSheet->setCellValue('B7', $count->id);
        $activeSheet->setCellValue('B8', date('Y-m-d'));
        $activeSheet->setCellValue('B10', Str::title($customer->name) . ' [' . $customer->customer_code . ']');
        $activeSheet->setCellValue('B11', Str::title($customer->address));
        $activeSheet->setCellValue('B12', $customer->whatsapp);

        $all_items = ContainerItem::where('customer_id', $code)
            ->sum('total_rent');

        $arrived_items = ContainerItem::whereHas('container', function ($query) {
            $query->where('status', 'Arrived');
        })
            ->where('customer_id', $code)
            ->sum('total_rent');

        // $items = Account::where('accounts.customer_id', $code)
        //     ->leftJoin('container_items', function ($join) use ($code) {
        //         $join->on('accounts.table_id', '=', 'container_items.id')
        //             ->where(function ($query) use ($code) {
        //                 $query->whereIn('container_items.id', function ($subquery) use ($code) {
        //                     $subquery->select('table_id')
        //                         ->from('accounts')
        //                         ->where('table_name', 'container_item')
        //                         ->where('accounts.customer_id', $code);
        //                 });
        //             });
        //     })
        //     ->leftJoin('containers', 'container_items.container_id', '=', 'containers.id')
        //     ->leftJoin('ports', 'containers.port', '=', 'ports.id')
        //     ->select(
        //         'accounts.*',
        //         'container_items.description as container_items_description',
        //         'container_items.*',
        //         'containers.*',
        //         DB::raw('IFNULL(accounts.date, containers.loading_date) as sort_date'),
        //         DB::raw('IFNULL(accounts.date, containers.loading_date) as date'),
        //         'ports.port_name'
        //     )
        //     ->orderBy('sort_date', 'ASC')
        //     ->get();

        $items = Account::where('accounts.customer_id', $code)
            ->leftJoin('container_items', function ($join) use ($code) {
                $join->on('accounts.table_id', '=', 'container_items.id')
                    ->whereIn('container_items.id', function ($query) use ($code) {
                        $query->select('table_id')
                            ->from('accounts')
                            ->where('table_name', 'container_item')
                            ->where('accounts.customer_id', $code);
                    });
            })
            ->leftJoin('containers', 'container_items.container_id', '=', 'containers.id')
            ->leftJoin('ports', 'containers.port', '=', 'ports.id')
            ->select(
                'accounts.*',
                'accounts.description as container_items_description',
                'container_items.*',
                'containers.*',
                'ports.port_name'
            )
            ->orderBy('accounts.created_at', 'ASC')
            ->orderBy('containers.container_type', 'ASC')
            ->get();

        $i = 1;
        $row_to_insert = 22;
        $sumTotalFreight = 0;
        $sumTotalCredit = 0;
        $sumTotalCortons = 0;
        $sumTotalCBM = 0;
        $sumTotalWeight = 0;
        $sumPrice = 0;
        $balances = [];

        if ($items->isEmpty()) {
            $alertMessage = "No data found for the given customer.";
            return response()->json('null');
        }

        foreach ($items as $item) {
            $creditValue = $item->credit;
            if ($creditValue != 0) {
                $creditValue = '$ ' . number_format($item->credit, 2);
            } else {
                $creditValue = '-';
            }

            $activeSheet->insertNewRowBefore($row_to_insert, 1);
            if ($item->table_name == 'payments') {
                $status = $item->status == "-";
                $activeSheet->setCellValue('A' . $row_to_insert, $i)
                    ->setCellValue('B' . $row_to_insert, $item->date !== null ? $item->date : '-')
                    ->setCellValue('C' . $row_to_insert, $item->container_items_description !== null ? $item->container_items_description : '-')
                    ->setCellValue('D' . $row_to_insert, '-')
                    ->setCellValue('E' . $row_to_insert, '-')
                    ->setCellValue('F' . $row_to_insert, '-')
                    ->setCellValue('G' . $row_to_insert, '-')
                    ->setCellValue('H' . $row_to_insert, '-')
                    ->setCellValue('I' . $row_to_insert, '-')
                    ->setCellValue('J' . $row_to_insert, '-')
                    ->setCellValue('K' . $row_to_insert, '-')
                    ->setCellValue('L' . $row_to_insert, $creditValue)
                    ->setCellValue('M' . $row_to_insert, '-');
            } else if ($item->table_name == 'container_item') {
                $status = $item->status == "Arrived" ? "Yes" : "No";
                $activeSheet->setCellValue('A' . $row_to_insert, $i)
                    ->setCellValue('B' . $row_to_insert, $item->date !== null ? $item->date : '-')
                    ->setCellValue('C' . $row_to_insert, $item->container_items_description !== null ? $item->container_items_description : '-')
                    ->setCellValue('D' . $row_to_insert, $item->cortons !== null ? $item->cortons : '-')
                    ->setCellValue('E' . $row_to_insert, $item->cbm !== null ? $item->cbm : '-')
                    ->setCellValue('F' . $row_to_insert, $item->weight !== null ? $item->weight : '-')
                    ->setCellValue('G' . $row_to_insert, $item->container_type)
                    ->setCellValue('H' . $row_to_insert, $item->port_name)
                    ->setCellValue('I' . $row_to_insert, $item->measure_type !== null ? $item->measure_type : '-')
                    ->setCellValue('J' . $row_to_insert, $item->price !== null ? $item->price : '-')
                    ->setCellValue('K' . $row_to_insert, $item->total_rent !== null ?  number_format($item->total_rent, 2) : '-')
                    ->setCellValue('L' . $row_to_insert, $creditValue)
                    ->setCellValue('M' . $row_to_insert, $status)
                    ->getStyle('M' . $row_to_insert)
                    ->getFont()
                    ->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color($status == 'No' ? 'FF0000' : '000000'));
            }
            // Calculate balance based on transaction type and currency
            $currencyId = '$';
            if (!isset($balances[$currencyId])) {
                $balances[$currencyId] = 0;
            }

            $balances[$currencyId] += $item->total_rent;

            ++$row_to_insert;
            ++$i;
            $sumTotalCortons += (float) $item->cortons;
            $sumTotalCBM += (float) $item->cbm;
            $sumTotalWeight += (float) $item->weight;
            $sumTotalFreight += (float) $item->total_rent;
            $sumTotalCredit += (float) $item->credit;
            $sumPrice += (float) $item->price;
            $curr = '$';
        }

        //Remove First Row
        $activeSheet->removeRow(21);
        $activeSheet->removeRow($row_to_insert + 1);
        $activeSheet->removeRow($row_to_insert - 1);

        $fontColor = new Color(Color::COLOR_RED);
        $fontColorB = new Color(Color::COLOR_BLACK);
        // $activeSheet->setCellValue('J'. $row_to_insert-1,'$ ' . number_format($sumTotalFreight, 2));
        $activeSheet->setCellValue('F15', '$ ' . number_format($all_items, 2));
        $activeSheet->setCellValue('F16', '$ ' . number_format($arrived_items, 2));
        $activeSheet->setCellValue('F18', '$ ' . number_format($sumTotalCredit, 2));
        $activeSheet->getStyle('F19')
            ->getFont()
            ->getColor()
            ->setRGB('FF0000');
        $activeSheet->setCellValue('A15', '$ ' . number_format($sumTotalFreight - $sumTotalCredit, 2));
        $activeSheet->setCellValue('A16', $sumTotalCortons);
        $activeSheet->setCellValue('A17', $sumTotalCBM);
        $activeSheet->setCellValue('A18', $sumTotalWeight);
        $activeSheet->setCellValue('F19', '$ ' . number_format($arrived_items - $sumTotalCredit, 2));

        // $objPHPExcel->getActiveSheet()->getProtection()->setSort(true);
        // $objPHPExcel->getActiveSheet()->getProtection()->setInsertRows(true);
        // $objPHPExcel->getActiveSheet()->getProtection()->setFormatCells(true);
        // $objPHPExcel->getSecurity()->setLockWindows(true);
        // $objPHPExcel->getSecurity()->setLockStructure(true);
        // $objPHPExcel->getSecurity()->setWorkbookPassword("password");
        // $objPHPExcel->getActiveSheet()->getProtection()->setSheet(true);

        $dir = 'customer';
        $invoice_name = $customer->customer_code . '-' . $customer->name . '-' . date('Y-m-d') . '.xlsx';
        if (file_exists($dir . '/' . $invoice_name)) {
            unlink($dir . '/' . $invoice_name);
        }
        $objWriter = new Xlsx($objPHPExcel, 'Excel2007');
        $objWriter->save($dir . '/' . $invoice_name);
        //$invoice_path = $container->container_code.'.xlsx';

        return response()->json($invoice_name);
    }


    public function printCustomerPaymentReport($code)
    {
        $inputFileName = 'assets/payments.xlsx';
        $inputFileType = IOFactory::identify($inputFileName);
        $objReader = IOFactory::createReader($inputFileType);
        $objPHPExcel = $objReader->load($inputFileName);
        $objPHPExcel->setActiveSheetIndex(0);
        $activeSheet = $objPHPExcel->getActiveSheet();
        $input['name'] = 'print';
        $count = PrintCount::create($input);
        $customer = Customer::select('*')->where('id', $code)->first();
        $activeSheet->setCellValue('C5', $count->id);
        $activeSheet->setCellValue('C6', date('Y-m-d'));
        $activeSheet->setCellValue('C8', $customer->name);
        $activeSheet->setCellValue('C9', $customer->address . ', ' . $customer->city . ', ' . $customer->state . ', ' . $customer->country);
        $activeSheet->setCellValue('C10', $customer->phone);

        $items = Account::select('*')
            ->where('customer_id', $code)
            ->where('table_name', 'payments')
            ->where('credit', '>', 0) // Filter for credits only
            ->orderBy('id', 'asc') // Order by id or any other appropriate column
            ->get();

        $i = 1;
        $row_to_insert = 14;
        $sumPayment = 0;
        $sumPaid = 0;

        if ($items->isEmpty()) {
            $alertMessage = "No data found for the given customer.";
            return response()->json('null');
        }

        $balance = Account::join('currencies', 'accounts.currency_id', '=', 'currencies.id')
            ->where('accounts.customer_id', $code)
            ->where('accounts.table_name', 'container_item') // Filter by table_name = container_items
            ->selectRaw('SUM(accounts.debit) as balance')
            ->selectRaw('currencies.symbol')
            ->first();

        $prevBalance = $balance->balance;

        $activeSheet->setCellValue('E' . $row_to_insert - 1, $prevBalance); // Display initial balance in the first row
        $activeSheet->setCellValue('C' . $row_to_insert - 1, 'مجموع کرایه ها'); // Display initial balance in the first row
        $activeSheet->setCellValue('E' . $row_to_insert, $prevBalance); // Display initial balance in the first row

        foreach ($items as $item) {
            $newBalance = $prevBalance - $item->credit;

            $activeSheet->insertNewRowBefore($row_to_insert, 1);
            $activeSheet->setCellValue('A' . $row_to_insert, $i)
                ->setCellValue('B' . $row_to_insert, $item->date !== null ? $item->date : '-')
                ->setCellValue('C' . $row_to_insert, $item->description !== null ? $item->description : '-')
                ->setCellValue('D' . $row_to_insert, $item->credit)
                ->setCellValue('E' . $row_to_insert, $newBalance);

            ++$row_to_insert;
            ++$i;
            $sumPayment += (float) $item->amount;
            $prevBalance = $newBalance;
            $curr = '$';
        }
        //Remove First Row
        $activeSheet->removeRow($row_to_insert);
        // $activeSheet->removeRow($row_to_insert - 1);
        $fontColor = new Color(Color::COLOR_RED);
        $activeSheet->getStyle('C')->getFont()->setColor($fontColor);
        $activeSheet->setCellValue('C' . $row_to_insert + 1, $curr . ' ' . $sumPayment);
        $activeSheet->setCellValue('E' . $row_to_insert + 1, $curr . ' ' . $newBalance);
        $activeSheet->getStyle('D' . $row_to_insert + 1)->getFont()->setColor($fontColor);
        // $objPHPExcel->getActiveSheet()->getProtection()->setSort(true);
        // $objPHPExcel->getActiveSheet()->getProtection()->setInsertRows(true);
        // $objPHPExcel->getActiveSheet()->getProtection()->setFormatCells(true);
        // $objPHPExcel->getSecurity()->setLockWindows(true);
        // $objPHPExcel->getSecurity()->setLockStructure(true);
        // $objPHPExcel->getSecurity()->setWorkbookPassword("password");
        // $objPHPExcel->getActiveSheet()->getProtection()->setSheet(true);

        $objWriter = new Xlsx($objPHPExcel, 'Excel2007');
        $dir = 'customer';
        $invoice_name = 'Payments Report for ' . $customer->name . '-' . date('Y-m-d') . '.xlsx';
        $objWriter->save($dir . '/' . $invoice_name);
        //$invoice_path = $container->container_code.'.xlsx';

        return response()->json($invoice_name);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'whatsapp' => 'required',
            'customer_code' => Rule::unique('customers')->where(function ($query) use ($request) {
                return $query->whereNotNull('customer_code');
            })
        ]);

        $customer = new Customer();
        $customer->name = $request->name;
        $customer->customer_code = $request->customer_code;
        $customer->whatsapp = $request->whatsapp;
        $customer->address = $request->address;
        $customer->type = 'customer';
        $customer->save();

        return response()->json(['status' => 'success']);
    }

    public function updateCustomer(Request $request)
    {
        request()->validate([
            'name' => 'required|max:255',
            'whatsapp' => 'required',
        ]);

        $id = $request->update_id;

        $customer['name'] = $request->name;
        $customer['customer_code'] = $request->customer_code;
        $customer['whatsapp'] = $request->whatsapp;
        $customer['address'] = $request->address;
        Customer::find($id)->update($customer);

        return response()->json(['status' => "success"]);
    }

    public function getCustomers()
    {
        $customers = Customer::select('*')->where('type', 'customer')->get();
        return response()->json($customers);
    }

    public function deleteCustomer($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();

        return response()->json(['status' => 'success']);
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        Customer::find($id)->delete();
        return back()->with('success', 'Removed successfully.');
    }
}
