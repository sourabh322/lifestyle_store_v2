# 🛍️ Lifestyle Store — Upgraded eCommerce Application

A professional, production-quality PHP + MySQL eCommerce store with Bootstrap 5, dark mode, admin dashboard, and full payment system.

---

## 🚀 Installation

1. **Copy files** to your XAMPP `htdocs/` folder (e.g. `htdocs/lifestyle_store/`)
2. **Import database**: Open phpMyAdmin → Import → select `store.sql`
3. **Edit DB credentials** in `includes/common.php`:
   ```php
   $con = mysqli_connect("localhost", "root", "", "store");
   ```
4. Visit `http://localhost/lifestyle_store/` in your browser

---

## 🗂️ Project Structure

```
lifestyle_store/
├── index.php              ← Homepage (hero + categories)
├── products.php           ← Shop page (all products)
├── login.php              ← Login
├── signup.php             ← Registration
├── cart.php               ← Shopping cart
├── checkout.php           ← Payment method selection
├── process-payment.php    ← Payment processing (backend)
├── payment-success.php    ← Order confirmation page
├── payment-failure.php    ← Payment failure page
├── orderhistory.php       ← My orders
├── invoice.php            ← Printable invoice (PDF)
├── settings.php           ← Change password
├── aboutus.php            ← About us
├── contact.php            ← Contact form
├── logout_script.php      ← Logout
├── cart-add.php           ← Add to cart (backend)
├── cart-remove.php        ← Remove from cart (backend)
├── store.sql              ← Full database schema + seed data
│
├── includes/
│   ├── common.php         ← DB connection + session start
│   ├── header.php         ← Sticky navbar (Bootstrap 5)
│   ├── footer.php         ← Footer + JS bundle + dark mode
│   ├── check-if-added.php ← Cart helper function
│   ├── cart-add.php       ← Cart add (from includes/ path)
│   └── cart-remove.php    ← Cart remove (from includes/ path)
│
├── admin/
│   ├── dashboard.php      ← Admin dashboard (8 widgets + tables)
│   └── common.php         ← Admin DB include
│
├── css/
│   └── style.css          ← Main stylesheet (Bootstrap 5 + dark mode)
│
└── img/                   ← Product & marketing images
```

---

## 👤 Demo Accounts

| Email | Password |
|---|---|
| vish@gmail.com | (original MD5 hash — reset via signup) |

To create a fresh account, use the **Sign Up** page.

---

## 🔧 Admin Dashboard

Access at: `http://localhost/lifestyle_store/admin/dashboard.php?admin_key=lifestyle2024`

**Dashboard Widgets:**
- 💰 Total Revenue
- 🧾 Total Orders
- 📦 Total Products
- 👥 Total Customers
- ⏳ Pending Orders
- ✅ Delivered/Paid Orders
- ❌ Cancelled/Failed Orders
- ⚠️ High Demand Items (Low Stock Alerts)

---

## ✨ Features Implemented

### UI/UX
- ✅ Bootstrap 5 (upgraded from Bootstrap 3)
- ✅ Professional sticky navbar with scroll effect
- ✅ Dark mode (toggle + localStorage persistence)
- ✅ Toast notifications (success, error, info, warning)
- ✅ Hero banner with gradient overlay
- ✅ Modern product cards with hover animations
- ✅ Category overlay cards on homepage
- ✅ Scroll-triggered fade-in animations
- ✅ Fully responsive: desktop, tablet, mobile
- ✅ Professional footer with links + social icons
- ✅ Google Translate widget

### Pages Redesigned
- ✅ Homepage (hero + category grid + feature highlights)
- ✅ Products page (grid cards with category sections)
- ✅ Login & Signup (modern auth cards)
- ✅ Cart (clean table + order summary sidebar)
- ✅ Checkout (payment method cards)
- ✅ Payment Success (full order confirmation)
- ✅ Payment Failure (friendly error page)
- ✅ Order History (tables with status badges)
- ✅ Invoice (printable, PDF-ready)
- ✅ Settings (sidebar layout + change password)
- ✅ About Us (team + values + stats)
- ✅ Contact (info + working form)

### Payments
- ✅ UPI, Credit Card, Debit Card, Net Banking, Cash on Delivery
- ✅ Card number auto-formatting
- ✅ Transaction ID generation
- ✅ Invoice number generation
- ✅ DB transaction safety (rollback on error)

---

## 🛠️ Tech Stack

- **Backend:** PHP 8+ / MySQLi
- **Database:** MySQL / MariaDB
- **Frontend:** Bootstrap 5.3, Vanilla JS, CSS Custom Properties
- **Fonts:** Inter + Playfair Display (Google Fonts)
- **Server:** XAMPP / Apache

---

*Built with ❤️ — Lifestyle Store v2.0*
