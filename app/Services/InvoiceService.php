<?php

namespace App\Services;

use Carbon\Carbon;

class InvoiceService
{
    public function getItems(): array
    {
        return [
            ['name' => 'اقلام', 'qty' => 1, 'price' => 10],
            ['name' => 'لابتوب', 'qty' => 2, 'price' => 5],
        ];
    }

    public function calculateSubtotal(array $items): float
    {
        return collect($items)->sum(fn($item) => $item['qty'] * $item['price']);
    }

    public function getData(): array
    {
        $items = $this->getItems();
        $subtotal = $this->calculateSubtotal($items);
        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'total' => $subtotal,
            'date' => Carbon::now()->locale('ar')->translatedFormat('d F Y - h:i A'),
            'receipt_no' => '19-1001',
        ];
    }
}
