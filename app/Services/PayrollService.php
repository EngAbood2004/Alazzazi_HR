<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\PayrollRun;
use Illuminate\Support\Facades\DB;

class PayrollService
{
    public function generate(int $month, int $year): PayrollRun
    {
        return DB::transaction(function () use ($month, $year) {
            $run = PayrollRun::firstOrCreate(
                ['month' => $month, 'year' => $year],
                ['status' => 'draft', 'total_gross' => 0, 'total_net' => 0]
            );
            abort_if($run->status !== 'draft', 409, 'الرواتب معتمدة مسبقاً ولا يمكن إعادة توليدها.');

            $run->payslips()->delete();
            $gross = 0;
            $net = 0;

            Employee::where('status', 'active')->get()->each(function (Employee $e) use ($run, &$gross, &$net) {
                $slip = $this->calculate($e);
                $run->payslips()->create($slip + ['employee_id' => $e->id]);
                $gross += $slip['gross'];
                $net += $slip['net'];
            });

            $run->update(['total_gross' => $gross, 'total_net' => $net]);

            return $run;
        });
    }

    public function approve(PayrollRun $run): void
    {
        abort_if($run->status !== 'draft', 409, 'هذه الرواتب ليست في حالة مسودة.');
        $run->update(['status' => 'approved']);
    }

    public function calculate(Employee $e): array
    {
        $gross = round((float) $e->basic_salary + (float) $e->allowances, 2);
        $ss = round($gross * config('hr.social_security_rate'), 2);
        $tax = $this->incomeTax($gross - $ss);
        $other = round((float) $e->other_deductions, 2);
        $net = round($gross - $ss - $tax - $other, 2);

        return [
            'basic_salary' => $e->basic_salary,
            'allowances' => $e->allowances,
            'gross' => $gross,
            'social_security' => $ss,
            'income_tax' => $tax,
            'other_deductions' => $other,
            'net' => $net,
        ];
    }

    public function incomeTax(float $taxable): float
    {
        $tax = 0.0;
        $prev = 0;

        foreach (config('hr.income_tax_brackets') as [$limit, $rate]) {
            if ($taxable <= $prev) {
                break;
            }
            $tax += (min($taxable, $limit) - $prev) * $rate;
            $prev = $limit;
        }

        return round($tax, 2);
    }
}
