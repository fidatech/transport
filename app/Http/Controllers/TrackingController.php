<?php

namespace App\Http\Controllers;

use App\Models\Container;
use App\Models\ContainerItem;
use App\Models\Customer;
use App\Models\Tracking;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class TrackingController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:admin']);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $containers = Container::all();
        if ($request->ajax()) {
            $trackings = Tracking::select('*');
            return DataTables::of($trackings)
                ->addIndexColumn()

                ->addColumn('container_number', function ($item) {
                    $container_number = $item->container->container_number;
                    return $container_number;
                })
                ->addColumn('action', function ($item) {
                    $action = '<div class="btn-group" role="group" aria-label="Basic outlined example">'.
                        '<button type="button" class="btn btn-outline-info mx-2" onclick="editContainer('.$item->id.')"><i class="icofont-edit text-success"></i></button>'.
                        '<button type="button" class="btn btn-outline-danger" onclick="deleteContainer('.$item->id.')"><i class="icofont-ui-delete text-danger"></i></button>'.
                    '</div>';
                    return $action;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('containers.tracking', compact('containers'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        request()->validate([
            'container_number' => 'required',
            'date' => 'required',
            'location' => 'required',
        ]);


        $input = new Tracking();
        $input['container_number'] = $request->container_number;
        $input['date'] = $request->date;
        $input['location'] = $request->location;
        $input->save();

        $customers = ContainerItem::where('container_id', $request->container_number)->distinct()->get('customer_id');
        $break = "\n";
        $head = 'Dear ';
        $thankYouMessage = [
            'en' => 'Thank you for your business!',
            'ps' => 'له موږ سره د سوداګرۍ کولو لپاره مننه!',
            'fa' => 'از اینکه با ما تجارت کردید متشکریم!'
        ];
        foreach($customers as $item)
        {
            $customer = Customer::select('whatsapp', 'name')->where('id', $item->customer_id)->first();
            $container_items = ContainerItem::select('description', 'cbm', 'weight', 'measure_type')
                ->where('customer_id', $item->customer_id)
                ->where('container_id', $request->container_number)
                ->get();

            $items = [];
            $measure = [];

            foreach ($container_items as $container_item) {
                $description = $container_item->description;
                $measure_type = $container_item->measure_type;
                $measure_value = ($measure_type === 'cbm') ? $container_item->cbm : $container_item->weight;

                $items[] = $description;
                $measure[] = $measure_value . ' ' . $measure_type;
            }

            // Create comma-separated strings for items and measures
            $itemsString = implode(', ', $items);
            $measureString = implode(', ', $measure);

            $message = '*'.'ERG POWER TRADING'.'*'. $break .
            $head . ' '. '*' .$customer->name . '*,' . $break . $break .
            'Your GOODS has been arrived to '.'*'. $request->location .'.*'. $break. $break.
            'Product Name: '. '*' .$itemsString. '*'. $break.
            'Measurement: '. $measureString. $break.
            'DATE: '. $request->date. $break.
            $break . $thankYouMessage['en'];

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
                'to' => $customer->whatsapp,
                'message' => $message,
                'sandbox' => 'false'
                ),
            ));

            $response = curl_exec($curl);

            curl_close($curl);
        }

        return response()->json(['status' => "success"]);
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $track = Tracking::select('tracking.*', 'containers.id as container_id','containers.container_number as c_number')->join('containers', 'containers.id', 'tracking.container_number')->where('tracking.id', $id)->first();
        return response()->json($track);
    }

    public function updateTracking(Request $request)
    {
        request()->validate([
            'container_number' => 'required',
            'date' => 'required',
            'location' => 'required',
        ]);

        $container['container_number'] = $request->container_number;
        $container['date'] = $request->date;
        $container['location'] = $request->location;
        Tracking::find($request->update_id)->update($container);
        return response()->json(['status' => "success"]);
    }
    public function update(Request $request, $id)
    {
        //
    }

    public function deleteTracking($id)
    {

        Tracking::find($id)->forceDelete();
        return response()->json(['status' => "error"]);
    }

    public function destroy($id)
    {

//        Tracking::find($id)->delete();
//        return back()->with('error', 'Tracking deleted.');
    }
}
