<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use Barryvdh\DomPDF\Facade\Pdf;
use Mpdf\Mpdf;
use App\Services\InvoiceService;


class InvoiceController extends Controller
{
    //
        protected $invoice;

 public function __construct(InvoiceService $invoice)
    {
        $this->invoice = $invoice;
    }


public function generate()
{
    // ترجع اراي  تحتوي علي
    // (sub,total,date,receipt-no,items)

            $data = $this->invoice->getData();

    // إعداد mPDF
    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'default_font' => 'Amiri',   
        'directionality' => 'rtl',
        'format' => [74, 200], 
        'margin_left' => 0,
        'margin_right' => 0,
        'margin_top' => 10,
        'margin_bottom' => 0,    ]);

    // تحميل الـ Blade
    $html = view('invoice', $data)->render();

    
    // كتابة HTML داخل PDF
    $mpdf->WriteHTML($html);

    // إخراج PDF
    return response($mpdf->Output('receipt.pdf', 'I'))
        ->header('Content-Type', 'application/pdf');
}

// 

    public function test()
{
    $items = [
        ['name' => ' اقلام', 'qty' => 1, 'price' => 10],
        ['name' => 'لابتوب ', 'qty' => 2, 'price' => 5],
    ];

    $subtotal = collect($items)->sum(fn($item) => $item['qty'] * $item['price']);
    $total = $subtotal;

    $data = [
        'items' => $items,
        'subtotal' => $subtotal,
        'total' => $total,
        'date' => \Carbon\Carbon::now()
            ->locale('ar')
            ->translatedFormat('d F Y - h:i A'),

        'receipt_no' => '19-1001'
    ];

    return view('invoice-test', $data);
}

}
