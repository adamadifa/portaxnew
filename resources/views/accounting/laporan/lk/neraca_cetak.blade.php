<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neraca {{ date('Y-m-d H:i:s') }}</title>
    <style>
        body { font-family: 'Arial', sans-serif; color: #111; margin: 30px; background-color: #fff; }
        .header { text-align: center; margin-bottom: 30px; }
        .header .company-name { font-size: 18px; font-weight: bold; text-transform: uppercase; margin: 0; color: #000; }
        .header .report-title { font-size: 22px; font-weight: bold; margin: 5px 0; color: #900000; }
        .header .period { font-size: 14px; margin: 5px 0 0 0; color: #333; font-weight: bold; }
        .content { margin: 0 auto; max-width: 900px; }
        .datatable9 { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .datatable9 th { border-top: 2px solid #000; border-bottom: 2px solid #000; padding: 8px 12px; font-size: 13px; font-weight: bold; text-transform: uppercase; }
        .datatable9 td { padding: 5px 12px; font-size: 12px; vertical-align: middle; height: 20px; }
        .subtotal-row td { font-weight: bold !important; border-top: 1px solid #000; border-bottom: 2px double #000; padding-top: 6px; padding-bottom: 6px; }
        .subtotal-row-grand td { font-weight: bold !important; border-top: 1.5px solid #000; border-bottom: 2px double #000; padding-top: 8px; padding-bottom: 8px; font-size: 13px; }
        .section-header td { font-weight: bold; font-size: 13px; padding-top: 10px; padding-bottom: 4px; }
        .text-right { text-align: right; }
        .no-print { margin-bottom: 10px; }
        @media print { .no-print { display: none; } }
    </style>
</head>

<body>
    @if(empty($isExcel))
        <div class="no-print"><button onclick="window.print()" style="padding:5px 12px;font-weight:bold;cursor:pointer;">Cetak</button></div>
    @endif

    <div class="header">
        <h4 class="company-name">{{ $nama_pt }}</h4>
        <h2 class="report-title">Neraca</h2>
        <h4 class="period">Period {{ \Carbon\Carbon::parse($dari)->translatedFormat('d F Y') }} to {{ \Carbon\Carbon::parse($sampai)->translatedFormat('d F Y') }}</h4>
    </div>

    @php
        $nodesByParent = [];
        foreach ($neraca as $coa) {
            $nodesByParent[$coa->sub_akun][] = [
                'kode_akun' => $coa->kode_akun,
                'nama_akun' => $coa->nama_akun,
                'sub_akun' => $coa->sub_akun,
                'level' => $coa->level,
                'saldo_akhir' => $coa->saldo_akhir ?? 0,
                'children' => [],
            ];
        }

        if (!function_exists('buildNeracaTree')) {
            function buildNeracaTree(&$nodesByParent, $parentId = '0') {
                $branch = [];
                if (isset($nodesByParent[$parentId])) {
                    foreach ($nodesByParent[$parentId] as $node) {
                        $node['children'] = buildNeracaTree($nodesByParent, $node['kode_akun']);
                        $branch[] = $node;
                    }
                }
                return $branch;
            }
        }

        $tree = buildNeracaTree($nodesByParent, '0');
        $aktivaTree = [];
        $pasivaTree = [];
        $ekuitasTree = [];

        foreach ($tree as $rootNode) {
            if ($rootNode['kode_akun'] == '10000') {
                $aktivaTree = [$rootNode];
            } elseif ($rootNode['kode_akun'] == '20000') {
                $pasivaTree = [$rootNode];
            } elseif ($rootNode['kode_akun'] == '30000') {
                $ekuitasTree = [$rootNode];
            }
        }

        if (!empty($pasivaTree)) {
            $pasivaTree[0]['nama_akun'] = 'Kewajiban';
        }

        if (!function_exists('calculateNeracaTreeBalances')) {
            function calculateNeracaTreeBalances(&$nodes) {
                $total = 0;
                foreach ($nodes as &$node) {
                    if (count($node['children']) > 0) {
                        $node['saldo_akhir'] = calculateNeracaTreeBalances($node['children']);
                    }
                    $total += $node['saldo_akhir'];
                }
                return $total;
            }
        }

        calculateNeracaTreeBalances($aktivaTree);
        calculateNeracaTreeBalances($pasivaTree);
        calculateNeracaTreeBalances($ekuitasTree);

        if (!function_exists('formatNeracaValue')) {
            function formatNeracaValue($value) {
                if ($value === null || $value == 0) {
                    return '-';
                }
                if ($value < 0) {
                    return '(' . number_format(abs((float) $value), 2, ',', '.') . ')';
                }
                return number_format((float) $value, 2, ',', '.');
            }
        }

        if (!function_exists('renderNeracaTree')) {
            function renderNeracaTree($nodes, $level = 0) {
                foreach ($nodes as $node) {
                    $indent = $level * 20;
                    $hasChildren = count($node['children']) > 0;
                    if ($hasChildren) {
                        echo '<tr class="' . ($level == 0 ? 'section-header' : '') . '">';
                        echo '<td style="padding-left: ' . $indent . 'px; font-weight: bold;">' . e($node['kode_akun']) . ' &nbsp; ' . e($node['nama_akun']) . '</td>';
                        echo '<td class="text-right"></td>';
                        echo '</tr>';
                        renderNeracaTree($node['children'], $level + 1);
                        echo '<tr class="subtotal-row">';
                        echo '<td style="padding-left: ' . $indent . 'px;">Jumlah ' . e($node['nama_akun']) . '</td>';
                        echo '<td class="text-right">' . formatNeracaValue($node['saldo_akhir']) . '</td>';
                        echo '</tr>';
                    } else {
                        echo '<tr>';
                        echo '<td style="padding-left: ' . $indent . 'px;">' . e($node['kode_akun']) . ' &nbsp; ' . e($node['nama_akun']) . '</td>';
                        echo '<td class="text-right">' . formatNeracaValue($node['saldo_akhir']) . '</td>';
                        echo '</tr>';
                    }
                }
            }
        }
    @endphp

    <div class="content">
        <table class="datatable9">
            <thead>
                <tr>
                    <th style="text-align: left; width: 80%;">Description</th>
                    <th class="text-right" style="width: 20%;">{{ !empty($sampai) ? date('M-y', strtotime($sampai)) : date('M-y') }}</th>
                </tr>
            </thead>
            <tbody>
                @if(!empty($aktivaTree))
                    @php renderNeracaTree($aktivaTree, 0); @endphp
                @endif

                <tr><td colspan="2" style="height: 25px;"></td></tr>

                <tr class="section-header">
                    <td style="font-weight: bold; font-size: 14px; text-transform: uppercase;">Kewajiban dan Ekuitas</td>
                    <td></td>
                </tr>

                @if(!empty($pasivaTree))
                    @php renderNeracaTree($pasivaTree, 1); @endphp
                @endif

                @if(!empty($ekuitasTree))
                    @php renderNeracaTree($ekuitasTree, 1); @endphp
                @endif

                <tr class="subtotal-row-grand">
                    <td style="font-weight: bold;">Jumlah Kewajiban dan Ekuitas</td>
                    <td class="text-right" style="font-weight: bold;">
                        @php
                            $totalKewajiban = !empty($pasivaTree) ? $pasivaTree[0]['saldo_akhir'] : 0;
                            $totalEkuitas = !empty($ekuitasTree) ? $ekuitasTree[0]['saldo_akhir'] : 0;
                            echo formatNeracaValue($totalKewajiban + $totalEkuitas);
                        @endphp
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>
