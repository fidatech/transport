<?php

namespace App\Http\Controllers;

use App\Models\ContainerItem;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\LabourerRent;
use App\Models\TransactionHistory;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Yajra\DataTables\Contracts\DataTable;
class WarehousesController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:admin|warehouse']);
    }

    public function index()
    {
        $avalaible_cortons = ContainerItem::select('cortons')->where('in_out', 'IN')->sum('cortons');
        $imported_cortons = ContainerItem::select('cortons')->where('status', 'Approved')->where('in_out', 'IN')->sum('cortons');
        $exported_cortons = ContainerItem::select('cortons')->where('in_out', 'OUT')->where('unloaded', 'YES')->sum('cortons');
        //dd($imported_cortons);
        $total_rent_amount = LabourerRent::select('rent_amount')->sum('rent_amount');
        $total_paid_amount = LabourerRent::select('paid_amount')->sum('paid_amount');
        $customers = Customer::where('type','customer')->get();
        $currencies = Currency::all();
        $rents = LabourerRent::all();
        $items = ContainerItem::where('status','Warehouse')->get();
        return view('warehouse', compact('items','currencies','customers','avalaible_cortons','imported_cortons', 'exported_cortons', 'total_rent_amount','total_paid_amount', 'rents'));
    }

    public function updateItems(Request $request){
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

        //        Update Transaction
        $sum = TransactionHistory::where('table_id','!=',$updateId)->where('table_name','container_item')->sum('total_price');

        $transaction = TransactionHistory::where('table_id',$updateId)->where('table_name', '=', 'container_item')->first();

        $transaction['currency_id'] = $currencyId;
        $transaction['customer_id'] = $customerId;
        $transaction['item'] = $description;
        $transaction['description'] = '-';
        $transaction['qty'] = $cortons;
        $transaction['item_weight'] = $weight / $cortons;
        $transaction['weight'] = $weight;
        $transaction['item_price'] = $price;
        $transaction['total_price'] = $totalRent;
        $transaction['balance'] = $totalRent + $sum;
        $transaction->update();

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
        $item->save();

        // Return a response indicating the success of the update operation
        return response()->json(['success' => true]);


    }

    public function create()
    {
        //
    }

    public function show($id)
    {
        $avalaible_cortons = ContainerItem::select('container_items.*','customers.*','cortons')->join('customers','customers.id','container_items.customer_id')->where('in_out', 'IN')->where('customers.customer_code', $id)->sum('cortons');
        $imported_cortons = ContainerItem::select('cortons')->join('customers','customers.id','container_items.customer_id')->where('customers.customer_code', $id)->where('in_out', 'IN')->where('status', 'Approved')->sum('cortons');
        $exported_cortons = ContainerItem::select('container_items.*','customers.*','cortons')->join('customers','customers.id','container_items.customer_id')->where('in_out', 'OUT')->where('unloaded', 'YES')->where('customers.customer_code', $id)->sum('cortons');

        $total_rent_amount = LabourerRent::select('rent_amount')->where('customer_code', $id)->sum('rent_amount');
        $total_paid_amount = LabourerRent::select('paid_amount')->where('customer_code', $id)->sum('paid_amount');

        $customer = Customer::where('customer_code', $id)->first();
        $currencies = Currency::all();
        $items = ContainerItem::select('container_items.*','customers.*','containers.container_number','container_items.id as c_id')->join('containers','containers.id','container_items.container_id')->join('customers','customers.id','container_items.customer_id')->where('customers.customer_code', $id)
            ->where('container_items.status', 'Approved')
            ->where('in_out', 'IN')
            ->where('unloaded', 'NO')->get();


        if($customer == null)
        {
            return view('warehouse-error', compact('customer'));
        }else {
            return view('warehouse-payment', compact('currencies','customer', 'items', 'avalaible_cortons','imported_cortons', 'exported_cortons', 'total_rent_amount','total_paid_amount'));
        }
    }

    public function edit($id)
    {
        $input['unloaded'] = 'YES';
        $input['in_out'] = 'OUT';
        ContainerItem::find($id)->update($input);
        return back()->with('info', 'Item exported.');
    }


    public function store(Request $request)
    {
        $input['name'] = $request->name;
        $input['location'] = $request->location;
        Warehouse::create($input);

        return back()->with('success', 'Warehouse added.');
    }

    public function itemStore(Request $request)
    {
        $input = $request->all();
       $lastId = ContainerItem::create($input);

        $sum = TransactionHistory::where('customer_id', $request->customer_id)->sum('total_price');

        $transaction = new TransactionHistory();

        $transaction['currency_id'] = $request->currency_id;
        $transaction['customer_id'] = $request->customer_id;
        $transaction['item'] = $request->description;
        $transaction['table_id'] = $lastId->id;
        $transaction['table_name'] = 'container_item';
        $transaction['description'] = '-';
        $transaction['qty'] = $request->cortons;
        $transaction['item_weight'] = $request->weight / $request->cortons;
        $transaction['weight'] = $request->weight;
        $transaction['item_price'] = $request->price;
        $transaction['total_price'] = $request->total_rent;
        $transaction['balance'] = $request->total_rent + $sum;
        $transaction->save();
    }

    public function update(Request $request, $id)
    {
        $input = $request->all();
        Warehouse::find($id)->update($input);
        return back()->with('success', 'Warehouse updated.');
    }

    public function destroy($id)
    {
        Warehouse::find($id)->delete();
        return back()->with('error', 'Warehouse deleted.');
    }
    public function autoComplete(Request $request){
        $searchTerm = $request->input('query');

        $products = ContainerItem::join('customers', 'customers.id', '=', 'container_items.customer_id')
            ->where('container_items.code', 'LIKE', "%$searchTerm%")
            ->where('container_items.status', 'Warehouse')
            ->select('container_items.code', 'customers.name','container_items.description')
            ->get();

        return response()->json(['data' => $products]);
    }
    public function moveItem(Request $request){

        $item = ContainerItem::where('code',$request->code)->first();
        $item->container_id = $request->container_id;
        $item->status = 'Pending';
        $item->update();
        return response()->json(['success' => true]);
    }
}
