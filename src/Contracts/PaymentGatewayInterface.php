<?php

declare(strict_types=1);

namespace PesanMenu\Contracts;

interface PaymentGatewayInterface
{
    /**
     * @param array<string,mixed> $order
     * @param list<array<string,mixed>> $items
     * @param array<string,mixed> $customer
     * @return array{transaction_id:string, qr_url:string, transaction_status?:string}
     */
    public function createCharge(array $order, array $items, array $customer): array;

    /**
     * @return array<string,mixed>
     */
    public function status(string $orderId): array;

    /**
     * @return array<string,mixed>
     */
    public function refund(string $orderId, int $amount, string $reason): array;

    /**
     * @param array<string,mixed> $payload
     */
    public function verifyNotification(array $payload): bool;
}
