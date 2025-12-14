<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>FAQ - Rental Mobil Pamulang</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .container {
            width: 80%;
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
        }

        header {
            background-color: #333;
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        header h1 {
            margin: 0;
            font-size: 2rem;
        }

        nav ul {
            list-style: none;
            padding: 0;
            display: flex;
            justify-content: center;
            margin: 0;
        }

        nav ul li {
            margin: 0 15px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        nav ul li a:hover {
            color: #ff6b6b;
        }

        .faq {
            background-color: white;
            padding: 5rem 0;
            text-align: left;
            margin-top: 60px;
        }

        .faq h2 {
            color: #333;
            font-size: 2.5rem;
            margin-bottom: 2rem;
            animation: fadeInDown 1s ease-in-out;
        }

        .faq p,
        .faq h3 {
            color: #555;
            max-width: 800px;
            margin: 1rem auto;
            line-height: 1.6;
        }

        .faq h3 {
            font-size: 1.5rem;
            margin-top: 2rem;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .faq h3:hover {
            color: #ff6b6b;
        }

        .faq p {
            font-size: 1rem;
            margin-bottom: 1rem;
        }

        .accordion {
            max-width: 800px;
            margin: 1rem auto;
        }

        .accordion-item {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 1rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .accordion-item-header {
            background-color: #f9f9f9;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .accordion-item-header:hover {
            background-color: #f1f1f1;
        }

        .accordion-item-body {
            display: none;
            padding: 1rem;
            border-top: 1px solid #ddd;
        }

        .accordion-item-body p {
            margin: 0;
        }

        .accordion-item.active .accordion-item-body {
            display: block;
            animation: fadeIn 0.5s ease-in-out;
        }

        .footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 1rem 0;
            margin-top: 2rem;
            box-shadow: 0 -2px 4px rgba(0, 0, 0, 0.1);
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="container">
            <h1>Rental Mobil Pamulang</h1>
            <nav>
                <ul>
                    <li><a href="index.php"><i class="fas fa-home icon"></i>Home</a></li>
                    <li><a href="about.php"><i class="fas fa-info-circle icon"></i>About Us</a></li>
                    <li><a href="services.php"><i class="fas fa-concierge-bell icon"></i>Services</a></li>
                    <li><a href="testimonials.php"><i class="fas fa-comments icon"></i>Testimonials</a></li>
                    <li><a href="contact.php"><i class="fas fa-envelope icon"></i>Contact</a></li>
                    <li><a href="faq.php"><i class="fas fa-question-circle icon"></i>FAQ</a></li>
                    <li><a href="login.php"><i class="fas fa-sign-in-alt icon"></i>Login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="faq">
        <div class="container">
            <h2>Frequently Asked Questions</h2>

            <div class="accordion">
                <div class="accordion-item">
                    <div class="accordion-item-header">
                        <h3>What do I need to rent a car?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="accordion-item-body">
                        <p>You will need a valid driver's license, a credit card, and proof of insurance. Additional
                            documentation may be required for international rentals.</p>
                    </div>
                </div>
                <div class="accordion-item">
                    <div class="accordion-item-header">
                        <h3>How old do I need to be to rent a car?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="accordion-item-body">
                        <p>Most locations require renters to be at least 21 years old. However, renters aged 21-24 may
                            be subject to a young driver fee.</p>
                    </div>
                </div>
                <div class="accordion-item">
                    <div class="accordion-item-header">
                        <h3>Can I add an additional driver to my rental?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="accordion-item-body">
                        <p>Yes, you can add an additional driver to your rental. The additional driver must meet the
                            same requirements as the primary driver and be present at the time of rental to show their
                            driver's license.</p>
                    </div>
                </div>
                <div class="accordion-item">
                    <div class="accordion-item-header">
                        <h3>What should I do if I have an accident or the car breaks down?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="accordion-item-body">
                        <p>In case of an accident or breakdown, contact our emergency assistance line immediately. We
                            provide 24/7 roadside assistance to help you with any issues that may arise.</p>
                    </div>
                </div>
                <div class="accordion-item">
                    <div class="accordion-item-header">
                        <h3>Do you offer one-way rentals?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="accordion-item-body">
                        <p>Yes, we offer one-way rentals between select locations. Please check availability and any
                            applicable fees when booking your rental.</p>
                    </div>
                </div>
                <div class="accordion-item">
                    <div class="accordion-item-header">
                        <h3>What is your fuel policy?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="accordion-item-body">
                        <p>Our fuel policy is full-to-full. You will receive the car with a full tank of gas and are
                            expected to return it with a full tank. Otherwise, refueling charges will apply.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Teks berjalan -->
    <div
        style="background: #e0e7ff; overflow: hidden; white-space: nowrap; text-align: center; font-size: 0.85rem; color: #4338ca; font-weight: 600; padding: 0.5rem 0;">
        <div style="display: inline-block; animation: marquee 20s linear infinite;">
            &copy; 2025 Rental Mobil Pamulang - Dwiky All rights reserved.
        </div>
    </div>

    <style>
        @keyframes marquee {
            0% {
                transform: translateX(100%);
            }

            100% {
                transform: translateX(-100%);
            }
        }
    </style>
</body>

</html>


<script>
    const accordionHeaders = document.querySelectorAll('.accordion-item-header');

    accordionHeaders.forEach(header => {
        header.addEventListener('click', () => {
            const accordionItem = header.parentElement;
            accordionItem.classList.toggle('active');
        });
    });
</script>
</body>

</html>