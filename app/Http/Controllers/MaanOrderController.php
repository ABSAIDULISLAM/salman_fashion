<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\History;
use App\Models\OrderDetails;
use App\Models\User;
use App\Models\Order;
use App\Models\Party;
use App\Models\Income;
use App\Models\Materials;
use App\Helpers\HasUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Fabrics;
use App\Models\FabricSize;
use App\Models\Job;
use App\Models\Job_size;
use App\Models\measurement;
use App\Models\Trim;
use App\Models\TrimSize;

class MaanOrderController extends Controller
{
    use HasUploader;

    public function __construct()
    {
        $this->middleware('permission:orders-create')->only('create', 'store');
        $this->middleware('permission:orders-read')->only('index', 'show');
        $this->middleware('permission:orders-update')->only('edit', 'update');
        $this->middleware('permission:orders-delete')->only('destroy');
        $this->middleware('permission:orders-status')->only('status');
    }

    public function index()
    {
        $order_no = str_pad(Order::max('id') + 1, 7, '0', STR_PAD_LEFT);
        $banks = Bank::select('id', 'holder_name', 'account_number')->latest()->get();
        $parties = Party::with('user:id,phone')->whereNotIn('type', ['supplier'])->latest()->get();
        $merchandisers = User::where('role', 'merchandiser')->select('id', 'name', 'phone')->latest()->get();
        $orders = Order::with('orderDetails', 'party', 'merchandiser', 'bank')
            ->when(!auth()->user()->can('orders-list'), function ($query) {
                $query->where('user_id', auth()->id())
                    ->orWhere('merchandiser_id', auth()->id())
                    ->orWhere('party_id', auth()->id());
            })
            ->latest()
            ->paginate(10);
        $Materials = Materials::where('type', '=', '1')->get();
        $Materials2 = Materials::where('type', '=', '2')->get();
        return view('pages.order.summery.index', compact('parties', 'merchandisers', 'banks', 'orders', 'order_no', 'Materials', 'Materials2'));
    }

    /** filter the table list */
    public function maanFilter(Request $request)
    {
        $orders = Order::with('party', 'merchandiser', 'bank')
            ->when($request->from_date, function ($q) {
                $q->whereDate('created_at', '>=', request('from_date'));
            })
            ->when($request->to_date, function ($q) {
                $q->whereDate('created_at', '<=', request('to_date'));
            })
            ->when(request('search'), function ($q) {
                $q->where(function ($q) {
                    $q->orWhere('order_no', 'like', '%' . request('search') . '%')
                        ->orWhere('fabrication', 'like', '%' . request('search') . '%')
                        ->orWhere('design_number', 'like', '%' . request('search') . '%')
                        ->orWhere('shipment_mode', 'like', '%' . request('search') . '%')
                        ->orWhere('payment_mode', 'like', '%' . request('search') . '%')
                        ->orWhere('year', 'like', '%' . request('search') . '%')
                        ->orWhere('season', 'like', '%' . request('search') . '%')
                        ->orWhereHas('merchandiser', function ($q) {
                            $q->where('name', 'like', '%' . request('search') . '%');
                        })
                        ->orWhereHas('party', function ($q) {
                            $q->where('name', 'like', '%' . request('search') . '%');
                        });
                });
            })
            ->when(!auth()->user()->can('orders-list'), function ($query) {
                $query->where('user_id', auth()->id())
                    ->orWhere('merchandiser_id', auth()->id())
                    ->orWhere('party_id', auth()->id());
            })
            ->latest('id')
            ->paginate($request->per_page ?? 10);

        if ($request->ajax()) {
            return response()->json([
                'data' => view('pages.order.summery.datas', compact('orders'))->render()
            ]);
        }
        return redirect(url()->previous());
    }

