<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
?>

<!doctype html>
<html lang="en">
<head>
    <title>Grocery Store Website || Home Page</title>
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">
    
    <!-- External Stylesheets -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- External Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        .slider-area {
            position: relative;
            overflow: hidden;
            background-color: #f8f9fa;
        }

        .slider-active .single-slider {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 450px;
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
        }

        .slider-active .hero__caption {
            text-align: center;
            color: #000;
        }

        .slider-active .hero__caption h1 {
            font-size: 40px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .slider-active .hero__caption p {
            font-size: 18px;
            margin-bottom: 20px;
            color: #555;
        }

        .slider-active .btn {
            font-size: 16px;
            padding: 10px 20px;
            border-radius: 6px;
        }

        .btn-info {
            background-color: black !important;
        }

        @media (max-width: 992px) {
            .slider-active .single-slider {
                height: 300px;
            }
            .slider-active .hero__caption h1 {
                font-size: 32px;
            }
        }

        @media (max-width: 576px) {
            .slider-active .single-slider {
                height: 250px;
            }
            .slider-active .hero__caption h1 {
                font-size: 24px;
            }
            .slider-active .hero__caption p {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>

<?php include_once('includes/header.php'); ?>

<main>
<!-- Hero Section -->
<div class="slider-area">
    <div class="slider-active slick-slider">
        <div class="single-slider" style="background-image: url('assets/img/hero/grocery_banner.jpg');">
            <div class="container">
                <div class="row justify-content-center align-items-center">
                    <div class="col-lg-8 text-center">
                        <h1 class="display-5 fw-bold text-uppercase text-success mt-4">Fresh Grocery Delivered to You</h1>
                        <p class="fs-5 mt-4 text-dark">Order fresh fruits, vegetables, and groceries in your area.</p>
                        <a href="products.php" id="visitGroceryButton" class="btn btn-info btn-lg px-5 py-4 mt-3">Visit Grocery Store</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Area Search Section -->
<section class="area-section my-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h2 class="section-title text-success fw-bold mb-4">Check Grocery Delivery in Your Area</h2>
            </div>
        </div>
        <div class="row">
            <form method="GET" action="" class="col-md-8 offset-md-2">
                <div class="form-group mb-3">
                    <label for="area" class="fw-bold">Select Area:</label>
                    <select name="area" id="area" class="form-control form-select" required>
                        <option value="" <?= empty($_GET['area']) ? 'selected' : '' ?>>-- Select Area --</option>
                        <option value="Basundhara R/A" <?= ($_GET['area'] ?? '') === 'Basundhara R/A' ? 'selected' : '' ?>>Basundhara R/A</option>
                        <option value="Banani" <?= ($_GET['area'] ?? '') === 'Banani' ? 'selected' : '' ?>>Banani</option>
                        <option value="Gulshan" <?= ($_GET['area'] ?? '') === 'Gulshan' ? 'selected' : '' ?>>Gulshan</option>
                        <option value="Uttara" <?= ($_GET['area'] ?? '') === 'Uttara' ? 'selected' : '' ?>>Uttara</option>
                        <option value="Badda" <?= ($_GET['area'] ?? '') === 'Badda' ? 'selected' : '' ?>>Badda</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100">Check Availability</button>
            </form>
        </div>

        <div class="row mt-4">
            <?php
            if (!empty($_GET['area'])) {
                $area = htmlspecialchars($_GET['area']);
                $sql = "SELECT COUNT(*) AS ProductCount FROM products WHERE delivery_area = :area";
                $query = $dbh->prepare($sql);
                $query->bindValue(':area', $area, PDO::PARAM_STR);
                $query->execute();
                $result = $query->fetch(PDO::FETCH_OBJ);
                $productCount = $result->ProductCount;

                if ($productCount > 0): ?>
                    <div class="col-12 text-center">
                        <p class="text-success fs-5">
                            Grocery delivery is <strong>available</strong> in <strong><?= $area ?></strong>.<br>
                            <strong><?= $productCount ?></strong> product(s) available in your area.
                        </p>
                        <a href="products.php?area=<?= urlencode($area) ?>" class="btn btn-success me-3">Browse Products</a>
                        <a href="checkout.php" class="btn btn-primary">Go to Checkout</a>
                    </div>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p class="text-danger fs-5">Sorry, we currently do not deliver to <strong><?= $area ?></strong>.</p>
                    </div>
                <?php endif;
            } else { ?>
                <div class="col-12 text-center">
                    <p class="text-muted fs-5">Please select an area to check grocery delivery availability.</p>
                </div>
            <?php } ?>
        </div>
    </div>
</section>
</main>

<?php include_once('includes/footer.php'); ?>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Optional: You can track if user is logged in with sessionStorage or cookies
    });
</script>
</body>
</html>
