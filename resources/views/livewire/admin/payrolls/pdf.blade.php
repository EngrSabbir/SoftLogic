<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Payrolls Report</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            margin: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            color: #1f2937;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #6b7280;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        thead {
            background-color: #f3f4f6;
        }
        th {
            padding: 12px;
            text-align: left;
            font-weight: bold;
            border-bottom: 2px solid #d1d5db;
            font-size: 13px;
        }
        td {
            padding: 10px 12px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 12px;
        }
        tr:last-child td {
            border-bottom: 2px solid #d1d5db;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 11px;
            color: #9ca3af;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Payrolls Report</h1>
        <p>Generated on {{ now()->format('F d, Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Employee Name</th>
                <th>Month</th>
                <th>Year</th>
                <th class="text-right">Basic Salary (BDT)</th>
                <th class="text-right">Bonus (BDT)</th>
                <th class="text-right">Deduction (BDT)</th>
                <th class="text-right">Net Salary (BDT)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payrolls as $key => $payroll)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $payroll->employee->name ?? 'N/A' }}</td>
                <td class="text-center">{{ $payroll->month }}</td>
                <td class="text-center">{{ $payroll->year }}</td>
                <td class="text-right">{{ number_format($payroll->basic_salary, 2) }}</td>
                <td class="text-right">{{ number_format($payroll->bonus, 2) }}</td>
                <td class="text-right">{{ number_format($payroll->deduction, 2) }}</td>
                <td class="text-right"><strong>{{ number_format($payroll->net_salary, 2) }}</strong></td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">No payroll records found</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>This is an automatically generated report. For more information, please contact the HR department.</p>
    </div>
</body>
</html>

