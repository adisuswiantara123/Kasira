<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk {{ $transaction->invoice_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Courier New', monospace; font-size: 12px; width: 280px; padding: 16px; }
        .center { text-align: center; }
        .store-name { font-size: 20px; font-weight: bold; letter-spacing: 1px; }
        .separator { border-top: 1px dashed #000; margin: 8px 0; }
        .row { display: flex; justify-content: space-between; margin-bottom: 3px; }
        .item-name { font-weight: bold; }
        .item-detail { color: #444; padding-left: 8px; }
        .total-row { font-size: 14px; font-weight: bold; border-top: 2px solid #000; padding-top: 6px; margin-top: 4px; }
        .footer { text-align: center; margin-top: 12px; font-size: 11px; color: #555; }
    </style>
</head>
<body>
    <div class="center">
        <div class="store-name">KASIRA POS</div>
        <div style="font-size:11px;color:#555;margin-top:2px">Point of Sale System</div>
    </div>
    <div class="separator"></div>
    <div class="row"><span>No. Invoice</span><span>{{ $transaction->invoice_number }}</span></div>
    <div class="row"><span>Kasir</span><span>{{ $transaction->user->name }}</span></div>
    <div class="row"><span>Tanggal</span><span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span></div>
    <div class="row"><span>Pembayaran</span><span>{{ strtoupper($transaction->payment_method) }}</span></div>
    <div class="separator"></div>

    @foreach($transaction->details as $detail)
    <div class="item-name">{{ $detail->product_name }}</div>
    <div class="row item-detail">
        <span>{{ $detail->quantity }} x Rp {{ number_format($detail->price,0,',','.') }}</span>
        <span>Rp {{ number_format($detail->subtotal,0,',','.') }}</span>
    </div>
    @endforeach

    <div class="separator"></div>
    <div class="row"><span>Subtotal</span><span>Rp {{ number_format($transaction->subtotal,0,',','.') }}</span></div>
    <div class="row"><span>PPN (11%)</span><span>Rp {{ number_format($transaction->tax,0,',','.') }}</span></div>
    <div class="row total-row"><span>TOTAL</span><span>Rp {{ number_format($transaction->total_amount,0,',','.') }}</span></div>
    @if($transaction->payment_method === 'cash')
    <div class="row" style="margin-top:6px"><span>Dibayar</span><span>Rp {{ number_format($transaction->paid_amount,0,',','.') }}</span></div>
    <div class="row" style="font-weight:bold"><span>Kembalian</span><span>Rp {{ number_format($transaction->change_amount,0,',','.') }}</span></div>
    @endif
    <div class="separator"></div>
    <div class="footer">
        <p>Terima kasih telah berbelanja!</p>
        <p>Barang yang sudah dibeli tidak</p>
        <p>dapat dikembalikan.</p>
    </div>
</body>
</html>
