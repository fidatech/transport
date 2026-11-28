<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use App\Models\Customer;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Http\Requests\UpdateQuotationRequest;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Color;
class QuotationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $items = Quotation::all();
        return view('quotation.index',compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function generatePDF($id)
    {
        $inputFileName = 'assets/quotation.xlsx';
        $inputFileType = IOFactory::identify($inputFileName);
        $objReader = IOFactory::createReader($inputFileType);
        $objPHPExcel = $objReader->load($inputFileName);
        $objPHPExcel->setActiveSheetIndex(0);
        $activeSheet = $objPHPExcel->getActiveSheet();

        $quotation = Quotation::select('*')->where('id', $id)->first();
        $activeSheet->setCellValue('B7', $quotation->id);
        $activeSheet->setCellValue('B8', date('Y-m-d'));
        $currency = $quotation->currency->symbol;
        if($quotation->customer_id == 0) {
            $activeSheet->setCellValue('B9', $quotation->customer_name);
        }
        else {
            $activeSheet->setCellValue('B9', $quotation->customer->name);

        }
        if($quotation->customer_id == 0) {

            $activeSheet->setCellValue('B12', $quotation->phone);
        }
        else{
            $activeSheet->setCellValue('B11', $quotation->customer->address . ', ' . $quotation->customer->city . ', ' . $quotation->customer->state . ', ' . $quotation->customer->country);
            $activeSheet->setCellValue('B12', $quotation->customer->phone);
        }

        $items = QuotationItem::where('quotation_id',$id)->get();
        $i = 1;
        $row_to_insert = 18;
        $sumTotal = 0;
        foreach ($items as $item) {
            if($item->quantity == 0){
                $qty = 1;
            }
            else{
                $qty = $item->quantity;
            }
            $activeSheet->insertNewRowBefore($row_to_insert, 1);
            $activeSheet->setCellValue('A'.$row_to_insert, $i)->
            setCellValue('B'.$row_to_insert, $item->product_name)->
            setCellValue('C'.$row_to_insert, $item->quantity)->
            setCellValue('D'.$row_to_insert, $item->type)->
            setCellValue('E'.$row_to_insert, $item->description)->
            setCellValue('F'.$row_to_insert, ($item->price / $qty) . ' '.$currency)->
            setCellValue('G'.$row_to_insert, $item->price. ' '.$currency);
            ++$row_to_insert;
            ++$i;
            $sumTotal += (float) $item->price;
        }
        //Remove First Row
        $activeSheet->removeRow($row_to_insert);
        $activeSheet->removeRow($row_to_insert + 1);
//        $activeSheet->removeRow($row_to_insert - 1);
        $fontColor = new Color(Color::COLOR_RED);
        $fontColorB = new Color(Color::COLOR_BLACK);
        $activeSheet->getStyle('I')->getFont()->setColor($fontColor);
        $activeSheet->setCellValue('G'.$row_to_insert + 1, $currency.' '.$sumTotal);
        $objWriter = new Xlsx($objPHPExcel, 'Excel2007');
        $dir = 'quotation';
        if($quotation->customer_id == 0) {
            $invoice_name = $quotation->customer_name . '-' . date('Y-m-d') . '.xlsx';
        }
        else
            {
            $invoice_name = $quotation->customer->name . '-' . date('Y-m-d') . '.xlsx';

        }
        $objWriter->save($dir.'/'.$invoice_name);
        //$invoice_path = $container->container_code.'.xlsx';

        return response()->download($dir.'/'.$invoice_name);
    }

    public function create()
    {
        //
        $customers = Customer::where('type','customer')->where('id','!=','0')->get();
        $currencies = Currency::all();
        return view('quotation.create',compact('customers','currencies'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreQuotationRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Create a new quotation
            $quotation = Quotation::create([
                'title' => $request->input('title'),
                'date' => $request->input('date'),
                'phone' => $request->input('phone'),
                'currency_id' => $request->input('currency_id'),
                'customer_id' => $request->input('customer_id'),
                'customer_name' => $request->input('customer_name'),
            ]);

        $productNames = $request->input('product_name');
        $types = $request->input('type');
        $descriptions = $request->input('description');
        $quantities = $request->input('quantity');
        $prices = $request->input('price');
        $total = 0;
        // Create quotation items
//        $items = $request->input('product_name');
        foreach ($productNames as $key => $productName) {
            $quotationItem = new QuotationItem();
            $quotationItem->product_name = $productName;
            $quotationItem->type = $types[$key];
            $quotationItem->description = $descriptions[$key];
            $quotationItem->quantity = $quantities[$key];
            $quotationItem->price = $prices[$key];
            $quotationItem->quotation_id = $quotation->id;
            $quotationItem->save();
            $total += $prices[$key];
        }
            $quotationUpdate = Quotation::where('id',$quotation->id);
        if ($quotationUpdate) {
            $quotation->total = $total;
            $quotation->save();
        }
        // Return a response indicating success
        return back()->with('success','Quotation created successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Quotation  $quotation
     * @return \Illuminate\Http\Response
     */
    public function show(Quotation $quotation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Quotation  $quotation
     * @return \Illuminate\Http\Response
     */
    public function edit(Quotation $quotation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateQuotationRequest  $request
     * @param  \App\Models\Quotation  $quotation
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateQuotationRequest $request, Quotation $quotation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Quotation  $quotation
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        Quotation::find($id)->delete();
        QuotationItem::where('quotation_id',$id)->delete();
        return back()->with('error', 'Record deleted.');

    }
}
