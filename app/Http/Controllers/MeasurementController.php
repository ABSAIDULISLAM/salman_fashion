<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\measurement;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderDetails;
use Carbon\Carbon;

class MeasurementController extends Controller
{

    public function index()
    {
        $order = Order::latest()->get();
        $mesurment = measurement::orderBy('id','desc')->get();
        return view('pages.order.measurment.index', compact('order','mesurment'));
    }

    public function get_order(Request $request)
    {
        $order = Order::where('id', $request->order_no)->first();
        $details = OrderDetails::where('order_id', $order->id)->get();

        $qty = 0;
        foreach ($details as $detail) {
            $qty += $detail->qty;
        }

        $price = 0;
        foreach ($details as $detail) {
            $price += $detail->total_price;
        }

        if ($order) {
            return response()->json([
                'image' => $order->image,
                'title' => $order->title,
                'party' => $order->party ? $order->party->name : 'N/A',
                'merchent' => $order->merchandiser ? $order->merchandiser->name : 'N/A',
                'delivery_date' => $order->shipmentDates,
                'qty' => $qty,
                'total_price' => $price,
            ]);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_no' => 'required|unique:measurements,order_id',
            'title'=>'required',
        ]);

        $date = $request->input('date');

        if($date == null){
            $date = Carbon::now()->format('d-M-Y');
        }else{
            $date = Carbon::parse($date)->format('d-M-Y');
        }

        $msr = new measurement;
        $msr->order_id	 = $request->input('order_no');
        $msr->user_id    = auth()->id();
        $msr->title      = $request->input('title');
        $msr->date       = $date;
        $msr->size_name  = json_encode($request->input('iteam_name'), JSON_UNESCAPED_UNICODE);
        $msr->size_label = json_encode($request->input('iteam_label'), JSON_UNESCAPED_UNICODE);
        $msr->size_value = json_encode($request->input('iteam_value'), JSON_UNESCAPED_UNICODE);

        // if ($request->hasFile('image')) {
        //     $image = $request->file('image');
        //     $filename = time().'_'.$image->getClientOriginalName();
        //     $image->move(public_path('uploads/mesurments'), $filename);
        //     $msr->image = $filename;
        // }

        $result = $msr->save();

        return redirect()->back()->with('message','Save Successfully ');
    }

    public function edit($id)
    {
        $order = Order::latest()->get();
        $data = measurement::findOrFail($id);
        return view('pages.order.measurment.edit', compact('data','order'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'order_no' => 'required|unique:measurements,order_id',
            'title' => 'required',
        ]);

        $msr = measurement::findOrFail($id);
        $date = $request->input('date') ?? Carbon::now()->format('d-M-Y');
        $msr->order_id = $request->order_no;
        $msr->user_id = auth()->id();
        $msr->title = $request->title;
        $msr->date = Carbon::parse($date)->format('d-M-Y');
        $msr->size_name = json_encode($request->iteam_name, JSON_UNESCAPED_UNICODE);
        $msr->size_label = json_encode($request->iteam_label, JSON_UNESCAPED_UNICODE);
        $msr->size_value = json_encode($request->iteam_value, JSON_UNESCAPED_UNICODE);
        $msr->save();

        return redirect()->route('measurement.index')->with('message', 'Measurement updated successfully!');
    }


    public function destroy($id)
    {
        $data = measurement::findOrFail($id);
        if($data){
            $data->delete();
            return redirect()->back()->with('message','Delete Successfully ');
        }else{
            return redirect()->back()->with('message','Delete Fail ');
        }
    }

    public function print($id)
    {
        $data = measurement::findOrFail($id);
        return view('pages.order.measurment.print', compact('data'));
    }

    public function filer(Request $request)
    {
        $budgets = BudgetCost::with('order')
            ->when(!auth()->user()->can('budgets-list'), function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->when(request('search'), function ($q) use ($request) {
                $q->where(function ($q) use ($request) {
                    $q->whereHas('order', function ($q) use ($request) {
                        $q->where('order_no', 'like', '%' . $request->search . '%')
                            ->orWhere('design_number', 'like', '%' . $request->search . '%');
                    })
                        ->orWhereHas('order.merchandiser', function ($q) use ($request) {
                            $q->where('name', 'like', '%' . $request->search . '%');
                        })
                        ->orWhereHas('order.party', function ($q) use ($request) {
                            $q->where('name', 'like', '%' . $request->search . '%')
                                ->orWhere('type', 'like', '%' . $request->search . '%');
                        });
                });
            })
            ->latest()
            ->paginate($request->per_page ?? 10);
        if ($request->ajax()) {
            return response()->json([
                'data' => view('pages.budget.datas', compact('budgets'))->render()
            ]);
        }
        return redirect(url()->previous());
    }
}