    public function store(Request $request)
    {
        // return $request->all();
        // Validate the request
        $request->validate([
            'order_no' => 'required|string',
            'title' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'season' => 'nullable|string',
            'description' => 'nullable|string',
            'meta' => 'nullable|array',
            'invoice_details' => 'nullable|array',
            'delevery_date' => 'required|date',
            'design_number' => 'nullable|string',
            'designer_name' => 'nullable|string',
            'requisition_number' => 'nullable|string',
            'design_instraction' => 'nullable|string',
            'mearchandising_note' => 'nullable|string',
            'note' => 'nullable|string',
            'variation_ratio' => 'nullable|array',
            'variation_ratio.*' => 'nullable|string',
            'variation_details' => 'nullable|array',
            'variation_details.*' => 'nullable|string',
            'pro_code' => 'required|array',
            'pro_code.*' => [
                'required',
                'string',
            ],
            'size' => 'nullable|array',
            'size.*' => 'nullable|string',
            'item_desc' => 'nullable|array',
            'item_desc.*' => 'nullable|string',
            'qty' => 'required|array',
            'qty.*' => 'required|numeric|min:1',
            'unit_price' => 'required|array',
            'unit_price.*' => 'required|numeric|min:0',
            'total_price' => 'nullable|array',
            'total_price.*' => 'nullable|numeric|min:0',
            'fabric' => 'nullable|array',
            // 'fabric.*.fabric_for' => 'required_with:fabric|string',
            // 'fabric.*.fabric_name' => 'required_with:fabric|string',
            // 'fabric.*.sizes' => 'nullable|array',
            // 'fabric.*.sizes.*.size' => 'required_with:fabric.*.sizes|string',
            // 'fabric.*.sizes.*.consumption' => 'required_with:fabric.*.sizes|numeric|min:0',

            // 'fabric.*.sizes.*.size' => 'nullable|required_with:fabric.*.sizes.*.consumption|string',
            // 'fabric.*.sizes.*.consumption' => 'nullable|required_with:fabric.*.sizes.*.size|numeric|min:0',


            'job' => 'nullable|array',
            // 'job.*.job_for' => 'required_with:job|string',
            // 'job.*.job_name' => 'required_with:job|string',
            // 'job.*.sizes' => 'nullable|array',
            // 'job.*.sizes.*.size' => 'required_with:job.*.sizes|string',
            // 'job.*.sizes.*.consumption' => 'required_with:job.*.sizes|numeric|min:0',
            'trim' => 'nullable|array',
            // 'trim.*.trim_name' => 'required_with:trim|string',
            // 'trim.*.trim_details' => 'required_with:trim|string',
            // 'trim.*.sizes' => 'nullable|array',
            // 'trim.*.sizes.*.size' => 'required_with:trim.*.sizes|string',
            // 'trim.*.sizes.*.consumption' => 'required_with:trim.*.sizes|numeric|min:0',
        ], [
            'pro_code.*.required' => 'Sorry, the product code cannot be empty!',
            'party_id.required' => 'Please select a party.',
            'order_no.required' => 'Order number is required.',
            'title.required' => 'Order title is required.',
            'delevery_date.required' => 'Delivery date is required.',
            // 'fabric.*.fabric_for.required_with' => 'Fabric for is required.',
            // 'fabric.*.fabric_name.required_with' => 'Fabric name is required.',
            // 'job.*.job_for.required_with' => 'Job for is required.',
            // 'job.*.job_name.required_with' => 'Job name is required.',
            // 'trim.*.trim_name.required_with' => 'Trim name is required.',
            // 'trim.*.trim_details.required_with' => 'Trim details are required.',
            // 'party_id' => 'required|exists:parties,id',
        ]);

        if (auth()->user()->role != 'merchandiser') {
            $request->validate([
                // 'merchandiser_id' => 'nullable|exists:users,id',
            ]);
        }

        DB::beginTransaction();

        try {
            // Generate unique order number
            $order_no = $request->order_no;
            $has_already = Order::where('order_no', $order_no)->exists();
            if ($has_already) {
                $order_no = str_pad(mt_rand(10, 99) . (Order::max('id') + 1), 7, '0', STR_PAD_LEFT);
            }
            // Create Order
            $order = new Order();
            $order->party_id = $request->party_id;
            $order->user_id = auth()->id();
            $order->merchandiser_id = auth()->user()->role == 'merchandiser' ? auth()->id() : $request->merchandiser_id;
            $order->order_no = $order_no;
            $order->title = $request->title;
            $order->shipmentDates = $request->delevery_date;
            $order->description = $request->description;
            $order->season = $request->season;
            $order->invoice_details = $request->invoice_details;
            $order->lc = collect($request->total_price)->sum();
            $order->design_number = $request->design_number;
            $order->designer_name = $request->designer_name;
            $order->requisition_number = $request->requisition_number;
            $order->design_instraction = $request->design_instraction;
            $order->mearchandising_note = $request->mearchandising_note;
            $order->note = $request->note;
            $order->variation_ratio = json_encode($request->variation_ratio);
            $order->variation_details = json_encode($request->variation_details);

            // Handle image upload
            $path = 'Uploads/' . date('y') . '/' . date('m') . '/';
            if (!file_exists($path)) {
                mkdir(public_path($path), 0777, true);
            }
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path($path), $imageName);
                $order->image = $path . $imageName;
            }

