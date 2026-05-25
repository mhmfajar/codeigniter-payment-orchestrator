# CodeIgniter 4 Payment Orchestrator Adapter

<!-- CodeIgniter adapter usage notes for config, service registration, models, and storage. -->

Register the package through Composer, publish or copy the config/migration into the application, then use the service:

```php
$payment = service('paymentOrchestrator');

$response = $payment->create(array(
    'order_id' => 'INV-001',
    'amount' => 150000,
    'customer_name' => 'Mhmfajar',
    'customer_email' => 'mhmfajar@example.com',
));

return redirect()->to($response->getPaymentUrl());
```

Callback:

```php
$payload = $this->request->getJSON(true);

if (! is_array($payload)) {
    $payload = $this->request->getPost();
}

$response = service('paymentOrchestrator')->handleCallback($gateway, $payload);
```
