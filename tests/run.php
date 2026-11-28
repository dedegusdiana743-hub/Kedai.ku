<?php

declare(strict_types=1);

$app = require dirname(__DIR__) . '/src/bootstrap.php';

function expect(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('FAIL: ' . $message);
    }
}

$pricing = new PesanMenu\Services\PricingService();
$totals = $pricing->calculate([
    ['price' => 18000, 'quantity' => 2],
    ['price' => 5000, 'quantity' => 1],
], ['shipping_fee' => 7000, 'tax_rate' => 10], 'DELIVERY');
expect($totals['subtotal'] === 41000, 'subtotal harus dihitung dari harga x jumlah');
expect($totals['shipping_fee'] === 7000, 'ongkir hanya untuk delivery');
expect($totals['tax_amount'] === 4100, 'pajak harus dibulatkan ke rupiah');
expect($totals['total'] === 52100, 'total harus sama dengan subtotal + ongkir + pajak');

$pickup = $pricing->calculate([['price' => 10000, 'quantity' => 1]], ['shipping_fee' => 7000, 'tax_rate' => 10], 'PICKUP');
expect($pickup['shipping_fee'] === 0, 'pickup tidak memakai ongkir antar');
expect(PesanMenu\Services\OrderService::canTransition('PENDING_CONFIRMATION', 'ACCEPTED'), 'transisi diterima harus valid');
expect(!PesanMenu\Services\OrderService::canTransition('COMPLETED', 'CANCELLED'), 'status final tidak boleh dibatalkan');
expect(!PesanMenu\Services\OrderService::canTransition('PENDING_CONFIRMATION', 'COMPLETED'), 'transisi lompat harus ditolak');

$weakRejected = false;
try {
    PesanMenu\Services\PasswordResetService::validatePassword('short');
} catch (InvalidArgumentException) {
    $weakRejected = true;
}
expect($weakRejected, 'password lemah harus ditolak');

$gateway = new PesanMenu\Services\MidtransClient('test-server-key', false, 'gopay', 5);
$notification = [
    'order_id' => 'PM-TEST-001',
    'status_code' => '200',
    'gross_amount' => '52100.00',
    'transaction_status' => 'settlement',
    'signature_key' => hash('sha512', 'PM-TEST-001' . '200' . '52100.00' . 'test-server-key'),
];
expect($gateway->verifyNotification($notification), 'signature Midtrans valid harus diterima');
$notification['gross_amount'] = '999.00';
expect(!$gateway->verifyNotification($notification), 'signature dengan nominal berbeda harus ditolak');
expect($gateway instanceof PesanMenu\Contracts\PaymentGatewayInterface, 'MidtransClient harus implement PaymentGatewayInterface');

// ---- Skenario tambahan (C2) -------------------------------------------------

// CartService: clamp 1..99, isolasi per toko, update/remove/clear.
$_SESSION = [];
$cart = new PesanMenu\Services\CartService();
$cart->add(1, 5, 2);
$cart->add(1, 5, 3); // menjumlah -> 5
expect($cart->all(1)[5] === 5, 'keranjang menjumlah jumlah');
$cart->add(1, 5, 999); // clamp 99
expect($cart->all(1)[5] === PesanMenu\Services\CartService::MAX_QUANTITY, 'keranjang clamp maks 99');
$cart->update(1, 5, 0); // hapus
expect(!isset($cart->all(1)[5]), 'update quantity 0 menghapus item');
$cart->add(1, 7, 1);
$cart->add(2, 9, 1); // toko lain terpisah
expect($cart->all(1) === [7 => 1], 'keranjang per toko terisolasi');
$cart->remove(1, 7);
expect($cart->all(1) === [], 'remove mengosongkan item');
$cart->add(2, 9, 1);
$cart->clear(2);
expect($cart->all(2) === [], 'clear mengosongkan keranjang toko');
$cart->add(1, -5, 1); // menu id tidak valid diabaikan
expect($cart->all(1) === [], 'menu id tidak valid diabaikan');

