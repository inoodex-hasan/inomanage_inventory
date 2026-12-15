<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Barcode Labels - {{ $code }}</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: sans-serif;
            margin: 0;
            padding: 0;
            color: #0f172a;
        }
        .thermal-label {
            width: 100%;
            text-align: center;
            padding: 0.5mm 0.5mm;
        }
        .page-break {
            page-break-after: always;
        }
        .company {
            font-size: {{ $size === 'thermal_38x25' ? '5.5pt' : '6pt' }};
            font-weight: bold;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 0.5mm;
        }
        .name {
            font-size: {{ $size === 'thermal_38x25' ? '6.5pt' : '7.5pt' }};
            font-weight: bold;
            line-height: 1.15;
            margin-bottom: 0.8mm;
        }
        .barcode-img {
            width: {{ $size === 'thermal_38x25' ? '33mm' : ($size === 'thermal_50x25' ? '43mm' : '48mm') }};
            height: {{ $size === 'thermal_38x25' ? '8mm' : '9.5mm' }};
            display: block;
            margin: 0 auto;
        }
        .code {
            font-family: monospace;
            font-size: {{ $size === 'thermal_38x25' ? '6pt' : '7pt' }};
            font-weight: bold;
            letter-spacing: 1px;
            margin-top: 0.4mm;
            color: #1e293b;
        }
        .price {
            font-size: {{ $size === 'thermal_38x25' ? '7pt' : '8pt' }};
            font-weight: bold;
            margin-top: 0.4mm;
            color: #0f172a;
        }

        /* A4 Sheet Grid (3 columns) */
        .a4-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 3mm;
        }
        .a4-cell {
            width: 33.33%;
            border: 0.3mm dashed #cbd5e1;
            border-radius: 2mm;
            padding: 3mm 2mm;
            text-align: center;
            vertical-align: middle;
        }
        .a4-cell.empty {
            border: none;
        }
    </style>
</head>
<body>
@if($size === 'a4_sheet')
    @php
        $cols = 3;
        $rows = (int) ceil($qty / $cols);
        $printed = 0;
    @endphp
    <table class="a4-table">
        @for($r = 0; $r < $rows; $r++)
            <tr>
                @for($c = 0; $c < $cols; $c++)
                    @if($printed < $qty)
                        @php $printed++; @endphp
                        <td class="a4-cell">
                            @if($showCompany && !empty($team?->name))
                                <div class="company">{{ \Illuminate\Support\Str::limit($team->name, 26) }}</div>
                            @endif
                            <div class="name">{{ \Illuminate\Support\Str::limit($labelName, 36) }}</div>
                            <img class="barcode-img" src="{{ $barcodePng }}" alt="{{ $code }}">
                            <div class="code">{{ $code }}</div>
                            @if($showPrice)
                                <div class="price">{{ $currencySymbol }} {{ number_format($price, 2) }}</div>
                            @endif
                        </td>
                    @else
                        <td class="a4-cell empty"></td>
                    @endif
                @endfor
            </tr>
        @endfor
    </table>
@else
    @for($i = 1; $i <= $qty; $i++)
        <div class="thermal-label {{ $i < $qty ? 'page-break' : '' }}">
            @if($showCompany && !empty($team?->name))
                <div class="company">{{ \Illuminate\Support\Str::limit($team->name, 24) }}</div>
            @endif
            <div class="name">{{ \Illuminate\Support\Str::limit($labelName, $size === 'thermal_38x25' ? 24 : 32) }}</div>
            <img class="barcode-img" src="{{ $barcodePng }}" alt="{{ $code }}">
            <div class="code">{{ $code }}</div>
            @if($showPrice)
                <div class="price">{{ $currencySymbol }} {{ number_format($price, 2) }}</div>
            @endif
        </div>
    @endfor
@endif
</body>
</html>
