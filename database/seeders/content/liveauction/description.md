## Overview

LiveAuction is an online car auction site in the style of professional B2B platforms like OPENLANE. Sellers list cars with photos, full specs, equipment and a condition report. Buyers bid in real time and see every new bid, price change and countdown extension instantly, without refreshing. When an auction ends, the platform decides the winner, handles payment, and supports negotiation if the reserve price wasn't reached.

The goal was to build something that behaves like a real marketplace. Simultaneous bids must never corrupt the result, money must always be exact, and private information (the reserve price, other bidders' maximums, card data) must never leak.

## Features

### For buyers
- Live bidding over WebSockets: price, bid history, reserve status and countdown update for everyone at once
- Proxy (maximum) bids, as on eBay: you set a ceiling and the system bids for you one increment at a time. Other bidders never see your maximum.
- Anti-sniping: a bid in the last minute extends the auction, so nobody wins by bidding in the final second
- Buy now with a checkout page: the car is bought only once the card payment is approved. A declined card changes nothing.
- Transparent price breakdown before bidding: buyer commission (with minimum and maximum), auction fee, VAT (only for EU destinations) and transport cost by destination country
- Offer / counter-offer for 24 hours after an auction ends below its reserve, without ever revealing the reserve to the buyer
- Live notifications (outbid, won, offer received, payment received), rendered in the reader's language
- Advanced catalogue filters with live result counts per option (fuel, gearbox, body, country, price, power, damage, equipment, "ending within 24 hours" and more)
- Watchlist, Q&A with sellers, and a public results archive with median sold prices per model as a market reference
- Disputes: within 7 days of paying, a buyer can open a dispute that an admin resolves with a refund or a rejection

### For sellers
- Listing form with photos, specs, equipment checklist and a condition report where each damage is placed on a body zone
- The car page shows a top-view damage map, colour-coded by severity and numbered to match the damage list
- Lower or remove the reserve while the auction runs (buyers see "Reserve met" change live)
- Answer buyer questions publicly; request a "Verified seller" badge

### For admins
- Dashboard with platform earnings (commissions and fees), sales volume, overdue payments and live auctions
- Listing moderation (hide with a reason the seller sees, restore), a queue of user reports, seller verification, dispute resolution, and user blocking (blocked users can't log in and their listings disappear)

Also: English and Romanian with instant switching, light and dark theme, VIN decoding (local plus an optional NHTSA lookup), a responsive layout down to 320 px, and real car photos from Wikimedia Commons with author and license credits.

## Architecture

- **Service layer behind interfaces.** All business logic lives in app/Services, each class implementing a contract in app/Interfaces, bound in one service provider. Controllers stay thin: they validate input through Form Requests, call a service, and return a page. Architecture tests (Pest arch) enforce this: controllers may not touch Eloquent models directly.
- **Money in integer cents.** Prices, fees and VAT are stored and computed as integers. Whole dollars appear only at the edges (form requests and the UI). The fee calculation exists both in PHP (authoritative) and TypeScript (live estimate). A shared JSON fixture of test vectors is verified by both test suites, so the two can never drift apart.
- **Concurrency without race conditions.** Every bid, purchase, offer acceptance and close is decided by a single guarded conditional UPDATE (for example "still open, not the seller, amount at least the minimum"). That statement both decides the outcome and locks the auction row for the rest of the transaction. SQLite runs in IMMEDIATE transaction mode, and a bid_seq counter makes the locking update always change a row, which keeps it portable to MySQL. Proxy pricing (runner-up's maximum plus one increment, the earlier maximum wins on ties, the price jumps to the reserve when the leader's maximum covers it) runs entirely under that lock.
- **Real-time layer.** Laravel Reverb broadcasts public auction events (new bid, reserve changed, auction ended) that carry no user identities, only anonymous "Bidder N" labels. Personal notifications go over authorised private channels and are queued, so a WebSocket outage never fails a bid or a payment. The frontend resynchronises after a reconnect.
- **Scheduler.** A per-minute job closes expired auctions (idempotent, also triggered lazily when a page is opened), reminds watchers before an auction ends, and enforces the payment rules: payment due 48 hours after winning, and three overdue payments forfeit the account guarantee and block bidding.
- **Simulated payments, modelled like a real gateway.** Card authorisation happens outside the database transaction (a gateway call should never hold a row lock). Only the outcome is stored, never the card number. Card fields are excluded from the session even on validation errors. A seller can't change the price between checkout and payment, because the price shown at checkout is checked again.
- **Frontend.** Inertia with server-side rendering, Vue 3 and TypeScript, typed routes generated from the Laravel controllers (Wayfinder), and shadcn-vue components on Tailwind 4 with a small token-based design system that has full light and dark themes.

## Security

- Content-Security-Policy with a per-request nonce for inline scripts, connections allowed only to the app and the WebSocket server, framing denied
- X-Content-Type-Options, X-Frame-Options, Referrer-Policy, Permissions-Policy, HSTS on HTTPS, and the server signature removed
- Session-cookie authentication with CSRF protection, optional two-factor authentication, login rate limiting, and throttling on bids, payments, reports and disputes
- Authorisation checked on the server for every action; private data (reserve price, maximum bids, card details, who reported a listing) never leaves the server

## Quality and testing

- 300+ automated tests (Pest): unit, feature and architecture tests
- Concurrency tests that start real parallel PHP processes against a shared database and prove that two simultaneous bids or purchases produce exactly one winner
- End-to-end browser tests (Pest Browser and Playwright) that drive the built frontend in Chromium through the money-critical flows: bidding, buy now with a declined and then an approved card, paying a won auction, and accepting an offer. These tests also run under the strict CSP and assert no JavaScript errors.
- Larastan (level 7), Pint, type-checked Vue, and a GitHub Actions pipeline that runs all of it on every push
- Accessibility: AA contrast measured for every colour role, keyboard-reachable controls, and labelled forms and dialogs

## Challenges worth mentioning

- **Fair proxy bidding under concurrency.** Ties, reserve jumps and auto-bids had to stay correct even when two maximums arrive in the same instant. Solved with one locked repricing step and verified by a multi-process test.
- **Payment truthfulness.** The first version closed a buy-now auction before payment. It was redesigned so a purchase exists only after an approved payment, with authorise-then-close ordering and price re-validation.
- **Keeping the reserve secret during negotiation.** Offer limits are calculated so the buyer is never sent the reserve value.
- **Responsive and zoom-safe layout.** Overflow issues were found by measuring every page at 320–2880 px wide and fixed at the root cause, so no element pushes the page sideways.


## Image credits

Car photos visible in the screenshots come from Wikimedia Commons and are used under their Creative Commons licenses. Each photo is credited with its author and license inside the app.
