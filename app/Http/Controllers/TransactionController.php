<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /**
     * Farmer transaction list.
     */





public function index(Request $request): View
{
    $user = auth()->user();

    // Filter inputs
    $filters = $request->validate([
        'search' => ['nullable', 'string', 'max:255'],
        'type' => ['nullable', 'in:income,expense'],
        'date_from' => ['nullable', 'date'],
        'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
    ]);

    // Summary totals - all records
    $totalIncome = $user->transactions()
        ->where('transaction_type', 'income')
        ->sum('amount');

    $totalExpense = $user->transactions()
        ->where('transaction_type', 'expense')
        ->sum('amount');

    // Crop activity expenses
    $activityExpense = \App\Models\CropActivityCost::query()
        ->whereHas('cropActivity.crop.farm', function ($farmQuery) use ($user) {
            $farmQuery->where('user_id', $user->id);
        })
        ->sum('amount');

    $totalExpense += $activityExpense;
    $balance = $totalIncome - $totalExpense;

    // Transaction list
    $query = $user->transactions()
        ->with(['farm', 'crop.cropType']);

    // Search by title or category
    if (!empty($filters['search'])) {
        $search = $filters['search'];

        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhere('category', 'like', "%{$search}%");
        });
    }

    // Filter by transaction type
    if (!empty($filters['type'])) {
        $query->where('transaction_type', $filters['type']);
    }

    // Filter by start date
    if (!empty($filters['date_from'])) {
        $query->whereDate('transaction_date', '>=', $filters['date_from']);
    }

    // Filter by end date
    if (!empty($filters['date_to'])) {
        $query->whereDate('transaction_date', '<=', $filters['date_to']);
    }

    $transactions = $query
        ->orderByDesc('transaction_date')
        ->latest()
        ->paginate(15)
        ->withQueryString();

    $search = $filters['search'] ?? '';
    $type = $filters['type'] ?? '';
    $dateFrom = $filters['date_from'] ?? '';
    $dateTo = $filters['date_to'] ?? '';

    return view('pages.transactions.index', compact(
        'transactions',
        'totalIncome',
        'totalExpense',
        'activityExpense',
        'balance',
        'search',
        'type',
        'dateFrom',
        'dateTo'
    ));
}


    /**
     * Show create form.
     */
    public function create(): View
    {
        $farms = auth()->user()
            ->farms()
            ->with('crops.cropType')
            ->get();

        return view('pages.transactions.create', compact('farms'));
    }

    /**
     * Store transaction.
     */
    public function store(
        StoreTransactionRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        if (!empty($data['crop_id'])) {
            $crop = auth()->user()
                ->farms()
                ->whereKey($data['farm_id'] ?? null)
                ->first()
                    ?->crops()
                ->whereKey($data['crop_id'])
                ->first();

            if (!$crop) {
                return back()
                    ->withErrors(['crop_id' => 'ရွေးချယ်ထားသော သီးနှံသည် ခြံနှင့် မကိုက်ညီပါ။'])
                    ->withInput();
            }
        }

        $data['user_id'] = auth()->id();

        auth()->user()->transactions()->create($data);

        return redirect()
            ->route('farmer.transactions.index')
            ->with('success', 'စာရင်းသိမ်းဆည်းပြီးပါပြီ။');
    }

    /**
     * Show edit form.
     */
    public function edit(Transaction $transaction): View
    {
        $transaction = auth()->user()
            ->transactions()
            ->with(['farm', 'crop'])
            ->findOrFail($transaction->id);

        $farms = auth()->user()
            ->farms()
            ->with('crops.cropType')
            ->get();

        return view(
            'pages.transactions.edit',
            compact('transaction', 'farms')
        );
    }

    /**
     * Update transaction.
     */
    public function update(
        UpdateTransactionRequest $request,
        Transaction $transaction
    ): RedirectResponse {
        $transaction = auth()->user()
            ->transactions()
            ->findOrFail($transaction->id);

        $data = $request->validated();

        if (!empty($data['crop_id'])) {
            $crop = auth()->user()
                ->farms()
                ->whereKey($data['farm_id'] ?? null)
                ->first()
                    ?->crops()
                ->whereKey($data['crop_id'])
                ->first();

            if (!$crop) {
                return back()
                    ->withErrors(['crop_id' => 'ရွေးချယ်ထားသော သီးနှံသည် ခြံနှင့် မကိုက်ညီပါ။'])
                    ->withInput();
            }
        }

        $transaction->update($data);

        return redirect()
            ->route('farmer.transactions.index')
            ->with('success', 'စာရင်းပြင်ဆင်ပြီးပါပြီ။');
    }

    /**
     * Delete transaction.
     */
    public function destroy(Transaction $transaction): RedirectResponse
    {
        $transaction = auth()->user()
            ->transactions()
            ->findOrFail($transaction->id);

        $transaction->delete();

        return redirect()
            ->route('farmer.transactions.index')
            ->with('success', 'စာရင်းဖျက်သိမ်းပြီးပါပြီ။');
    }
}
