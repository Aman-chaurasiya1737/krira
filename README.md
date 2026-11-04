# Krira - Indian Ethnic Couture & Contemporary Fashion

A modern, responsive PHP e-commerce website for Indian ethnic ladies' fashion (Flared Gown Suits, Straight Tunic Sets, Wide-Leg Palazzo Sets, Handcrafted Cotton Sets, and Luxury Evening Wear).

Built with **vanilla PHP 8.x**, **Tailwind CSS**, **Google Cloud Firestore (Firebase)**, native customer authentication (Firebase Auth), **Cash on Delivery (COD)** checkout, and automated order email notifications dispatched directly to store management (**singhchandini843@gmail.com**).

---

## ✨ Features & Architecture

- **Store Name:** **Krira** (Ethnic Couture)
- **Royal Festive Theme:** Deep Crimson Maroon (`#800020`), Antique Gold (`#d4af37`), and Warm Ivory (`#fdfbf7`), styled with *Playfair Display* & *Plus Jakarta Sans*.
- **Curated Catalog (All English):** 12 handcrafted Indian outfits named and described entirely in clear, elegant English (e.g. *Royal Crimson Embroidered Flared Gown Suit*, *Emerald Silk Straight-Cut Tunic & Trousers*, *Festive Marigold Tiered Palazzo Ensemble*, etc.).
- **Customer Authentication:**
  - `login.php` & `signup.php`
  - Connected with **Firebase Auth REST API** (`krira-a93e7`) and local user fallback storage (`data/users.json`).
  - Session-based user profile with auto-fill at checkout.
- **Custom Cash on Delivery (COD) Checkout (`checkout.php`):**
  - Customer provides their details: Full Name, 10-digit Phone, Email, Delivery Address, City, State, PIN Code.
  - Payment is exclusively **Cash on Delivery (COD)** with zero convenience fees.
- **Automated Email Notifications to `singhchandini843@gmail.com`:**
  - Upon checkout, customer details (Name, Phone, Email, Address, Items ordered, and Total Amount) are compiled into a formatted HTML notification and emailed to the store administrator.
  - Full dispatch history recorded in `data/mail_logs.json`.
- **Google Cloud Firestore Database:**
  - Connected to Firebase Project **`krira-a93e7`** (`config/firebase.php`).
  - Orders stored in the `orders` collection via resilient cURL/stream REST requests.
  - Zero-crash fallback storage (`data/orders.json`).
- **Interactive Bag & Size Guide:**
  - AJAX bag counter with size selection (XS to XXL), interactive size guide modal, quantity steppers, and coupon codes (`UTSAV20` for 20% off).
- **Printable Invoices:**
  - Single-click invoice download / print view on `order-success.php`.

---

## 📁 Project Structure

```
suhaan_php/
├── api/
│   └── index.php              # Vercel serverless function router bridge
├── config/
│   ├── app.php                # App branding (Krira), store info & currency (₹)
│   ├── firebase.php           # Firebase Project ID (krira-a93e7) & API Key
│   └── mail.php               # Automated email config for singhchandini843@gmail.com
├── includes/
│   ├── auth.php               # Firebase Auth REST API & local user manager
│   ├── cart.php               # Session shopping cart logic & coupon calculator
│   ├── firestore.php          # Firestore REST API client & fallback storage
│   ├── footer.php             # Krira heritage footer, policies & contact info
│   ├── header.php             # Head section, Tailwind CDN & Google fonts
│   ├── mailer.php             # Order notification mailer & HTML generator
│   ├── navbar.php             # Navigation with auth account dropdown & bag counter
│   └── products_data.php      # 12 Indian outfits in all-English titles & descriptions
├── actions/
│   ├── auth-actions.php       # Handles Login, Signup, and Logout
│   ├── cart-actions.php       # AJAX handler for Add, Update, Remove, Coupon
│   └── process-order.php      # Order recorder, Firestore sync & email dispatch
├── data/
│   ├── mail_logs.json         # Outgoing order email dispatch logs
│   ├── orders.json            # Local orders fallback database
│   └── users.json             # Local users fallback database
├── assets/
│   ├── css/style.css          # Custom gold gradients & print stylesheets
│   └── js/main.js             # Toast notifications & gallery zoom
├── docs/
│   └── index.html             # Interactive client-side demo for GitHub Pages
├── cart.php                   # Shopping bag page
├── checkout.php               # Custom delivery address & Cash on Delivery checkout
├── index.php                  # Homepage, festive hero banner, filterable catalog
├── login.php                  # Customer login page
├── logout.php                 # Customer logout redirect
├── order-success.php          # Confirmation receipt & printable invoice
├── product.php                # Product detail page, size selector & specifications
├── signup.php                 # Customer registration page
├── test-firebase.php          # Admin diagnostic tool for Firestore & Email test
├── vercel.json                # Vercel deployment configuration
└── README.md
```

---

## 🚀 Running Locally

1. Start PHP development server:
   ```powershell
   php -S localhost:8000
   ```

2. Open your browser:
   - **Storefront:** [http://localhost:8000](http://localhost:8000)
   - **Login Page:** [http://localhost:8000/login.php](http://localhost:8000/login.php)
   - **Diagnostics & Mail Tester:** [http://localhost:8000/test-firebase.php](http://localhost:8000/test-firebase.php)

---

## 📧 How Order Email Automation Works

When a customer completes checkout on `checkout.php`, `actions/process-order.php` calls `OrderMailer`:

1. It compiles customer details:
   - Name
   - Mobile Number (with clickable `tel:` link)
   - Email Address
   - Full Delivery Address, City, State, PIN Code
   - Ordered suits, selected sizes, quantities, and prices
   - Total Amount to collect in **Cash on Delivery**
2. It sends the notification to: **`singhchandini843@gmail.com`**.
3. It appends the dispatch record to `data/mail_logs.json`.
4. You can trigger a live test dispatch anytime from [http://localhost:8000/test-firebase.php](http://localhost:8000/test-firebase.php) by clicking **"Trigger Test Email Dispatch"**.

### What to Connect for Production Email Delivery:
- **Default (PHP `mail()`):** Works on standard Linux web hosts (cPanel, Apache, Nginx) with sendmail configured.
- **On Serverless/Cloud (Vercel, Render):** Serverless platforms do not run a local sendmail MTA server. For 100% reliable inbox delivery in cloud serverless environments:
  1. Create a free account on [Resend](https://resend.com) (free 3,000 emails/month).
  2. Copy your API Key (e.g. `re_12345...`).
  3. Paste it in `config/mail.php` under `'resend_api_key' => 're_...'`.
  4. Resend delivers straight to Gmail inbox within 2 seconds.

---

## 🔑 Firebase Connection Details

The project is connected to:
- **Project ID:** `krira-a93e7`
- **Web API Key:** `AIzaSyCC7jajAUdmQQ6c9qrsdMuM70ep_WMh_JM`
- **Auth Domain:** `krira-a93e7.firebaseapp.com`
- **Storage Bucket:** `krira-a93e7.firebasestorage.app`

### Firebase Console Setup:
1. In your [Firebase Console](https://console.firebase.google.com/), open project **krira-a93e7**.
2. Under **Build &rarr; Firestore Database**, ensure your database is created.
3. Under **Build &rarr; Authentication**, click **Get Started** and enable **Email/Password** provider if you want cloud account sync.
