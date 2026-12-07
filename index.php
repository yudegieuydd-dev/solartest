<?php
require __DIR__ . '/xuouox.php' ;
$phoneDisplay = "1-844-516-9900";
$phoneLink = "+18445169900";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <meta name="description"
          content="Connect with solar providers to explore home solar options.">
    <title>Home Solar Consultation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f8fb;
            margin: 0;
            color: #243447;
            text-align: center;
        }
        header {
            background: #123d64;
            color: white;
            padding: 45px 20px;
        }
        main {
            max-width: 650px;
            margin: 35px auto;
            padding: 25px;
            background: white;
            border-radius: 12px;
        }
        .call-button {
            display: inline-block;
            background: #198754;
            color: white;
            padding: 17px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 21px;
            font-weight: bold;
        }
        footer {
            padding: 25px;
            font-size: 13px;
            color: #555;
        }
    </style>
</head>
<body>
    <header>
        <h1>Explore Home Solar Options</h1>
        <p>Connect with solar providers serving your area.</p>
    </header>

    <main>
        <h2>Interested in Solar for Your Home?</h2>
        <p>
            Speak with our team to discuss your solar
            requirements and get connected with an
            available solar provider.
        </p>

        <h3>Call Our Solar Assistance Team</h3>

        <a class="call-button"
           href="tel:<?php echo $phoneLink; ?>">
            Call <?php echo htmlspecialchars($phoneDisplay); ?>
        </a>

        <p>Provider availability and eligibility may vary.</p>
        <p>
            We are a solar referral service connecting
            interested homeowners with solar providers.
        </p>
    </main>

    <footer>
        Independent solar referral service.
        We do not install solar systems directly.
    </footer>
</body>
</html>
