<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Order Successful - Royal Fresh</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <style>
        body {
            margin: 0;
            background: #fff9f0;
            font-family: "Poppins", sans-serif;
            color: #3d2b10;
        }

        .container {
            max-width: 700px;
            margin: 80px auto;
            padding: 0 20px;
            text-align: center;
        }

        .success-box {
            background: white;
            padding: 40px 30px;
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid #efdfcc;
        }

        .success-icon {
            width: 120px;
            height: 120px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: #dff8e3;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .success-icon i {
            font-size: 60px;
            color: #2ecc71;
        }

        .title {
            font-size: 26px;
            font-weight: 700;
            color: #4b3418;
            margin-bottom: 8px;
        }

        .subtitle {
            font-size: 15px;
            color: #7a6a55;
            margin-bottom: 22px;
        }

        .order-info {
            font-size: 14px;
            color: #8b6a3c;
            margin-bottom: 22px;
        }

        .divider {
            border-top: 1px dashed #e1cdb2;
            margin: 22px 0;
        }

        .buttons {
            display: flex;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .btn-primary {
            padding: 12px 24px;
            background: linear-gradient(135deg, #8c5b24, #d3a05b);
            color: white;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary i {
            font-size: 14px;
        }

        .btn-outline {
            padding: 12px 24px;
            background: transparent;
            border: 2px solid #8c5b24;
            color: #8c5b24;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-outline i {
            font-size: 14px;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="success-box">

            <!-- Success Icon -->
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>

            <div class="title">Order Placed Successfully!</div>

            <div class="subtitle">
                Thank you for choosing Royal Fresh.  
                Your fresh dairy products will be delivered soon.
            </div>

            <div class="order-info">
                <strong>Payment Method:</strong>
                <span id="paymentMethodText">—</span>
            </div>

            <div class="divider"></div>

            <div class="buttons">
                <a href="/home" class="btn-primary">
                    <i class="fas fa-home"></i>
                    Go to Home
                </a>

                <a href="/all-products" class="btn-outline">
                    <i class="fas fa-shopping-basket"></i>
                    Continue Shopping
                </a>
            </div>

        </div>
    </div>

    <script>
        // Read last used payment method from session/localStorage
        let payment = localStorage.getItem("lastPaymentMethod") || "Cash on Delivery";
        document.getElementById("paymentMethodText").textContent = payment;

        // OPTIONALLY CLEAR CART AFTER ORDER
        // Uncomment if you want cart emptied:
        // localStorage.removeItem("cartData");
    </script>

</body>

</html>
