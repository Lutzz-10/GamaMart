<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    private const MONTHS = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    public function index(Request $request): View
    {
        $period = $this->reportPeriod($request);
        $baseQuery = $this->filteredOrders($period);

        $totalRevenue = (clone $baseQuery)->sum('total_price');
        $totalTransactions = (clone $baseQuery)->count();
        $completedTransactions = (clone $baseQuery)->where('status', Order::STATUS_COMPLETED)->count();

        $orders = $baseQuery->latest()->paginate(15)->withQueryString();

        return view('admin.reports.index', [
            'orders' => $orders,
            'totalRevenue' => $totalRevenue,
            'totalTransactions' => $totalTransactions,
            'completedTransactions' => $completedTransactions,
            'month' => $period->month,
            'year' => $period->year,
            'months' => self::MONTHS,
        ]);
    }

    public function export(Request $request): BinaryFileResponse
    {
        $period = $this->reportPeriod($request);
        $orders = $this->filteredOrders($period)
            ->latest()
            ->get();
        $filePath = $this->createXlsxFile($orders);
        $fileName = sprintf(
            'laporan-penjualan-%s-%d.xlsx',
            strtolower(self::MONTHS[$period->month]),
            $period->year,
        );

        return response()
            ->download($filePath, $fileName, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])
            ->deleteFileAfterSend(true);
    }

    private function reportPeriod(Request $request): Carbon
    {
        $validated = $request->validate([
            'month' => ['nullable', 'integer', 'between:1,12'],
            'year' => ['nullable', 'integer', 'between:1900,9999'],
        ]);

        return Carbon::create(
            (int) ($validated['year'] ?? now()->year),
            (int) ($validated['month'] ?? now()->month),
            1,
        )->startOfMonth();
    }

    /**
     * @return Builder<Order>
     */
    private function filteredOrders(Carbon $period): Builder
    {
        return Order::query()
            ->with('user')
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->whereDate('created_at', '>=', $period->toDateString())
            ->whereDate('created_at', '<=', $period->copy()->endOfMonth()->toDateString());
    }

    /**
     * @param  Collection<int, Order>  $orders
     */
    private function createXlsxFile(Collection $orders): string
    {
        if (! class_exists(\ZipArchive::class)) {
            throw new RuntimeException('The ZIP extension is required to export XLSX files.');
        }

        $filePath = tempnam(sys_get_temp_dir(), 'gamamart-report-');

        if ($filePath === false) {
            throw new RuntimeException('Unable to create a temporary XLSX file.');
        }

        $archive = new \ZipArchive;
        $openResult = $archive->open($filePath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);

        if ($openResult !== true) {
            unlink($filePath);

            throw new RuntimeException('Unable to open the temporary XLSX file.');
        }

        $entries = [
            '[Content_Types].xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
                .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
                .'<Default Extension="xml" ContentType="application/xml"/>'
                .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
                .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
                .'</Types>',
            '_rels/.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
                .'</Relationships>',
            'xl/workbook.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
                .'<sheets><sheet name="Laporan Penjualan" sheetId="1" r:id="rId1"/></sheets>'
                .'</workbook>',
            'xl/_rels/workbook.xml.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
                .'</Relationships>',
            'xl/worksheets/sheet1.xml' => $this->worksheetXml($orders),
        ];

        foreach ($entries as $entryName => $contents) {
            if (! $archive->addFromString($entryName, $contents)) {
                $archive->close();
                unlink($filePath);

                throw new RuntimeException('Unable to write the XLSX workbook.');
            }
        }

        if (! $archive->close()) {
            unlink($filePath);

            throw new RuntimeException('Unable to finish the XLSX workbook.');
        }

        return $filePath;
    }

    /**
     * @param  Collection<int, Order>  $orders
     */
    private function worksheetXml(Collection $orders): string
    {
        $worksheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';
        $headers = ['No. Pesanan', 'Pelanggan', 'Tanggal', 'Status', 'Total (Rp)'];
        $worksheet .= '<row r="1">';

        foreach ($headers as $index => $header) {
            $worksheet .= $this->inlineStringCell(chr(65 + $index).'1', $header);
        }

        $worksheet .= '</row>';

        foreach ($orders as $index => $order) {
            $row = $index + 2;
            $worksheet .= '<row r="'.$row.'">'
                .$this->inlineStringCell('A'.$row, $order->order_number)
                .$this->inlineStringCell('B'.$row, $order->user?->name ?? '-')
                .$this->inlineStringCell('C'.$row, $order->created_at?->format('Y-m-d H:i:s') ?? '')
                .$this->inlineStringCell('D'.$row, $order->status)
                .'<c r="E'.$row.'"><v>'.(string) $order->total_price.'</v></c>'
                .'</row>';
        }

        return $worksheet.'</sheetData></worksheet>';
    }

    private function inlineStringCell(string $reference, string $value): string
    {
        return '<c r="'.$reference.'" t="inlineStr"><is><t xml:space="preserve">'
            .htmlspecialchars($value, ENT_QUOTES | ENT_XML1, 'UTF-8')
            .'</t></is></c>';
    }
}
