<?php

namespace App\Exports;

use App\Models\SellerOrder;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SellerOrdersExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $filters;

    protected $sellerId;

    public function __construct(array $filters, int $sellerId)
    {
        $this->filters = $filters;
        $this->sellerId = $sellerId;
    }

    public function collection()
    {
        $query = SellerOrder::with('user', 'items.sellerStock.product')
            ->where('seller_id', $this->sellerId)
            ->where('payment_verified', true);

        if (! empty($this->filters['from'])) {
            $query->whereDate('created_at', '>=', $this->filters['from']);
        }
        if (! empty($this->filters['to'])) {
            $query->whereDate('created_at', '<=', $this->filters['to']);
        }
        if (! empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }
        if (! empty($this->filters['product'])) {
            $query->whereHas('items.sellerStock.product', fn ($q) => $q->where('name_product', 'like', '%'.$this->filters['product'].'%'));
        }

        return $query->latest()->get();
    }

    public function headings(): array
    {
        return ['#', 'Customer', 'Products', 'Total', 'Status', 'Date'];
    }

    public function map($order): array
    {
        return [
            $order->id,
            $order->user->name,
            $order->items->map(fn ($i) => $i->sellerStock->product->name_product.' x'.$i->quantity)->join(', '),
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