            $order->save();

            // Save Order Details
            $orderDetailsIds = [];
            $orderDetailsBySize = [];
            if ($request->has('pro_code') && is_array($request->pro_code)) {
                foreach ($request->pro_code as $key => $style) {
                    $orderDetail = OrderDetails::create([
                        'order_id' => $order->id,
                        'style' => $style,
                        'color' => $request->size[$key] ?? null, // Assuming size is stored in 'color'
                        'item' => $request->item_desc[$key] ?? null,
                        'shipment_date' => $request->delevery_date,
                        'qty' => $request->qty[$key],
                        'unit_price' => $request->unit_price[$key],
                        'total_price' => $request->total_price[$key] ?? ($request->qty[$key] * $request->unit_price[$key]),
                    ]);
                    $orderDetailsIds[] = $orderDetail->id;
                    $orderDetailsBySize[$orderDetail->color][] = $orderDetail->id;
                }
            }

            // Save Fabric
            if ($request->has('fabric') && is_array($request->fabric)) {
                foreach ($request->fabric as $fabricData) {
                    if (!empty($fabricData['fabric_for']) && !empty($fabricData['fabric_name'])) {
                        // Create a single Fabrics record
                        $fabric = new Fabrics();
                        $fabric->name = $fabricData['fabric_name'];
                        $fabric->fabric_for = $fabricData['fabric_for'];
                        $fabric->order_id = $order->id;
                        // $fabric->order_detail_id = $order->id;
                        $fabric->save();

                        // Save FabricSize records for each size
                        if (!empty($fabricData['sizes']) && is_array($fabricData['sizes'])) {
                            foreach ($fabricData['sizes'] as $sizeData) {
                                if (!empty($sizeData['size']) && isset($sizeData['consumption']) && is_numeric($sizeData['consumption'])) {
                                    // Find OrderDetails matching the size
                                    $matchingOrderDetailIds = $orderDetailsBySize[$sizeData['size']] ?? [];
                                    foreach ($matchingOrderDetailIds as $orderDetailId) {
                                        FabricSize::create([
                                            'size' => $sizeData['size'],
                                            'consumption' => $sizeData['consumption'],
                                            'fabric_id' => $fabric->id,
                                            'order_id' => $order->id,
                                            'order_detail_id' => $orderDetailId,
                                        ]);
                                    }
                                }
                            }
                        }
                    }
                }
            }

