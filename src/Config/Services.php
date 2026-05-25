<?php

namespace Mhmfajar\PaymentOrchestratorCodeIgniter\Config;

use CodeIgniter\Config\BaseService;
use Mhmfajar\PaymentOrchestrator\PaymentOrchestrator as CorePaymentOrchestrator;
use Mhmfajar\PaymentOrchestratorCodeIgniter\Storage\CodeIgniterPaymentStore;

/**
 * CodeIgniter service factory for constructing the core orchestrator.
 */
class Services extends BaseService
{
    /**
     * Build or return the shared payment orchestrator service.
     *
     * @param bool $getShared Whether to return the shared service instance.
     * @return CorePaymentOrchestrator Payment orchestrator service.
     */
    public static function paymentOrchestrator($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('paymentOrchestrator');
        }

        $config = config(PaymentOrchestrator::class);
        $store = new CodeIgniterPaymentStore(db_connect(), $config->tables);

        // Convert the CodeIgniter config object back into the core package's array contract.
        return CorePaymentOrchestrator::make(array(
            'default' => $config->default,
            'fallbacks' => $config->fallbacks,
            'gateways' => $config->gateways,
            'fallback' => $config->fallback,
            'tables' => $config->tables,
        ))->setStore($store);
    }
}
