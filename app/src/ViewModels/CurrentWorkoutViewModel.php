<?php

namespace App\ViewModels;

class CurrentWorkoutViewModel
{
    public ?array $plan;

    public function __construct(?array $plan)
    {
        $this->plan = $plan;
    }
}