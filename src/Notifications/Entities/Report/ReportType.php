<?php

declare(strict_types=1);

/**
 * |------
 * | ! Generated code !
 * | Altering this code will result in changes being overwritten |
 * |-------------------------------------------------------------|.
 */

namespace Paddle\SDK\Notifications\Entities\Report;

use Paddle\SDK\PaddleEnum;

/**
 * @method static ReportType Adjustments()
 * @method static ReportType AdjustmentLineItems()
 * @method static ReportType Discounts()
 * @method static ReportType ProductsPrices()
 * @method static ReportType Transactions()
 * @method static ReportType TransactionLineItems()
 * @method static ReportType Balance() Deprecated: Use PayoutReconciliation() instead.
 * @method static ReportType PayoutReconciliation()
 * @method static ReportType Checkouts()
 * @method static ReportType Subscriptions()
 * @method static ReportType PaymentAttempts()
 */
final class ReportType extends PaddleEnum
{
    private const Adjustments = 'adjustments';
    private const AdjustmentLineItems = 'adjustment_line_items';
    private const Discounts = 'discounts';
    private const ProductsPrices = 'products_prices';
    private const Transactions = 'transactions';
    private const TransactionLineItems = 'transaction_line_items';
    private const Balance = 'balance';
    private const PayoutReconciliation = 'payout_reconciliation';
    private const Checkouts = 'checkouts';
    private const Subscriptions = 'subscriptions';
    private const PaymentAttempts = 'payment_attempts';
}
