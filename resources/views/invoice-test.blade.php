<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>فاتورة</title>
<style>
  body {
    background: #fff;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 2rem 1rem 6rem;
    min-height: 100vh;
    font-family: "Tahoma", "Arial", sans-serif;
    color: #000;
  }
  .receipt {
    position: relative;
    background: #fff;
    width: 280px;
    padding: 20px 22px 30px;
    box-sizing: border-box;
    filter: drop-shadow(0 2px 3px rgb(0 0 0 / 0.15));
    border-top: 1px solid transparent;
  }
  .receipt::before {
    content: '';
    position: absolute;
    top: -5px; left: 0; right: 0;
    height: 4px;
    background: repeating-linear-gradient(
      to right, #fff, #fff 2px, #eee 3px, #fff 4px
    );
    clip-path: polygon(0 100%, 4% 80%, 8% 100%, 12% 80%, 18% 100%, 22% 80%, 
                      26% 100%, 30% 80%, 36% 100%, 40% 80%, 46% 100%, 50% 80%, 
                      56% 100%, 60% 80%, 66% 100%, 70% 80%, 76% 100%, 80% 80%, 
                      86% 100%, 90% 80%, 96% 100%, 100% 80%, 100% 100%, 0 100%);
  }
  .receipt::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 4px;
    background: repeating-linear-gradient(
      to right, #fff, #fff 2px, #eee 3px, #fff 4px
    );
    clip-path: polygon(0 0, 4% 20%, 8% 0, 12% 20%, 18% 0, 22% 20%, 
                      26% 0, 30% 20%, 36% 0, 40% 20%, 46% 0, 50% 20%, 
                      56% 0, 60% 20%, 66% 0, 70% 20%, 76% 0, 80% 20%, 
                      86% 0, 90% 20%, 96% 0, 100% 20%, 100% 0, 0 0);
  }
  .header-text {
    font-weight: 700;
    font-size: 18px;
    text-align: center;
    margin-bottom: 18px;
  }
  .total-box {
    border: 1px solid #000;
    padding: 12px 0;
    margin: 0 auto 14px;
    text-align: center;
  }
  .total-box .label {
    font-size: 11px;
    margin-bottom: 4px;
  }
  .total-box .price {
    font-weight: 800;
    font-size: 20px;
  }
  .line-header {
    display: flex;
    justify-content: space-between;
    font-weight: 600;
    font-size: 12px;
    border-bottom: 1.5px solid #000;
    padding-bottom: 4px;
    margin-bottom: 4px;
  }
  .items-list { font-size: 12px; }
  .item-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 2px;
  }
  .item-subdesc {
    font-size: 11px;
    color: #777;
    margin-right: 10px;
  }
  .dotted-line {
    border-bottom: 1.5px dotted #000;
    margin: 6px 0;
  }
  .summary-row {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    margin-bottom: 6px;
  }
  .summary-row strong { font-weight: 700; }
  .solid-line {
    height: 1px;
    background-color: #000;
    margin: 10px 0;
  }
  .footer {
    text-align: center;
    font-size: 11px;
    margin-top: 14px;
    color: #444;
  }

</style>
</head>
<body>
  <main class="receipt">
    <h1 class="header-text">Pet Planet Kuwait</h1>

    <section class="total-box">
      <div class="label">إجمالي</div>
      <div class="price">{{ number_format($total, 3) }} KWD</div>
    </section>

    <div class="line-header">
      <div>المنتج</div>
      <div>السعر</div>
    </div>

    <div class="items-list">
      @foreach($items as $item)
        <div class="item-row">
          <div>{{ $item['name'] }}</div>
          <div>{{ number_format($item['qty'] * $item['price'], 3) }} KWD</div>
        </div>
        <div class="item-subdesc">
          ({{ $item['qty'] }} × {{ number_format($item['price'], 3) }} KWD)
        </div>
      @endforeach
    </div>

    <div class="dotted-line"></div>

    <div class="summary-row">
      <div>الإجمالي الجزئي</div>
      <div>{{ number_format($subtotal, 3) }} KWD</div>
    </div>
    <div class="summary-row">
      <strong>الإجمالي</strong>
      <strong>{{ number_format($total, 3) }} KWD</strong>
    </div>

    <div class="solid-line"></div>

    <footer class="footer">
      <div>{{ $date }}</div>
            <div>Receipt: #{{$receipt_no}}</div>

      {{-- <div>رقم الفاتورة: #{{ $receipt_no }}</div> --}}
    </footer>
  </main>

</body>
</html>
