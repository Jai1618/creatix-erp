<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OnboardingStep extends Model
{
    protected $fillable = [
        'user_id', 'role', 'completed_steps', 'current_step',
        'total_steps', 'is_complete', 'completed_at', 'form_data',
    ];

    protected function casts(): array
    {
        return [
            'completed_steps' => 'array',
            'is_complete'     => 'boolean',
            'completed_at'    => 'datetime',
            'form_data'       => 'array',
        ];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public function markStepComplete(int $step): void
    {
        $steps = $this->completed_steps ?? [];
        if (!in_array($step, $steps)) {
            $steps[] = $step;
        }
        $this->completed_steps = $steps;
        $this->current_step = $step + 1;

        if (count($steps) >= $this->total_steps) {
            $this->is_complete  = true;
            $this->completed_at = now();
        }
        $this->save();
    }

    public function isStepComplete(int $step): bool
    {
        return in_array($step, $this->completed_steps ?? []);
    }
}
