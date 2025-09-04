<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>فاتورة</title>
<style>
  body {
    font-family: "amiri", sans-serif;
    color: #000;
    direction: rtl;
    font-size: 12px;
  }
  .receipt {
    width: 250px;
    margin: 0 auto;
    padding: 10px;
    border: 1px solid #000;
  }
  .header-text {
    text-align: center;
    font-weight: bold;
    font-size: 16px;
    margin-bottom: 10px;
  }
  .total-box {
    border: 1px solid #000;
    text-align: center;
    padding: 8px;
    margin: 10px 0;
  }
  .line-header, .item-row, .summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 4px;
  }
  .item-subdesc {
    font-size: 10px;
    color: #555;
    margin-bottom: 4px;
  }
  .dotted-line {
    border-bottom: 1px dotted #000;
    margin: 6px 0;
  }
  .solid-line {
    border-bottom: 1px solid #000;
    margin: 6px 0;
  }
  .footer {
    text-align: center;
    font-size: 10px;
    margin-top: 10px;
  }
</style>
</head>
<body>
  <main class="receipt">
    <h1 class="header-text">Pet Planet Kuwait</h1>

    <section class="total-box">
      <div>إجمالي</div>
      <div>{{ number_format($total, 3) }} KWD</div>
    </section>

    <div class="line-header">
      {{-- <div>المنتج</div>
      <div>السعر</div> --}}
    </div>
<table style="width: 100%; border-collapse: collapse; font-family: 'amiri'; margin-top: 10px;">
    <thead>
        <tr>
            <th style="text-align: right; border-bottom: 1px solid #000; padding: 6px;">المنتج</th>
            <th style="text-align: left; border-bottom: 1px solid #000; padding: 6px;">السعر</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($items as $item)
            <tr>
                <td style="text-align: right; padding: 6px;">
                    {{ $item['name'] }}
                    <div style="font-size: 12px; color: #777;">
                        (KWD {{ number_format($item['price'], 3) }} × {{ $item['qty'] }})
                    </div>
                </td>
                <td style="text-align: left; padding: 6px;">
                    KWD {{ number_format($item['price'] * $item['qty'], 3) }}

                </td>

            </tr>
        @endforeach
    </tbody>
</table>
<div class="dotted-line" style="border-bottom: 1px dotted #000; margin: 8px 0;"></div>

<table style="width: 100%; border-collapse: collapse; font-family: 'amiri';">
    
        <tr>
            <td style="text-align: right; font-size: 14px; padding: 6px;">الإجمالي الجزئي</td>
            <td style="text-align: left; font-size: 14px; padding: 6px;">
                KWD {{ number_format($subtotal, 3) }}
            </td>
        </tr>
        <tr>
            <td style="text-align: right; font-size: 16px; font-weight: bold; padding: 6px;">الإجمالي</td>
            <td style="text-align: left; font-size: 16px; font-weight: bold; padding: 6px;">
                KWD {{ number_format($total, 3) }}
            </td>
        </tr>
    </tfoot>
</table>


    <div class="solid-line"></div>

    <footer class="footer">
      <div>{{ $date }}</div>
      <div>Receipt: #{{ $receipt_no }}</div>
    </footer>
  </main>
</body>
</html>
