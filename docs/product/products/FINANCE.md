# SwasthoLink Finance

**Status:** specification v1 · 20 December 2026 · supersedes the 18-line stub.
**Method:** 20 finance modules, the route table, `CreateRefund`, the refund request rules and every finance board read from source this session.

Finance is the only product where a bug moves money. Its acceptance names four things,
and the last two are where money actually leaks:

> **Acceptance, verbatim:** *"Idempotent posting; balanced journal; no raw card data;
> prevent double refunds and unauthorized adjustments."*

## 1. Actors

| Actor | May | May never |
|---|---|---|
| Patient / payer | see own invoices and payments, pay an invoice | refund their own payment; adjust an invoice |
| Billing officer | create invoices, charges, estimates; issue and void | approve a refund they requested |
| Finance approver | approve payables, refunds, settlements, close a period | post an unbalanced journal entry |
| Claims reviewer | submit and review an insurance claim | settle a commission |
| Gateway | deliver a **signed** callback | act without a valid signature |

## 2. Entity map

```
BillingAccount ──< Charge ──< Invoice ──issue──▶ issued ──void──▶ voided
                                  │
                                  └──< Payment (intent) ──signed callback──▶ succeeded | failed
                                             │
                                             └──< Refund  requested → approved → processing → succeeded
                                                                              └──▶ failed | declined

Payable      → approve → pay            Settlement → receive → reconcile
Estimate     → send → accept | decline  Claim      → submit → review
Commission   → settle | reverse         JournalEntry → post (must balance)
```

## 3. What is served

`routes/modules/finance.php` groups everything under the `finance` prefix with lifecycle
verbs, not CRUD:

| Group | Verbs |
|---|---|
| Billing | index, show, store, **close** |
| Invoicing | index, show, store, **issue, void** |
| Payments | index, show, **intents, cancel** |
| Receivables | index, show, store |
| Payables | **approve, pay, cancel** |
| Estimates | **send, accept, decline** |
| Charges | **void** |
| Settlements | **receive, reconcile** |
| Accounting / Ledgers | **close**, **post** |
| Financial reconciliation | **close** |
| Claims | index, show, store, **submit, review** |
| Commissions | index, show, store, **settle, reverse** |
| Compensation | index, show, store, **approve, pay, cancel** |
| Coverage | index, … |

**30 finance screens** exist across the three apps: 18 in the provider workspace
(`finance/*` and `billing/*`), 6 in admin, 6 in the patient portal. This is a substantially
built product, and the boards carry real verbs — provider accounting `close`, claims
`submit`/`review`, payables `approve`/`pay`, reconciliation `close`, refunds `complete`,
settlements `receive`/`reconcile`, charges `void`, estimates `send`, invoices `issue`/`void`.

## 4. Finding one: no money can move, by design

`POST /finance/payments/intents` validates an invoice, amount and idempotency key, then
returns `PaymentResource` with `201`. **It never returns a gateway redirect or a token**, and
no gateway client class exists anywhere in `Finance/Payments` — the module holds
`CreatePaymentIntent`, `PaymentsService`, `PaymentProviderEvents` and the models, nothing
that speaks to an external provider.

What *does* exist is the receiving half, and it is precise:

```php
// config/services.php
// The shared secret a payment gateway signs its event callbacks with. Empty turns the callback off.
'payments' => [
    'webhook_secret' => env('PAYMENT_WEBHOOK_SECRET'),
    // A signed callback whose occurredAt is further than this from now is refused.
    'webhook_tolerance_seconds' => (int) env('PAYMENT_WEBHOOK_TOLERANCE_SECONDS', 300),
],
```

So the platform records an intent, and marks it paid only when a **signed, time-bounded
callback** arrives. Until a gateway is chosen (owner decision **D2**, still open), no patient
can actually pay. That is honest engineering — it fails closed — but it means every
"payments" screen currently shows intents that can never become payments.

## 5. Finding two: a refund is not guarded — **S1**

`CreateRefund::handle()` maps request fields to columns and saves. That is all it does:

