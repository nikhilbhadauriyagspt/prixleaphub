<?php
$pageTitle = "Shipping Policy - PrixLeap Hub";
$pageDescription = "Learn about the shipping methods and delivery timelines for orders placed at PrixLeap Hub.";
include 'includes/header.php';
?>

<style>
    .policy-page {
        background: #f5f7fb;
        padding: 72px 0;
        font-family: Arial, Helvetica, sans-serif;
    }

    .policy-container {
        width: min(1120px, calc(100% - 32px));
        margin: 0 auto;
    }

    .policy-hero {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        padding: 42px;
        margin-bottom: 24px;
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.06);
    }

    .policy-label {
        display: inline-block;
        background: #eef4ff;
        color: #1d4ed8;
        font-size: 13px;
        font-weight: 700;
        padding: 8px 14px;
        margin-bottom: 18px;
    }

    .policy-hero h1 {
        margin: 0 0 14px;
        color: #111827;
        font-size: clamp(34px, 5vw, 52px);
        line-height: 1.1;
        font-weight: 800;
    }

    .policy-hero p {
        margin: 0;
        max-width: 760px;
        color: #5b6472;
        font-size: 18px;
        line-height: 1.8;
    }

    .policy-date {
        margin-top: 24px;
        color: #6b7280;
        font-size: 14px;
    }

    .policy-date strong {
        color: #111827;
    }

    .policy-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        padding: 42px;
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.05);
    }

    .policy-content h2 {
        color: #111827;
        font-size: 28px;
        line-height: 1.25;
        font-weight: 800;
        margin: 44px 0 16px;
    }

    .policy-content h2:first-child {
        margin-top: 0;
    }

    .policy-content h4 {
        color: #111827;
        font-size: 18px;
        font-weight: 800;
        margin: 0 0 8px;
    }

    .policy-content p {
        color: #4b5563;
        font-size: 16px;
        line-height: 1.9;
        margin: 0 0 18px;
    }

    .policy-content .lead {
        color: #374151;
        font-size: 18px;
        line-height: 1.9;
        font-weight: 500;
    }

    .policy-content a {
        color: #1d4ed8;
        font-weight: 700;
        text-decoration: none;
        word-break: break-word;
    }

    .policy-content a:hover {
        text-decoration: underline;
    }

    .policy-note {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        padding: 28px;
        margin: 24px 0 8px;
    }

    .policy-note p {
        margin: 0;
        font-weight: 700;
        color: #6b7280;
    }

    .policy-contact {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        padding: 28px;
        margin: 24px 0 0;
    }

    .policy-contact address {
        font-style: normal;
        color: #374151;
        font-weight: 700;
        line-height: 1.8;
    }

    .policy-contact p {
        margin: 0 0 12px;
        font-weight: 700;
    }

    .policy-contact p:last-child {
        margin-bottom: 0;
    }

    .policy-small-label {
        color: #9ca3af;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .policy-content hr {
        border: 0;
        height: 1px;
        background: #e5e7eb;
        margin: 42px 0;
    }

    @media (max-width: 768px) {
        .policy-page {
            padding: 40px 0;
        }

        .policy-hero,
        .policy-card {
            padding: 26px;
        }

        .policy-content h2 {
            font-size: 24px;
        }
    }
</style>

<main class="policy-page">
    <div class="policy-container">
        <section class="policy-hero">
            <span class="policy-label">Policy Information</span>
            <h1>Shipping Policy</h1>
            <p>Read our shipping and delivery options, timeframes, and policies.</p>
            <div class="policy-date"><strong>Last Updated:</strong> Apr 22, 2026</div>
        </section>

        <section class="policy-card policy-content">
            <p class="lead">
                This Shipping &amp; Delivery Policy is part of our Terms and Conditions ("Terms") and should be therefore read alongside our main Terms: <a href="/terms-and-conditions">https://prixleaphub.co/terms-and-conditions</a>.
            </p>
            <p>
                Please carefully review our Shipping &amp; Delivery Policy when purchasing our products. This policy will apply to any order you place with us.
            </p>

            <h2>What Are My Shipping Delivery Options?</h2>
            <p>
                We offer various shipping options. In some cases a third-party supplier may be managing our inventory and will be responsible for shipping your products.
            </p>
            <div class="policy-note">
                <h4>Free Shipping</h4>
                <p>We offer free Standard shipping on all orders.</p>
            </div>

            <h2>Do You Deliver Internationally?</h2>
            <p>
                We do not offer international shipping.
            </p>

            <h2>What Happens If My Order Is Delayed?</h2>
            <p>
                If delivery is delayed for any reason we will let you know as soon as possible and will advise you of a revised estimated date for delivery.
            </p>

            <h2>Questions About Returns?</h2>
            <p>
                If you have questions about returns, please review our Return Policy: <a href="/return-policy">https://prixleaphub.co/return-policy</a>.
            </p>

            <hr>

            <h2>How Can You Contact Us About This Policy?</h2>
            <p>If you have any further questions or comments, you may contact us by:</p>
            <div class="policy-contact">
                <address>
                    <p>Email: <a href="mailto:info@prixleaphub.co">info@prixleaphub.co</a></p>
                    <p><span class="policy-small-label">Online contact form:</span> <a href="/contact">Contact Us</a></p>
                </address>
            </div>
        </section>
    </div>
</main>

<?php include 'includes/footer.php'; ?>