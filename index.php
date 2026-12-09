
<?php//compleated ?><!DOCTYPE html>
<html>
<head>
    <title>Bakery Registration</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&family=Parisienne&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 35px 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
            font-family: 'DM Sans', sans-serif;
            background:
                radial-gradient(ellipse at 5% 5%, #f6d6d9 0%, transparent 32%),
                radial-gradient(ellipse at 95% 90%, #f3d6c9 0%, transparent 35%),
                linear-gradient(135deg, #fff7f2, #fdf0ed, #fff9f3);
        }

        /* Decorative background shapes */

        body::before {
            content: "";
            position: fixed;
            top: -100px;
            left: -100px;
            width: 360px;
            height: 300px;
            background: rgba(239, 176, 184, 0.19);
            border-radius: 40% 0 65% 25%;
            transform: rotate(-18deg);
            pointer-events: none;
        }

        body::after {
            content: "";
            position: fixed;
            right: -140px;
            bottom: -170px;
            width: 400px;
            height: 390px;
            background: rgba(238, 174, 177, 0.17);
            border-radius: 50% 0 0 0;
            pointer-events: none;
        }

        .decoration {
            position: fixed;
            color: #c77d83;
            opacity: 0.65;
            pointer-events: none;
            z-index: 0;
        }

        .leaf-left {
            top: 28px;
            left: 25px;
            font-size: 78px;
            transform: rotate(-28deg);
        }

        .leaf-bottom {
            bottom: 20px;
            left: 28px;
            font-size: 70px;
            transform: rotate(20deg);
        }

        .cupcake-side {
            position: fixed;
            right: 5%;
            top: 39%;
            color: #cf9294;
            font-size: 100px;
            opacity: 0.65;
            transform: rotate(-8deg);
            pointer-events: none;
        }

        .quote {
            position: fixed;
            top: 95px;
            right: 5%;
            width: 155px;
            color: #c58d83;
            font-family: 'Parisienne', cursive;
            font-size: 30px;
            line-height: 1.2;
            text-align: center;
            transform: rotate(-7deg);
            pointer-events: none;
        }

        /* Registration card */

        .box {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 750px;
            margin: 10px auto;
            padding: 38px 48px 30px;
            background: rgba(255, 253, 250, 0.96);
            border: 1px solid #edc0bd;
            border-radius: 25px;
            box-shadow:
                0 25px 70px rgba(105, 45, 51, 0.13),
                0 4px 15px rgba(105, 45, 51, 0.05);
        }

        /* Bakery logo */

        .logo {
            width: 104px;
            height: 104px;
            margin: 0 auto 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            color: #a64e63;
            font-size: 51px;
            border: 2px solid #b45c70;
            border-bottom-color: transparent;
            border-radius: 60px 60px 0 0;
        }

        .logo i {
            margin-top: 12px;
        }

        .brand-name {
            color: #682b36;
            font-family: 'Parisienne', cursive;
            font-size: 55px;
            font-weight: 400;
            line-height: 1.1;
            margin: 0;
        }

        .brand-subtitle {
            color: #a64e63;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 8px;
            margin: 5px 0 8px 8px;
        }

        .brand-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 22px;
            color: #b85d71;
        }

        .brand-divider span {
            width: 65px;
            height: 1px;
            background: #c9828b;
        }

        .brand-divider i {
            font-size: 14px;
        }

        h2 {
            color: #642b35;
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .tagline {
            color: #88838a;
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 2.5px;
            margin-bottom: 30px;
        }

        .tagline i {
            color: #bc6677;
            margin: 0 9px;
        }

        /* Form fields */

        .form-label {
            display: block;
            color: #4d3031;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .optional {
            color: #92888a;
            font-size: 13px;
            font-weight: 400;
            margin-left: 5px;
        }

        .input-wrap {
            display: flex;
            align-items: stretch;
            width: 100%;
            min-height: 55px;
            overflow: hidden;
            border: 1px solid #e6d2d0;
            border-radius: 15px;
            background: #fffdfb;
            transition: all 0.25s ease;
        }

        .input-wrap:focus-within {
            border-color: #bd6c7d;
            box-shadow: 0 0 0 4px rgba(189, 108, 125, 0.11);
            background: white;
        }

        .input-icon {
            width: 60px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #b4566d;
            font-size: 21px;
            border-right: 1px solid #f2e5e2;
        }

        .form-control {
            min-width: 0;
            min-height: 53px;
            padding: 13px 15px;
            border: none;
            border-radius: 0;
            outline: none;
            box-shadow: none;
            color: #493237;
            background: transparent;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
        }

        .form-control:focus {
            color: #493237;
            background: transparent;
            border: none;
            box-shadow: none;
        }

        .form-control::placeholder {
            color: #aaa2a4;
            opacity: 1;
        }

        .input-wrap textarea.form-control {
            min-height: 92px;
            resize: vertical;
        }

        .address-wrap {
            align-items: stretch;
        }

        .address-wrap .input-icon {
            align-items: flex-start;
            padding-top: 16px;
        }

        .mb-3 {
            margin-bottom: 21px !important;
        }

        /* Register button */

        .btn-dark {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            min-height: 58px;
            margin-top: 5px;
            padding: 14px 20px;
            color: #fffaf7;
            background: linear-gradient(110deg, #76283e, #a64360, #76283e);
            border: 1px solid #d2a06f;
            border-radius: 40px;
            font-family: 'DM Sans', sans-serif;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 0.3px;
            box-shadow: 0 9px 20px rgba(112, 38, 59, 0.19);
            transition: all 0.3s ease;
        }

        .btn-dark:hover {
            color: white;
            background: linear-gradient(110deg, #57202f, #813149);
            border-color: #c99a70;
            transform: translateY(-2px);
            box-shadow: 0 13px 25px rgba(112, 38, 59, 0.24);
        }

        .btn-dark i {
            font-size: 20px;
            transition: transform 0.25s ease;
        }

        .btn-dark:hover i {
            transform: translateX(4px);
        }

        .bottom-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 20px;
            color: #c16e7d;
        }

        .bottom-divider span {
            height: 1px;
            width: 65px;
            background: #dba0a2;
        }

        @media (max-width: 900px) {
            .quote,
            .cupcake-side {
                display: none;
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 14px 11px;
            }

            .box {
                padding: 28px 20px 24px;
                border-radius: 20px;
            }

            .logo {
                width: 82px;
                height: 82px;
                font-size: 40px;
            }

            .brand-name {
                font-size: 43px;
            }

            .brand-subtitle {
                font-size: 12px;
                letter-spacing: 6px;
            }

            h2 {
                font-size: 27px;
            }

            .tagline {
                font-size: 10px;
                letter-spacing: 1px;
                margin-bottom: 25px;
            }

            .form-label {
                font-size: 14px;
            }

            .input-icon {
                width: 48px;
                font-size: 18px;
            }

            .form-control {
                padding: 12px 10px;
                font-size: 13px;
            }

            .btn-dark {
                font-size: 14px;
            }

            .leaf-left {
                left: -10px;
                font-size: 50px;
            }

            .leaf-bottom {
                left: -8px;
                font-size: 45px;
            }
        }
    </style>
</head>

<body>

    <div class="decoration leaf-left">
        <i class="bi bi-flower1"></i>
    </div>

    <div class="decoration leaf-bottom">
        <i class="bi bi-flower1"></i>
    </div>

    <div class="quote">
        Good Food<br>
        Brings People<br>
        Together
        <i class="bi bi-heart"></i>
    </div>

    <div class="cupcake-side">
        <i class="bi bi-cake2"></i>
    </div>

    <div class="box">

        <div class="text-center">

            <div class="logo">
                <i class="bi bi-cake2"></i>
            </div>

            <h1 class="brand-name">Sweet Heaven</h1>

            <div class="brand-subtitle">BAKERY</div>

            <div class="brand-divider">
                <span></span>
                <i class="bi bi-heart-fill"></i>
                <span></span>
            </div>

            <h2>Customer Registration</h2>

            <p class="tagline">
                Freshly Baked Happiness
                <i class="bi bi-heart-fill"></i>
                Just for You
            </p>

        </div>

        <form action="register.php" method="POST">

            <div class="mb-3">
                <label class="form-label">Customer Name</label>

                <div class="input-wrap">
                    <div class="input-icon">
                        <i class="bi bi-person"></i>
                    </div>

                    <input type="text"
                           name="customer_name"
                           class="form-control"
                           placeholder="Enter your name"
                           minlength="2"
                           maxlength="50"
                           pattern="[A-Za-z][A-Za-z .'-]{1,49}"
                           title="Enter a valid name using letters and spaces"
                           required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Address</label>

                <div class="input-wrap address-wrap">
                    <div class="input-icon">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>

                    <textarea name="address"
                              class="form-control"
                              placeholder="Enter your address"
                              minlength="5"
                              maxlength="300"
                              title="Address must be at least 5 characters"
                              required></textarea>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Mobile Number</label>

                <div class="input-wrap">
                    <div class="input-icon">
                        <i class="bi bi-telephone-fill"></i>
                    </div>

                    <input type="text"
                           name="mobile"
                           class="form-control"
                           maxlength="10"
                           inputmode="numeric"
                           pattern="[0-9]{10}"
                           title="Enter exactly 10 digits"
                           placeholder="Enter your mobile number"
                           required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Email ID</label>

                <div class="input-wrap">
                    <div class="input-icon">
                        <i class="bi bi-envelope"></i>
                    </div>

                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="Enter your email id"
                           required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Birthday Date
                    <span class="optional">(Optional)</span>
                </label>

                <div class="input-wrap">
                    <div class="input-icon">
                        <i class="bi bi-calendar-heart"></i>
                    </div>

                    <input type="date"
                           name="birthday"
                           class="form-control">
                </div>
            </div>

            <button type="submit" class="btn btn-dark">
                Register &amp; Continue
                <i class="bi bi-arrow-right"></i>
            </button>

            <div class="bottom-divider">
                <span></span>
                <i class="bi bi-heart-fill"></i>
                <span></span>
            </div>

        </form>

    </div>

    <script>
        // Birthday cannot be a future date.
        document.querySelector('input[name="birthday"]').max =
            new Date().toISOString().split("T")[0];
    </script>

</body>
</html>
