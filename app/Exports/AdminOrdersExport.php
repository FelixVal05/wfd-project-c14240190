<?php

namespace App\Exports;

use App\Models\AdminOrder;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AdminOrdersExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $filters;

    public function __construct(array $filters)
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = AdminOrder::with('seller', 'items.product');

        if (! empty($this->filters['from'])) {
            $query->whereDate('created_at', '>=', $this->filters['from']);
        }
        if (! empty($this->filters['to'])) {
            $query->whereDate('created_at', '<=', $this->filters['to']);
        }
        if (! empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }
        if (! empty($this->filters['seller'])) {
            $query->whereHas('seller', fn ($q) => $q->where('name', 'like', '%'.$this->filters['seller'].'%'));
        }

        return $query->latest()->get();
    }

    public function headings(): array
    {
        return ['#', 'Seller', 'Products', 'Total', 'Status', 'Date'];
    }

    public function map($order): array
    {
        return [
            $order->id,
            $order->seller->name,
            $order->items->map(fn ($i) => $i->product->name_product.' x'.$i->quantity)->join(', '),
            'Rp '.number_format($order->total_price, 0, ',', '.'),
            ucfirst($order->status),
            $order->created_at->format('d M Y'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
