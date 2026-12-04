<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Risti {{ $receiptNumber }}</title>
    <style>
        @page { margin: 26px 30px; }
        body { font-family: 'Helvetica', sans-serif; font-size: 11px; color: #000; line-height: 1.45; }
        .frame { border: 2px solid #940000; padding: 14px 18px 12px; }

        /* Header */
        .header { text-align: center; padding-bottom: 8px; border-bottom: 3px double #940000; }
        .header img.logo { max-height: 62px; margin-bottom: 3px; }
        .school-title { font-size: 11px; font-weight: bold; letter-spacing: 1.5px; color: #000; }
        .school-name { font-size: 18px; font-weight: bold; color: #940000; text-transform: uppercase; line-height: 1.2; }
        .school-meta { font-size: 10px; color: #000; margin-top: 2px; }

        /* Title */
        .title { text-align: center; margin: 12px 0 10px; }
        .title .sw { font-size: 14px; font-weight: bold; letter-spacing: 0.5px; }
        .title .en { font-size: 11px; font-weight: bold; color: #940000; }

        table { border-collapse: collapse; width: 100%; }
        .meta td { padding: 2px 0; font-size: 11px; }
        .meta .r { text-align: right; }
        .strong { font-weight: bold; }
        .rno { font-weight: bold; font-size: 12px; color: #940000; }

        .section-label { font-weight: bold; font-size: 11px; margin: 10px 0 3px; text-transform: uppercase; letter-spacing: 0.4px; }
        table.info td { padding: 2px 0; vertical-align: top; }
        table.info td.k { width: 32%; font-weight: bold; }
        table.info td.s { width: 3%; }

        /* Breakdown */
        table.lines { margin-top: 3px; border-top: 1.5px solid #000; border-bottom: 1.5px solid #000; }
        table.lines th { text-align: left; font-size: 10.5px; padding: 5px 6px; border-bottom: 1px solid #000; background: #f4ecec; }
        table.lines td { padding: 5px 6px; border-bottom: 1px solid #ddd; vertical-align: top; }
        table.lines th.n, table.lines td.n { width: 8%; }
        table.lines th.a, table.lines td.a { width: 24%; text-align: right; }
        table.lines tr.total td { border-top: 1.5px solid #000; border-bottom: none; font-weight: bold; font-size: 12px; background: #f4ecec; }
        table.lines tr.total td.a { color: #940000; }

        .words { margin-top: 9px; }
        .words .lbl { font-weight: bold; }

        table.after { margin-top: 8px; }
        table.after td { padding: 2px 0; vertical-align: top; }
        table.after td.k { width: 32%; font-weight: bold; }
        table.after td.s { width: 3%; }
        .bal { font-weight: bold; color: #940000; }

        /* Signatures */
        table.sign { margin-top: 20px; }
        table.sign td { width: 50%; vertical-align: bottom; text-align: left; padding-right: 14px; }
        .sig-line { border-top: 1px solid #000; margin-top: 30px; padding-top: 3px; font-size: 10px; }
        .sig-line .who { font-weight: bold; }
        .sig-img { height: 38px; }
        .sig-img img { max-height: 38px; max-width: 150px; }
        .stamp-box { height: 82px; text-align: center; }
        .stamp-box img { max-height: 80px; max-width: 150px; }
        .stamp-ph { display: inline-block; border: 1px dashed #999; color: #666; width: 110px; padding: 28px 0; font-size: 10px; }
        .stamp-lbl { font-weight: bold; margin-bottom: 2px; }

        .note { margin-top: 12px; font-style: italic; font-size: 10.5px; }
        .foot { margin-top: 8px; border-top: 3px double #940000; padding-top: 4px; text-align: center; font-size: 9px; }
        .state { font-weight: bold; }
    </style>
</head>
<body>
<div class="frame">

    <div class="header">
        @if($schoolLogo)<img class="logo" src="{{ $schoolLogo }}" alt=""><br>@endif
        @if($schoolTitle !== '')<div class="school-title">{{ $schoolTitle }}</div>@endif
        <div class="school-name">{{ $schoolName }}</div>
        <div class="school-meta">
            @if($schoolAddressLine !== ''){{ $schoolAddressLine }}@endif
            @if($schoolPhones !== '') &nbsp;|&nbsp; Simu: {{ $schoolPhones }}@endif
        </div>
        <div class="school-meta">
            @if(!empty($school->email))Barua pepe: {{ $school->email }}@endif
            @if(!empty($school->registration_number)) &nbsp;|&nbsp; Reg No: {{ $school->registration_number }}@endif
        </div>
    </div>

    <div class="title">
        <div class="sw">RISITI YA MALIPO YA ADA</div>
        <div class="en">(SCHOOL FEES RECEIPT)</div>
    </div>

    <table class="meta">
        <tr>
            <td>Namba ya Risti: <span class="rno">{{ $receiptNumber }}</span></td>
            <td class="r">Tarehe: <span class="strong">{{ ($paymentDate ?: $issuedAt)->format('d/m/Y') }}</span></td>
        </tr>
        <tr>
            <td colspan="2">Namba ya Muamala / Control No: <span class="strong">{{ $controlNumber }}</span></td>
        </tr>
    </table>

    <div class="section-label">Taarifa za Mwanafunzi:</div>
    <table class="info">
        <tr><td class="k">Jina la Mwanafunzi</td><td class="s">:</td><td>{{ $studentName }}</td></tr>
        <tr><td class="k">Namba ya Usajili</td><td class="s">:</td><td>{{ $admissionNumber }}</td></tr>
        <tr><td class="k">Kidato / Darasa</td><td class="s">:</td><td>{{ $className }}</td></tr>
        <tr><td class="k">Mwaka wa Masomo</td><td class="s">:</td><td>{{ $yearLabel }}</td></tr>
    </table>

    <div class="section-label">Mchanganuo wa Malipo:</div>
    <table class="lines">
        <thead>
            <tr>
                <th class="n">Na.</th>
                <th>Maelezo ya Malipo (Description)</th>
                <th class="a">Kiasi (TZS)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lines as $i => $line)
            <tr>
                <td class="n">{{ $i + 1 }}.</td>
                <td>{{ $line['name'] }}</td>
                <td class="a">{{ number_format($line['amount'], 2) }}</td>
            </tr>
            @endforeach
            <tr class="total">
                <td colspan="2">JUMLA ILIYOLIPWA (TOTAL PAID):</td>
                <td class="a">{{ number_format($amount, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="words"><span class="lbl">Kiasi kwa Maneno:</span> {{ $amountWords }}</div>

    <table class="after">
        <tr><td class="k">Njia ya Malipo</td><td class="s">:</td><td>{{ $methodLabel }}</td></tr>
        <tr><td class="k">Jumla ya Ada ya Mwaka</td><td class="s">:</td><td>TZS {{ number_format($required, 2) }}</td></tr>
        <tr><td class="k">Jumla Iliyolipwa Hadi Sasa</td><td class="s">:</td><td>TZS {{ number_format($paidToDate, 2) }}</td></tr>
        <tr><td class="k">Salio Linalodaiwa (Balance)</td><td class="s">:</td><td class="bal">TZS {{ number_format($balance, 2) }}</td></tr>
        @if(!empty($notes))
        <tr><td class="k">Maelezo</td><td class="s">:</td><td>{{ $notes }}</td></tr>
        @endif
    </table>

    <table class="sign">
        <tr>
            <td>
                <div class="sig-img">@if($schoolSignature)<img src="{{ $schoolSignature }}" alt="">@endif</div>
                <div class="sig-line">
                    Imepokelewa na: @if($receivedBy)<span class="who">{{ $receivedBy }}</span>@else ____________________ @endif<br>
                    (Jina na Saini ya Mhasibu)
                </div>
            </td>
            <td>
                <div class="stamp-lbl">Muhuri wa Shule:</div>
                <div class="stamp-box">
                    @if($schoolStamp)<img src="{{ $schoolStamp }}" alt="">@else<span class="stamp-ph">[MUHURI]</span>@endif
                </div>
            </td>
        </tr>
    </table>

    <div class="note">*Zingatia: Risti hii itunzwe kama uthibitisho halali wa malipo.*</div>

    <div class="foot">
        Imetolewa tarehe {{ $issuedAt->format('d/m/Y H:i') }} &nbsp;|&nbsp;
        <span class="state">{{ $verified ? 'Malipo Yamethibitishwa (Verified)' : 'Yanasubiri Uthibitisho (Awaiting verification)' }}</span>
    </div>
</div>
</body>
</html>
