<?php

namespace Mhmfajar\PaymentOrchestratorCodeIgniter\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Creates the default CodeIgniter tables used by the payment orchestrator store.
 */
class CreatePaymentOrchestratorTables extends Migration
{
    /**
     * Create payments and attempts tables.
     *
     * @return void
     */
    public function up()
    {
        $this->forge->addField(array(
            'id' => array('type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true),
            'order_id' => array('type' => 'VARCHAR', 'constraint' => 191),
            'amount' => array('type' => 'BIGINT', 'unsigned' => true),
            'currency' => array('type' => 'VARCHAR', 'constraint' => 10, 'default' => 'IDR'),
            'status' => array('type' => 'VARCHAR', 'constraint' => 50, 'default' => 'pending'),
            'active_gateway' => array('type' => 'VARCHAR', 'constraint' => 100, 'null' => true),
            'customer_name' => array('type' => 'VARCHAR', 'constraint' => 191, 'null' => true),
            'customer_email' => array('type' => 'VARCHAR', 'constraint' => 191, 'null' => true),
            'customer_phone' => array('type' => 'VARCHAR', 'constraint' => 50, 'null' => true),
            'items' => array('type' => 'TEXT', 'null' => true),
            'metadata' => array('type' => 'TEXT', 'null' => true),
            'paid_at' => array('type' => 'DATETIME', 'null' => true),
            'expired_at' => array('type' => 'DATETIME', 'null' => true),
            'created_at' => array('type' => 'DATETIME', 'null' => true),
            'updated_at' => array('type' => 'DATETIME', 'null' => true),
        ));
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('order_id');
        $this->forge->createTable('payments');

        $this->forge->addField(array(
            'id' => array('type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true),
            'payment_id' => array('type' => 'BIGINT', 'unsigned' => true),
            'gateway' => array('type' => 'VARCHAR', 'constraint' => 100),
            'gateway_order_id' => array('type' => 'VARCHAR', 'constraint' => 191, 'null' => true),
            'gateway_transaction_id' => array('type' => 'VARCHAR', 'constraint' => 191, 'null' => true),
            'status' => array('type' => 'VARCHAR', 'constraint' => 50, 'default' => 'pending'),
            'payment_url' => array('type' => 'TEXT', 'null' => true),
            'qr_string' => array('type' => 'TEXT', 'null' => true),
            'va_number' => array('type' => 'VARCHAR', 'constraint' => 191, 'null' => true),
            'error_code' => array('type' => 'VARCHAR', 'constraint' => 191, 'null' => true),
            'error_message' => array('type' => 'TEXT', 'null' => true),
            'failure_reason' => array('type' => 'VARCHAR', 'constraint' => 191, 'null' => true),
            'is_active' => array('type' => 'TINYINT', 'constraint' => 1, 'default' => 0),
            'raw_request' => array('type' => 'TEXT', 'null' => true),
            'raw_response' => array('type' => 'TEXT', 'null' => true),
            'created_at' => array('type' => 'DATETIME', 'null' => true),
            'updated_at' => array('type' => 'DATETIME', 'null' => true),
        ));
        $this->forge->addKey('id', true);
        $this->forge->addKey(array('payment_id', 'gateway'));
        $this->forge->addKey(array('gateway', 'gateway_order_id'));
        $this->forge->addKey('status');
        $this->forge->addForeignKey('payment_id', 'payments', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('payment_attempts');
    }

    /**
     * Drop attempts first because they reference payments.
     *
     * @return void
     */
    public function down()
    {
        $this->forge->dropTable('payment_attempts', true);
        $this->forge->dropTable('payments', true);
    }
}
