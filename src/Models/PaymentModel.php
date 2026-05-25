<?php

namespace Mhmfajar\PaymentOrchestratorCodeIgniter\Models;

use CodeIgniter\Model;

/**
 * Optional CodeIgniter model for application-level access to payment rows.
 */
class PaymentModel extends Model
{
    /**
     * Payment table name.
     *
     * @var string
     */
    protected $table = 'payments';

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
        'order_id',
        'amount',
        'currency',
        'status',
        'active_gateway',
        'customer_name',
        'customer_email',
        'customer_phone',
        'items',
        'metadata',
        'paid_at',
        'expired_at',
    );
    /**
     * Maintain created_at and updated_at columns.
     *
     * @var bool
     */
    protected $useTimestamps = true;
}
