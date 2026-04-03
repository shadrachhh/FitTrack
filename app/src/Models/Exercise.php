<?php

namespace App\Models;

class Exercise
{
    public int $id;
    public string $name;
    public string $muscle_group;
    public ?string $description;
    public string $created_at;
}