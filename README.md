# Suhaan Ethnic Studio - Indian Ladies Suits E-Commerce Application

A modern, responsive PHP e-commerce website designed specifically for selling Indian Ladies' Suits (Anarkali, Salwar Kameez, Sharara Sets, Kurti Sets, and Luxury Festive Wear).

Built with **vanilla PHP 8.x**, **Tailwind CSS**, and **Google Cloud Firestore (Firebase)** integration with instant auto-checkout and automated fallback local storage.

---

## ✨ Features

- **Royal Indian Ethnic Theme:** Rich festive palette (Crimson Maroon `#800020`, Antique Gold `#d4af37`, Ivory `#fdfbf7`), elegant typography (*Playfair Display* & *Plus Jakarta Sans*), and responsive UI.
- **Curated Indian Suits Catalog:** Verified high-resolution web fashion photography of Anarkalis, Pakistani Salwar suits, Haldi/Mehendi Shararas, and Lucknowi Chikankari sets.
- **Interactive Product Details:** Image gallery with thumbnails, real-time size selection (XS to XXL), interactive size guide chart modal, fabric specifications, and quantity stepper.
- **Session-based Shopping Bag:** Dynamic AJAX Add to Cart, quantity adjustment, subtotal calculations in Indian Rupees (₹), coupon system (`UTSAV20` for 20% off), and free shipping thresholds.
- **Instant Checkout Flow:** Quick address & phone checkout form with auto-purchase logic, order ID generator, and printable confirmation invoice.
- **Google Cloud Firestore Integration:** Uses native Firestore REST API with cURL. No Composer dependencies are strictly required to run immediately.
- **Zero-Crash Fallback System:** Works out of the box even before you enter your Firebase credentials! Unconfigured runs safely store orders in `data/orders.json` and switch to live Firestore as soon as keys are entered.
- **Payment Gateway Hook Ready:** Clean placeholder section in `actions/process-order.php` for plugging in Razorpay, Stripe, or PhonePe.

---

## 📁 Project Structure

```
suhaan_php/
├── config/
│   ├── app.php                # General settings, store details, currency (₹)
│   └── firebase.php           # Firebase Project ID & Web API Key credentials
├── includes/
│   ├── header.php             # HTML head, Tailwind CDN, Google Fonts, FontAwesome
│   ├── navbar.php             # Sticky ethnic header with live bag counter & category menu
│   ├── footer.php             # Heritage footer, trust badges, policies & contact info
│   ├── products_data.php      # Catalog of Indian ladies suits with images & specs
│   ├── cart.php               # Session shopping cart logic, coupon calculations
│   └── firestore.php          # Firestore REST API client & local JSON fallback
├── actions/
│   ├── cart-actions.php       # AJAX handler for Add, Update, Remove, Coupon
│   └── process-order.php      # Order processor, database recorder & cart reset
├── data/
│   └── orders.json            # Local fallback database file (auto-generated)
├── assets/
│   ├── css/
│   │   └── style.css          # Ethnic animations, gold gradients & print stylesheets
│   └── js/
│       └── main.js            # Toast notifications, gallery preview, quantity stepper
├── index.php                  # Homepage, festive hero banner, filterable catalog
├── product.php                # Product detail page, size selector, gallery & specs
├── cart.php                   # Shopping bag page with order calculation
├── checkout.php               # Delivery details form & instant order placement
├── order-success.php          # Order confirmation & printable invoice
├── test-firebase.php          # Interactive Firebase connection diagnostic page
└── README.md                  # Documentation & setup guide
```

---

## 🚀 Quick Start (Running Locally)

You can launch the site immediately using PHP's built-in web server:

1. Open PowerShell or Terminal in the project root:
   ```powershell
   cd c:\Users\aman1\Desktop\suhaan_php
   ```

2. Start the local PHP development server:
   ```powershell
   php -S localhost:8000
   ```

3. Open your browser and navigate to:
   ```
   http://localhost:8000
   ```

---

## 🔑 How to Connect Google Cloud Firestore (Firebase)

By default, the application runs in **Local Mock Fallback Mode** (`data/orders.json`), allowing you to test the complete browsing, adding to cart, checkout, and ordering experience right away.

To connect your real Firebase database:

1. Navigate to the [Firebase Console](https://console.firebase.google.com/) and create or select your project.
2. Under **Build**, select **Firestore Database** and click **Create Database**.
3. Choose your database location and start in **Test mode** (or configure security rules below).
4. Go to **Project Settings** (gear icon in the top left) &rarr; **General** tab.
5. Copy your **Project ID** and **Web API Key**.
6. Open `config/firebase.php` and replace the placeholder values:
   ```php
   return [
       'project_id' => 'your-actual-firebase-project-id',
       'api_key'    => 'AIzaSyYourActualWebApiKeyHere',
       'database_id' => '(default)',
       'collections' => [
           'orders'   => 'orders',
           'products' => 'products',
       ],
       ...
   ];
   ```
7. Visit `http://localhost:8000/test-firebase.php` in your browser and click **Execute Test Write** to verify the connection.

### Recommended Firestore Security Rules (for testing):
In your Firebase Console &rarr; Firestore Database &rarr; **Rules**:
```javascript
rules_version = '2';
service cloud.firestore {
  match /databases/{database}/documents {
    match /orders/{orderId} {
      allow read, write: if true;
    }
  }
}
```

---

## 💳 Integrating a Payment Gateway (Razorpay / Stripe)

When you are ready to plug in a payment gateway:

1. Open `actions/process-order.php`.
2. Locate the designated block:
   ```php
   // -------------------------------------------------------------
   // PAYMENT GATEWAY INTEGRATION HOOK
   // -------------------------------------------------------------
   /**
    * TODO: Insert your Payment Gateway (Razorpay / Stripe / PhonePe) here!
    */
   ```
3. Initialize your gateway SDK or API request (e.g., create a Razorpay Order ID for amount `totalAmount * 100`).
4. Upon successful payment callback or webhook verification, update `$orderPayload['payment']['status'] = 'Paid'` before calling `$firestore->createOrder($orderPayload)`.

---

## 🎁 Demo Coupon Codes Included

- **`UTSAV20`** &rarr; 20% discount on order subtotal
- **`SUHAAN500`** &rarr; Flat ₹500 discount on order subtotal

---

## 📱 Browser & Device Support

Fully responsive and tested for:
- Desktop (1920x1080, 1440x900)
- Tablets (iPad, Android tablets)
- Mobile devices (iOS Safari, Android Chrome)
- Print stylesheet enabled for one-click invoice generation.