```php
$record = new Refund($this->columns($input));
$record->requested_by = $actor->id;
$record->idempotency_key = $input['idempotencyKey'];
$record->save();
```

And the request rules:

```php
'paymentId'    => ['required', 'uuid', Rule::exists('payments', 'id')],
'amountMinor'  => ['required', 'integer', 'min:0'],     // ← zero, and no ceiling
'reasonCode'   => ['required', 'string', 'max:64'],
'idempotencyKey' => ['required', 'string', 'min:8', 'max:128'],
```

Measured against the acceptance clause *"prevent double refunds"*, none of the four guards
that would prevent one exists:

| Guard | Present |
|---|---|
| Refund total against the payment never exceeds the amount paid | **No** |
| The payment must be in a refundable state (`succeeded`) | **No** |
| `amountMinor` must be greater than zero | **No** — `min:0` allows a zero refund |
| `idempotencyKey` enforced uniquely at the database | **Unverified** — the column is written, no unique constraint was confirmed |

A caller can therefore refund the same payment repeatedly, refund more than was ever paid,
and file a zero-value refund. Combined with the fact that the only UI action is
`complete` (which marks it `succeeded`), a mistaken refund becomes irreversible with no
server-side ceiling to stop it. This is the most consequential defect found in any product
this session, because it is the one place a bug is denominated in money.

## 6. Open gaps

| # | Gap | Severity |
|---|---|---|
| **F-01** | **No ceiling on a refund.** No sum check, no payment-state check, `min:0`, and idempotency not confirmed unique. A payment can be refunded more than once and for more than it was worth. | **S1** |
| **F-02** | **No gateway, so no payment can complete.** Intents return a record with no redirect; only a signed callback can mark a payment paid. Blocks every payment screen from being useful end to end. | **S1 (owner decision D2)** |
| F-03 | The webhook secret is empty by default, which **silently disables** payment confirmation. Nothing in the product reports that payments cannot complete. | S2 |
| F-04 | Admin has 6 finance boards and **one** action (`refunds complete`); commissions, payments, settlements and transactions are read-only by omission. Each needs the same check against its served verbs. | S2 |
| F-05 | No screen proves a journal entry balances before `post` is pressed. | S2 |

## 7. Acceptance for this product

1. A refund never exceeds the payment's refundable balance, checked server-side under a lock.
2. A refund on a payment that did not succeed is refused with a clear reason.
3. Replaying the same `idempotencyKey` returns the original refund, never a second one.
4. A zero-amount refund is refused.
5. A payment intent states plainly that it becomes paid only on a signed gateway callback.
6. When the webhook secret is unset, the product says payments cannot complete — not silence.

## 8. Build order

| Step | Work | Closes |
|---|---|---|
| 1 | **Refund ceiling**: lock the payment, sum prior refunds, refuse over-refund, require `succeeded`, require `min:1` | F-01 |
| 2 | Report the gateway's disabled state on the payments screen | F-03 |
| 3 | Audit the four read-only admin boards against their routes | F-04 |
| 4 | Journal balance check before `post` | F-05 |
| 5 | Gateway selection, then the initiator | F-02 — blocked on **D2** |

## 9. Decisions the owner must make

| ID | Decision | Blocks |
|---|---|---|
| **D2** | Which payment gateway — bKash, Nagad, SSLCommerz, a bank host, or none yet? | F-02, the entire payment flow |
| F-D1 | May a refund be partial, or only for the full payment? | step 1 ceiling rule |
| F-D2 | Does a refund need a second person to approve it above a threshold? | step 1 |
| F-D3 | Is a zero-value refund ever legitimate, for accounting correction? | step 1 |
| F-D4 | Is a settlement reconciled by the same person who received it? | F-04 |

Recommended defaults: **F-D1** partial allowed, because a partial refund is normal — but the
running total must never exceed the payment. **F-D2** yes above a threshold, since "prevent
unauthorized adjustments" is in the acceptance. **F-D3** no; a correction is a journal
adjustment, not a refund. **F-D4** no.
