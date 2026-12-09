<?php

namespace App\Services;

use App\Models\ServicesServicedoc;
use Illuminate\Support\Carbon;
use TCPDF;

class ServiceDocPdfService
{
    public function generate(ServicesServicedoc $sd): string
    {
        $services = $sd->services()->with('devices_device.devices_devicetype')->get();

        if ($services->count() > 7) {
            throw new \RuntimeException(
                trans('Servisny list ma privela servisnych zaznamov. Kontaktujte administratora.')
            );
        }

        // ReportLab A4 landscape je 841.89 x 595.28 pt; TCPDF A4 landscape je 297 x 210 mm
        $ptToMm = static fn (float $pt): float => $pt * 0.35277778;
        $xFromPt = static fn (float $pt): float => $ptToMm($pt);
        // Prevod spodnej hrany objektu (yPt v ReportLabe) na hornú hranu v TCPDF (mm od vrchu strany)
        $topFromBottomPt = static fn (float $bottomPt, float $heightPt): float => (595.28 - ($bottomPt + $heightPt)) * 0.35277778;

        $pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('Servis UNIFIN');
        $pdf->SetAuthor(config('app.name', 'Servis UNIFIN'));
        $pdf->SetTitle('Servisny list ' . $sd->sd_number);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(0, 0, 0);
        $pdf->SetCellPadding(0.6);
        $pdf->SetAutoPageBreak(false, 0);
        $pdf->AddPage();

        $font = 'dejavusans';
        $navy = [0, 38, 77];         // #00264d
        $blueFill = [214, 224, 245]; // #d6e0f5
        $white = [255, 255, 255];
        $red = [210, 20, 20];

        $pdf->SetDrawColor($navy[0], $navy[1], $navy[2]);
        $pdf->SetLineWidth(0.22);
        $pdf->SetFont($font, '', 7);

        // Pomocná funkcia: nakreslí bunku s okrajom a voliteľnou výplňou + text
        $drawBox = function (
            float $xPt,
            float $bottomPt,
            float $wPt,
            float $hPt,
            string $text = '',
            string $align = 'C',
            ?array $fill = null,
            float $fontSize = 6.8,
            string $fontStyle = '',
            bool $drawBorder = true,
            ?array $textColor = null
        ) use ($pdf, $font, $ptToMm, $xFromPt, $topFromBottomPt, $navy) {
            $x = $xFromPt($xPt);
            $y = $topFromBottomPt($bottomPt, $hPt);
            $w = $ptToMm($wPt);
            $h = $ptToMm($hPt);

            if ($fill !== null) {
                $pdf->SetFillColor($fill[0], $fill[1], $fill[2]);
            }

            if ($drawBorder && $fill !== null) {
                $pdf->Rect($x, $y, $w, $h, 'DF');
            } elseif ($drawBorder) {
                $pdf->Rect($x, $y, $w, $h, 'D');
            } elseif ($fill !== null) {
                $pdf->Rect($x, $y, $w, $h, 'F');
            }

            if ($text !== '') {
                $tc = $textColor ?? $navy;
                $pdf->SetTextColor($tc[0], $tc[1], $tc[2]);
                $pdf->SetFont($font, $fontStyle, $fontSize);
                $pdf->MultiCell(
                    $w,
                    $h,
                    $text,
                    0,
                    $align,
                    false,
                    1,
                    $x,
                    $y,
                    true,
                    0,
                    false,
                    true,
                    $h,
                    'M'
                );
            }
        };

        $formatDate = static function ($val): string {
            if (empty($val)) {
                return '';
            }
            try {
                return Carbon::parse($val)->format('d.m.Y');
            } catch (\Throwable) {
                return (string) $val;
            }
        };

        // Logo
        $logoPath = (string) config('services.service_doc_pdf.logo_path');
        if ($logoPath !== '' && is_file($logoPath)) {
            $pdf->Image(
                $logoPath,
                $xFromPt(60),
                $topFromBottomPt(550, 30),
                $ptToMm(200),
                $ptToMm(30),
                '',
                '',
                '',
                false,
                300
            );
        }

        // Výber spoločnosti (UNIFIN / EWS / CBG)
        $drawBox(15, 523, 54, 14, 'UNIFIN', 'L', null, 10, '', false);
        $drawBox(71, 525, 10, 10, '', 'C', null, 8, '', true);

        $drawBox(140, 523, 37, 14, 'EWS', 'L', null, 10, '', false);
        $drawBox(179, 525, 10, 10, '', 'C', null, 8, '', true);

        $drawBox(250, 523, 35, 14, 'CBG', 'L', null, 10, '', false);
        $drawBox(287, 525, 10, 10, '', 'C', null, 8, '', true);

        // tbl1 (vpravo hore: 3 riadky x 16 pt, spodok na 525 pt -> horný riadok na 557 pt)
        $t1H = 16;
        $drawBox(330, 557, 189, $t1H, 'Číslo protokolu', 'L', null, 10.5, '', true);
        $drawBox(519, 557, 301, $t1H, (string) $sd->sd_number, 'R', null, 12, 'B', true);

        $drawBox(330, 541, 189, $t1H, 'Dispečing servisu', 'L', null, 7.5, '', true);
        $drawBox(519, 541, 301, $t1H, 'tel. 0911 784 158', 'C', null, 7.5, '', true);

        $drawBox(330, 525, 189, $t1H, 'Sklad a predaj ND', 'L', null, 7.5, '', true);
        $drawBox(519, 525, 301, $t1H, 'tel. 0911 656 372, 0911 105 497', 'C', null, 7.5, '', true);

        // tbl2 (hlavička protokolu, y = 488 pt, výška = 24 pt)
        $t2H = 24;
        $t2Bottom = 488;
        $t2Cols = [
            [15, 135, 'PROTOKOL', 'C', null, 10, 'B'],
            [150, 60, 'oprava', 'L', $blueFill, 6.5, ''],
            [210, 60, 'reset', 'L', $blueFill, 6.5, ''],
            [270, 60, 'obec', 'C', null, 6.8, ''],
            [330, 115, (string) ($sd->city ?? ''), 'C', $blueFill, 7, ''],
            [445, 74, "prevádzka\nčíslo", 'C', null, 6.5, ''],
            [519, 115, (string) ($sd->loc_code ?? ''), 'C', $blueFill, 7, ''],
            [634, 70, 'dátum', 'C', null, 6.8, ''],
            [704, 116, $formatDate($sd->date), 'C', $blueFill, 7, ''],
        ];
        foreach ($t2Cols as [$x, $w, $txt, $al, $bg, $fs, $fst]) {
            $drawBox($x, $t2Bottom, $w, $t2H, $txt, $al, $bg, $fs, $fst, true);
        }
        // Biele štvorčeky pre "oprava" a "reset"
        $drawBox(198, 495, 9, 9, '', 'C', $white, 7, '', true);
        $drawBox(258, 495, 9, 9, '', 'C', $white, 7, '', true);

        // tbl3 (zariadenia a servisné zásahy: 1 hlavička + 7 riadkov)
        $t3Widths = [30, 118, 60, 30, 80, 40, 447];
        $t3Headers = ['p.č.', 'typ VHP - MR', 'výr. číslo', 'p.č.', 'popis závady', 'kód', 'popis opravy, alebo servisného zásahu'];
        $t3H = 14.5;
        $t3HeaderBottom = 368 + (7 * $t3H);

        $curX = 15;
        foreach ($t3Widths as $idx => $w) {
            $drawBox($curX, $t3HeaderBottom, $w, $t3H, $t3Headers[$idx], 'C', null, 6.5, 'B', true);
            $curX += $w;
        }

        for ($i = 0; $i < 7; $i++) {
            $rowBottom = $t3HeaderBottom - (($i + 1) * $t3H);
            $srv = $services->get($i);

            $devType = $srv ? (string) ($srv->devices_device?->devices_devicetype?->name ?? '') : '';
            $serial = $srv ? (string) ($srv->devices_device?->serial_number ?? $srv->serial_number ?? '') : '';
            $note = $srv ? (string) ($srv->note ?? '') : '';

            $vals = [
                (string) ($i + 1),
                $devType,
                $serial,
                '',
                '',
                '',
                $note,
            ];

            $curX = 15;
            foreach ($t3Widths as $cIdx => $w) {
                $bg = $cIdx === 0 ? null : $blueFill;
                $al = $cIdx === 0 ? 'C' : 'L';
                $drawBox($curX, $rowBottom, $w, $t3H, $vals[$cIdx], $al, $bg, 6.3, '', true);
                $curX += $w;
            }
        }

        // tbl4 (vľavo dole: 10 riadkov x 14 pt, spodok na 220 pt -> riadok 0 na 346 pt)
        $t4H = 14;
        $t4Row0Bottom = 220 + (9 * $t4H);
        $t4Data = [
            ['', 'meno', 'dátum', null, null, null],
            ['opravu objednal:', (string) ($sd->client_name ?? ''), $formatDate($sd->client_date), null, $blueFill, $blueFill],
            ['reklamácia opravy:', 'áno', 'nie', null, null, null],
            ['zo dňa:', '', '', null, null, null],
            ['predložený záručný list:', 'áno', 'nie', null, null, null],
            ['dátum predaja:', '', '', null, null, null],
            ['firma (názov, adresa):', '', '', null, $blueFill, null],
            ['', '', '', null, $blueFill, null],
            ['', '', '', null, $blueFill, null],
            ['IČO:', '', '', null, $blueFill, null],
        ];

        foreach ($t4Data as $rIdx => [$c0, $c1, $c2, $bg0, $bg1, $bg2]) {
            $b = $t4Row0Bottom - ($rIdx * $t4H);
            $drawBox(15, $b, 148, $t4H, $c0, 'L', $bg0, 6.8, '', true);
            if ($rIdx >= 6) {
                $drawBox(163, $b, 248, $t4H, $c1, 'L', $blueFill, 6.8, '', true);
            } else {
                $drawBox(163, $b, 124, $t4H, $c1, 'C', $bg1, 6.8, '', true);
                $drawBox(287, $b, 124, $t4H, $c2, 'C', $bg2, 6.8, '', true);
            }
        }

        // Štvorčeky pre reklamáciu (riadok 2 -> b = 318 pt) a záručný list (riadok 4 -> b = 290 pt)
        $drawBox(276, 320, 9, 9, '', 'C', $white, 7, '', true);
        $drawBox(400, 320, 9, 9, '', 'C', $white, 7, '', true);
        $drawBox(276, 292, 9, 9, '', 'C', $white, 7, '', true);
        $drawBox(400, 292, 9, 9, '', 'C', $white, 7, '', true);

        // tbl5 (vpravo dole: 10 riadkov x 14 pt, x = 423 pt)
        $t5Widths = [115, 50, 112, 120];
        $t5Data = [
            ['použité ND', 'ks', 'EUR/ks (bez DPH)', 'EUR celkom (bez DPH)', null, null, null, null],
            [(string) ($sd->part1 ?? ''), $sd->part1_ks !== null ? (string) $sd->part1_ks : '', '', '', $blueFill, $blueFill, null, null],
            [(string) ($sd->part2 ?? ''), $sd->part2_ks !== null ? (string) $sd->part2_ks : '', '', '', $blueFill, $blueFill, null, null],
            [(string) ($sd->part3 ?? ''), $sd->part3_ks !== null ? (string) $sd->part3_ks : '', '', '', $blueFill, $blueFill, null, null],
            [(string) ($sd->part4 ?? ''), $sd->part4_ks !== null ? (string) $sd->part4_ks : '', '', '', $blueFill, $blueFill, null, null],
            [(string) ($sd->part5 ?? ''), $sd->part5_ks !== null ? (string) $sd->part5_ks : '', '', '', $blueFill, $blueFill, null, null],
            [(string) ($sd->part6 ?? ''), $sd->part6_ks !== null ? (string) $sd->part6_ks : '', '', '', $blueFill, $blueFill, null, null],
            ['ubehnuté km', $sd->km !== null ? (string) $sd->km : '', '', '', null, $blueFill, null, null],
            ['odpracované hodiny', $sd->hour !== null ? number_format((float) $sd->hour, 2, '.', '') : '', '', '', null, $blueFill, null, null],
            ['cena za opravu celkom', '', '', '', null, null, null, null],
        ];

        foreach ($t5Data as $rIdx => [$c0, $c1, $c2, $c3, $bg0, $bg1, $bg2, $bg3]) {
            $b = $t4Row0Bottom - ($rIdx * $t4H);
            $vals = [$c0, $c1, $c2, $c3];
            $bgs = [$bg0, $bg1, $bg2, $bg3];
            $curX = 423;
            foreach ($t5Widths as $cIdx => $w) {
                $al = ($rIdx >= 1 && $cIdx === 0) ? 'L' : 'C';
                $drawBox($curX, $b, $w, $t4H, $vals[$cIdx], $al, $bgs[$cIdx], 6.5, '', true);
                $curX += $w;
            }
        }

        // tbl6 (elektronické počítadlá: 4 riadky x 12.5 pt, spodok na 156 pt)
        $t6H = 12.5;
        $t6Row0Bottom = 156 + (3 * $t6H);
        $t6Widths = [105, 70, 70, 70, 70, 70, 70, 70, 70, 70, 70];
        $t6Rows = [
            ['el. počítadlá', '10.10', '10.11', '10.20', '10.21', '10.40', '10.41', '10.42', '10.50', '10.51', '15.30', null],
            ['popis', 'IN', 'OUT', 'COINS IN', 'COINS OUT', 'REFILL', 'HANDPAY', 'REMOTE', 'BET', 'WIN', 'BILLS IN', null],
            ['stav starý / pred', (string) ($sd->p1010 ?? ''), (string) ($sd->p1011 ?? ''), (string) ($sd->p1020 ?? ''), (string) ($sd->p1021 ?? ''), (string) ($sd->p1040 ?? ''), (string) ($sd->p1041 ?? ''), (string) ($sd->p1042 ?? ''), (string) ($sd->p1050 ?? ''), (string) ($sd->p1051 ?? ''), (string) ($sd->p1530 ?? ''), $blueFill],
            ['stav nový / po', (string) ($sd->p1010a ?? ''), (string) ($sd->p1011a ?? ''), (string) ($sd->p1020a ?? ''), (string) ($sd->p1021a ?? ''), (string) ($sd->p1040a ?? ''), (string) ($sd->p1041a ?? ''), (string) ($sd->p1042a ?? ''), (string) ($sd->p1050a ?? ''), (string) ($sd->p1051a ?? ''), (string) ($sd->p1530a ?? ''), $blueFill],
        ];
        foreach ($t6Rows as $rIdx => $row) {
            $b = $t6Row0Bottom - ($rIdx * $t6H);
            $curX = 15;
            foreach ($t6Widths as $cIdx => $w) {
                $al = $cIdx === 0 ? 'L' : 'C';
                $bg = ($cIdx > 0 && $row[11] !== null) ? $row[11] : null;
                $drawBox($curX, $b, $w, $t6H, (string) $row[$cIdx], $al, $bg, 6.2, '', true);
                $curX += $w;
            }
        }

        // tbl7 (mechanické počítadlá: 3 riadky x 12.5 pt, spodok na 105 pt)
        $t7H = 12.5;
        $t7Row0Bottom = 105 + (2 * $t7H);
        $t7Widths = [93, 89, 89, 89, 89, 89, 89, 89, 89];
        $t7Rows = [
            ['mech. počítadlá', 'poz. 1', 'poz. 2', 'poz. 3', 'poz. 4', 'poz. 5', 'poz. 6', 'poz. 7', 'poz. 8', null],
            ['stav starý / pred', (string) ($sd->p1 ?? ''), (string) ($sd->p2 ?? ''), (string) ($sd->p3 ?? ''), (string) ($sd->p4 ?? ''), (string) ($sd->p5 ?? ''), (string) ($sd->p6 ?? ''), (string) ($sd->p7 ?? ''), (string) ($sd->p8 ?? ''), $blueFill],
            ['stav nový / po', (string) ($sd->p1a ?? ''), (string) ($sd->p2a ?? ''), (string) ($sd->p3a ?? ''), (string) ($sd->p4a ?? ''), (string) ($sd->p5a ?? ''), (string) ($sd->p6a ?? ''), (string) ($sd->p7a ?? ''), (string) ($sd->p8a ?? ''), $blueFill],
        ];
        foreach ($t7Rows as $rIdx => $row) {
            $b = $t7Row0Bottom - ($rIdx * $t7H);
            $curX = 15;
            foreach ($t7Widths as $cIdx => $w) {
                $al = $cIdx === 0 ? 'L' : 'C';
                $bg = ($cIdx > 0 && $row[9] !== null) ? $row[9] : null;
                $drawBox($curX, $b, $w, $t7H, (string) $row[$cIdx], $al, $bg, 6.2, '', true);
                $curX += $w;
            }
        }

        // tbl8 (kontrola: y = 67 pt, výška = 22 pt)
        $drawBox(15, 67, 605, 22, 'Kontrolu nastavenia, funkčnosti a finančného stavu prístroja potvrdzujú svojimi podpismi technik a obsluha', 'L', null, 6.5, '', true);
        $drawBox(620, 67, 100, 22, 'vyhovuje', 'C', null, 6.8, '', true);
        $drawBox(720, 67, 100, 22, 'nevyhovuje', 'C', null, 6.8, '', true);

        // tbl9 (podpisy: y = 31 pt, dva riadky po 12 pt -> spodný na 31 pt, horný na 43 pt)
        $techUser = $sd->user ?? null;
        $techName = '';
        if ($techUser) {
            $techName = trim(($techUser->first_name ?? '') . ' ' . ($techUser->last_name ?? ''));
            if ($techName === '') {
                $techName = (string) ($techUser->name ?? $techUser->username ?? '');
            }
        }
        $techPhone = (string) ($techUser->phone ?? '');

        $drawBox(15, 31, 103, 24, 'servisný technik', 'C', null, 6.5, '', true);
        $drawBox(118, 43, 100, 12, 'meno', 'C', null, 6.2, '', true);
        $drawBox(218, 43, 100, 12, 'podpis', 'C', null, 6.2, '', true);
        $drawBox(318, 43, 100, 12, 'telefón', 'C', null, 6.2, '', true);

        $drawBox(118, 31, 100, 12, $techName, 'C', $blueFill, 6.5, '', true);
        $drawBox(218, 31, 100, 12, '', 'C', null, 6.5, '', true);
        $drawBox(318, 31, 100, 12, $techPhone, 'C', $blueFill, 6.5, '', true);

        $drawBox(418, 31, 102, 24, 'za prevádzkovateľa', 'C', null, 6.5, '', true);
        $drawBox(520, 43, 100, 12, 'meno', 'C', null, 6.2, '', true);
        $drawBox(620, 43, 100, 12, 'podpis', 'C', null, 6.2, '', true);
        $drawBox(720, 43, 100, 12, 'telefón', 'C', null, 6.2, '', true);

        $drawBox(520, 31, 100, 12, '', 'C', null, 6.2, '', true);
        $drawBox(620, 31, 100, 12, '', 'C', null, 6.2, '', true);
        $drawBox(720, 31, 100, 12, '', 'C', null, 6.2, '', true);

        // Poznámka na úplnom spodku
        $drawBox(15, 16, 400, 12, 'pozn. modré kolónky vypĺňa servisný pracovník', 'L', null, 7.2, '', false);

        // Červené krížiky "X" (reklamácia, záručný list, operátor)
        $clX = !empty($sd->claims) ? 276 : 400;
        $wX = !empty($sd->warranty_list) ? 276 : 400;
        $drawBox($clX, 320, 9, 9, 'X', 'C', null, 8.5, 'B', false, $red);
        $drawBox($wX, 292, 9, 9, 'X', 'C', null, 8.5, 'B', false, $red);

        $opX = match (strtoupper(trim((string) ($sd->operator ?? '')))) {
            'UNIFIN' => 71,
            'EWS' => 179,
            'CBG' => 287,
            default => null,
        };
        if ($opX !== null) {
            $drawBox($opX, 525, 10, 10, 'X', 'C', null, 9, 'B', false, $red);
        }

        return $pdf->Output('', 'S');
    }
}