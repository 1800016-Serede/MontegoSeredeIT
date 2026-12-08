# Awards, Nominations and Paid Voting

Awards hang off a normal **event**, so an awards night is just an event with
awards categories attached. Nothing about ticket sales changes.

## Where it lives

| Piece | Path |
|---|---|
| Migration | `database/migrations/2026_12_09_000001_create_award_tables.php` |
| Models | `app/Models/AwardCategory.php`, `AwardNominee.php`, `AwardVote.php`, `AwardVotePackage.php` |
| Business logic | `app/Services/AwardVoteService.php` |
| Public controllers | `app/Http/Controllers/AwardController.php`, `AwardVoteController.php` |
| Admin controller | `app/Http/Controllers/Admin/AdminAwardController.php` |
| Views | `resources/views/awards/`, `resources/views/admin/awards/` |

## Public URLs

| Method | URL | Purpose |
|---|---|---|
| GET | `/events/{event}/awards` | Category overview with top three per category |
| GET | `/events/{event}/awards/{category}` | The ballot, leaderboard and vote form |
| GET/POST | `/events/{event}/awards/{category}/nominate` | Nomination form |
| POST | `/events/{event}/awards/{category}/vote` | Buy votes |
| GET | `/awards/payment/{ref}` | Waiting screen (polls every 4s) |
| GET | `/awards/payment/{ref}/status` | JSON status |
| GET | `/awards/payment/card/success/{ref}` | Stripe return URL |
| POST | `/payments/awards/mpesa/callback` | M-Pesa STK callback |

## Admin

`/admin/awards` creates and edits categories. `/admin/awards/categories/{id}/nominees`
is the working screen: approve or reject nominees, add vote bundles, watch the
recent votes feed, and export votes as CSV.

Settings per category:

- **Nomination window** and **voting window** (`nominations_open_at` … `voting_close_at`).
  Empty means "no restriction on that side".
- **Nomination fee**. Above zero, a nomination is only submitted once the fee
  clears. Zero means instant submission.
- **Price per vote** and optional **vote bundles** (e.g. 10 votes for 150).
  Bundles replace per-vote pricing when the vote count matches a bundle.
- **Require approval**. When off, nominations go straight onto the ballot.
- **Free votes per email per day**. Applies to free categories only.

## How money and votes work

1. A vote is written as `pending` first, with its own `vote_ref` (12 characters
   so it fits M-Pesa's `AccountReference` limit).
2. M-Pesa STK push or a Stripe Checkout session is created.
3. On confirmation (callback, or Stripe session verification on return), the vote
   is marked paid and `award_nominees.votes_count` is incremented inside a
   transaction with `lockForUpdate`.
4. Crediting is **idempotent**: `counted` is checked under the lock, so a
   replayed callback cannot double-count. This is covered by a test.

Votes are never credited before payment. A failed or cancelled payment leaves a
`failed` row for audit and does not touch the tally.

## Notes for operators

- M-Pesa amounts are whole shillings (`ceil`), matching the rest of the app.
- Card payments use `STRIPE_SECRET`. If Stripe is not configured the UI falls
  back to an error message telling the voter to use M-Pesa.
- Nomination refs are prefixed `NM`, vote refs `VT`, so one callback endpoint
  resolves both.
- The leaderboard reads the denormalised `votes_count` column, so it stays fast
  even with heavy voting.
