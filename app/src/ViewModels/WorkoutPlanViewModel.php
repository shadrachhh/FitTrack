<?php

namespace App\ViewModels;

class WorkoutPlanViewModel
{
    public array $plans;
    public ?int $currentPlanId;

    public function __construct(array $plans, ?int $currentPlanId)
    {
        $this->plans = $plans;
        $this->currentPlanId = $currentPlanId;
    }
}