<?php

namespace Mhmfajar\PaymentOrchestratorCodeIgniter\Models;

use CodeIgniter\Model;

/**
 * Optional CodeIgniter model for application-level access to gateway attempts.
 */
class PaymentAttemptModel extends Model
{
    /**
     * Payment attempts table name.
     *
     * @var string
     */
    protected $table = 'payment_attempts';

    /**
     * Primary key column.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * Columns that can be set by the model.
     *
     * @var array
     */
    protected $allowedFields = array(
        'payment_id',
        'gateway',
        'gateway_order_id',
        'gateway_transaction_id',
        'status',
        'payment_url',
        'qr_string',
        'va_number',
        'error_code',
        'error_message',
        'failure_reason',
        'is_active',
        'raw_request',
        'raw_response',
    );
    /**
     * Maintain created_at and updated_at columns.
     *
     * @var bool
     */
    protected $useTimestamps = true;
}
