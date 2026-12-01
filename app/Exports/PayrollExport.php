<?php

namespace App\Exports;

use App\Models\PayrollRun;
use App\Models\Payslip;
use Illuminate\Support\Collection;
use InvalidArgumentException;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Shared\StringHelper;

class PayrollExport extends DefaultValueBinder implements FromCollection, WithCustomValueBinder, WithHeadings, WithMapping
{
    public function __construct(private PayrollRun $run) {}

    public function collection(): Collection
    {
        return $this->run->payslips()
            ->with('employee')
            ->orderBy('employee_id')
            ->get();
    }

    /**
     * @return list<string>
     */
    public function headings(): array
    {
        return [
            'رقم الموظف',
            'اسم الموظف',
            'المسمى الوظيفي',
            'الراتب الأساسي',
            'البدلات',
            'الإجمالي',
            'الضمان الاجتماعي',
            'ضريبة الدخل',
            'خصومات أخرى',
            'صافي الراتب',
        ];
    }

    /**
     * @return array{string, string, string, float, float, float, float, float, float, float}
     */
    public function map(mixed $row): array
    {
        if (! $row instanceof Payslip) {
            throw new InvalidArgumentException('Payroll export rows must be payslips.');
        }

        return [
            $row->employee->employee_no,
            $row->employee->full_name,
            $row->employee->job_title,
            (float) $row->basic_salary,
            (float) $row->allowances,
            (float) $row->gross,
            (float) $row->social_security,
            (float) $row->income_tax,
            (float) $row->other_deductions,
            (float) $row->net,
        ];
    }

    public function bindValue(Cell $cell, mixed $value): bool
    {
        if (is_string($value)) {
            $cell->setValueExplicit(StringHelper::sanitizeUTF8($value), DataType::TYPE_STRING);

            return true;
        }

        return parent::bindValue($cell, $value);
    }
}