            // Save Job
            if ($request->has('job') && is_array($request->job)) {
                foreach ($request->job as $jobData) {
                    if (!empty($jobData['job_for']) && !empty($jobData['job_name'])) {
                        // Create a single Job record
                        $job = new Job();
                        $job->name = $jobData['job_name'];
                        $job->job_for = $jobData['job_for'];
                        $job->order_id = $order->id;
                        $job->save();

                        // Save JobSize records for each size
                        if (!empty($jobData['sizes']) && is_array($jobData['sizes'])) {
                            foreach ($jobData['sizes'] as $sizeData) {
                                if (!empty($sizeData['size']) && isset($sizeData['consumption']) && is_numeric($sizeData['consumption'])) {
                                    // Find OrderDetails matching the size
                                    $matchingOrderDetailIds = $orderDetailsBySize[$sizeData['size']] ?? [];
                                    foreach ($matchingOrderDetailIds as $orderDetailId) {
                                        Job_size::create([
                                            'size' => $sizeData['size'],
                                            'consumption' => $sizeData['consumption'],
                                            'job_id' => $job->id,
                                            'order_id' => $order->id,
                                            'order_detail_id' => $orderDetailId,
                                        ]);
                                    }
                                }
                            }
                        }
                    }
                }
            }

            // Save Trim
            if ($request->has('trim') && is_array($request->trim)) {
                foreach ($request->trim as $trimData) {
                    if (!empty($trimData['trim_name']) && !empty($trimData['trim_details'])) {
                        // Create a single Trim record
                        $trim = new Trim();
                        $trim->name = $trimData['trim_name'];
                        $trim->trim_details = $trimData['trim_details'];
                        $trim->order_id = $order->id;
                        $trim->save();

                        // Save TrimSize records for each size
                        if (!empty($trimData['sizes']) && is_array($trimData['sizes'])) {
                            foreach ($trimData['sizes'] as $sizeData) {
                                if (!empty($sizeData['size']) && isset($sizeData['consumption']) && is_numeric($sizeData['consumption'])) {
                                    // Find OrderDetails matching the size
                                    $matchingOrderDetailIds = $orderDetailsBySize[$sizeData['size']] ?? [];
                                    foreach ($matchingOrderDetailIds as $orderDetailId) {
                                        TrimSize::create([
                                            'size' => $sizeData['size'],
                                            'consumption' => $sizeData['consumption'],
                                            'trim_id' => $trim->id,
                                            'order_id' => $order->id,
                                            'order_detail_id' => $orderDetailId,
                                        ]);
                                    }
                                }
                            }
                        }
                    }
                }
            }

            // Handle Income and Party Updates
            $totalPriceSum = $order->orderDetails->sum('total_price');
            $order->load('orderDetails');
            $party = $order->party;
            if (auth()->user()->role == 'superadmin' || auth()->user()->role == 'admin') {
                $order->update(['status' => 2]);

                if ($party !== null) {
                    $income = Income::create([
                        'party_id' => $party->id,
                        'category_name' => $order->order_no,
                        'total_bill' => $totalPriceSum,
                        'total_due' => $totalPriceSum,
                    ]);

                    $party->update([
                        'total_bill' => $party->total_bill + $totalPriceSum,
                        'due_amount' => $party->due_amount + $totalPriceSum,
                    ]);
                }

                createIncomeInvoice($order, $party, $income ?? null);
            }

            createHistory($order->load('orderDetails')); // Order history
            sendNotification($order->id, route('orders.index'), __('New order has been created.'));
            DB::commit();

