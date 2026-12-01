<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PayrollRun extends Model
{
    protected $fillable = ['month', 'year', 'status', 'total_gross', 'total_net'];

    public function payslips(): HasMany
    {
        return $this->hasMany(Payslip::class);
    }
}
