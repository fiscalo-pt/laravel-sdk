# Fiscalo Laravel SDK

SDK Laravel da Fiscalo com service provider, facade e configuração publishable.

## Recursos

- `Fiscalo::client()`
- `Fiscalo::customers()`
- `Fiscalo::items()`
- `Fiscalo::documentSeries()`
- `Fiscalo::documents()`
- `Fiscalo::pdf()`

## Exemplo

```php
use Fiscalo\Laravel\Facades\Fiscalo;

$document = Fiscalo::documents()->create([
    'customer_id' => $customerId,
    'series_id' => $seriesId,
    'document_type' => 'invoice',
], 'laravel-sdk-doc-001');
```

## Publicar config

```bash
php artisan vendor:publish --tag=fiscalo-config
```

## Exemplos

- `examples/create-invoice.php`