            // return response()->json([
            //     // 'message' => __('Order created successfully'),
            //     'redirect' => route('orders.index')
            // ]);
            return redirect()->route('orders.index')->with('message', 'Order created successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'message' => __('Something went wrong: ') . $e->getMessage(),
            ], 400);
        }
    }

    public function show(Order $order)
    {
        $order->load([
            'orderDetails',
            'fabrics.fabric_size',
            'jobs.job_size',
            'trim.trim_size',
        ]);

        return view('pages.order.summery.print', compact('order'));
    }


    public function edit(Order $order)
    {
        abort_if(!check_visibility($order->created_at, 'orders', $order->user_id), 403);
        $banks = Bank::select('id', 'holder_name', 'account_number')->latest()->get();
        $parties = Party::with('user:id,phone')->whereNotIn('type', ['supplier'])->latest()->get();
        $merchandisers = User::where('role', 'merchandiser')->select('id', 'name', 'phone')->latest()->get();
        $order->load('orderDetails');
        $Materials = Materials::where('type', 1)->get();
        $Materials2 = Materials::where('type', 2)->get();
        $invoiceData = $order->invoice_details;

        return view('pages.order.summery.edit', compact('parties', 'merchandisers', 'order', 'banks', 'invoiceData', 'Materials', 'Materials2'));
    }


    public function custom_update_order(Request $request, $id)
    {
        // return $request->all();
        // Validate the request, including order_no
        $request->validate([
            'party_id' => 'required|exists:parties,id',
            'order_no' => 'required|string|unique:orders,order_no,' . $id,
            'title' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'season' => 'nullable|string',
            'description' => 'nullable|string',
            'meta' => 'nullable|array',
            'invoice_details' => 'nullable|array',
            'delevery_date' => 'required|date',
            'design_number' => 'nullable|string',
            'designer_name' => 'nullable|string',
            'requisition_number' => 'nullable|string',
            'design_instraction' => 'nullable|string',
            'mearchandising_note' => 'nullable|string',
            'note' => 'nullable|string',
            'variation_ratio' => 'nullable|array',
            'variation_ratio.*' => 'nullable|string',
            'variation_details' => 'nullable|array',
            'variation_details.*' => 'nullable|string',
            'pro_code' => 'required|array',
            'pro_code.*' => ['required', 'string'],
            'size' => 'nullable|array',
            'size.*' => 'nullable|string',
            'item_desc' => 'nullable|array',
            'item_desc.*' => 'nullable|string',
            'qty' => 'required|array',
            'qty.*' => 'required|numeric|min:1',
            'unit_price' => 'required|array',
            'unit_price.*' => 'required|numeric|min:0',
            'total_price' => 'nullable|array',
            'total_price.*' => 'nullable|numeric|min:0',
            'fabric' => 'nullable|array',
            // 'fabric.*.fabric_for' => 'required_with:fabric|string',
            // 'fabric.*.fabric_name' => 'required_with:fabric|string',
            // 'fabric.*.sizes' => 'nullable|array',
            // 'fabric.*.sizes.*.size' => 'required_with:fabric.*.sizes|string',
            // 'fabric.*.sizes.*.consumption' => 'required_with:fabric.*.sizes|numeric|min:0',
            'job' => 'nullable|array',
            // 'job.*.job_for' => 'required_with:job|string',
            // 'job.*.job_name' => 'required_with:job|string',
            // 'job.*.sizes' => 'nullable|array',
            // 'job.*.sizes.*.size' => 'required_with:job.*.sizes|string',
            // 'job.*.sizes.*.consumption' => 'required_with:job.*.sizes|numeric|min:0',
            'trim' => 'nullable|array',
            // 'trim.*.trim_name' => 'required_with:trim|string',
            // 'trim.*.trim_details' => 'required_with:trim|string',
            // 'trim.*.sizes' => 'nullable|array',
            // 'trim.*.sizes.*.size' => 'required_with:trim.*.sizes|string',
            // 'trim.*.sizes.*.consumption' => 'required_with:trim.*.sizes|numeric|min:0',

            // 'fabric.*.sizes.*.consumption' => 'required',
            // 'job.*.sizes.*.consumption' => 'required',
            // 'trim.*.sizes.*.consumption' => 'required',

        ], [
            'pro_code.*.required' => 'Sorry, the product code cannot be empty!',
            'party_id.required' => 'Please select a party.',
            'order_no.required' => 'Order number is required.',
            'title.required' => 'Order title is required.',
            'delevery_date.required' => 'Delivery date is required.',
            'fabric.*.fabric_for.required_with' => 'Fabric for is required.',
            'fabric.*.fabric_name.required_with' => 'Fabric name is required.',
            'job.*.job_for.required_with' => 'Job for is required.',
            'job.*.job_name.required_with' => 'Job name is required.',
            'trim.*.trim_name.required_with' => 'Trim name is required.',
            'trim.*.trim_details.required_with' => 'Trim details are required.',
        ]);

        if (auth()->user()->role != 'merchandiser') {
            $request->validate([
                'merchandiser_id' => 'nullable|exists:users,id',
            ]);
        }

        if (auth()->user()->role != 'merchandiser') {
            $request->validate([
                'merchandiser_id' => 'nullable|exists:users,id',
            ]);
        }

        DB::beginTransaction();

        try {
            // Generate unique order number
            $order_no = $request->order_no;
            // Create Order
            $order = Order::findOrFail($id);
            $order->party_id = $request->party_id;
            $order->user_id = auth()->id();
            $order->merchandiser_id = auth()->user()->role == 'merchandiser' ? auth()->id() : $request->merchandiser_id;
            $order->order_no = $order_no;
            $order->title = $request->title;
            $order->shipmentDates = $request->delevery_date;
            $order->description = $request->description;
            $order->season = $request->season;
            $order->invoice_details = $request->invoice_details;
            $order->lc = collect($request->total_price)->sum();
            $order->design_number = $request->design_number;
            $order->designer_name = $request->designer_name;
            $order->requisition_number = $request->requisition_number;
            $order->design_instraction = $request->design_instraction;
            $order->mearchandising_note = $request->mearchandising_note;
            $order->note = $request->note;
            $order->variation_ratio = json_encode($request->variation_ratio);
            $order->variation_details = json_encode($request->variation_details);

            // Handle image upload
            $path = 'Uploads/' . date('y') . '/' . date('m') . '/';
            if (!file_exists($path)) {
                mkdir(public_path($path), 0777, true);
            }
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path($path), $imageName);
                $order->image = $path . $imageName;
            }


            $order->save();
            $order->orderDetails()->delete();
            $order->fabrics()->delete();
            $order->jobs()->delete();
            $order->trim()->delete();

            $orderDetailsIds = [];
            $orderDetailsBySize = [];

            // Save OrderDetails
            if ($request->has('pro_code') && is_array($request->pro_code)) {
                foreach ($request->pro_code as $key => $style) {
                    $size = $request->size[$key] ?? null;
                    $orderDetail = OrderDetails::create([
                        'order_id' => $order->id,
                        'style' => $style,
                        'color' => $size,
                        'item' => $request->item_desc[$key] ?? null,
                        'shipment_date' => $request->delevery_date,
                        'qty' => $request->qty[$key],
                        'unit_price' => $request->unit_price[$key],
                        'total_price' => $request->total_price[$key] ?? ($request->qty[$key] * $request->unit_price[$key]),
                    ]);
                    $orderDetailsIds[] = $orderDetail->id;

                    // Handle multiple same size entries
                    if ($size) {
                        $orderDetailsBySize[$size][] = $orderDetail->id;
                    }
                }
            }

            if ($request->has('fabric') && is_array($request->fabric)) {
                $globalSizeList = $request->size ?? []; // Overall size list
                $globalSizeCount = count($globalSizeList);
                $globalSizeIndex = 0;

                foreach ($request->fabric as $fabricData) {
                    if (!empty($fabricData['fabric_for']) && !empty($fabricData['fabric_name'])) {
                        $fabric = new Fabrics();
                        $fabric->name = $fabricData['fabric_name'];
                        $fabric->fabric_for = $fabricData['fabric_for'];
                        $fabric->order_id = $order->id;
                        $fabric->save();

                        if (!empty($fabricData['sizes']) && is_array($fabricData['sizes'])) {
                            foreach ($fabricData['sizes'] as $sizeData) {
                                if (isset($sizeData['consumption']) && is_numeric($sizeData['consumption'])) {
                                    $currentSize = $sizeData['size'] ?? ($globalSizeList[$globalSizeIndex % $globalSizeCount] ?? null);

                                    if ($currentSize !== null) {
                                        $matchingOrderDetailIds = $orderDetailsBySize[$currentSize] ?? [];
                                        foreach ($matchingOrderDetailIds as $orderDetailId) {
                                            FabricSize::create([
                                                'size' => $currentSize,
                                                'consumption' => $sizeData['consumption'],
                                                'fabric_id' => $fabric->id,
                                                'order_id' => $order->id,
                                                'order_detail_id' => $orderDetailId,
                                            ]);
                                        }
                                        $globalSizeIndex++;
                                    }
                                }
                            }
                        }
                    }
                }
            }

            if ($request->has('job') && is_array($request->job)) {
                $globalSizeList = $request->size ?? [];
                $globalSizeCount = count($globalSizeList);
                $globalSizeIndex = 0;

                foreach ($request->job as $jobData) {
                    if (!empty($jobData['job_for']) && !empty($jobData['job_name'])) {
                        $job = new Job();
                        $job->name = $jobData['job_name'];
                        $job->job_for = $jobData['job_for'];
                        $job->order_id = $order->id;
                        $job->save();

                        if (!empty($jobData['sizes']) && is_array($jobData['sizes'])) {
                            foreach ($jobData['sizes'] as $sizeData) {
                                if (isset($sizeData['consumption']) && is_numeric($sizeData['consumption'])) {
                                    $currentSize = $sizeData['size'] ?? ($globalSizeList[$globalSizeIndex % $globalSizeCount] ?? null);

                                    if ($currentSize !== null) {
                                        $matchingOrderDetailIds = $orderDetailsBySize[$currentSize] ?? [];
                                        foreach ($matchingOrderDetailIds as $orderDetailId) {
                                            Job_size::create([
                                                'size' => $currentSize,
                                                'consumption' => $sizeData['consumption'],
                                                'job_id' => $job->id,
                                                'order_id' => $order->id,
                                                'order_detail_id' => $orderDetailId,
                                            ]);
                                        }
                                        $globalSizeIndex++;
                                    }
                                }
                            }
                        }
                    }
                }
            }

            if ($request->has('trim') && is_array($request->trim)) {
                $globalSizeList = $request->size ?? [];
                $globalSizeCount = count($globalSizeList);
                $globalSizeIndex = 0;

                foreach ($request->trim as $trimData) {
                    if (!empty($trimData['trim_name']) && !empty($trimData['trim_details'])) {
                        $trim = new Trim();
                        $trim->name = $trimData['trim_name'];
                        $trim->trim_details = $trimData['trim_details'];
                        $trim->order_id = $order->id;
                        $trim->save();

                        if (!empty($trimData['sizes']) && is_array($trimData['sizes'])) {
                            foreach ($trimData['sizes'] as $sizeData) {
                                if (isset($sizeData['consumption']) && is_numeric($sizeData['consumption'])) {
                                    $currentSize = $sizeData['size'] ?? ($globalSizeList[$globalSizeIndex % $globalSizeCount] ?? null);

                                    if ($currentSize !== null) {
                                        $matchingOrderDetailIds = $orderDetailsBySize[$currentSize] ?? [];
                                        foreach ($matchingOrderDetailIds as $orderDetailId) {
                                            TrimSize::create([
                                                'size' => $currentSize,
                                                'consumption' => $sizeData['consumption'],
                                                'trim_id' => $trim->id,
                                                'order_id' => $order->id,
                                                'order_detail_id' => $orderDetailId,
                                            ]);
                                        }
                                        $globalSizeIndex++;
                                    }
                                }
                            }
                        }
                    }
                }
            }
            // Handle Income and Party Updates
            $totalPriceSum = $order->orderDetails->sum('total_price');
            $order->load('orderDetails');
            $party = $order->party;
            if (auth()->user()->role == 'superadmin' || auth()->user()->role == 'admin') {
                $order->update(['status' => 2]);

                if ($party !== null) {
                    Income::updateOrCreate(
                        ['category_name' => $order_no],
                        [
                            'party_id' => $party->id,
                            'category_name' => $order->order_no,
                            'total_bill' => $totalPriceSum,
                            'total_due' => $totalPriceSum,
                        ]
                    );


                    $party->update([
                        'total_bill' => $party->total_bill + $totalPriceSum,
                        'due_amount' => $party->due_amount + $totalPriceSum,
                    ]);
                }

                createIncomeInvoice($order, $party, $income ?? null);
            }

            createHistory($order->load('orderDetails')); // Order history
            sendNotification($order->id, route('orders.index'), __('New order has been created.'));
            DB::commit();

            return response()->json([

                'redirect' => route('orders.index')
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'message' => __('Something went wrong: ') . $e->getMessage(),
            ], 400);
        }
    }




    public function status(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|integer',
            'reason' => 'required_if:status,0|max:1000'
        ]);

        DB::beginTransaction();
        try {
            $order = Order::findOrFail($id);
            $order->load('orderDetails');
            $party = $order->party;
            $totalPriceSum = $order->orderDetails->sum('total_price');

            if ($request->status == 2) {
                if ($party !== null) {
                    $income = Income::create([
                        'party_id' => $party->id,
                        'category_name' => $order->order_no,
                        'total_bill' => $totalPriceSum,
                        'total_due' => $totalPriceSum,
                    ]);

                    $party->update([
                        'total_bill' => $party->total_bill + $totalPriceSum,
                        'due_amount' => $party->due_amount + $totalPriceSum,
                    ]);
                }

                createIncomeInvoice($order, $party, $income ?? null);
            }

            $order->update([
                'status' => $request->status == 2 ? $request->status : 0,
                'meta' => $order->meta + [
                    'reason' => $request->reason
                ],
            ]);

            DB::commit();

            return response()->json([
                'message'   => __('Order status updated successfully'),
                'redirect'  => route('orders.index')
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(__('Something was wrong.'), 400);
        }
    }

    public function destroy(Order $order)
    {
        // DB::beginTransaction();
        try {
            $permission = check_visibility($order->created_at, 'orders', $order->user_id);
            if (!$permission) {
                return response()->json(__('You don\'t have permission.'), 403);
            }

            if (!empty($order->image) && file_exists(public_path($order->image))) {
                unlink(public_path($order->image));
            }

            $order->load('orderDetails');
            $party = $order->party;
            $totalPriceSum = $order->orderDetails->sum('total_price');

            if ($order->status == 2) {
                Income::where('category_name', $order->order_no)->first()->delete();
                $party->update([
                    'total_bill' => $party->total_bill - $totalPriceSum,
                    'due_amount' => $party->due_amount - $totalPriceSum,
                ]);
            }

            $order->orderDetails()->delete();
            $order->measurements()->delete();
            $order->fabrics()->delete();
            $order->jobs()->delete();
            $order->trim()->delete ();
            $order->budgets()->delete ();
            $order->delete();

            // DB::commit();

            return response()->json([
                'message'   => __('Order deleted successfully'),
                'redirect'  => route('orders.index')
            ]);
        } catch (\Exception $e) {
            // DB::rollback();
            return response()->json(__('Something was wrong.'), 400);
        }
    }

    public function orderDetails($id)
    {
        $order_details = OrderDetails::where('order_id', $id)->get();
        return view('pages.order.summery.order-details', compact('order_details'));
    }

    public function orderHistory($id)
    {
        $histories = History::where(['table' => 'orders', 'row_id' => $id])->get();
        return view('pages.order.summery.changed-history.index', compact('histories'));
    }

    public function orderHistoryPrint($id)
    {
        $history = History::findOrFail($id);
        return view('pages.order.summery.changed-history.print', compact('history'));
    }

    public function historyFilter(Request $request)
    {
        $histories = History::where(['table' => 'orders', 'row_id' => $request->id])
            ->when($request->to_date, function ($q) {
                $q->whereDate('created_at', '<=', request('to_date'));
            })
            ->get();
        return response()->json([
            'data' => view('pages.order.summery.changed-history.datas', compact('histories'))->render()
        ]);
    }

    public function orderDetailsUpdate($id)
    {
        dd('hi');
    }


}
