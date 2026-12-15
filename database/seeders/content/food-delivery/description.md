## Overview

Food Delivery is an online ordering platform with three kinds of accounts: customers, restaurants and administrators.

- Customers browse restaurants, filter dishes by category, city and menu, add items to a cart, apply coupons and pay cash on delivery or by card through Stripe. They keep a wishlist of favourite restaurants, leave reviews and download a PDF invoice for every order.
- Restaurants register and wait for admin approval. Once approved, they manage their menus, products, photo gallery and coupons, and see sales reports by day, month or year.
- Administrators approve restaurants, manage categories, cities, products and banners, move orders through pending, confirmed, processing and delivered, and run platform-wide reports.

## Technical details

- **Backend.** Laravel 11 (PHP 8.2) and MySQL, with a separate authentication guard for each account type.
- **Roles and permissions.** Admin access is controlled with spatie/laravel-permission, and roles and permissions can be imported and exported as Excel files.
- **Layered architecture.** Ongoing refactor that moves logic out of controllers into services behind interfaces, with validation in Form Requests.
- **Payments.** Stripe card payments and cash on delivery, with coupon discounts applied to the amount Stripe charges. Customers get an email notification when an order is placed.
- **Documents.** PDF invoices generated with dompdf, and image uploads resized with Intervention Image.
- **Frontend.** Blade views on a Bootstrap theme, with a separate dashboard for admins and restaurants.
