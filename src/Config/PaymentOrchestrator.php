<?php

namespace Mhmfajar\PaymentOrchestratorCodeIgniter\Config;

use CodeIgniter\Config\BaseConfig;
use Mhmfajar\PaymentOrchestrator\Gateways\DokuGateway;
use Mhmfajar\PaymentOrchestrator\Gateways\DuitkuGateway;
use Mhmfajar\PaymentOrchestrator\Gateways\MidtransGateway;
use Mhmfajar\PaymentOrchestrator\Gateways\XenditGateway;

/**
 * CodeIgniter 4 config object mirroring the core array configuration.
 */
class PaymentOrchestrator extends BaseConfig
{
    /**
     * Default gateway name used when a request does not prefer one.
     *
     * @var string
     */
    public $default = 'midtrans';

    /**
     * Fallback gateway sequence by primary gateway.
     *
     * @var array
     */
    public $fallbacks = array(
        'midtrans' => array('duitku', 'xendit', 'doku'),
        'duitku' => array('midtrans', 'xendit', 'doku'),
        'xendit' => array('midtrans', 'duitku', 'doku'),
        'doku' => array('midtrans', 'duitku', 'xendit'),
    );

    /**
     * Gateway driver and credential configuration.
     *
     * @var array
     */
    public $gateways = array(
        'midtrans' => array(
            'driver' => MidtransGateway::class,
            'server_key' => '',
            'client_key' => '',
            'merchant_id' => '',
            'is_production' => false,
            'callback_url' => '',
        ),
        'duitku' => array(
            'driver' => DuitkuGateway::class,
            'merchant_code' => '',
            'api_key' => '',
            'is_production' => false,
            'callback_url' => '',
            'return_url' => '',
        ),
        'xendit' => array(
            'driver' => XenditGateway::class,
            'secret_key' => '',
            'callback_token' => '',
            'is_production' => false,
            'callback_url' => '',
        ),
        'doku' => array(
            'driver' => DokuGateway::class,
            'client_id' => '',
            'secret_key' => '',
            'is_production' => false,
            'callback_url' => '',
        ),
    );

    /**
     * Fallback behavior configuration.
     *
     * @var array
     */
    public $fallback = array(
        'enabled' => true,
        'max_attempts' => 3,
    );

    /**
     * Database table names used by the adapter store.
     *
     * @var array
     */
    public $tables = array(
        'payments' => 'payments',
        'payment_attempts' => 'payment_attempts',
    );
}
