<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['title', 'description', 'status'];

    public function isCompleted(): bool
    {
        return $this->status === 'Completed';
    }
}