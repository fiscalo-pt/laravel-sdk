<?php

declare(strict_types=1);

use Fiscalo\Laravel\Facades\Fiscalo;
use Illuminate\Contracts\Console\Kernel;

require dirname(__DIR__, 3).'/vendor/autoload.php';

$app = require dirname(__DIR__, 3).'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$customer = Fiscalo::customers()->create([
    'name' => 'Cliente Laravel SDK',
    'customer_type' => 'company',
    'country' => 'PT',
    'email' => 'laravel-sdk@example.pt',
])->data();

$item = Fiscalo::items()->create([
    'type' => 'service',
    'name' => 'Subscrição Fiscalo',
    'unit' => 'un',
    'unit_price' => 99.00,
])->data();

$series = Fiscalo::documentSeries()->create([
    'document_type' => 'invoice',
    'code' => 'LAR',
    'description' => 'Série criada pelo exemplo do Laravel SDK',
])->data();

$document = Fiscalo::documents()->create([
    'customer_id' => $customer['id'],
    'series_id' => $series['id'],
    'document_type' => 'invoice',
    'source' => 'api',
], idempotencyKey: 'laravel-sdk-example-invoice-001')->data();

Fiscalo::documents()->addLine($document['id'], [
    'item_id' => $item['id'],
    'quantity' => '1.000000',
]);

$issuedDocument = Fiscalo::documents()->issue($document['id'], [
    'metadata' => [
        'origin' => 'laravel-sdk-example',
    ],
])->data();

$pdfMetadata = Fiscalo::documents()->generatePdf($document['id'])->data();

printf("Documento emitido: %s\n", $issuedDocument['document_number'] ?? $issuedDocument['id']);
printf("PDF pronto em: %s\n", $pdfMetadata['download_url'] ?? 'n/a');