// CSRF.
expect(!PesanMenu\Core\Csrf::validate(''), 'CSRF kosong ditolak');
expect(!PesanMenu\Core\Csrf::validate('wrong-token'), 'CSRF salah ditolak');
expect(PesanMenu\Core\Csrf::validate(PesanMenu\Core\Csrf::token()), 'CSRF token benar diterima');

// Output escaping.
expect(e('<script>"x"&\'') === '&lt;script&gt;&quot;x&quot;&amp;&#039;', 'e() melakukan escaping HTML');
expect(e('<b>x</b>') === '&lt;b&gt;x&lt;/b&gt;', 'e() meng-escape tag');

// Flash + old.
$_SESSION = [];
PesanMenu\Core\Flash::set('success', 'ok');
expect(PesanMenu\Core\Flash::get('success') === 'ok', 'flash success');
expect(PesanMenu\Core\Flash::get('success') === null, 'flash sekali pakai');
remember_old(['name' => 'Budi', 'qty' => '2']);
expect(old('name') === 'Budi', 'old membaca nilai');
expect(old('name') === 'Budi', 'old tidak menghapus (multi-baca)');
expect(old('missing', 'def') === 'def', 'old default');
clear_old();
expect(old('name') === '', 'clear_old mengosongkan');

// PaymentException.
$pe = new PesanMenu\Exceptions\PaymentException('gagal', 422, 'AMOUNT_MISMATCH');
expect($pe->httpStatus === 422 && $pe->getErrorCode() === 'AMOUNT_MISMATCH', 'PaymentException status & kode');

// Pricing edge cases.
$pricing = new PesanMenu\Services\PricingService();
$invalidQty = false;
try { $pricing->calculate([['price' => 1000, 'quantity' => 0]], ['tax_rate' => 10], 'PICKUP'); } catch (InvalidArgumentException) { $invalidQty = true; }
expect($invalidQty, 'quantity 0 ditolak');
$invalidPrice = false;
try { $pricing->calculate([['price' => -1, 'quantity' => 1]], ['tax_rate' => 10], 'PICKUP'); } catch (InvalidArgumentException) { $invalidPrice = true; }
expect($invalidPrice, 'harga negatif ditolak');
$invalidTax = false;
try { $pricing->calculate([['price' => 1000, 'quantity' => 1]], ['tax_rate' => 150], 'PICKUP'); } catch (InvalidArgumentException) { $invalidTax = true; }
expect($invalidTax, 'tarif pajak >100 ditolak');
$delivery = $pricing->calculate([['price' => 10000, 'quantity' => 1]], ['shipping_fee' => 5000, 'tax_rate' => 10], 'DELIVERY');
expect($delivery['shipping_fee'] === 5000, 'ongkir hanya untuk DELIVERY');

// State machine.
expect(!PesanMenu\Services\OrderService::canTransition('PENDING_PAYMENT', 'PENDING_CONFIRMATION'), 'QRIS belum bayar tak bisa manual dikonfirmasi');
expect(PesanMenu\Services\OrderService::canTransition('PENDING_PAYMENT', 'CANCELLED'), 'QRIS belum bayar bisa dibatalkan');
expect(!PesanMenu\Services\OrderService::canTransition('COMPLETED', 'ACCEPTED'), 'status final tak bisa mundur');
expect(!PesanMenu\Services\OrderService::canTransition('ACCEPTED', 'READY_FOR_PICKUP'), 'transisi lompat ditolak');

ob_start();
$app->render('errors/404', ['title' => 'Test 404']);
$html = (string) ob_get_clean();
expect(str_contains($html, '<!doctype html>'), 'layout harus merender wrapper HTML');
expect(str_contains($html, 'Test 404'), 'judul error harus dirender');

echo "OK: pricing, state transition, signature, and render tests passed.\n";
