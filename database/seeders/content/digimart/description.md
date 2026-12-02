## Overview

DigiMart is a marketplace for digital products such as themes, templates, scripts and plugins.

- Visitors search and filter products without page reloads, read reviews, and pay by card or from their own wallet.
- Authors are approved by an administrator after applying. They publish products, follow their sales through statistics and charts, and withdraw their earnings.
- The platform keeps a commission on every sale. Administrators moderate products and authors, manage orders, withdrawals, messages and newsletter subscribers, and have a dedicated platform revenue page.

The site is responsive, available in English and Romanian, and sends automatic emails: order confirmations, notifications and newsletters.

## Technical details

- **Backend.** Laravel 12 (PHP 8.4) and MySQL, with separate authentication for users and administrators and roles and permissions enforced through policies.
- **Layered architecture.** Thin controllers, business logic in services behind interfaces, validation in Form Requests, enums for statuses, and inheritance for shared pieces (payment gateways, statistics, emails).
- **Payments and wallet.** A configurable payment gateway (simulated test mode or Stripe Checkout), a wallet built on a transaction ledger, and automatic revenue split between author and platform.
- **Frontend.** Blade, JavaScript and a Bootstrap theme, with reload-free navigation and filtering, interactive charts and a mobile-friendly layout.
- **Quality.** Automated tests on a separate database and in-browser checks of the main flows.
