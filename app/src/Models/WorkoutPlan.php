<?php

namespace App\Models;

class WorkoutPlan
{
    public int $id;
    public string $name;
    public ?string $description;
    public int $created_by_admin_id;
    public string $created_at;
    public array $exercises = [];
}
