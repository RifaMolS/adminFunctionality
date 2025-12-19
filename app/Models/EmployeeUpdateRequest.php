<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeUpdateRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'requested_changes',
        'status',
        'admin_remarks',
    ];

    protected $casts = [
        'requested_changes' => 'array',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
