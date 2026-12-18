<?php

namespace App\Notifications;

use App\Models\Budget;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BudgetLimitReached extends Notification
{
    use Queueable;

    public function __construct(public Budget $budget, public float $spent) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation stored in the notifications table.
     *
     * @return array{budget_id: int, title: string, icon: string, tone: string, url: string}
     */
    public function toArray(object $notifiable): array
    {
        $percentage = (int) round(($this->spent / (float) $this->budget->amount) * 100);

        return [
            'budget_id' => $this->budget->id,
            'title' => "You've used {$percentage}% of your {$this->budget->category->name} budget this month.",
            'icon' => 'alert-triangle',
            'tone' => 'danger',
            'url' => route('budgets.index'),
        ];
    }
}
