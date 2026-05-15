<?php
$pageTitle = "Home - PrixLeap Hub";
$pageDescription = "Welcome to PrixLeap Hub, your premier destination for professional printing hardware, including inkjet and laser printers.";
include 'includes/header.php';
?>

<div class="bg-[#eef1f5] font-sans overflow-x-hidden text-slate-900">
    <!-- Hero Slider -->
    <?php include 'includes/hero.php'; ?>
    <!-- Service Features -->
    <?php include 'includes/service-features.php'; ?>


    <!-- Category Carousel -->
    <?php include 'includes/category-carousel.php'; ?>

    <!-- Best Selling Printers Section -->
    <?php
    $sectionId = "best-selling";
    $sectionTitle = 'Best Selling <span class="text-[#05718A]">Printers</span>';
    $sectionType = "printers";
    include 'includes/product-section.php';
    ?>


    <!-- Mid Banners -->
    <?php include 'includes/mid-banners.php'; ?>

    <?php include 'includes/bottom_products_section.php'; ?>

    <!-- Exclusive Collection Section -->
    <?php
    $sectionId = "exclusive";
    $sectionTitle = 'Exclusive <span class="text-[#05718A]">Collection</span>';
    $sectionType = "exclusive";
    $sectionLimit = 12;
    include 'includes/product-section.php';
    ?>

    <!-- How to Buy -->
    <?php include 'includes/how-to-buy.php'; ?>
</div>

<?php
include 'includes/footer.php';
?>