<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE
 * Newsletter Welcome Email Template
 *
 * Expected variables:
 * $subscriberName
 * $unsubscribeUrl
 */

$subscriberName = trim((string) ($subscriberName ?? ''));

$unsubscribeUrl = (string) ($unsubscribeUrl ?? '');

$escape = static function (string $value): string {
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
};

$greeting = $subscriberName !== ''
    ? 'Dear ' . $escape($subscriberName) . ','
    : 'Dear Explorer,';

if (
    $unsubscribeUrl === '' ||
    !filter_var($unsubscribeUrl, FILTER_VALIDATE_URL) ||
    !in_array(
        strtolower((string) parse_url($unsubscribeUrl, PHP_URL_SCHEME)),
        ['https', 'http'],
        true
    )
) {
    throw new InvalidArgumentException(
        'A valid unsubscribe URL is required.'
    );
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <title>Welcome to ETHIOPIA ÉLITE</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f4f1eb;
            font-family: Arial, Helvetica, sans-serif;
            color: #292929;
        }

        .email-wrapper {
            width: 100%;
            padding: 40px 15px;
            box-sizing: border-box;
        }

        .email-container {
            max-width: 620px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
        }

        .email-header {
            padding: 35px 25px;
            text-align: center;
            background-color: #172b25;
        }

        .brand {
            margin: 0;
            color: #d7b56d;
            font-size: 25px;
            font-weight: bold;
            letter-spacing: 3px;
        }

        .brand-subtitle {
            margin: 10px 0 0;
            color: #ffffff;
            font-size: 11px;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .email-content {
            padding: 40px 35px;
            line-height: 1.8;
        }

        .eyebrow {
            color: #a17c3e;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .email-title {
            margin: 12px 0 20px;
            color: #172b25;
            font-size: 29px;
            line-height: 1.3;
        }

        .email-content p {
            color: #555555;
            font-size: 15px;
        }

        .welcome-highlight {
            margin: 25px 0;
            padding: 20px;
            background-color: #f7f4ed;
            border-left: 3px solid #c6a15b;
        }

        .welcome-highlight p {
            margin: 0;
        }

        .email-button {
            display: inline-block;
            margin-top: 15px;
            padding: 14px 27px;
            background-color: #b08d4f;
            color: #ffffff !important;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .email-footer {
            padding: 25px 30px;
            text-align: center;
            background-color: #f7f6f2;
        }

        .email-footer p {
            margin: 7px 0;
            color: #777777;
            font-size: 12px;
            line-height: 1.7;
        }

        .email-footer a {
            color: #8a6b36;
            text-decoration: underline;
        }

        @media screen and (max-width: 480px) {
            .email-wrapper {
                padding: 15px 8px;
            }

            .email-content {
                padding: 30px 22px;
            }

            .email-title {
                font-size: 25px;
            }

            .brand {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<div class="email-wrapper">

    <div class="email-container">

        <header class="email-header">

            <h1 class="brand">ETHIOPIA ÉLITE</h1>

            <p class="brand-subtitle">
                Discover. Experience. Explore Ethiopia.
            </p>

        </header>

        <main class="email-content">

            <span class="eyebrow">
                Welcome to our community
            </span>

            <h2 class="email-title">
                Your Ethiopian Journey Starts Here.
            </h2>

            <p>
                <?= $greeting ?>
            </p>

            <p>
                Thank you for subscribing to ETHIOPIA ÉLITE.
                We're delighted to welcome you to our community
                of explorers and travelers.
            </p>

            <p>
                Ethiopia is a land of extraordinary landscapes,
                ancient civilizations, remarkable cultures and
                unforgettable experiences.
            </p>

            <div class="welcome-highlight">

                <p>
                    Through our newsletter, you'll discover
                    inspiring destinations, travel ideas,
                    cultural experiences and carefully selected
                    opportunities to explore Ethiopia.
                </p>

            </div>

            <p>
                We look forward to helping you discover
                the beauty and richness of Ethiopia.
            </p>

            <p>
                Warm regards,<br>
                <strong>The ETHIOPIA ÉLITE Team</strong>
            </p>

        </main>

        <footer class="email-footer">

            <p>
                <strong>ETHIOPIA ÉLITE</strong>
            </p>

            <p>
                Discover. Experience. Explore Ethiopia.
            </p>

            <p>
                You are receiving this email because you subscribed
                to our newsletter.
            </p>

            <p>
                <a href="<?= $escape($unsubscribeUrl) ?>">
                    Unsubscribe from this newsletter
                </a>
            </p>

            <p>
                &copy; <?= date('Y') ?> ETHIOPIA ÉLITE.
                All rights reserved.
            </p>

        </footer>

    </div>

</div>

</body>
</html>
