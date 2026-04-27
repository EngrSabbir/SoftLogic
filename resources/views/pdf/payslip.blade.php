<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Payslip</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #ddd;
            padding: 30px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            margin-bottom: 30px;
            padding-bottom: 20px;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .payslip-title {
            font-size: 18px;
            font-weight: bold;
            margin-top: 10px;
        }
        .employee-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 20px;
        }
        .info-column {
            width: 48%;
        }
        .info-label {
            font-weight: bold;
            color: #555;
            font-size: 12px;
        }
        .info-value {
            font-size: 14px;
            margin-bottom: 10px;
        }
        .salary-section {
            margin-bottom: 30px;
        }
        .section-title {
            font-weight: bold;
            background-color: #f0f0f0;
            padding: 10px;
            margin-bottom: 10px;
            border-left: 4px solid #333;
        }
        .salary-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .salary-label {
            flex: 1;
        }
        .salary-amount {
            flex: 0 0 150px;
            text-align: right;
            font-weight: bold;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-top: 2px solid #333;
            border-bottom: 2px solid #333;
            margin-top: 10px;
            font-weight: bold;
            font-size: 16px;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .currency {
            font-family: 'Courier New', monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="company-name">
                {{ $salary->payroll->company->name ?? config('app.name') }}
            </div>
            <div class="payslip-title">SALARY SLIP</div>
        </div>

        <div class="employee-info">
            <div class="info-column">
                <div class="info-value">
                    <div class="info-label">EMPLOYEE NAME</div>
                    <strong>{{ $salary->employee->name ?? 'N/A' }}</strong>
                </div>
                <div class="info-value">
                    <div class="info-label">EMPLOYEE ID</div>
                    <strong>{{ $salary->employee->id ?? 'N/A' }}</strong>
                </div>
                <div class="info-value">
                    <div class="info-label">DESIGNATION</div>
                    <strong>{{ $salary->employee->designation?->name ?? 'N/A' }}</strong>
                </div>
            </div>
            <div class="info-column">
                <div class="info-value">
                    <div class="info-label">DEPARTMENT</div>
                    <strong>{{ $salary->employee->department?->name ?? 'N/A' }}</strong>
                </div>
                <div class="info-value">
                    <div class="info-label">PAY PERIOD</div>
                    <strong>{{ $salary->payroll->month_string ?? ($salary->payroll->month . '/' . $salary->payroll->year) }}</strong>
                </div>
                <div class="info-value">
                    <div class="info-label">DATE GENERATED</div>
                    <strong>{{ $salary->created_at->format('d M, Y') }}</strong>
                </div>
            </div>
        </div>

        <div class="salary-section">
            <div class="section-title">Earnings</div>
            <div class="salary-row">
                <div class="salary-label">Gross Salary</div>
                <div class="salary-amount currency">{{ number_format($salary->gross_salary, 2) }}</div>
            </div>
        </div>

        <div class="salary-section">
            <div class="total-row">
                <div>Net Salary</div>
                <div class="currency">{{ number_format($salary->gross_salary, 2) }}</div>
            </div>
        </div>

        <div class="footer">
            <p>This is an automatically generated document. No signature is required.</p>
            <p>Generated on {{ now()->format('d M, Y h:i:s A') }}</p>
        </div>
    </div>
</body>
</html>
