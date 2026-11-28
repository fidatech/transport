<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Consignee;
use App\Models\Container;
use App\Models\ContainerItem;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\CustomExpense;
use App\Models\NotifyParty;
use App\Models\OtherExpense;
use App\Models\Port;
use App\Models\TransportExpense;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Yajra\DataTables\Facades\DataTables;

class ContainersController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:admin|warehouse']);
    }

    public function index(Request $request)
    {
        $warehouses = Warehouse::all();
        $ports = Port::all();
        $agents = Customer::where('type', 'agent')->get();
        $currencies = Currency::all();
        $consignees = Consignee::all();
        $notify_parties = NotifyParty::all();

        if ($request->ajax()) {
            $containers = Container::orderBy('created_at', 'asc');
            return DataTables::of($containers)
                ->addIndexColumn()
                ->addColumn('number', function ($container) {
                    static $count = 0;
                    $count++;
                    return $count;
                })
                ->addColumn('container_number', function ($container) {
                    $container_number = '<a href="load-container/' . $container->id . '" class="fw-bold text-primary">' . $container->container_number . '</a>';
                    return $container_number;
                })

                ->addColumn('payment_status', function ($container) {
                    return view('containers.update-payment-status', compact('container'))->render();
                })
                ->addColumn('agent', function ($container) {
                    $agent = $container->_agent->name;
                    return $agent;
                })
                ->addColumn('extra_rent', function ($container) {
                    $extra_rent = $container->extra_rent;
                    return $extra_rent;
                })
                ->addColumn('port', function ($container) {
                    $port = $container->_port->port_name;
                    return $port;
                })
                // ->addColumn('warehouse', function ($container) {
                //     $warehouse = $container->warehouse->name;
                //     return $warehouse;
                // })
                ->addColumn('status', function ($container) {
                    return view('containers.update-status-form', compact('container'))->render();
                })
                ->addColumn('balance', function ($container) {
                    $total_items = DB::table('container_items')
                        ->leftJoin('containers', 'container_items.container_id', '=', 'containers.id')
                        ->select(
                            DB::raw('COALESCE(SUM(container_items.total_rent) + SUM(container_items.extra_rent), 0) as total_rent')
                        )
                        ->where('container_items.container_id', $container->id)
                        ->whereNull('container_items.deleted_at')
                        ->groupBy('container_items.container_id')
                        ->first();

                    if ($total_items) {
                        $transport_expense = TransportExpense::select('amount')->where('container_id', $container->id)->sum('amount');
                        $custom_expense = CustomExpense::select('amount')->where('container_id', $container->id)->sum('amount');
                        $other_expense = OtherExpense::select('amount')->where('container_id', $container->id)->sum('amount');
                        $total_expenses = $transport_expense + $custom_expense + $other_expense;

                        $balance = $total_items->total_rent - $total_expenses;

                        $badge_class = ($balance < 0) ? 'danger' : 'success';
                        $balance_badge = '<span class="badge bg-' . $badge_class . ' fw-bold" style="font-size: 11pt;">' . number_format($balance, 2) . '</span>';
                        return $balance_badge;
                    } else {
                        return '<span class="badge bg-warning fw-bold" style="font-size: 11pt;">' . number_format(0, 2) . '</span>';; // or any other default value you want to display
                    }
                })
                ->addColumn('action', function ($container) {
                    $action = '<div class="btn-group" role="group" aria-label="Basic outlined example">' .
                        '<a class="btn btn-outline-dark" href="downloadPackingList/' . $container->id . '" style="margin-right: 8px;"><i class="icofont-download text-success"></i></a>' .
                        '<button type="button" class="btn btn-outline-primary" onclick="viewContainer(' . $container->id . ')" style="margin-right: 8px;"><i class="icofont-search text-primary"></i></button>' .
                        '<button type="button" class="btn btn-outline-info" onclick="editContainer(' . $container->id . ')" style="margin-right: 8px;"><i class="icofont-edit text-success"></i></button>' .
                        '<button type="button" class="btn btn-outline-danger" onclick="deleteContainer(' . $container->id . ')" style="margin-right: 8px;"><i class="icofont-ui-delete text-danger"></i></button>' .
                        '</div>';
                    return $action;
                })
                ->rawColumns(['action', 'container_number', 'status', 'balance', 'payment_status'])
                ->make(true);
        }

        return view('containers', compact('ports', 'agents', 'warehouses', 'currencies', 'consignees', 'notify_parties'));
    }

    public function updateStatus(Request $request, $container)
    {
        $container = Container::findOrFail($container);
        $container->status = $request->input('status');
        $container->save();

        return redirect()->route('containers.index')->with('success', 'Container status updated successfully.');
    }

    public function updatePaymentStatus(Request $request, $container)
    {
        $container = Container::findOrFail($container);
        $container->payment_status = $request->input('payment_status');
        $container->save();

        return redirect()->route('containers.index')->with('success', 'Payment status updated successfully.');
    }
    public function autocompleteSearch(Request $request)
    {
        $query = $request->get('query');
        $filterResult = Customer::select('code_number as name')->where('code_number', 'LIKE', '%' . $query . '%')
            ->where('company_id', auth()->user()->company_id)
            ->whereNull('deleted_at')
            ->get();

        return response()->json($filterResult);
    }

    //Seal Container
    public function sealContainer($id)
    {
        $input['status'] = 'Sealed';
        Container::where('id', $id)->update($input);
        return back()->with('success', 'Container Sealed.');
    }

    //Unload Container
    public function unloadContainer($id)
    {
        $input['status'] = 'Unload';
        Container::where('id', $id)->update($input);
        return back()->with('success', 'Container Unloaded.');
    }

    public function load(Request $request, $id)
    {
        $customers = Customer::where('type', 'customer')->get();
        $currencies = Currency::all();
        $transport_expense = TransportExpense::select('amount')->where('container_id', $id)->sum('amount');
        $custom_expense = CustomExpense::select('amount')->where('container_id', $id)->sum('amount');
        $other_expense = OtherExpense::select('amount')->where('container_id', $id)->sum('amount');
        $total_expense = $transport_expense + $custom_expense + $other_expense;
        $pendings = ContainerItem::where('status', 'Pending')->where('container_id', $id)->count();

        $container = Container::select(
            'containers.*',
            'containers.id as container_id',
            'customers.name as agent_name',
            'ports.port_name',
            'warehouses.name as warehouse_name'
        )
            ->join('customers', 'customers.id', 'containers.agent')
            ->join('ports', 'ports.id', 'containers.port')
            ->join('warehouses', 'warehouses.id', 'containers.warehouse_id')
            ->where('containers.id', $id)
            ->whereNull('containers.deleted_at')
            ->first();

        $total_items = DB::table('container_items')
            ->leftJoin('containers', 'container_items.container_id', '=', 'containers.id')
            ->select(
                DB::raw('COALESCE(SUM(container_items.cortons), 0) as total_cortons'),
                DB::raw('COALESCE(SUM(container_items.cbm), 0) as total_cbm'),
                DB::raw('COALESCE(SUM(container_items.weight), 0) as total_weight'),
                DB::raw('COALESCE(SUM(container_items.total_rent) + SUM(container_items.extra_rent), 0) as total_rents')
            )
            ->where('container_items.container_id', $id)
            ->whereNull('container_items.deleted_at')
            ->groupBy('container_items.container_id')
            ->first();

        if ($request->ajax()) {
            $items = ContainerItem::select('container_items.*', 'container_items.id as item_id', 'customers.name as customer_name', 'customers.customer_code')
                ->join('customers', 'customers.id', 'container_items.customer_id')
                ->where('container_items.container_id', $id)
                ->where('container_items.status', '!=', 'Warehouse')
                ->whereNull('container_items.deleted_at')
                ->orderBy('container_items.created_at', 'ASC')->get();

            $data = $items->map(function ($item, $index) {
                $itemData = $item->toArray();
                $itemData['index'] = $index + 1; // Auto-increment number
                $itemData['action'] = '<div class="btn-group" role="group" aria-label="Basic outlined example">' .
                    '<button type="button" class="btn btn-outline-info mx-2" onclick="editItem(' . $item->item_id . ')"><i class="icofont-edit text-success"></i></button>' .
                    '<button type="button" class="btn btn-outline-danger" onclick="deleteItem(' . $item->item_id . ')"><i class="icofont-ui-delete text-danger"></i></button>' .
                    '</div>';

                // Calculate sub_total
                $itemData['sub_total'] = $itemData['total_rent'] + $itemData['extra_rent'];

                return $itemData;
            });

            return DataTables::of($data)
                ->make(true);
        }
        return view('containers.load-container', compact('container', 'customers', 'total_items', 'total_expense', 'pendings', 'currencies'));
    }

    public function printList($id)
    {
        $inputFileName = 'assets/sample.xlsx';
        $inputFileType = IOFactory::identify($inputFileName);
        $objReader = IOFactory::createReader($inputFileType);
        $objPHPExcel = $objReader->load($inputFileName);
        $objPHPExcel->setActiveSheetIndex(0);
        $activeSheet = $objPHPExcel->getActiveSheet();


        $container = Container::where('containers.id', $id)
            ->whereNull('containers.deleted_at')
            ->first();

        $activeSheet->setCellValue('B2', $container->created_at->format('Y-m-d'));
        $activeSheet->setCellValue('I2', $container->shipping_date);
        $activeSheet->setCellValue('A4', $container->agent_->name . ' == ' . $container->ship_line);
        $activeSheet->setCellValue('B6', $container->container_number);
        $activeSheet->setCellValue('D7', $container->_port->port_name);
        $activeSheet->setCellValue('D9', $container->b_l);


        $items = DB::table('container_items')->select(
            'container_items.*',
            'container_items.customer_id',
            'container_items.description',
            'container_items.cortons',
            'container_items.cbm',
            'container_items.weight'
        )
            ->where('container_items.container_id', $id)
            ->whereNull('container_items.deleted_at')
            ->get();
        $i = 1;
        $row_to_insert = 10;

        foreach ($items as $item) {
            $activeSheet->insertNewRowBefore($row_to_insert, 1);
            $activeSheet->setCellValue('A' . $row_to_insert, $item->customer_id)->setCellValue('B' . $row_to_insert, $item->description)->setCellValue('C' . $row_to_insert, $item->cortons)->setCellValue('D' . $row_to_insert, $item->quantity)->setCellValue('E' . $row_to_insert, $item->cbm)->setCellValue('F' . $row_to_insert, $item->price)->setCellValue('H' . $row_to_insert, $item->weight)->setCellValue('I' . $row_to_insert, $item->total_rent);
            ++$row_to_insert;
            ++$i;
        }
        //Remove First Row
        $activeSheet->removeRow(9);
        $activeSheet->removeRow($row_to_insert - 1);

        // $objPHPExcel->getActiveSheet()->getProtection()->setSort(true);
        // $objPHPExcel->getActiveSheet()->getProtection()->setInsertRows(true);
        // $objPHPExcel->getActiveSheet()->getProtection()->setFormatCells(true);
        // $objPHPExcel->getSecurity()->setLockWindows(true);
        // $objPHPExcel->getSecurity()->setLockStructure(true);
        // $objPHPExcel->getSecurity()->setWorkbookPassword("password");
        // $objPHPExcel->getActiveSheet()->getProtection()->setSheet(true);

        $objWriter = new Xlsx($objPHPExcel, 'Excel2007');
        $dir = 'invoices';
        $invoice_name = $container->container_number . '.xlsx';
        $objWriter->save($dir . '/' . $invoice_name);
        //$invoice_path = $container->container_code.'.xlsx';

        return response()->json($invoice_name);
    }

    public function downloadPackingList($id)
    {
        $inputFileName = 'assets/packing.xlsx';
        $inputFileType = IOFactory::identify($inputFileName);
        $objReader = IOFactory::createReader($inputFileType);
        $objPHPExcel = $objReader->load($inputFileName);
        $objPHPExcel->setActiveSheetIndex(0);
        $activeSheet = $objPHPExcel->getActiveSheet();

        $container = Container::where('id', $id)
            ->whereNull('containers.deleted_at')
            ->first();

        $activeSheet->setCellValue('A2', $container->_agent->customer_code ?? '-');
        $activeSheet->setCellValue('H6', $container->container_number);
        $activeSheet->setCellValue('H7', $container->b_l);
        $activeSheet->setCellValue('H9', '00017' . str_pad($container->container_type, 3, '0', STR_PAD_LEFT));
        $activeSheet->setCellValue('H10', $container->created_at->format('F j, Y'));

        if ($container->consign) {
            $activeSheet->setCellValue('A7', $container->consign->name ?? '-');
            $activeSheet->setCellValue('A8', 'Add: ' . $container->consign->address ?? '-');
            $activeSheet->setCellValue('A10', 'Phon: ' . $container->consign->phone ?? '-');
            $activeSheet->setCellValue('A11', 'FAX: ' . $container->consign->fax ?? '-');
        }

        if ($container->party) {
            $activeSheet->setCellValue('A13', $container->party->name ?? '-');
            $activeSheet->setCellValue('A14', 'Add: ' . $container->party->address ?? '-');
            $activeSheet->setCellValue('A16', 'Postal Code: ' . $container->party->postal_code ?? '-');
            $activeSheet->setCellValue('A17', 'Phone: ' . $container->party->phone ?? '-');
            $activeSheet->setCellValue('A18', 'FAX: ' . $container->party->fax ?? '-');
            $activeSheet->setCellValue('A19', 'NTN: ' . $container->party->ntn ?? '-');
            $activeSheet->setCellValue('A20', 'National ID: ' . $container->party->national_id ?? '-');
        }


        $items = ContainerItem::select(
            'container_items.*',
            'container_items.customer_id',
            'container_items.description',
            'container_items.cortons',
            'container_items.cbm',
            'container_items.weight'
        )
            ->where('container_items.container_id', $id)
            ->whereNull('container_items.deleted_at')
            ->get();
        $i = 1;
        $total_cortons = 0;
        $total_weight = 0;
        $row_to_insert = 24;

        foreach ($items as $item) {
            $activeSheet->insertNewRowBefore($row_to_insert, 1);
            $activeSheet->setCellValue('A' . $row_to_insert, $i)
                ->setCellValue('B' . $row_to_insert, $item->container->loading_date)
                ->setCellValue('C' . $row_to_insert, $item->customer->customer_code)
                ->setCellValue('D' . $row_to_insert, $item->description)
                ->setCellValue('E' . $row_to_insert, $item->cortons)
                ->setCellValue('F' . $row_to_insert, $item->quantity)
                ->setCellValue('G' . $row_to_insert, $item->cortons * $item->quantity)
                ->setCellValue('H' . $row_to_insert, round($item->weight / $item->cortons, 2))
                ->setCellValue('I' . $row_to_insert, $item->weight);
            ++$row_to_insert;
            ++$i;
            $total_cortons = $total_cortons + $item->cortons;
            $total_weight = $total_weight + $item->weight;
        }
        //Remove First Row
        // $activeSheet->removeRow($row_to_insert - 1);
        $activeSheet->setCellValue('E' . $row_to_insert + 2, $total_cortons ?? 0);
        $activeSheet->setCellValue('I' . $row_to_insert + 2, $total_weight . ' KGs' ?? 0);
        // $objPHPExcel->getActiveSheet()->getProtection()->setSort(true);
        // $objPHPExcel->getActiveSheet()->getProtection()->setInsertRows(true);
        // $objPHPExcel->getActiveSheet()->getProtection()->setFormatCells(true);
        // $objPHPExcel->getSecurity()->setLockWindows(true);
        // $objPHPExcel->getSecurity()->setLockStructure(true);
        // $objPHPExcel->getSecurity()->setWorkbookPassword("password");
        // $objPHPExcel->getActiveSheet()->getProtection()->setSheet(true);

        $objWriter = new Xlsx($objPHPExcel, 'Excel2007');
        $dir = 'packings';
        $invoice_name = $container->container_number . '-PACKING-LIST.xlsx';
        $objWriter->save($dir . '/' . $invoice_name);
        //$invoice_path = $container->container_code.'.xlsx';

        return response()->download($dir . '/' . $invoice_name);
    }
    public function downloadInvoice($id)
    {
        $inputFileName = 'assets/invoice.xlsx';
        $inputFileType = IOFactory::identify($inputFileName);
        $objReader = IOFactory::createReader($inputFileType);
        $objPHPExcel = $objReader->load($inputFileName);
        $objPHPExcel->setActiveSheetIndex(0);
        $activeSheet = $objPHPExcel->getActiveSheet();

        $container = Container::where('id', $id)
            ->whereNull('containers.deleted_at')
            ->first();

        $activeSheet->setCellValue('A2', $container->_agent->customer_code ?? '-');
        $activeSheet->setCellValue('H6', $container->container_number);
        $activeSheet->setCellValue('H7', $container->b_l);
        $activeSheet->setCellValue('H9', '00017' . str_pad($container->container_type, 3, '0', STR_PAD_LEFT));
        $activeSheet->setCellValue('H10', $container->created_at->format('F j, Y'));

        if ($container->consign) {
            $activeSheet->setCellValue('A7', $container->consign->name ?? '-');
            $activeSheet->setCellValue('A8', 'Add: ' . $container->consign->address ?? '-');
            $activeSheet->setCellValue('A10', 'Phon: ' . $container->consign->phone ?? '-');
            $activeSheet->setCellValue('A11', 'FAX: ' . $container->consign->fax ?? '-');
        }

        if ($container->party) {
            $activeSheet->setCellValue('A13', $container->party->name ?? '-');
            $activeSheet->setCellValue('A14', 'Add: ' . $container->party->address ?? '-');
            $activeSheet->setCellValue('A16', 'Postal Code: ' . $container->party->postal_code ?? '-');
            $activeSheet->setCellValue('A17', 'Phone: ' . $container->party->phone ?? '-');
            $activeSheet->setCellValue('A18', 'FAX: ' . $container->party->fax ?? '-');
            $activeSheet->setCellValue('A19', 'NTN: ' . $container->party->ntn ?? '-');
            $activeSheet->setCellValue('A20', 'National ID: ' . $container->party->national_id ?? '-');
        }

        $items = ContainerItem::select(
            'container_items.*',
            'container_items.customer_id',
            'container_items.description',
            'container_items.cortons',
            'container_items.cbm',
            'container_items.weight'
        )
            ->where('container_items.container_id', $id)
            ->whereNull('container_items.deleted_at')
            ->get();
        $i = 1;
        $total_cortons = 0;
        $total_weight = 0;
        $row_to_insert = 24;

        foreach ($items as $item) {
            $activeSheet->insertNewRowBefore($row_to_insert, 1);
            $activeSheet->setCellValue('A' . $row_to_insert, $i)
                ->setCellValue('B' . $row_to_insert, $item->container->loading_date)
                ->setCellValue('C' . $row_to_insert, $item->customer->customer_code)
                ->setCellValue('D' . $row_to_insert, $item->description)
                ->setCellValue('E' . $row_to_insert, $item->cortons)
                ->setCellValue('F' . $row_to_insert, round($item->quantity / $item->cortons, 2))
                ->setCellValue('G' . $row_to_insert, $item->quantity != 0 ? $item->total_rent / $item->quantity : 0)
                ->setCellValue('H' . $row_to_insert, $item->quantity)
                ->setCellValue('I' . $row_to_insert, $item->total_rent);
            ++$row_to_insert;
            ++$i;
            $total_cortons = $total_cortons + $item->cortons;
            $total_weight = $total_weight + $item->weight;
        }
        //Remove First Row
        // $activeSheet->removeRow($row_to_insert - 1);
        $activeSheet->setCellValue('E' . $row_to_insert + 2, $total_cortons ?? 0);
        $activeSheet->setCellValue('G' . $row_to_insert + 2, $quantity ?? 0);
        $activeSheet->setCellValue('H' . $row_to_insert + 2, $total_weight ?? 0);
        // $objPHPExcel->getActiveSheet()->getProtection()->setSort(true);
        // $objPHPExcel->getActiveSheet()->getProtection()->setInsertRows(true);
        // $objPHPExcel->getActiveSheet()->getProtection()->setFormatCells(true);
        // $objPHPExcel->getSecurity()->setLockWindows(true);
        // $objPHPExcel->getSecurity()->setLockStructure(true);
        // $objPHPExcel->getSecurity()->setWorkbookPassword("password");
        // $objPHPExcel->getActiveSheet()->getProtection()->setSheet(true);

        $objWriter = new Xlsx($objPHPExcel, 'Excel2007');
        $dir = 'packings';
        $invoice_name = $container->container_number . '-INVOICE.xlsx';
        $objWriter->save($dir . '/' . $invoice_name);
        //$invoice_path = $container->container_code.'.xlsx';

        return response()->download($dir . '/' . $invoice_name);
    }

    public function viewcontainer($id)
    {
        $container = Container::select(
            'containers.*',
            'ports.port_name',
            'customers.name as agent_name',
            'warehouses.name as warehouse_name',
            'currencies.name as currency_name',
            DB::raw('(SELECT consignees.name FROM consignees WHERE consignees.id = containers.consignee_id) as consignee_name'),
            DB::raw('(SELECT notify_parties.name FROM notify_parties WHERE notify_parties.id = containers.notify_party_id) as party_name')
        )
            ->join('ports', 'ports.id', 'containers.port')
            ->join('customers', 'customers.id', 'containers.agent')
            ->join('warehouses', 'warehouses.id', 'containers.warehouse_id')
            ->join('currencies', 'currencies.id', 'containers.currency_id')
            ->where('containers.id', $id)
            ->first();

        return response()->json($container);
    }
    public function store(Request $request)
    {
        request()->validate([
            'container_number' => 'required',
            'agent' => 'required',
            'port' => 'required',
            'warehouse_id' => 'required',
            'currency_id' => 'required',
            'shipping_date' => 'required',
        ]);


        $container = new Container();
        $container['container_number'] = $request->container_number;
        $container['container_type'] = $request->container_type;
        $container['port'] = $request->port;
        $container['agent'] = $request->agent;
        $container['warehouse_id'] = $request->warehouse_id;
        $container['currency_id'] = $request->currency_id;
        $container['free_time'] = $request->free_time;
        $container['ship_line'] = $request->ship_line;
        $container['b_l'] = $request->b_l;
        $container['shipping_date'] = $request->shipping_date;
        $container['loading_date'] = $request->loading_date;
        $container['description'] = $request->description;
        $container['size'] = $request->size;
        $container['consignee_id'] = $request->consignee_id;
        $container['notify_party_id'] = $request->notify_party_id;
        $container['status'] = 'Loading';
        $container->save();

        return response()->json(['status' => "success"]);
    }

    public function updateContainer(Request $request)
    {
        request()->validate([
            'container_number' => 'required',
            'agent' => 'required',
            'port' => 'required',
            'warehouse_id' => 'required',
            'currency_id' => 'required',
            'shipping_date' => 'required',
        ]);

        $container['container_type'] = $request->container_type;
        $container['container_number'] = $request->container_number;
        $container['port'] = $request->port;
        $container['agent'] = $request->agent;
        $container['warehouse_id'] = $request->warehouse_id;
        $container['currency_id'] = $request->currency_id;
        $container['free_time'] = $request->free_time;
        $container['ship_line'] = $request->ship_line;
        $container['b_l'] = $request->b_l;
        $container['size'] = $request->size;
        $container['shipping_date'] = $request->shipping_date;
        $container['loading_date'] = $request->loading_date;
        $container['description'] = $request->description;
        $container['consignee_id'] = $request->consignee_id;
        $container['notify_party_id'] = $request->notify_party_id;
        Container::find($request->update_id)->update($container);

        return response()->json(['status' => "success"]);
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function deleteContainer($id)
    {
        $container = Container::find($id);
        $items = ContainerItem::where('container_id', $container->id)->get();
        foreach ($items as $item) {
            ContainerItem::find($item->id)->forceDelete();
        }
        Container::find($id)->forceDelete();
        return response()->json(['status' => "error"]);
    }

    public function destroy($id)
    {
        Container::find($id)->delete();

        return back()->with('error', 'Container deleted.');
    }
}
