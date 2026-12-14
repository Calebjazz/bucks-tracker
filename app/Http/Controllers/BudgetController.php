<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BudgetController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $budgets = $user->budgets()
            ->with('category')
            ->orderBy('created_at')
            ->get();
        $categories = $user->categories()
            ->where('type', 'expense')
            ->orderBy('name')
            ->get();

        return view('budgets.index', compact('budgets', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->budgets()->create($this->validateBudget($request));

        return redirect()->route('budgets.index')
            ->with('status', 'Budget created.');
    }

    public function update(Request $request, Budget $budget): RedirectResponse
    {
        $this->authorizeOwner($request, $budget);
        $budget->update($this->validateBudget($request, $budget));

        return redirect()->route('budgets.index')
            ->with('status', 'Budget updated.');
    }

    public function destroy(Request $request, Budget $budget): RedirectResponse
    {
        $this->authorizeOwner($request, $budget);
        $budget->delete();

        return redirect()->route('budgets.index')
            ->with('status', 'Budget deleted.');
    }

    /**
     * @return array{category_id: int|string, amount: int|float|string}
     */
    private function validateBudget(Request $request, ?Budget $budget = null): array
    {
        $uniqueCategory = Rule::unique('budgets', 'category_id')
            ->where(fn (Builder $query) => $query
                ->where('user_id', $request->user()->id)
                ->where('period', $budget?->period ?? 'monthly'));

        if ($budget !== null) {
            $uniqueCategory->ignore($budget);
        }

        return $request->validate([
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('user_id', $request->user()->id)
                    ->where('type', 'expense'),
                $uniqueCategory,
            ],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:9999999999999.99'],
        ]);
    }

    private function authorizeOwner(Request $request, Budget $budget): void
    {
        abort_unless($budget->user_id === $request->user()->id, 404);
    }
}
