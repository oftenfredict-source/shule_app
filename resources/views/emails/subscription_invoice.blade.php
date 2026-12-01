<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $invoice->invoice_number }}</title>
</head>
<body style="margin:0;padding:0;background:#f6f6f6;font-family:'Century Gothic',Arial,Helvetica,sans-serif;color:#111;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f6f6f6;padding:24px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;background:#ffffff;border:1px solid #f0e4e4;border-top:6px solid #940000;">
                <tr>
                    <td style="padding:24px 28px 8px;">
                        <div style="font-size:20px;font-weight:700;color:#940000;">ShuleXpert</div>
                        <div style="font-size:13px;color:#666;margin-top:4px;">Subscription Invoice</div>
                    </td>
                </tr>
                <tr>
                    <td style="padding:8px 28px 16px;">
                        <p style="margin:0 0 12px;font-size:15px;">
                            Habari {{ $school?->school_name ?? 'Shule' }},
                        </p>
                        <p style="margin:0 0 16px;font-size:14px;line-height:1.5;">
                            Hii ni ankara ya usajili wa ShuleXpert kwa kipindi kilichomalizika.
                            Tafadhali lipia kiasi kilichoonyeshwa chini kulingana na mkataba wenu.
                        </p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:0 28px 20px;">
                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border:1px solid #f0e4e4;background:#fafafa;">
                            <tr>
                                <td style="padding:14px 16px;font-size:13px;border-bottom:1px solid #f0e4e4;">
                                    <strong>Invoice #</strong><br>{{ $invoice->invoice_number }}
                                </td>
                                <td style="padding:14px 16px;font-size:13px;border-bottom:1px solid #f0e4e4;">
                                    <strong>Period</strong><br>
                                    {{ $invoice->period_start->format('d M Y') }} → {{ $invoice->period_end->format('d M Y') }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:18px 16px;font-size:13px;border-bottom:1px solid #f0e4e4;">
                                    <div style="text-transform:uppercase;letter-spacing:.04em;font-size:11px;color:#666;font-weight:700;">Total students (billable)</div>
                                    <div style="font-size:28px;font-weight:800;color:#940000;margin-top:4px;">{{ number_format($totalStudents) }}</div>
                                    <div style="font-size:12px;color:#666;margin-top:2px;">Active: {{ number_format($activeStudents) }}</div>
                                </td>
                                <td style="padding:18px 16px;font-size:13px;border-bottom:1px solid #f0e4e4;">
                                    <div style="text-transform:uppercase;letter-spacing:.04em;font-size:11px;color:#666;font-weight:700;">Total payment</div>
                                    <div style="font-size:28px;font-weight:800;color:#940000;margin-top:4px;">TZS {{ number_format($totalPayment) }}</div>
                                    <div style="font-size:12px;color:#666;margin-top:2px;">
                                        Rate TZS {{ number_format($invoice->rate_per_student) }} × {{ number_format($invoice->chargeable_cycles) }} period(s)
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:14px 16px;font-size:13px;">
                                    <strong>Due date</strong><br>{{ optional($invoice->due_date)->format('d M Y') ?? '—' }}
                                </td>
                                <td style="padding:14px 16px;font-size:13px;">
                                    <strong>Status</strong><br>{{ strtoupper($invoice->status) }}
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding:0 28px 24px;font-size:13px;line-height:1.5;color:#444;">
                        Ada = TZS {{ number_format($invoice->rate_per_student) }} kwa kila mzunguko wa siku {{ $invoice->cycle_days }}
                        uliokamilika kwa mwanafunzi (frequency: {{ $invoice->payment_frequency_months }} month{{ $invoice->payment_frequency_months > 1 ? 's' : '' }}).
                        <br><br>
                        Asante kwa kutumia ShuleXpert.<br>
                        <strong>EmCa Technologies</strong>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
