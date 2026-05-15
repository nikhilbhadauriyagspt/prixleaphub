<?php
$pageTitle = "Return Policy - PrixLeap Hub";
$pageDescription = "PrixLeap Hub return and refund policy for all printing hardware and accessories.";
include 'includes/header.php';
?>

<style>
    .policy-page {
        background: #f5f7fb;
        padding: 72px 0;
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

    .policy-content p {
        color: #4b5563;
        font-size: 16px;
        line-height: 1.9;
        margin: 0 0 18px;
    }

    .policy-content strong {
        color: #111827;
        font-weight: 800;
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
        margin: 0 0 14px;
        font-weight: 600;
        color: #6b7280;
    }

    .policy-note p:last-child {
        margin-bottom: 0;
    }

    .policy-highlight {
        color: #1d4ed8 !important;
        font-size: 13px !important;
        font-weight: 800 !important;
        letter-spacing: .12em;
        text-transform: uppercase;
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
        color: #9ca3af !important;
        font-size: 11px !important;
        font-weight: 800 !important;
        letter-spacing: .18em;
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
            <h1>Return Policy</h1>
            <p>Read our return and refund policy for your purchases.</p>
            <div class="policy-date"><strong>Last Updated:</strong> Apr 22, 2026</div>
        </section>

        <section class="policy-card policy-content">
            <h2>Returns</h2>
            <p>
                All returns must be postmarked within <strong>seven (7) days</strong> of the purchase date. All returned items must be in new and unused condition, with all original tags and labels attached.
            </p>

            <h2>Return Process</h2>
            <p>
                To return an item, please email customer service at <a href="mailto:info@prixleaphub.co">info@prixleaphub.co</a> to obtain an Return Merchandise Authorization (RMA) number.
            </p>
            <div class="policy-note">
                <p>After receiving an RMA number, please contact us for further instructions on how to return your item securely.</p>
                <p class="policy-highlight">Return shipping charges will be paid or reimbursed by us.</p>
            </div>

            <h2>Refunds</h2>
            <p>
                After receiving your return and inspecting the condition of your item, we will process your return. Please allow at least <strong>seven (7) days</strong> from the receipt of your item to process your return. Refunds may take 1-2 billing cycles to appear on your credit card statement, depending on your credit card company. We will notify you by email when your return has been processed.
            </p>

            <h2>Exceptions</h2>
            <p>
                For defective or damaged products, please contact us at the contact details below to arrange a refund or exchange.
            </p>

            <hr>

            <h2>Questions</h2>
            <p>If you have any questions concerning our return policy, please contact us at:</p>
            <div class="policy-contact">
                <address>
                    <p><a href="mailto:info@prixleaphub.co">info@prixleaphub.co</a></p>
                    <p class="policy-small-label">Contact support for immediate assistance</p>
                </address>
            </div>
        </section>
    </div>
</main>

<?php include 'includes/footer.php'; ?>