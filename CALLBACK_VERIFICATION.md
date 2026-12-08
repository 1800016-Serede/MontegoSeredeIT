# Payment callbacks: what is trusted

Every callback route is public. Anyone can POST to it, and the reference a
buyer sees on the payment screen is their own, so a posted body on its own
proves nothing. A callback is now only acted on after the gateway that is
supposed to have sent it confirms the payment.

## M-Pesa (Daraja)

Both the event ticket callback and the awards callback (votes and nomination
fees) go through `App\Services\PaymentCallbackVerifier::verifyMpesaStk()`:

1. **Checkout id must be present and must match the record.** The callback is
   looked up by `CheckoutRequestID` against `payment_reference`, the value
   stored when the STK push was sent. The `AccountReference` in the body is
   ignored for identification because it is public.
2. **Amount must match.** The `Amount` in `CallbackMetadata` is compared with
   the amount we asked Safaricom to collect (`ceil()` of the record total).
3. **Daraja must confirm.** `MpesaService::stkQuery()` asks Safaricom whether
   that checkout id was paid. Only `ResultCode 0` from that query credits a
   vote or confirms a booking.

Outcomes:

| Gateway answer | Effect |
| --- | --- |
| paid | vote credited / booking confirmed, once |
| cancelled, timeout, failed | record marked failed |
| query unreachable or still processing | record stays **pending**; the status page retries |

A callback claiming success while Daraja says the transaction was cancelled is
refused. A replayed callback is harmless: crediting is idempotent under a row
lock, and a settled booking returns early.

## Card (Flutterwave)

`verifyCardPayment()` looks the transaction up with Flutterwave by `tx_ref`
and requires `status: successful`, the expected amount and the expected
currency. The posted `status` field is never used on its own. Card booking
confirmation only works when the gateway is configured and the booking stored
a `payment_reference` at initiation; until a card flow is implemented for event
tickets, every card callback is refused.

## Already sound

* Jenga verifies the callback signature.
* Pesapal status is re-fetched from Pesapal before acting.
* Award card payments retrieve the Stripe session and check `payment_status`
  and the `nomination_ref` metadata.

## Route note

`/payments/events/mpesa/callback` used to be aliased to the generic
`PaymentController::mpesaCallback` earlier in `routes/web.php`. Laravel matches
the first registered route, so the alias shadowed the event handler and event
tickets were never confirmed by M-Pesa. The alias is gone.

## Verifying a deploy

```bash
php tests/Manual/verify-payment-callbacks.php
php tests/Manual/verify-callback-endpoints.php
```

Both must exit 0.
