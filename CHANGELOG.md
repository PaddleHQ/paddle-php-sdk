# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

Check our main [developer changelog](https://developer.paddle.com/?utm_source=dx&utm_medium=paddle-php-sdk) for information about changes to the Paddle Billing platform, the Paddle API, and other developer tools.

## [1.21.0] - 2026-12-01

### Added

- Added support for the payment attempts report. Create one with `Client->reports->create()` using `CreateReport` with `ReportType::PaymentAttempts()`, and filter it with `ReportFilter`
- Added `payment_attempts` to `ReportType`
- Added `payment_attempt_created_at`, `is_npa_included`, `is_customer_present` and `is_successful` to `ReportFilterName`

### Changed

- `ReportFilter` `value` can now be a boolean, as well as an array or string, for report filters such as `is_npa_included`. Previously, reading a report or parsing a `report.created` or `report.updated` event with a boolean filter value threw a `TypeError`

## [1.20.0] - 2026-11-20

### Added

- Added support for API keys. See [related changelog](https://developer.paddle.com/changelog/2026/api-keys-read-and-rotate-api?utm_source=dx&utm_medium=paddle-php-sdk)
  - `Client->apiKeys->list()`
  - `Client->apiKeys->get()`
- Added support for API key rotation. See [related changelog](https://developer.paddle.com/changelog/2026/api-keys-read-and-rotate-api?utm_source=dx&utm_medium=paddle-php-sdk). The rotation methods act on the API key the client is authenticated with, as a key can only manage its own rotations. To rotate another key, create a client with that key's secret. The full `newKey` is only returned on create, so store it securely
  - `Client->apiKeys->createRotationForCurrentKey()`
  - `Client->apiKeys->listRotationsForCurrentKey()`
  - `Client->apiKeys->getRotationForCurrentKey()`
- Added `api_key.read` to `ApiKeyPermission`
- Added `api_key_rotation.created` and `api_key_rotation.updated` events, including simulation payload support

### Changed

- `UpdateCheckoutUrl` now requires `defaultUrl` as a non-null string. The API no longer accepts `null` or a missing `default_url` when updating the checkout URL, so a default checkout URL can be changed but not cleared
- Added `__debugInfo()` to the `Client`, so `var_dump()` and `print_r()` output leaves out credentials and HTTP client internals

### Fixed

- Hydrating an unknown enum value no longer changes that enum's `Undefined()` case. Previously, after the first unknown value, `Undefined()->getValue()` and `from(null)->getValue()` returned that value instead of `null` until the process ended

## [1.19.0] - 2026-11-05

### Added

- Added support for account settings. See [related changelog](https://developer.paddle.com/changelog/2026/account-settings-api?utm_source=dx&utm_medium=paddle-php-sdk)
  - `Client->apiRoot->get()`
  - `Client->account->get()`
  - `Client->account->update()`
  - `Client->settings->getBalanceCurrency()`
  - `Client->settings->updateBalanceCurrency()`
  - `Client->settings->getCheckoutFeatures()`
  - `Client->settings->updateCheckoutFeatures()`
  - `Client->settings->getCheckoutPaymentMethodSettings()`
  - `Client->settings->updateCheckoutPaymentMethodSettings()`
  - `Client->settings->getCheckoutRecovery()`
  - `Client->settings->updateCheckoutRecovery()`
  - `Client->settings->getCheckoutStylesOverlay()`
  - `Client->settings->updateCheckoutStylesOverlay()`
  - `Client->settings->getCheckoutUrl()`
  - `Client->settings->updateCheckoutUrl()`
  - `Client->settings->getCurrencyConversions()`
  - `Client->settings->updateCurrencyConversions()`
  - `Client->settings->getStatementDescriptorSettings()`
  - `Client->settings->updateStatementDescriptorSettings()`
  - `Client->settings->getTaxSettings()`
  - `Client->settings->updateTaxSettings()`
- Added support for checkout domains. See [related changelog](https://developer.paddle.com/changelog/2026/checkout-domains-api?utm_source=dx&utm_medium=paddle-php-sdk)
  - `Client->checkoutDomains->list()`
  - `Client->checkoutDomains->get()`
  - `Client->checkoutDomains->delete()`
  - `Client->checkoutDomains->verifyPaymentMethod()`
- Added support for verifications
  - `Client->verifications->list()`
  - `Client->verifications->get()`
- Added support for countries
  - `Client->countries->list()`
- Added support for currencies
  - `Client->currencies->list()`
- Added support for `checkouts` report type. See [related changelog](https://developer.paddle.com/changelog/2026/checkouts-report?utm_source=dx&utm_medium=paddle-php-sdk)
- Added support for `subscriptions` report type. See [related changelog](https://developer.paddle.com/changelog/2026/subscriptions-report?utm_source=dx&utm_medium=paddle-php-sdk) and [scheduled change filter changelog](https://developer.paddle.com/changelog/2026/subscriptions-report-scheduled-change-filter?utm_source=dx&utm_medium=paddle-php-sdk)
- Added `filter`, `to`, and `from` parameters to list events operation. See [related changelog](https://developer.paddle.com/changelog/2026/event-notification-log-filtering?utm_source=dx&utm_medium=paddle-php-sdk)
- Added `paypal` to transaction payment `methodDetails` (API and webhook), showing the PayPal account used for a payment attempt. See [related changelog](https://developer.paddle.com/changelog/2026/paypal-transaction-payments?utm_source=dx&utm_medium=paddle-php-sdk)
- Added `viewSubscription` to subscription `managementUrls` and customer portal session subscription `urls`. See [related changelog](https://developer.paddle.com/changelog/2026/view-subscription-customer-portal-link?utm_source=dx&utm_medium=paddle-php-sdk)
- Added `CLP` and `PEN` currency code support. See [related changelog](https://developer.paddle.com/changelog/2026/clp-pen-currencies?utm_source=dx&utm_medium=paddle-php-sdk)
- Added `rotatable` to api_key events. See [related changelog](https://developer.paddle.com/changelog/2026/aws-secrets-manager-rotation?utm_source=dx&utm_medium=paddle-php-sdk)
- Added `exposedAt` to api_key events
- Added `balance_movement_date` and `balance_movement_type` filters for payout reconciliation reports. See [related changelog](https://developer.paddle.com/changelog/2026/payout-reconciliation-report-filters?utm_source=dx&utm_medium=paddle-php-sdk)
- Added `consentRequirements` to subscriptions (API and webhook) and subscription previews
- Added `billingCycleInterval` (sent as `billing_cycle.interval`) and `billingCycleFrequency` (sent as `billing_cycle.frequency`) parameters to list prices operation
- Added `checkout_domain.read`, `checkout_domain.write`, `client_token.read`, `client_token.write`, `metrics.read`, `subscription_history.read`, and `verification.read` to `ApiKeyPermission` (permissions on `api_key.*` events)
- Added `account.read`, `account.write`, `balance_currency.read`, `balance_currency.write`, `checkout_settings.read`, `checkout_settings.write`, `currency_conversion.read`, `currency_conversion.write`, `statement_descriptor.read`, `statement_descriptor.write`, `tax_settings.read`, and `tax_settings.write` to `ApiKeyPermission` (permissions on `api_key.*` events)
- Added `blocked_by_policy`, `preferred_network_not_supported`, and `prepaid_card_not_supported` to `ErrorCode`, and `declined_not_retryable` to the webhook `ErrorCode`
- Added `CreateBillingDetails` and `UpdateBillingDetails` request classes for billing details when creating or updating transactions and updating subscriptions. Unset fields are left out of the request, so use these instead of `BillingDetails` when a purchase order number isn't set.
- Added paid trials support: `requires_payment_method`, `unit_price`, and `unit_price_overrides` on price `trial_period`. See [related changelog](https://developer.paddle.com/changelog/2026/paid-trials?utm_source=dx&utm_medium=paddle-php-sdk)
  - `trialPeriod` on prices, `price.*` events and subscription and transaction event item prices is now a `PriceTrialPeriod`, which extends `TimePeriod` so existing code keeps working
  - `PriceTrialPeriod` can be passed as `trialPeriod` to `CreatePrice` and `UpdatePrice`
- Added support for subscription history. See [related changelog](https://developer.paddle.com/changelog/2026/subscription-history?utm_source=dx&utm_medium=paddle-php-sdk)
  - `Client->subscriptions->listHistory()`
- Added `type` to subscription `discount`
- Added `nextBilledAt` filter to `ListSubscriptions`
- Added support for metrics explore. See [related changelog](https://developer.paddle.com/changelog/2026/explore-metrics-api?utm_source=dx&utm_medium=paddle-php-sdk)
  - `Client->metrics->listExploreEntities()`
  - `Client->metrics->explore()`
- Added support for retrieving Paddle IP addresses
  - `Client->ipAddresses->get()`
- Added `trafficSource` to `CreateNotificationSetting` and `UpdateNotificationSetting`, so notification settings can receive platform events, simulation events or both
- Added `payment_method.saved` and `payment_method.deleted` to `EventTypeName`, so they can be used for notification setting subscriptions and simulations
- Added `consentRequirements` to the simulation `Subscription` payload entity
- Added `importMeta` to `SubscriptionPreview`

### Fixed

- `generateAuthToken()` no longer fails with `unsupported_media_type`. Requests now default `Content-Type` to `application/json`, including requests without a body
- `Event::fromRequest()` passed `JSON_THROW_ON_ERROR` to `json_decode()` as its depth, so a request body that isn't valid JSON failed with a `TypeError` instead of a `JsonException`
- Prevented decode errors where the API can return `null`:
  - `collection_mode` on subscription webhooks
  - `updated_at` on customer webhooks
  - `currency_code` on price previews
  - `proration` on subscription adjustment items
- `BillingDetails` no longer raises an undefined array key warning when `purchase_order_number` or `additional_information` is missing, for example in subscription history entries
- `Verifier::verify()` now rejects webhooks whose timestamp is more than `maximumVariance` seconds in the future, as well as in the past

## [1.18.0] - 2026-09-10

### Added

- Added support for `\DateTimeInterface` in `expiresAt` when creating or updating a discount, serialized to the RFC 3339 format required by the API. Strings continue to be accepted.

### Fixed

- `currencyCode` is now optional and nullable when creating or updating a discount, matching the API where `currency_code` is only required for `flat` and `flat_per_seat` discount types

## [1.17.1] - 2026-04-30

### Added

- Added subscription operation models for update, preview update, and one-time charge requests
  - `SubscriptionUpdateItem` — catalog item model for update and preview update operations
  - `SubscriptionUpdateItemWithPrice` — non-catalog item model for update and preview update operations
  - `SubscriptionNonCatalogPrice` — non-catalog price model for update and preview update operations
  - `SubscriptionNonCatalogPriceWithProduct` — non-catalog price model with product for update and preview update operations
  - `SubscriptionNonCatalogProduct` — non-catalog product model for subscription operations
  - `SubscriptionChargeItem` — catalog item for one-time charges
  - `SubscriptionChargeItemWithPrice` — non-catalog item for one-time charges
  - `SubscriptionChargeNonCatalogPrice`— one-time charge non-catalog price model
  - `SubscriptionChargeNonCatalogPriceWithProduct` — one-time charge non-catalog price model with product

### Fixed

- Fixed one-time charge requests failing when using `SubscriptionItemsWithPrice` with `SubscriptionNonCatalogProduct` due to an extra `type` field being serialized

## [1.17.0] - 2026-03-30

### Added

- Added support for metrics endpoints. See [related changelog](https://developer.paddle.com/changelog/2026/metrics-api?utm_source=dx&utm_medium=paddle-php-sdk)
  - `Client->metrics->getMonthlyRecurringRevenue()`
  - `Client->metrics->getMonthlyRecurringRevenueChange()`
  - `Client->metrics->getActiveSubscribers()`
  - `Client->metrics->getRevenue()`
  - `Client->metrics->getRefunds()`
  - `Client->metrics->getChargebacks()`
  - `Client->metrics->getCheckoutConversion()`

## [1.16.0] - 2026-02-04

### Added

- Added support for `wechat_pay` payment method type. See [related changelog](https://developer.paddle.com/changelog/2025/wechat-pay-payment-method?utm_source=dx&utm_medium=paddle-php-sdk)
- Added `grand_total_tax` to transaction totals and adjusted totals. See [related changelog](https://developer.paddle.com/changelog/2026/grand-total-tax-field?utm_source=dx&utm_medium=paddle-php-sdk)
- Added support for `payout_reconciliation` report type, see [changelog](https://developer.paddle.com/changelog/2025/payout-reconciliation-report?utm_source=dx&utm_medium=paddle-php-sdk)
- Added `api_key_exposure.created` event support. See [related changelog](https://developer.paddle.com/changelog/2025/secret-scanning?utm_source=dx&utm_medium=paddle-php-sdk)

### Deprecated
- `balance` report type is deprecated, use `payout_reconciliation` instead, see [changelog](https://developer.paddle.com/changelog/2025/payout-reconciliation-report?utm_source=dx&utm_medium=paddle-php-sdk)

## [1.15.0] - 2026-01-29

### Added

- Support installations within Symfony 8 projects or with Symfony 8 dependencies

## [1.14.0] - 2025-11-12

### Added

- Added additional support for local Korean payment methods. See [related changelog](https://developer.paddle.com/changelog/2025/improved-korean-payment-methods?utm_source=dx&utm_medium=paddle-php-sdk)
- Support for `remittance_reference`, see [changelog](https://developer.paddle.com/changelog/2025/payout-reconciliation-report?utm_source=dx&utm_medium=paddle-php-sdk)
- Added `location` value for `price.tax_mode`, see [changelog](https://developer.paddle.com/changelog/2025/default-automatic-tax-setting?utm_source=dx&utm_medium=paddle-php-sdk)

### Deprecated

- `korea_local` payment method type is deprecated. Use `south_korea_local_card`, `kakao_pay`, `naver_pay`, `payco`, or `samsung_pay` instead.
- `underlying_details` is deprecated on payment `method_details` and saved payment method responses. Use specific payment method fields such as `south_korea_local_card`.

## [1.13.1] - 2025-11-03

_No functional change — aligns versioning metadata with release_ 

## [1.13.0] - 2025-11-03

_Note: Incorrectly published as a minor but suitable as a patch upgrade_

## Fixed

- Calls to fetch an empty page of events no longer fail — handling `null` pagination `next` response

## [1.12.0] - 2025-10-07

### Added

- Non-catalog discounts on Transactions, see [changelog](https://developer.paddle.com/changelog/2025/custom-discounts?utm_source=dx&utm_medium=paddle-php-sdk)
- Added support for new payment methods `blik`, `mb_way`, `pix` and `upi`. See [related changelog](https://developer.paddle.com/changelog/2025/blik-mbway-payment-methods?utm_source=dx&utm_medium=paddle-php-sdk).
- Support `retained_fee` field on totals objects to show the fees retained by Paddle for the adjustment.
- `ApiError` will now have `retryAfter` property set for [too_many_requests](https://developer.paddle.com/errors/shared/too_many_requests) errors

## [1.11.0] - 2025-09-15

### Added

- Added support for filtering events by `event_type` in event list operation, see [related changelog](https://developer.paddle.com/changelog/2025/filter-events-by-type?utm_source=dx&utm_medium=paddle-php-sdk).
- Added support to fetch and update discount groups see [related changelog](https://developer.paddle.com/changelog/2025/discount-groups-new-api-operations?utm_source=dx&utm_medium=paddle-php-sdk)
- Added `exchange_rate` and `fee_rate` to `TransactionPayoutTotals`
- Added `exchange_rate` to `TransactionPayoutTotalsAdjusted`
- Added support for client tokens see [related changelog](https://developer.paddle.com/changelog/2025/client-side-token-api?utm_source=dx&utm_medium=paddle-php-sdk)

## [1.10.0] - 2025-06-27

### Added

- Added support for Korean local payment methods, see [related changelog](https://developer.paddle.com/changelog/2024/korean-payment-methods?utm_source=dx&utm_medium=paddle-php-sdk).
- Added support for `balance` reports, see [related changelog](https://developer.paddle.com/changelog/2025/balance-reports?utm_source=dx&utm_medium=paddle-php-sdk).
- Added support for API key events, see [related changelog](https://developer.paddle.com/changelog/2025/api-key-improvements?utm_source=dx&utm_medium=paddle-php-sdk).
- Added support for discount mode
- Added support for discount group resources, see [related changelog](https://developer.paddle.com/changelog/2025/discount-groups?utm_source=dx&utm_medium=paddle-php-sdk).
- Added `tax_mode` to adjustment create operation
- Support for simulation scenario configuration, see [related changelog](https://developer.paddle.com/changelog/2025/webhook-simulator-scenario-configuration?utm_source=dx&utm_medium=paddle-php-sdk)

## [1.9.1] - 2025-02-18

### Fixed

- An error where `stored_payment_method_id` was not returned for past due subscriptions when using `getPaymentMethodChangeTransaction`

## [1.9.0] - 2025-01-30

### Added

- Added `transactions.revise` operation to revise a transaction and added `revised_at` to `Transaction` entity, see [related changelog](https://developer.paddle.com/changelog/2024/revise-transaction-customer-information?utm_source=dx&utm_medium=paddle-php-sdk).
- Added support for `transaction.revised` notification, see [related changelog](https://developer.paddle.com/changelog/2024/revise-transaction-customer-information?utm_source=dx&utm_medium=paddle-php-sdk).
- Support for partial simulation payloads, see [related changelog](https://developer.paddle.com/changelog/2025/existing-data-simulations?utm_source=dx&utm_medium=paddle-php-sdk)

### Fixed
- Handle known entity types for events that are not supported by the current SDK version. `UndefinedEvent` will always return an `UndefinedEntity`.

## [1.8.0] - 2024-12-19

### Added

- Added `on_resume` support to subscription resume and pause operations

## [1.7.2] - 2024-12-17

### Fixed

- Adjustment items can be omitted for when adjustment type is full

## [1.7.1] - 2024-12-13

### Fixed

- Subscription discount now supports null `starts_at`

## [1.7.0] - 2024-12-11

### Added

- Support for adjustment type, see [related changelog](https://developer.paddle.com/changelog/2024/refund-credit-full-total?utm_source=dx&utm_medium=paddle-php-sdk)
- Added Vietnamese Dong (`VND`) as a supported currency for payments [related changelog](https://developer.paddle.com/changelog/2024/vietnamese-dong-vnd-supported-currency?utm_source=dx&utm_medium=paddle-php-sdk)

## [1.6.0] - 2024-12-05

### Added

- Support for customer portal sessions, see [related changelog](https://developer.paddle.com/changelog/2024/customer-portal-sessions?utm_source=dx&utm_medium=paddle-php-sdk)
  - `Client->customerPortalSessions->create()`

### Fixed

- `Client->notifications->replay()` now calls the correct endpoint
- Subscription transaction line items now include proration (`nextTransaction`, `recurringTransactionDetails`, `immediateTransaction`)
- Transaction preview line items now include proration

## [1.5.0] - 2024-11-18

### Added

- Support for saved payment methods, see [related changelog](https://developer.paddle.com/changelog/2024/saved-payment-methods?utm_source=dx&utm_medium=paddle-php-sdk)
  - `Client->paymentMethods->list()`
  - `Client->paymentMethods->get()`
  - `Client->paymentMethods->delete()`
  - `Client->customers->generateAuthToken()`

## [1.4.0] - 2024-10-17

### Added

- Added simulations api [related changelog](https://developer.paddle.com/changelog/2024/webhook-simulator?utm_source=dx&utm_medium=paddle-php-sdk)
- Added `traffic_source` property to `NotificationSetting` entity
- Support notification settings `traffic_source` filter
- Support new payment methods `offline`, `unknown`, `wire_transfer`
- Support `tax_rates_used` property on `Adjustment` entity

### Fixed

- Dropped `receipt_data` on create and preview of a one-time charge for Subscriptions and Transactions
- `TransactionsClient::preview()` `TransactionPreview` response now allows null IDs for non-catalog prices and products:
  - `items[]->price` can now return `Price` (with `id`) or `TransactionPreviewPrice` (with nullable `id`)
  - `details->lineItems[]->priceId` is now nullable
  - `items[]->priceId` is now nullable
  - `details->lineItems[]->product` can now return `Product` (with `id`) or `TransactionPreviewProduct` (with nullable `id`)
- Empty custom data array will now serialize to empty JSON object `{}`
- `EventsClient::list` and `Notification->payload` will now return `UndefinedEvent` for unknown event types.

### Added
- `TransactionsClient::create()` now supports operation items with optional properties:
  - `Resources\Transactions\Operations\Create\TransactionCreateItem`
  - `Resources\Transactions\Operations\Create\TransactionCreateItemWithPrice`
- `TransactionsClient::update()` now supports operation items with optional properties:
  - `Resources\Transactions\Operations\Update\TransactionUpdateItem`
  - `Resources\Transactions\Operations\Update\TransactionUpdateItemWithPrice`
- `TransactionsClient::preview()` now supports operation items with optional properties:
  - `Resources\Transactions\Operations\Preview\TransactionItemPreviewWithNonCatalogPrice`
  - `Resources\Transactions\Operations\Preview\TransactionItemPreviewWithPriceId`

### Deprecated
- `TransactionsClient::create()` operation items have been deprecated:
  - `Entities\Transaction\TransactionCreateItem`
  - `Entities\Transaction\TransactionCreateItemWithPrice`
- `TransactionsClient::update()` operation items have been deprecated:
  - `Entities\Transaction\TransactionUpdateTransactionItem`
- `TransactionsClient::preview()` operation items have been deprecated:
  - `Entities\Transaction\TransactionItemPreviewWithNonCatalogPrice`
  - `Entities\Transaction\TransactionItemPreviewWithPriceId`

# [1.3.1] - 2024-09-30

### Fixed

- Update version reference to match package version

## [1.3.0] - 2024-09-30

### Added

- Added `AdjustmentsClient::getCreditNote`, see [related changelog](https://developer.paddle.com/changelog/2024/generate-adjustments-credit-notes)

## [1.2.0] - 2024-09-18

### Added

- Added `product` to `subscription.items[]`, see [related changelog](https://developer.paddle.com/changelog/2024/subscription-items-product?utm_source=dx&utm_medium=paddle-php-sdk)
- Support for `createdAt` and `updatedAt` on Subscription notification prices
- Support custom prices when updating and previewing subscriptions, see [related changelog](https://developer.paddle.com/changelog/2024/add-custom-items-subscription)
- `TransactionsClient::getInvoicePDF` now supports `disposition` parameter, see [related changelog](https://developer.paddle.com/changelog/2024/invoice-pdf-open-in-browser)
- Support notification settings pagination, see [related changelog](https://developer.paddle.com/changelog/2024/notification-settings-pagination)
- Support notification settings `active` filter
- Support for `notification_id` on notification events

### Fixed

- `PreviewPrice` operation no longer allows empty `items`
- Transaction `payment_method_id` can be `string` or `null`

## [1.1.2] - 2024-08-23

### Fixed

- Fixed `TransactionTimePeriod`constructor, updated the visibility from private to public.

## [1.1.1] - 2024-08-21

### Fixed

- Fixed `CreateDiscount` and `UpdateDiscount` to support custom data

## [1.1.0] - 2024-04-30

### Added

- New error code for payments `declined_not_retryable`, see [related changelog](https://developer.paddle.com/changelog/2024/declined-not-retryable-error-code?utm_source=dx&utm_medium=paddle-php-sdk).

## [1.0.1] - 2024-03-13

### Added

- `Address` and `Business` entities now include `customer_id` property, see [related changelog](https://developer.paddle.com/changelog/2024/address-business-webhooks-customer-id?utm_source=dx&utm_medium=paddle-php-sdk).
-  Two new report types `product_prices` and `discounts`, see [related changelog](https://developer.paddle.com/changelog/2024/product-prices-discounts-reports?utm_source=dx&utm_medium=paddle-php-sdk).
- `Product` and `Prices` entities now support `created_at` and `updated_at` properties

## [1.0.0] - 2024-02-20

### Changed

- Migrated away from native enums to reduce the risk of breaking changes
- Made entities consistent with `array<Entity>` usage where Collections were used instead
- Notification classes are split from main API classes to allow for long term backwards compatability
- Subscription item `price` re-uses the `Price` entity
- Dropped `@internal` on most entities to prevent IDE warnings, utilising private constructors instead
- Events now utilise their type specific classes

### Added

- Update resume subscription `effective_from` field to accept RFC 3339 datetime or `immediately`
- Subscription notifications support newly added price object fields

## [0.3.0] - 2024-02-13

### Added

- Support for installing within Symfony 7 projects
- `EventTypeName` enum support for `customer.imported`, `address.imported` and `business.imported`
- `ReportFilterName` enum support for `action`
- `payment_method_id` to `TransactionPaymentAttempt` entity for Transaction payments
- List credit balances for a customer now supports filtering by `currency_code`
- Support for `receipt_data` on create and preview of a one-time charge for Subscriptions
- Support for `receipt_data` on Transactions
- Support for `import_meta` on Subscription notifications
- Support for `import_meta` and `custom_data` on Discount notifications

### Fixed

- Using the correct arguments for testing a Notification list `from` in `NotificationsClientTest`
- Refactored out duplicate entities where both `<Entity>` and `<Entity>WithIncludes` existed
- Renamed `AdjustmentsAdjustmentCollection` to `AdjustmentCollection` so it aligns with naming conventions
- Renamed Report objects for consistency within the SDK
- PHPCS has been upgraded and configured for `nullable_type_declaration` as well as `ordered_types`
- `ListNotification` operation uses consistent naming conventions with other operations
- Correct type of `current_billing_period` for Subscription notifications to be nullable
- Subscription preview fields `immediate_transaction`, `next_transaction` and `recurring_transaction_details` are optional
- `Transaction` entity now re-uses `Adjustment` entity for the `adjustments` field
- `SubscriptionNextTransaction` now maps `adjustments` to `SubscriptionAdjustmentPreview` objects
- Shared objects between `SubscriptionAdjustmentItem` and `AdjustmentItem` have been consolidated into the `Shared` namespace
- Conflicting request object `AdjustmentItem` has moved into the Operations namespace
- Make `currentBillingPeriod` nullable for Subscription notifications
- Status enums use consistent naming for `AdjustmentStatus`, `TransactionStatus` and `PaymentAttemptStatus`
- Renamed `TotalAdjustments` to `AdjustmentTotals` to align with naming conventions

### Deprecated

- `stored_payment_method_id` on `TransactionPaymentAttempt`, use `payment_method_id` instead

### Removed

- Unused Subscription objects have been removed, `SubscriptionTransaction`, `SubscriptionAdjustment` and `SubscriptionsTransactionCollection`

## [0.2.2] - 2024-01-29

### Fixed

- Fixed PDF invoice for transaction endpoint to correctly hit `/transactions/{transaction_id}/invoice`

## [0.2.1] - 2024-01-24

### Added

- Added `importMeta` to product, price, address, business, customer, discount and subscription entities
- Added `creditToBalance` to `transaction.details.payoutTotals` and `transaction.details.totals`
- Added `origin` query parameter to list transactions, see [related changelog](https://developer.paddle.com/changelog/2023/filter-transactions-origin?utm_source=dx&utm_medium=paddle-php-sdk).
- Added `available_payment_methods` to transaction with includes entity
- Added `email` query parameter to list customers, see [related changelog](https://developer.paddle.com/changelog/2024/filter-customers-email#filter-customers-by-email-address?utm_source=dx&utm_medium=paddle-php-sdk)

## [0.2.0] - 2024-01-23

### Changed

- Operations have been renamed to reduce import conflicts and the use of aliases
- Unused and abandoned dependency `php-http/message-factory` was removed

## [0.1.1] - 2024-01-15

### Fixed

- Resolved invalid streams being created for null payloads

## dev - 2024-01-10

### Added

- Added `available_payment_methods` to [transaction preview and pricing preview](https://developer.paddle.com/changelog/2023/available-payment-methods?utm_source=dx&utm_medium=paddle-php-sdk)
- Added non-catalog items to [subscriptions](https://developer.paddle.com/changelog/2023/bill-custom-items-one-time-subscription-charge?utm_source=dx&utm_medium=paddle-php-sdk)
- Added non catalog items to [transactions](https://developer.paddle.com/changelog/2023/add-custom-items-transaction?utm_source=dx&utm_medium=paddle-php-sdk)
- Added `on_payment_failure` to [subscriptions](https://developer.paddle.com/changelog/2023/payment-failure-behavior-update-subscription?utm_source=dx&utm_medium=paddle-php-sdk)

### Fixed

- Correctly handle optional `ends_at` for discount under Subscriptions entity.
- Correctly handle optional `resume_at` for scheduled change under Subscriptions entity.

## dev - 2024-01-05

### Added

- Added `reports->list()` to [list reports](https://developer.paddle.com/api-reference/reports/list-reports?utm_source=dx&utm_medium=paddle-php-sdk)
- Added `reports->create()` to [create a new report](https://developer.paddle.com/api-reference/reports/create-report?utm_source=dx&utm_medium=paddle-php-sdk)
- Added `reports->get()` to [get a report](https://developer.paddle.com/api-reference/reports/get-report?utm_source=dx&utm_medium=paddle-php-sdk)
- Added `reports->getReportCsv()` to [get a CSV file for a report](https://developer.paddle.com/api-reference/reports/get-report-csv?utm_source=dx&utm_medium=paddle-php-sdk)

## dev - 2023-12-14

### Added

- Initial early access release. Added support for the most frequently used Paddle Billing entities and API operations. Check the [README](README.md) for more information.
