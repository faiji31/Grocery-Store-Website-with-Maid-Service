<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Our Grocery Services</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
  <style>
    .service-card {
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      border-radius: 8px;
      transition: transform 0.2s;
      background: #f9f9f9;
    }
    .service-card:hover {
      transform: scale(1.05);
    }
    .pricing-card {
      border-radius: 8px;
      height: 370px;
      color: #000;
    }
    .pricing-card h4, .pricing-card h5 {
      font-weight: bold;
    }
    .btn-light {
      color: #007bff;
      border: 1px solid #fff;
    }
    .btn-light:hover {
      color: #fff;
      background-color: #007bff;
      border-color: #0056b3;
    }
    .info-card {
      border: 2px dashed #007bff;
      border-radius: 8px;
      padding: 20px;
      background: rgba(0, 123, 255, 0.1);
    }
    .footer {
      background: #333;
      color: #fff;
    }
    .starter-package {
      background: linear-gradient(135deg, #FFDDC1, #FFC1A6);
    }
    .trial-package {
      background: linear-gradient(135deg, #CDE7FF, #A6C8FF);
    }
    .silver-package {
      background: linear-gradient(135deg, #F4F4F4, #C0C0C0);
    }
    .gold-package {
      background: linear-gradient(135deg, #FFF4C1, #FFD700);
    }
    .diamond-package {
      background: linear-gradient(135deg, #E0F7FF, #B9F2FF);
    }
  </style>
</head>
<body>

<!-- Header -->
<div class="container-fluid bg-success text-white text-center py-5">
  <h1 class="display-2 fw-bold">Our Grocery Services</h1>
  <p class="lead">Fast & Fresh Grocery Delivery At Your Doorstep</p>
</div>

<!-- Services Section -->
<div class="container my-5">
  <div class="text-center mb-4">
    <h2 class="fw-bold">What We Offer</h2>
    <p>Enjoy a wide selection of daily essentials and premium grocery products.</p>
  </div>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card service-card text-center">
        <div class="card-body">
          <i class="fas fa-apple-alt fa-3x text-success mb-3"></i>
          <h5 class="card-title">Fresh Fruits</h5>
          <p class="card-text">Get farm-fresh seasonal fruits delivered daily.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card service-card text-center">
        <div class="card-body">
          <i class="fas fa-carrot fa-3x text-success mb-3"></i>
          <h5 class="card-title">Organic Vegetables</h5>
          <p class="card-text">Green and leafy vegetables picked with care.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card service-card text-center">
        <div class="card-body">
          <i class="fas fa-bread-slice fa-3x text-success mb-3"></i>
          <h5 class="card-title">Bakery Products</h5>
          <p class="card-text">Freshly baked breads, biscuits, and cakes daily.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card service-card text-center">
        <div class="card-body">
          <i class="fas fa-drumstick-bite fa-3x text-success mb-3"></i>
          <h5 class="card-title">Meat & Poultry</h5>
          <p class="card-text">Premium cuts of chicken, beef, and mutton delivered fresh.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card service-card text-center">
        <div class="card-body">
          <i class="fas fa-bottle-water fa-3x text-success mb-3"></i>
          <h5 class="card-title">Beverages</h5>
          <p class="card-text">Juices, water, and soft drinks at your convenience.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card service-card text-center">
        <div class="card-body">
          <i class="fas fa-boxes fa-3x text-success mb-3"></i>
          <h5 class="card-title">Household Essentials</h5>
          <p class="card-text">Cleaning, personal care, and daily use items.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Special Offer -->
<div class="container my-5">
  <div class="info-card text-center">
    <h4 class="text-success fw-bold">Special Delivery Offer!</h4>
    <p>Get <strong>Free Delivery</strong> on your first 3 grocery orders.</p>
    <p>After that, only <strong>40 BDT</strong> per order applies.</p>
  </div>
</div>

<!-- Pricing Section -->
<div class="container my-5">
  <div class="text-center mb-4">
    <h2 class="fw-bold">Subscription Packages</h2>
    <p>Save more with monthly grocery bundles & delivery plans.</p>
  </div>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card pricing-card starter-package text-center p-4">
        <h4>Starter Bundle</h4>
        <h5>Weekly</h5>
        <p class="display-6 fw-bold">999 BDT</p>
        <ul class="list-unstyled">
          <li>Basic groceries</li>
          <li>3 free deliveries</li>
        </ul>
        <a href="subscribe.php" class="btn btn-light">Subscribe</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card pricing-card trial-package text-center p-4">
        <h4>Family Pack</h4>
        <h5>Monthly</h5>
        <p class="display-6 fw-bold">3999 BDT</p>
        <p class="text-success">Save 500 BDT</p>
        <ul class="list-unstyled">
          <li>Groceries for 4</li>
          <li>5 free deliveries</li>
        </ul>
        <a href="subscribe.php" class="btn btn-light">Subscribe</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card pricing-card silver-package text-center p-4">
        <h4>Ultimate Combo</h4>
        <h5>3 Months</h5>
        <p class="display-6 fw-bold">11,000 BDT</p>
        <p class="text-success">Save 1500 BDT</p>
        <ul class="list-unstyled">
          <li>Family essentials + snacks</li>
          <li>Unlimited delivery</li>
        </ul>
        <a href="subscribe.php" class="btn btn-light">Subscribe</a>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="footer text-center py-3">
  <p>© 2025 Grocery Store Website. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
