<?php

namespace App\Http\Controllers;

use App\Helpers\HasUploader;
use App\Models\Costbudget;
use App\Models\Order;
use App\Models\OrderDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\BudgetCost;
use App\Models\BudgetDetailsCost;
use App\Models\BudgetMerketerTarget;
use App\Models\BudgetMerketerTargetDetails;
use App\Models\BudgetTargetExpense;
use App\Models\Expense;
use App\Models\Income;
use App\Models\Party;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MaanCostingBudgetController extends Controller
{
    use HasUploader;

    public function __construct()
    {
        $this->middleware('permission:budgets-create')->only('create', 'store');
        $this->middleware('permission:budgets-read')->only('index', 'show');
        $this->middleware('permission:budgets-update')->only('edit', 'update');
        $this->middleware('permission:budgets-delete')->only('destroy');
    }

    // public function index()
    // {
    //     $orders = Order::whereStatus(2)->latest()->get();
    //     $budgets = BudgetCost::with('order', 'order.merchandiser', 'order.party', 'user')
    //         ->when(!auth()->user()->can('budgets-list'), function ($query) {
    //             $query->where('user_id', auth()->id())
    //                 ->orWhere('assigned_user', auth()->id());
    //         })
    //         ->latest()
    //         ->paginate(50);
    //     $users = User::latest()->get();
    //     return view('pages.budget.index', compact('budgets', 'orders', 'users'));
    // }
    public function index()
    {
        $orders = Order::whereStatus(2)->latest()->get();

        $budgets = BudgetCost::with('order', 'order.merchandiser', 'order.party', 'user')
            ->when(!auth()->user()->can('budgets-list'), function ($query) {
                $query->where('user_id', auth()->id())
                    ->orWhereJsonContains('assigned_user', auth()->id()); // 👈 updated for JSON
            })
            ->latest()
            ->paginate(50);

        $users = User::latest()->get();

        return view('pages.budget.index', compact('budgets', 'orders', 'users'));
    }


    public function maanFilter(Request $request)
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


    public function store(Request $request)
    {
        // return $request->all();
        $request->validate([
            'order_id' => 'required|unique:budget_costs,order_id',
        ]);
        // Start a transaction to ensure data consistency
        DB::beginTransaction();
        try {


            // Store data in budget_costs table
            $budgetCost = BudgetCost::create([
                'order_id' => $request->order_id,
                'order_quantity' => $request->qty,
                'avg_regular_price' => $request->avg_price,
                'lc' => $request->lc,
                'total_fab_quantity' => $request->qty,
                'total_fab_consumption' => $request->fabric_total_consumption,
                'total_fab_demand' => $request->total_fabric_demand,
                'total_job_quantity' => $request->qty,
                'total_job_consumption' => $request->job_total_consumption,
                'total_job_demand' => $request->total_job_demand,
                'total_trim_quantity' => $request->qty,
                'total_trim_consumption' => $request->trim_total_consumption,
                'total_trim_demand' => $request->total_trim_demand,
                'party_id' => $request->party_id,
                'user_id' => auth()->id(),
                'status' => auth()->user()->role == 'superadmin' ? 'approved' : 'pending',
            ]);

            // Store fabric details
            if ($request->has('fabrics') && is_array($request->fabrics)) {
                foreach ($request->fabrics as $fabric) {
                    BudgetDetailsCost::create([
                        'order_id' => $request->order_id,
                        'budget_cost_id' => $budgetCost->id,
                        'fab_id' => $fabric['fabric_id'],
                        'fab_size_consumtion' => $fabric['total_consumption'] ?? 0,
                        'fab_size_demand' => $fabric['demand'] ?? 0,
                        'total_sfab_consumption' => $fabric['total_consumption'] ?? 0,
                        'fab_quantity' => $request->qty,
                    ]);
                }
            }
            // Store job details
            if ($request->has('jobs') && is_array($request->jobs)) {
                foreach ($request->jobs as $job) {
                    BudgetDetailsCost::create([
                        'order_id' => $request->order_id,
                        'budget_cost_id' => $budgetCost->id,
                        'job_id' => $job['job_id'],
                        'job_size_consumtion' => $job['total_consumption'] ?? 0,
                        'job_size_demand' => $job['demand'] ?? 0,
                        'total_sjob_consumption' => $job['total_consumption'] ?? 0,
                        'job_quantity' => $request->qty,
                    ]);
                }
            }

            // Store trim details
            if ($request->has('trim') && is_array($request->trim)) {
                foreach ($request->trim as $trim) {
                    BudgetDetailsCost::create([
                        'order_id' => $request->order_id,
                        'budget_cost_id' => $budgetCost->id,
                        'trim_id' => $trim['trim_id'],
                        'trim_size_consumtion' => $trim['total_consumption'] ?? 0,
                        'trim_size_demand' => $trim['demand'] ?? 0,
                        'total_strim_consumption' => $trim['total_consumption'] ?? 0,
                        'trim_quantity' => $request->qty,
                    ]);
                }
            }

            // Commit the transaction
            DB::commit();

            return redirect()->route('budgets.index')->with('success', 'Added successfully!');
        } catch (\Exception $e) {
            // Rollback the transaction on error
            DB::rollBack();
            return response()->json(['error' => 'Failed to save budget costs: ' . $e->getMessage()], 500);
        }
    }

    public function edit($id, $orderId)
    {
        $orders = Order::whereStatus(2)->latest()->get();

        $budget = BudgetCost::with('order')->findOrFail($id);
        return view('pages.budget.partial.edit', compact('orders', 'budget'));
    }

    public function update(Request $request)
    {
        // return $request->all();
        $request->validate([
            'order_id' => 'required|unique:budget_costs,order_id',
        ]);
        DB::beginTransaction();
        try {

            $budgetCost = BudgetCost::findOrFail($request->id);

            // Store data in budget_costs table
            $budgetCost->update([
                // 'order_id' => $request->order_id,
                // 'order_quantity' => $request->qty,
                // 'avg_regular_price' => $request->avg_price,
                // 'lc' => $request->lc,
                // 'total_fab_quantity' => $request->qty,
                // 'total_fab_consumption' => $request->fabric_total_consumption,
                'total_fab_demand' => $request->total_fabric_demand,
                // 'total_job_quantity' => $request->qty,
                // 'total_job_consumption' => $request->job_total_consumption,
                'total_job_demand' => $request->total_job_demand,
                // 'total_trim_quantity' => $request->qty,
                // 'total_trim_consumption' => $request->trim_total_consumption,
                'total_trim_demand' => $request->total_trim_demand,
                // 'party_id' => $request->party_id,
                'user_id' => auth()->id(),
                // 'status' => auth()->user()->role == 'superadmin' ? 'approved' : 'pending',
            ]);

            $budgetCost->details()->delete();

            // Store fabric details
            if ($request->has('fabrics') && is_array($request->fabrics)) {
                foreach ($request->fabrics as $fabric) {
                    BudgetDetailsCost::create([
                        'order_id' => $request->order_id,
                        'budget_cost_id' => $budgetCost->id,
                        'fab_id' => $fabric['fabric_id'],
                        'fab_size_consumtion' => $fabric['total_consumption'] ?? 0,
                        'fab_size_demand' => $fabric['demand'] ?? 0,
                        'total_sfab_consumption' => $fabric['total_consumption'] ?? 0,
                        'fab_quantity' => $request->qty,
                    ]);
                }
            }
            // Store job details
            if ($request->has('jobs') && is_array($request->jobs)) {
                foreach ($request->jobs as $job) {
                    BudgetDetailsCost::create([
                        'order_id' => $request->order_id,
                        'budget_cost_id' => $budgetCost->id,
                        'job_id' => $job['job_id'],
                        'job_size_consumtion' => $job['total_consumption'] ?? 0,
                        'job_size_demand' => $job['demand'] ?? 0,
                        'total_sjob_consumption' => $job['total_consumption'] ?? 0,
                        'job_quantity' => $request->qty,
                    ]);
                }
            }

            // Store trim details
            if ($request->has('trim') && is_array($request->trim)) {
                foreach ($request->trim as $trim) {
                    BudgetDetailsCost::create([
                        'order_id' => $request->order_id,
                        'budget_cost_id' => $budgetCost->id,
                        'trim_id' => $trim['trim_id'],
                        'trim_size_consumtion' => $trim['total_consumption'] ?? 0,
                        'trim_size_demand' => $trim['demand'] ?? 0,
                        'total_strim_consumption' => $trim['total_consumption'] ?? 0,
                        'trim_quantity' => $request->qty,
                    ]);
                }
            }

            // Commit the transaction
            DB::commit();

            return redirect()->route('budgets.index')->with('success', 'Budget updated successfully!');
        } catch (\Exception $e) {
            // Rollback the transaction on error
            DB::rollBack();
            return response()->json(['error' => 'Failed to save budget costs: ' . $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        $budget = BudgetCost::findOrFail($id);
        $permission = check_visibility($budget->created_at, 'budgets', $budget->user_id);
        if (!$permission) {
            return response()->json(__('You don\'t have permission.'), 403);
        }

        // if (file_exists($budget->image)) {
        //     Storage::delete($budget->image);
        // }
        $budget->delete();
        return response()->json([
            'message'   => __('Budget deleted successfully'),
            'redirect'  => route('budgets.index')
        ]);
    }

    public function maanOrder(Request $request)
    {
        // Fetch the order with related data
        $order = Order::with([
            'party:id,name,type',
            'fabrics' => function ($query) {
                $query->with([
                    'fabric_size' => function ($q) {
                        $q->with('orderDetails'); // Load orderDetails for fabric_size
                    },
                    'orderDetails' // Load orderDetails for fabrics
                ]);
            },
            'jobs' => function ($query) {
                $query->with([
                    'job_size' => function ($q) {
                        $q->with('orderDetails'); // Load orderDetails for job_size
                    },
                    'orderDetails' // Load orderDetails for jobs
                ]);
            },
            'trim' => function ($query) {
                $query->with([
                    'trim_size' => function ($q) {
                        $q->with('orderDetails'); // Load orderDetails for trim_size
                    },
                    'orderDetails' // Load orderDetails for trim
                ]);
            },
            'orderDetails' // Top-level orderDetails
        ])->findOrFail($request->order_id);

        // Debugging: Log the order to verify relationships
        // \Log::info($order->toArray());

        $details = $order->orderDetails;

        // Initialize arrays for item quantities, sizes, and data
        $item_qty = [];
        $size_from_label = [];
        $fabrics_data = [];
        $jobs_data = [];
        $trims_data = [];
        $consumption_totals = [
            'fabric' => [],
            'job' => [],
            'trim' => [],
        ];

        // Collect quantities and sizes from orderDetails
        foreach ($details as $detail) {
            $item_qty[] = $detail->qty;
            $size_from_label[] = $detail->color; // Use 'color' as size
        }

        // Prepare fabric data with full details
        foreach ($order->fabrics as $fabric) {
            $fabric_sizes = [];
            foreach ($fabric->fabric_size as $fabricSize) {
                $fabric_sizes[] = [
                    'id' => $fabricSize->id, // Include size ID
                    'size' => $fabricSize->size,
                    'consumption' => $fabricSize->consumption,
                    'fabric_id' => $fabricSize->fabric_id,
                    'order_details' => $fabricSize->orderDetails ? [
                        'id' => $fabricSize->orderDetails->id, // Include order_details ID
                        'style' => $fabricSize->orderDetails->style,
                        'size' => $fabricSize->orderDetails->color,
                        // Use 'color' as size
                        'qty' => $fabricSize->orderDetails->qty,
                        'unit_price' => $fabricSize->orderDetails->unit_price,
                        'total_price' => $fabricSize->orderDetails->total_price,
                        // Add other order_details fields if needed
                        'created_at' => $fabricSize->orderDetails->created_at,
                        'updated_at' => $fabricSize->orderDetails->updated_at,
                    ] : null,
                    // Add other fabric_size fields if needed
                    'created_at' => $fabricSize->created_at,
                    'updated_at' => $fabricSize->updated_at,
                ];
            }
            $fabrics_data[] = [
                'id' => $fabric->id, // Include fabric ID
                'fabric_for' => $fabric->fabric_for,
                'fabric_name' => $fabric->name,
                'sizes' => $fabric_sizes,
                'order_details' => $fabric->orderDetails ? [
                    'id' => $fabric->orderDetails->id, // Include order_details ID
                    'style' => $fabric->orderDetails->style,
                    'size' => $fabric->orderDetails->color,
                    'qty' => $fabric->orderDetails->qty,
                    'unit_price' => $fabric->orderDetails->unit_price,
                    'total_price' => $fabric->orderDetails->total_price,
                    'created_at' => $fabric->orderDetails->created_at,
                    'updated_at' => $fabric->orderDetails->updated_at,
                ] : null,
                // Add other fabric fields if needed
                'created_at' => $fabric->created_at,
                'updated_at' => $fabric->updated_at,
            ];
        }

        // Prepare job data with full details
        foreach ($order->jobs as $job) {
            $job_sizes = [];
            foreach ($job->job_size as $jobSize) {
                $job_sizes[] = [
                    'id' => $jobSize->id, // Include size ID
                    'size' => $jobSize->size,
                    'job_id' => $jobSize->job_id,
                    'consumption' => $jobSize->consumption,
                    'order_details' => $jobSize->orderDetails ? [
                        'id' => $jobSize->orderDetails->id, // Include order_details ID
                        'style' => $jobSize->orderDetails->style,
                        'size' => $jobSize->orderDetails->color,
                        'qty' => $jobSize->orderDetails->qty,
                        'unit_price' => $jobSize->orderDetails->unit_price,
                        'total_price' => $jobSize->orderDetails->total_price,
                        'created_at' => $jobSize->orderDetails->created_at,
                        'updated_at' => $jobSize->orderDetails->updated_at,
                    ] : null,
                    'created_at' => $jobSize->created_at,
                    'updated_at' => $jobSize->updated_at,
                ];
            }
            $jobs_data[] = [
                'id' => $job->id, // Include job ID
                'job_for' => $job->job_for,
                'job_name' => $job->name,
                'sizes' => $job_sizes,
                'order_details' => $job->orderDetails ? [
                    'id' => $job->orderDetails->id,
                    'style' => $job->orderDetails->style,
                    'size' => $job->orderDetails->color,
                    'qty' => $job->orderDetails->qty,
                    'unit_price' => $job->orderDetails->unit_price,
                    'total_price' => $job->orderDetails->total_price,
                    'created_at' => $job->orderDetails->created_at,
                    'updated_at' => $job->orderDetails->updated_at,
                ] : null,
                'created_at' => $job->created_at,
                'updated_at' => $job->updated_at,
            ];
        }

        // Prepare trim data with full details
        foreach ($order->trim as $trim) {
            $trim_sizes = [];
            foreach ($trim->trim_size as $trimSize) {
                $trim_sizes[] = [
                    'id' => $trimSize->id, // Include size ID
                    'size' => $trimSize->size,
                    'trim_id' => $trimSize->trim_id,
                    'consumption' => $trimSize->consumption,
                    'order_details' => $trimSize->orderDetails ? [
                        'id' => $trimSize->orderDetails->id,
                        'style' => $trimSize->orderDetails->style,
                        'size' => $trimSize->orderDetails->color,
                        'qty' => $trimSize->orderDetails->qty,
                        'unit_price' => $trimSize->orderDetails->unit_price,
                        'total_price' => $trimSize->orderDetails->total_price,
                        'created_at' => $trimSize->orderDetails->created_at,
                        'updated_at' => $trimSize->orderDetails->updated_at,
                    ] : null,
                    'created_at' => $trimSize->created_at,
                    'updated_at' => $trimSize->updated_at,
                ];
            }
            $trims_data[] = [
                'id' => $trim->id, // Include trim ID
                'trim_name' => $trim->name,
                'trim_details' => $trim->trim_details,
                'sizes' => $trim_sizes,
                'order_details' => $trim->orderDetails ? [
                    'id' => $trim->orderDetails->id,
                    'style' => $trim->orderDetails->style,
                    'size' => $trim->orderDetails->color,
                    'qty' => $trim->orderDetails->qty,
                    'unit_price' => $trim->orderDetails->unit_price,
                    'total_price' => $trim->orderDetails->total_price,
                    'created_at' => $trim->orderDetails->created_at,
                    'updated_at' => $trim->orderDetails->updated_at,
                ] : null,
                'created_at' => $trim->created_at,
                'updated_at' => $trim->updated_at,
            ];
        }

        // Calculate total consumption for each size
        foreach ($details as $detail) {
            $size = $detail->color; // Use 'color' as size
            $qty = $detail->qty;

            // Initialize totals for this size
            if (!isset($consumption_totals['fabric'][$size])) {
                $consumption_totals['fabric'][$size] = 0;
                $consumption_totals['job'][$size] = 0;
                $consumption_totals['trim'][$size] = 0;
            }

            // Fabric consumption
            foreach ($order->fabrics as $fabric) {
                foreach ($fabric->fabric_size as $fabricSize) {
                    if ($fabricSize->size == $size) {
                        $consumption_totals['fabric'][$size] += $fabricSize->consumption * $qty;
                    }
                }
            }

            // Job consumption
            foreach ($order->jobs as $job) {
                foreach ($job->job_size as $jobSize) {
                    if ($jobSize->size == $size) {
                        $consumption_totals['job'][$size] += $jobSize->consumption * $qty;
                    }
                }
            }

            // Trim consumption
            foreach ($order->trim as $trim) {
                foreach ($trim->trim_size as $trimSize) {
                    if ($trimSize->size == $size) {
                        $consumption_totals['trim'][$size] += $trimSize->consumption * $qty;
                    }
                }
            }
        }

        return response()->json([
            'order' => $order,
            'details' => $details,
            'fabrics' => $fabrics_data,
            'jobs' => $jobs_data,
            'trims' => $trims_data,
            'item_qty' => $item_qty,
            'size_from_label' => $size_from_label,
            'consumption_totals' => $consumption_totals,
        ]);
    }
    public function status(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|integer',
            'reason' => 'nullable|string|min:4|max:1000'
        ]);
        if ($request->status != 2) {
            $request->validate([
                'reason' => 'required|string|min:4|max:1000'
            ]);
        }
        $budget = Costbudget::findOrFail($id);
        $budget->update([
            'status' => $request->status == 2 ? $request->status : 0,
            'meta' => [
                'reason' => $request->reason
            ],
        ]);
        return response()->json([
            'message'   => __('Budget status updated successfully'),
            'redirect'  => route('budgets.index')
        ]);
    }

    public function maanBudgetPrint($id)
    {
        $budget = BudgetCost::with('order')->findOrFail($id);
        return view('pages.budget.print', compact('budget'));
    }

    /** view data on modal */
    public function maanBudgetView($id)
    {
        $budget = Costbudget::findOrFail($id);
        return response()->json([
            'data'  => view('pages.budget.print', compact('budget'))->render()
        ]);
    }

    public function Budgetforjobandother(request $request)
    {
        try {
            $budget = Costbudget::findOrFail($request->id);
        } catch (\Exception $e) {
            return response()->json([
                'message' => __('Something went wrong'),
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getOrderDetails(Request $request)
    {
        $order = Order::with([
            'fabrics.fabric_size',
            'jobs.job_size',
            'trim.trim_size',
            'trim.accessory',
            'orderDetails',
        ])->find($request->order_id);

        if (!$order) {
            return response()->json(['html' => '<p class="text-danger">Order not found</p>']);
        }

        $html = view('pages.budget.partial.details', compact('order'))->render();

        return response()->json(['html' => $html]);
    }

    public function budgetAssignUser(Request $request)
    {
        $budget = BudgetCost::findOrFail($request->id);

        $budget->update([
            'assigned_user' => json_encode($request->user_id),
        ]);
        return redirect()->back()->with('success', 'User assigned successfully');
    }

    // marketer create their targeted budgets
    public function budgetTargetCreate($id)
    {
        $orders = Order::whereStatus(2)->latest()->get();
        $suppliers = Party::where('type', 'supplier')->get();
        $budget = BudgetCost::with('order')->findOrFail($id);

        return view('pages.budget.marketer_target.create', compact('orders', 'budget', 'suppliers'));
    }

    public function budgetTargetStore(Request $request)
    {
        // return $request->all();
        $request->validate([
            'order_id' => 'required|integer',
            'total_fabric_qty' => 'nullable|numeric',
            'total_job_qty' => 'nullable|numeric',
            'total_trim_qty' => 'nullable|numeric',
        ]);

        $target = new BudgetMerketerTarget();
        $target->budget_coast_id = $request->id;
        $target->order_id = $request->order_id;
        $target->user_id = auth()->id();
        $target->status = 'active';
        $target->total_fabric_demand = $request->total_fabric_demand;
        $target->total_fabric_qty = $request->total_fabric_qty;
        $target->total_fabric_price = $request->total_fabric_price;
        $target->total_fabric_discount = $request->total_fabric_discount;
        $target->total_fabric_total = $request->total_fabric_total;

        $target->total_job_demand = $request->total_job_demand;
        $target->total_job_qty = $request->total_job_qty;
        $target->total_job_price = $request->total_job_price;
        $target->total_job_discount = $request->total_job_discount;
        $target->total_job_total = $request->total_job_total;

        $target->total_trim_demand = $request->total_trim_demand;
        $target->total_trim_qty = $request->total_trim_qty;
        $target->total_trim_price = $request->total_trim_price;
        $target->total_trim_discount = $request->total_trim_discount;
        $target->total_trim_total = $request->total_trim_total;
        $target->save();
        // for Store expense
        if(!empty($request->expense)){
            foreach ($request->expense as $ex) {
                BudgetTargetExpense::create([
                    'budget_targeter_id' => $target->id,
                    'note' => $ex['expense_note'],
                    'amount' => $ex['expense_amount'],
                ]);
            }
        }
        // Store fabric details
        foreach ($request->fabrics as $fabric) {
            BudgetMerketerTargetDetails::create([
                'budget_merketer_targets_id' => $target->id,
                'order_id' => $request->order_id,
                'fabric_supplier_id' => $fabric['supplier_id'],
                'fabric_id' => $fabric['fabric_id'],
                'fabric_name' => $fabric['name'],
                'fabric_demand' => $fabric['demand'],
                'fabric_qty' => $fabric['qty'],
                'fabric_price' => $fabric['price'],
                'fabric_discount' => $fabric['discount'],
                'fabric_total' => $fabric['total'],
                'type' => 'fabric',
            ]);
            $supplier = Party::where('type', 'supplier')->where('id', $fabric['supplier_id'])->first();
            $supplier->total_bill +=$fabric['total'];
            $supplier->due_amount +=$fabric['total'];
            $supplier->save();

            // $existing = Expense::where('party_id', $fabric['supplier_id'] ?? 0)->first();
            // if ($existing) {
            //     $existing->total_bill += $fabric['total'] ?? 0;
            //     $existing->total_due  += $fabric['total'] ?? 0;
            //     $existing->save();
            // } else {
            //     Expense::create([
            //         'party_id'     => $fabric['supplier_id'] ?? 0,
            //         'category_name'=> $request->order_no ?? $fabric['supplier_id'],
            //         'total_bill'   => $fabric['total'] ?? 0,
            //         'total_due'    => $fabric['total'] ?? 0,
            //     ]);
            // }
            Expense::create([
                    'party_id'     => $fabric['supplier_id'] ?? 0,
                    'category_name'=> $target->id ?? $fabric['supplier_id'],
                    'total_bill'   => $fabric['total'] ?? 0,
                    'total_due'    => $fabric['total'] ?? 0,
                ]);
            // createIncomeInvoice($target, $fabric['supplier_id'], $target ?? null);
        }

        // Store job details
        foreach ($request->jobs as $job) {
            BudgetMerketerTargetDetails::create([
                'budget_merketer_targets_id' => $target->id,
                'order_id' => $request->order_id,
                'job_supplier_id' => $job['supplier_id'],
                'job_id' => $job['job_id'],
                'job_name' => $fabric['name'],
                'job_demand' => $job['demand'],
                'job_qty' => $job['qty'],
                'job_price' => $job['price'],
                'job_discount' => $job['discount'],
                'job_total' => $job['total'],
                'type' => 'job',
            ]);
            $supplier = Party::where('type', 'supplier')->where('id', $job['supplier_id'])->first();
            $supplier->total_bill +=$job['total'];
            $supplier->due_amount +=$job['total'];
            $supplier->save();

            Expense::create([
                'party_id'     => $job['supplier_id'] ?? 0,
                'category_name'=> $request->order_no ?? $job['supplier_id'],
                'total_bill'   => $job['total'] ?? 0,
                'total_due'    => $job['total'] ?? 0,
            ]);
            // createIncomeInvoice($target, $job['supplier_id'], $target ?? null);
        }

        // Store trim details
        foreach ($request->trim as $trim) {
            BudgetMerketerTargetDetails::create([
                'budget_merketer_targets_id' => $target->id,
                'order_id' => $request->order_id,
                'trim_supplier_id' => $trim['supplier_id'],
                'trim_id' => $trim['trim_id'],
                'trim_name' => $fabric['name'],
                'trim_demand' => $trim['demand'],
                'trim_qty' => $trim['qty'],
                'trim_price' => $trim['price'],
                'trim_discount' => $trim['discount'],
                'trim_total' => $trim['total'],
                'type' => 'trim',
            ]);
            $supplier = Party::where('type', 'supplier')->where('id', $trim['supplier_id'])->first();
            $supplier->total_bill +=$trim['total'];
            $supplier->due_amount +=$trim['total'];
            $supplier->save();

            Expense::create([
                'party_id'     => $trim['supplier_id'] ?? 0,
                'category_name'=> $request->order_no ?? $trim['supplier_id'],
                'total_bill'   => $trim['total'] ?? 0,
                'total_due'    => $trim['total'] ?? 0,
            ]);
            // createIncomeInvoice($target, $trim['supplier_id'], $target ?? null);
        }
        // createIncomeInvoice($target, $fabric['supplier_id'], $target ?? null);
        return redirect()->route('budgets.marketer.target')->with('success', 'Item Stored successfully!');
    }

    public function budgetTargetEdit($id, $orderId)
    {
        $suppliers = Party::where('type', 'supplier')->get();
        $budget = BudgetMerketerTarget::with('order', 'order.merchandiser', 'order.party', 'user', 'budgetmarketertargetdetails','budgetmarketerexpense')->findOrFail($id);
        return view('pages.budget.marketer_target.edit', compact('budget', 'suppliers'));
    }

    public function budgetTargetUpdate(Request $request)
    {
        // return $request->all();
        $request->validate([
            'order_id' => 'required|integer',
            'total_fabric_qty' => 'nullable|numeric',
            'total_job_qty' => 'nullable|numeric',
            'total_trim_qty' => 'nullable|numeric',
        ]);

        $target = BudgetMerketerTarget::findOrFail($request->id);
        $target->budget_coast_id = $request->id;
        $target->order_id = $request->order_id;
        $target->user_id = auth()->id();
        $target->status = 'active';
        $target->total_fabric_demand = $request->total_fabric_demand;
        $target->total_fabric_qty = $request->total_fabric_qty;
        $target->total_fabric_price = $request->total_fabric_price;
        $target->total_fabric_discount = $request->total_fabric_discount;
        $target->total_fabric_total = $request->total_fabric_total;

        $target->total_job_demand = $request->total_job_demand;
        $target->total_job_qty = $request->total_job_qty;
        $target->total_job_price = $request->total_job_price;
        $target->total_job_discount = $request->total_job_discount;
        $target->total_job_total = $request->total_job_total;

        $target->total_trim_demand = $request->total_trim_demand;
        $target->total_trim_qty = $request->total_trim_qty;
        $target->total_trim_price = $request->total_trim_price;
        $target->total_trim_discount = $request->total_trim_discount;
        $target->total_trim_total = $request->total_trim_total;
        $target->save();

        $target->budgetmarketertargetdetails()->delete();
        $target->budgetmarketerexpense()->delete();

        if(!empty($request->expense)){
            foreach ($request->expense as $ex) {
                BudgetTargetExpense::create([
                    'budget_targeter_id' => $target->id,
                    'note' => $ex['expense_note'],
                    'amount' => $ex['expense_amount'],
                ]);
            }
        }

        // Store fabric details
        foreach ($request->fabrics as $fabric) {
            BudgetMerketerTargetDetails::create([
                'budget_merketer_targets_id' => $target->id,
                'order_id' => $request->order_id,
                'fabric_supplier_id' => $fabric['supplier_id'],
                'fabric_id' => $fabric['fabric_id'],
                'fabric_name' => $fabric['name'],
                'fabric_demand' => $fabric['demand'],
                'fabric_qty' => $fabric['qty'],
                'fabric_price' => $fabric['price'],
                'fabric_discount' => $fabric['discount'],
                'fabric_total' => $fabric['total'],
                'type' => 'fabric',
            ]);
            $supplier = Party::where('type', 'supplier')->where('id', $fabric['supplier_id'])->first();
            $supplier->total_bill +=$fabric['total'];
            $supplier->due_amount +=$fabric['total'];
            $supplier->save();

            Expense::create([
                'party_id'     => $fabric['supplier_id'] ?? 0,
                'category_name'=> $request->order_no ?? $fabric['supplier_id'],
                'total_bill'   => $fabric['total'] ?? 0,
                'total_due'    => $fabric['total'] ?? 0,
            ]);
            // createIncomeInvoice($target, $fabric['supplier_id'], $target ?? null);
        }

        // Store job details
        foreach ($request->jobs as $job) {
            BudgetMerketerTargetDetails::create([
                'budget_merketer_targets_id' => $target->id,
                'order_id' => $request->order_id,
                'job_supplier_id' => $job['supplier_id'],
                'job_id' => $job['job_id'],
                'job_name' => $fabric['name'],
                'job_demand' => $job['demand'],
                'job_qty' => $job['qty'],
                'job_price' => $job['price'],
                'job_discount' => $job['discount'],
                'job_total' => $job['total'],
                'type' => 'job',
            ]);
            $supplier = Party::where('type', 'supplier')->where('id', $job['supplier_id'])->first();
            $supplier->total_bill +=$job['total'];
            $supplier->due_amount +=$job['total'];
            $supplier->save();

            Expense::create([
                'party_id'     => $job['supplier_id'] ?? 0,
                'category_name'=> $request->order_no ?? $job['supplier_id'],
                'total_bill'   => $job['total'] ?? 0,
                'total_due'    => $job['total'] ?? 0,
            ]);
            // createIncomeInvoice($target, $job['supplier_id'], $target ?? null);
        }

        // Store trim details
        foreach ($request->trims as $trim) {
            BudgetMerketerTargetDetails::create([
                'budget_merketer_targets_id' => $target->id,
                'order_id' => $request->order_id,
                'trim_supplier_id' => $trim['supplier_id'],
                'trim_id' => $trim['trim_id'],
                'trim_name' => $fabric['name'],
                'trim_demand' => $trim['demand'],
                'trim_qty' => $trim['qty'],
                'trim_price' => $trim['price'],
                'trim_discount' => $trim['discount'],
                'trim_total' => $trim['total'],
                'type' => 'trim',
            ]);
            $supplier = Party::where('type', 'supplier')->where('id', $trim['supplier_id'])->first();
            $supplier->total_bill +=$trim['total'];
            $supplier->due_amount +=$trim['total'];
            $supplier->save();

            Expense::create([
                'party_id'     => $trim['supplier_id'] ?? 0,
                'category_name'=> $request->order_no ?? $trim['supplier_id'],
                'total_bill'   => $trim['total'] ?? 0,
                'total_due'    => $trim['total'] ?? 0,
            ]);
            // createIncomeInvoice($target, $trim['supplier_id'], $target ?? null);
        }
        return redirect()->back()->with('success', 'Item Stored successfully!');
    }


    public function budgetTargetDelete($id)
    {
        $budget = BudgetMerketerTarget::findOrFail($id);
        $budget->budgetmarketertargetdetails()->delete();
        $budget->delete();
        return redirect()->back()->with('success', 'Item Deleted successfully!');
    }

    public function budgetTargetList()
    {
        $orders = Order::whereStatus(2)->latest()->get();
        $budgetsMarketer = BudgetMerketerTarget::with('order', 'order.merchandiser', 'order.party', 'user', 'budgetmarketertargetdetails')
            ->when(!auth()->user()->can('budgets-list'), function ($query) {
                $query->where('user_id', auth()->id());
                // ->orWhere('assigned_user', auth()->id());
            })
            ->latest()
            ->paginate(50);
        $users = User::latest()->get();
        return view('pages.budget.marketer_target.list', compact('budgetsMarketer', 'orders', 'users'));
    }

    public function budgetTargetView($id)
    {
        $budget = BudgetMerketerTarget::with('order', 'order.merchandiser', 'order.party', 'user', 'budgetmarketertargetdetails')
            ->when(!auth()->user()->can('budgets-list'), function ($query) {
                $query->where('user_id', auth()->id());
                // ->orWhere('assigned_user', auth()->id());
            })->findOrFail($id);
        return view('pages.budget.marketer_target.view', compact('budget'));
    }
}
