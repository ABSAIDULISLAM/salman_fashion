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
use App\Models\Fabrics;
use App\Models\Income;
use App\Models\Job;
use App\Models\MarketingPurchase;
use App\Models\MarketingPurchaseDetails;
use App\Models\Party;
use App\Models\Trim;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MaanMarketerController extends Controller
{
    use HasUploader;

    public function __construct()
    {
        $this->middleware('permission:marketing-read')->only('index');
        $this->middleware('permission:marketing-create')->only(['create', 'store']);
        $this->middleware('permission:marketing-update')->only(['edit', 'update']);
        $this->middleware('permission:marketing-delete')->only('destroy');
    }
    public function index()
    {
        if (auth()->user()->role == 'superadmin') {
            $budget = BudgetCost::with('order')
                ->whereHas('order', function ($q) {
                    $q->whereStatus(2);
                })
                ->get();
        } else {
            $budget = BudgetCost::with('order')
                ->whereHas('order', function ($q) {
                    $q->whereStatus(2); // ✅ still check for status
                })
                ->whereJsonContains('assigned_user', (string) auth()->id()) // ✅ match string IDs
                ->get();
        }
        // return $budget;

        $orders = $budget->pluck('order');
        $suppliers = Party::where('type','supplier')->get();

        $marketingPurchases = MarketingPurchase::when(!auth()->user()->can('budgets-list'), function ($query) {
                $query->where('created_by', auth()->id());
            })->latest()->get();

        return view('pages.marketing.index', compact('orders','suppliers','marketingPurchases'));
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

    public function getOrderMarketerPurchase(Request $request)
    {
        $desnNumber = Order::where('id', $request->order_id)->value('design_number');
        $budget = BudgetCost::with('details')->where('order_id', $request->order_id)->first();

        $items = [];

        if ($budget && $budget->details) {
            foreach ($budget->details as $detail) {
                if ($detail->fab_id) {
                    $items[] = [
                        'id' => $detail->fab_id,
                        'name' => Fabrics::find($detail->fab_id)->name,
                    ];
                }
                if ($detail->job_id) {
                    $items[] = [
                        'id' => $detail->job_id,
                        'name' => Job::find($detail->job_id)->name,
                    ];
                }
                if ($detail->trim_id) {
                    $items[] = [
                        'id' => $detail->trim_id,
                        'name' => Trim::find($detail->trim_id)->trim_details,
                    ];
                }
            }
        }

        return response()->json([
            'order' => $budget,
            'items' => $items,
            'desnNumber' => $desnNumber,
        ]);
    }

    public function marketerPurchaseItems(Request $request)
    {
        $data = BudgetDetailsCost::where('order_id', $request->order_id)
            ->where(function ($query) use ($request) {
                $query->where('fab_id', $request->id)
                    ->orWhere('job_id', $request->id)
                    ->orWhere('trim_id', $request->id);
            })
            ->first();

        $demand = 0;

        if ($data) {
            if ($data->fab_id == $request->id) {
                $demand = $data->fab_size_demand;
            } elseif ($data->job_id == $request->id) {
                $demand = $data->job_size_demand;
            } elseif ($data->trim_id == $request->id) {
                $demand = $data->trim_size_demand;
            }
        }

        return response()->json([
            'demand' => $demand ?? 0,
            'data' => $data,
        ]);
    }

    public function store(Request $request)
    {
        // $request->validate([
        //     'data.*.order_no' => 'required',
        //     'data.*.design_number' => 'required',
        //     'data.*.item_id' => 'required',
        //     'data.*.demand' => 'required',
        //     'data.*.qty' => 'required',
        //     'data.*.rate' => 'required',
        //     'data.*.discount' => 'required',
        //     'data.*.total' => 'required',
        //     'data.*.supplier_id' => 'required',
        // ]);


        $maxInvoice = MarketingPurchase::max('invoice_no') ?? mt_rand(10, 99) ;
        $invoice_no = str_pad(($maxInvoice + 1), 4, '0', STR_PAD_LEFT);
        $marketerPurchase = new MarketingPurchase();
        $marketerPurchase->invoice_no = $invoice_no;
        $marketerPurchase->created_by = auth()->id();
        $marketerPurchase->save();

        $allData = $request->input('data');
        foreach ($allData as $row) {
            $purchase = new MarketingPurchaseDetails();
            $purchase->marketing_purchase_id = $marketerPurchase->id;
            $purchase->order_id = $row['order_no'];
            $purchase->design_number = $row['design_number'];
            $purchase->item_id = $row['item_id'];
            $purchase->demand = $row['demand'];
            $purchase->qty = $row['qty'];
            $purchase->rate = $row['rate'];
            $purchase->discount = $row['discount'];
            $purchase->total = $row['total'];
            $purchase->supplier_id = $row['supplier_id'];
            $purchase->created_by = auth()->id();
            $purchase->c_note = $row['c_note'];
            $purchase->c_amount = $row['c_amount'];

            $purchase->save();

            $supplier = Party::where('type', 'supplier')->where('id', $row['supplier_id'])->first();
            $supplier->total_bill +=$row['total'];
            $supplier->due_amount +=$row['total'];
            $supplier->save();

            Expense::create([
                'party_id'     => $row['supplier_id'] ?? 0,
                'category_name'=> $purchase->id ?? $row['supplier_id'],
                'total_bill'   => $row['total'] ?? 0,
                'total_due'    => $row['total'] ?? 0,
            ]);
            // createIncomeInvoice($target, $fabric['supplier_id'], $target ?? null);
        }
        // if(!empty($request->expense)){
        //     foreach ($request->expense as $ex) {
        //         BudgetTargetExpense::create([
        //             'budget_targeter_id' => $marketerPurchase->id,
        //             'note' => $ex['expense_note'],
        //             'amount' => $ex['expense_amount'],
        //         ]);
        //     }
        // }
        return redirect()->route('marketing.index')->with('success', 'Added successfully!');
    }

    public function edit($id, $orderId)
    {
        $orders = Order::whereStatus(2)->latest()->get();

        $budget = BudgetCost::with('order')->findOrFail($id);
        return view('pages.budget.partial.edit', compact('orders', 'budget'));
    }

    public function update(Request $request)
    {
        return $request->all();

    }

    public function show($id)
    {
        // $order = MarketingPurchase::with(['user','budgetmarketerexpense'])->findOrFail($id);
        $data = MarketingPurchase::with(['details'])->findOrFail($id);
        return view('pages.marketing.print', compact('data'));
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

    public function MerketerSubmit($id, $status)
    {
        // return $id;
        $budget = MarketingPurchase::findOrFail($id);
        $budget->status = $status;
        $budget->save();
        return redirect()->route('marketing.index')->with('success', 'Submitted successfully!');
    }



}
