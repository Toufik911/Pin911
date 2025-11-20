<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fast Delivery Service</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">     
    <style>
        :root {
            --primary-color: #285a8f;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --button-color: #e74c3c;
            --light-color: #f4f6f9;
            --dark-color: #2c3e50;
            --text-color: #333;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--light-color);
            color: var(--text-color);
            line-height: 1.6;
        }

        body[dir="rtl"] {
            font-family: 'Tajawal', sans-serif;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        /* Header Styles */
        header {
            background-color: var(--primary-color);
            color: white;
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
        }

        .logo i {
            margin-right: 10px;
            color: var(--secondary-color);
        }

        .navbar ul {
            list-style: none;
            display: flex;
            gap: 25px;
            margin: 0;
            padding: 0;
        }

        .navbar ul li a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            padding: 5px 10px;
            border-radius: 4px;
        }

        .navbar ul li a:hover {
            color: var(--accent-color);
            background-color: rgba(255, 255, 255, 0.1);
        }

        /* Language Dropdown Styles */
        .language-dropdown {
            position: relative;
            display: inline-block;
        }

        .lang-btn {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .lang-btn:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        .lang-btn i {
            font-size: 0.8rem;
            transition: var(--transition);
        }

        .lang-btn.active i {
            transform: rotate(180deg);
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: white;
            min-width: 120px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            border-radius: 4px;
            z-index: 1;
            top: 100%;
            right: 0;
            overflow: hidden;
        }

        body[dir="rtl"] .dropdown-content {
            right: auto;
            left: 0;
        }

        .dropdown-content a {
            color: var(--dark-color);
            padding: 10px 15px;
            text-decoration: none;
            display: block;
            transition: var(--transition);
        }

        .dropdown-content a:hover {
            background-color: var(--light-color);
        }

        .language-dropdown:hover .dropdown-content {
            display: block;
        }

        /* Hero Section */
        .hero {
            text-align: center;
            color: white;
            padding: 120px 20px 80px;
            background: linear-gradient(rgba(40, 90, 143, 0.8), rgba(53, 122, 189, 0.8)), 
            url('https://images.unsplash.com/photo-1556742044-3c52d6e88c62?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1600&q=80') center/cover;
            border-bottom-left-radius: 50% 10%;
            border-bottom-right-radius: 50% 10%;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            
        }

        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            text-shadow: 1px 2px 5px rgba(0,0,0,0.3);
        }

        .hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 30px;
            font-weight: 500;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.2);
        }

        .cta-button {
            display: inline-block;
            background-color: var(--button-color);
            color: white;
            padding: 12px 30px;
            margin-left:500PX;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }

        .cta-button:hover {
            background-color: #c0392b;
            transform: translateY(-3px);
        }

        /* Card Button Styles */
        .card-btn-container {
            display: flex;
            justify-content: center;
            margin: 40px 0;
        }

        .card-btn {
            background-color: white;
            border: none;
            border-radius: 10px;
            padding: 20px 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            align-items: center;
            max-width: 300px;
            text-align: center;
        }

        .card-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .card-btn i {
            font-size: 2.5rem;
            color: var(--secondary-color);
            margin-bottom: 15px;
        }

        .card-btn h3 {
            margin-bottom: 10px;
            color: var(--primary-color);
        }

        .card-btn p {
            color: #666;
            font-size: 0.9rem;
        }

        /* Services Section */
        .services {
            padding: 80px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
            font-size: 2rem;
            color: var(--primary-color);
            position: relative;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background-color: var(--secondary-color);
            margin: 15px auto;
            border-radius: 2px;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }

        .service-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .service-image {
            height: 200px;
            overflow: hidden;
        }

        .service-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .service-card:hover .service-image img {
            transform: scale(1.1);
        }

        .service-info {
            padding: 20px;
            text-align: center;
        }

        .service-info h3 {
            margin-bottom: 10px;
            color: var(--primary-color);
        }

        .service-info p {
            color: #666;
            margin-bottom: 15px;
        }

        /* Features Section */
        .features {
            background-color: var(--light-color);
            padding: 80px 0;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .feature-card {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: var(--transition);
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            font-size: 2.5rem;
            color: var(--secondary-color);
            margin-bottom: 20px;
        }

        .feature-card h3 {
            margin-bottom: 15px;
            color: var(--primary-color);
        }

        /* Footer */
        footer {
            background-color: var(--dark-color);
            color: white;
            padding: 60px 0 20px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-column h3 {
            font-size: 1.2rem;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-column h3::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 40px;
            height: 2px;
            background-color: var(--secondary-color);
        }

        body[dir="rtl"] .footer-column h3::after {
            left: auto;
            right: 0;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: #bbb;
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: var(--secondary-color);
            padding-left: 5px;
        }

        body[dir="rtl"] .footer-links a:hover {
            padding-left: 0;
            padding-right: 5px;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            transition: var(--transition);
        }

        .social-links a:hover {
            background-color: var(--secondary-color);
            transform: translateY(-3px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.9rem;
            color: #bbb;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
            text-align: center;
            position: relative;
        }

        .close-modal {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 1.5rem;
            cursor: pointer;
            color: #777;
            transition: var(--transition);
        }

        .close-modal:hover {
            color: var(--accent-color);
        }

        .modal-icon {
            font-size: 3rem;
            color: var(--accent-color);
            margin-bottom: 20px;
        }

        .modal h2 {
            margin-bottom: 15px;
            color: var(--primary-color);
        }

        .modal p {
            margin-bottom: 25px;
            color: #666;
        }

        .auth-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }

        .auth-link {
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            padding: 8px 16px;
            border-radius: 4px;
        }

        .auth-link:hover {
            background-color: rgba(52, 152, 219, 0.1);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }
            
            .hero p {
                font-size: 1rem;
            }
            
            .header-content {
                flex-direction: column;
                gap: 15px;
            }
            
            .navbar ul {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .auth-links {
                flex-direction: column;
                gap: 10px;
            }
        }

        /* Language-specific styles */
        [data-lang] {
            display: none;
        }

        [data-lang="en"] {
            display: block;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-shipping-fast"></i>
                    <span data-lang="en">Fast Delivery</span>
                    <span data-lang="ar">البريد السريع</span>
                    <span data-lang="fr">Livraison Rapide</span>
                </div>
                <nav class="navbar">
                    <ul>
                        <li><a href="#" data-lang="en">Home</a><a href="#" data-lang="ar">الرئيسية</a><a href="#" data-lang="fr">Accueil</a></li>
                        <li><a href="#" data-lang="en">About</a><a href="#" data-lang="ar">حول</a><a href="#" data-lang="fr">À Propos</a></li>
                        <li><a href="#" data-lang="en">Contact</a><a href="#" data-lang="ar">تواصل معنا</a><a href="#" data-lang="fr">Contact</a></li>
                        <li><a href="auth.php" data-lang="en">Login</a><a href="auth.php" data-lang="ar">تسجيل دخول</a><a href="auth.php" data-lang="fr">Connexion</a></li>
                    </ul>
                </nav>
                <!-- Language Dropdown -->
                <div class="language-dropdown">
                    <button class="lang-btn active">
                        <span data-lang="en">English</span>
                        <span data-lang="ar">الإنجليزية</span>
                        <span data-lang="fr">Anglais</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="dropdown-content">
                        <a href="#" data-lang="en" class="lang-option">English</a>
                        <a href="#" data-lang="ar" class="lang-option">العربية</a>
                        <a href="#" data-lang="fr" class="lang-option">Français</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1 data-lang="en">Welcome to Fast Delivery Service</h1>
            <h1 data-lang="ar">مرحباً بك في خدمة البريد السريع</h1>
            <h1 data-lang="fr">Bienvenue au Service de Livraison Rapide</h1>
            
            <p data-lang="en">We're here to help you — if you face any problem, don't hesitate to tell us.</p>
            <p data-lang="ar">نحن هنا لمساعدتك — إذا واجهت مشكلة لا تتردد في إخبارنا.</p>
            <p data-lang="fr">Nous sommes là pour vous aider — si vous rencontrez un problème, n'hésitez pas à nous en informer.</p>
            
            <button class="cta-button" id="submitComplaintBtn" data-lang="en">Submit Complaint</button>
            <button class="cta-button" id="submitComplaintBtn" data-lang="ar">تقديم شكوى</button>
            <button class="cta-button" id="submitComplaintBtn" data-lang="fr">Soumettre une Plainte</button>
        </div>
    </section>

    <!-- Card Button Section 
    <div class="card-btn-container">
        <button class="card-btn" id="cardModalBtn">
            <i class="fas fa-info-circle"></i>
            <h3 data-lang="en">Important Information</h3>
            <h3 data-lang="ar">معلومات هامة</h3>
            <h3 data-lang="fr">Informations Importantes</h3>
            <p data-lang="en">Click here to learn about our delivery policies</p>
            <p data-lang="ar">انقر هنا للتعرف على سياسات التوصيل لدينا</p>
            <p data-lang="fr">Cliquez ici pour en savoir plus sur nos politiques de livraison</p>
        </button>
    </div> -->

    <!-- Services Section -->
    <section class="services">
        <div class="container">
            <h2 class="section-title" data-lang="en">Our Services</h2>
            <h2 class="section-title" data-lang="ar">خدماتنا</h2>
            <h2 class="section-title" data-lang="fr">Nos Services</h2>
            
            <div class="services-grid">
                <!-- Service 1 -->
                <div class="service-card">
                    <div class="service-image">
                        <img src="https://images.unsplash.com/photo-1556742044-3c52d6e88c62?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" alt="Fast Delivery">
                    </div>
                    <div class="service-info">
                        <h3 data-lang="en">Fast Delivery</h3>
                        <h3 data-lang="ar">شحن سريع</h3>
                        <h3 data-lang="fr">Livraison Rapide</h3>
                        
                        <p data-lang="en">Quick and reliable shipping services nationwide with real-time package tracking.</p>
                        <p data-lang="ar">خدمات شحن سريعة وموثوقة لجميع أنحاء البلاد مع تتبع مباشر للشحنات.</p>
                        <p data-lang="fr">Services d'expédition rapides et fiables à l'échelle nationale avec suivi en temps réel des colis.</p>
                    </div>
                </div>
                
                <!-- Service 2 -->
                <div class="service-card">
                    <div class="service-image">
                        <img src="https://images.unsplash.com/photo-1578575437130-527eed3abbec?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" alt="Safe Delivery">
                    </div>
                    <div class="service-info">
                        <h3 data-lang="en">Safe Delivery</h3>
                        <h3 data-lang="ar">توصيل آمن</h3>
                        <h3 data-lang="fr">Livraison Sûre</h3>
                        
                        <p data-lang="en">All our shipments are fully insured to ensure they arrive safely at their destination.</p>
                        <p data-lang="ar">جميع شحناتنا مؤمنة بالكامل لضمان وصولها سليمة إلى وجهتها النهائية.</p>
                        <p data-lang="fr">Tous nos envois sont entièrement assurés pour garantir qu'ils arrivent en toute sécurité à destination.</p>
                    </div>
                </div>
                
                <!-- Service 3 -->
                <div class="service-card">
                    <div class="service-image">
                        <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" alt="Parcel Shipping">
                    </div>
                    <div class="service-info">
                        <h3 data-lang="en">Parcel Shipping</h3>
                        <h3 data-lang="ar">إرسال الطرود</h3>
                        <h3 data-lang="fr">Expédition de Colis</h3>
                        
                        <p data-lang="en">Parcel shipping service in various sizes with multiple delivery options to suit your needs.</p>
                        <p data-lang="ar">خدمة إرسال الطرود بمختلف الأحجام مع خيارات توصيل متعددة تناسب احتياجاتك.</p>
                        <p data-lang="fr">Service d'expédition de colis de différentes tailles avec plusieurs options de livraison adaptées à vos besoins.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <h2 class="section-title" data-lang="en">Why Choose Us</h2>
            <h2 class="section-title" data-lang="ar">لماذا تختارنا</h2>
            <h2 class="section-title" data-lang="fr">Pourquoi Nous Choisir</h2>
            
            <div class="features-grid">
                <!-- Feature 1 -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3 data-lang="en">Fast Shipping</h3>
                    <h3 data-lang="ar">شحن سريع</h3>
                    <h3 data-lang="fr">Livraison Rapide</h3>
                    
                    <p data-lang="en">Nationwide delivery with real-time tracking</p>
                    <p data-lang="ar">توصيل لجميع أنحاء البلاد مع تتبع مباشر</p>
                    <p data-lang="fr">Livraison nationale avec suivi en temps réel</p>
                </div>
                
                <!-- Feature 2 -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 data-lang="en">Secure Service</h3>
                    <h3 data-lang="ar">خدمة آمنة</h3>
                    <h3 data-lang="fr">Service Sécurisé</h3>
                    
                    <p data-lang="en">All deliveries are fully insured for safety</p>
                    <p data-lang="ar">جميع عمليات التوصيل مؤمنة بالكامل للسلامة</p>
                    <p data-lang="fr">Toutes les livraisons sont entièrement assurées pour la sécurité</p>
                </div>
                
                <!-- Feature 3 -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3 data-lang="en">24/7 Support</h3>
                    <h3 data-lang="ar">دعم على مدار الساعة</h3>
                    <h3 data-lang="fr">Support 24/7</h3>
                    
                    <p data-lang="en">Our support team is always available to help you</p>
                    <p data-lang="ar">فريق الدعم لدينا متاح دائماً لمساعدتك</p>
                    <p data-lang="fr">Notre équipe d'assistance est toujours disponible pour vous aider</p>
                </div>
                
                <!-- Feature 4 -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-undo-alt"></i>
                    </div>
                    <h3 data-lang="en">Return Policy</h3>
                    <h3 data-lang="ar">سياسة الإرجاع</h3>
                    <h3 data-lang="fr">Politique de Retour</h3>
                    
                    <p data-lang="en">Flexible return policy to ensure your satisfaction</p>
                    <p data-lang="ar">سياسة إرجاع مرنة لضمان رضاك التام</p>
                    <p data-lang="fr">Politique de retour flexible pour assurer votre satisfaction</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <!-- Company Info -->
                <div class="footer-column">
                    <h3 data-lang="en">About Us</h3>
                    <h3 data-lang="ar">معلومات عنا</h3>
                    <h3 data-lang="fr">À Propos de Nous</h3>
                    
                    <p data-lang="en">We are a leading delivery company providing fast and secure shipping services nationwide.</p>
                    <p data-lang="ar">نحن شركة توصيل رائدة نقدم خدمات شحن سريعة وآمنة في جميع أنحاء البلاد.</p>
                    <p data-lang="fr">Nous sommes une entreprise de livraison leader offrant des services d'expédition rapides et sécurisés à l'échelle nationale.</p>
                    
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="footer-column">
                    <h3 data-lang="en">Quick Links</h3>
                    <h3 data-lang="ar">روابط سريعة</h3>
                    <h3 data-lang="fr">Liens Rapides</h3>
                    
                    <ul class="footer-links">
                        <li><a href="#" data-lang="en">Home</a><a href="#" data-lang="ar">الرئيسية</a><a href="#" data-lang="fr">Accueil</a></li>
                        <li><a href="#" data-lang="en">Services</a><a href="#" data-lang="ar">خدماتنا</a><a href="#" data-lang="fr">Services</a></li>
                        <li><a href="#" data-lang="en">About</a><a href="#" data-lang="ar">حول الشركة</a><a href="#" data-lang="fr">À Propos</a></li>
                        <li><a href="#" data-lang="en">Contact</a><a href="#" data-lang="ar">اتصل بنا</a><a href="#" data-lang="fr">Contact</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div class="footer-column">
                    <h3 data-lang="en">Contact Us</h3>
                    <h3 data-lang="ar">اتصل بنا</h3>
                    <h3 data-lang="fr">Contactez-Nous</h3>
                    
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt"></i> 
                            <span data-lang="en">123 Delivery St, City, Country</span>
                            <span data-lang="ar">123 شارع التوصيل، المدينة، البلد</span>
                            <span data-lang="fr">123 Rue de Livraison, Ville, Pays</span>
                        </li>
                        <li><i class="fas fa-phone"></i> 
                            <span data-lang="en">+1 234 567 8900</span>
                            <span data-lang="ar">+1 234 567 8900</span>
                            <span data-lang="fr">+1 234 567 8900</span>
                        </li>
                        <li><i class="fas fa-envelope"></i> 
                            <span data-lang="en">info@fastdelivery.com</span>
                            <span data-lang="ar">info@fastdelivery.com</span>
                            <span data-lang="fr">info@fastdelivery.com</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Newsletter -->
                <div class="footer-column">
                    <h3 data-lang="en">Newsletter</h3>
                    <h3 data-lang="ar">النشرة الإخبارية</h3>
                    <h3 data-lang="fr">Bulletin d'Information</h3>
                    
                    <p data-lang="en">Subscribe to get special offers and updates</p>
                    <p data-lang="ar">اشترك للحصول على عروض خاصة وتحديثات</p>
                    <p data-lang="fr">Abonnez-vous pour recevoir des offres spéciales et des mises à jour</p>
                    
                    <form class="newsletter-form">
                        <input type="email" placeholder="Your Email" data-lang="en" required>
                        <input type="email" placeholder="بريدك الإلكتروني" data-lang="ar" required>
                        <input type="email" placeholder="Votre Email" data-lang="fr" required>
                        <button type="submit" data-lang="en">Subscribe</button>
                        <button type="submit" data-lang="ar">اشتراك</button>
                        <button type="submit" data-lang="fr">S'abonner</button>
                    </form>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p data-lang="en">&copy; 2023 Fast Delivery. All rights reserved.</p>
                <p data-lang="ar">&copy; 2023 البريد السريع. جميع الحقوق محفوظة.</p>
                <p data-lang="fr">&copy; 2023 Livraison Rapide. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- Login Modal -->
    <div class="modal" id="loginModal">
        <div class="modal-content">
            <span class="close-modal" id="closeModal">&times;</span>
            <div class="modal-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <h2 data-lang="en">Authentication Required</h2>
            <h2 data-lang="ar">مصادقة مطلوبة</h2>
            <h2 data-lang="fr">Authentification Requise</h2>
            
            <p data-lang="en">You need to login or create an account to submit a complaint.</p>
            <p data-lang="ar">تحتاج إلى تسجيل الدخول أو إنشاء حساب لتقديم شكوى.</p>
            <p data-lang="fr">Vous devez vous connecter ou créer un compte pour soumettre une plainte.</p>
            
            <div class="auth-links">
                <a href="auth.php" class="auth-link" data-lang="en">Login</a>
                <a href="auth.php" class="auth-link" data-lang="ar">تسجيل دخول</a>
                <a href="auth.php" class="auth-link" data-lang="fr">Connexion</a>
                
                <a href="auth.php?action=signup" class="auth-link" data-lang="en">Sign Up</a>
                <a href="auth.php?action=signup" class="auth-link" data-lang="ar">إنشاء حساب</a>
                <a href="auth.php?action=signup" class="auth-link" data-lang="fr">Créer un Compte</a>
            </div>
        </div>
    </div>

    <!-- Card Button Modal -->
    <div class="modal" id="cardModal">
        <div class="modal-content">
            <span class="close-modal" id="closeCardModal">&times;</span>
            <div class="modal-icon">
                <i class="fas fa-info-circle"></i>
            </div>
            <h2 data-lang="en">Delivery Policies</h2>
            <h2 data-lang="ar">سياسات التوصيل</h2>
            <h2 data-lang="fr">Politiques de Livraison</h2>
            
            <p data-lang="en">Here you can find all the important information about our delivery policies, shipping times, and return procedures.</p>
            <p data-lang="ar">هنا يمكنك العثور على جميع المعلومات الهامة حول سياسات التوصيل لدينا وأوقات الشحن وإجراءات الإرجاع.</p>
            <p data-lang="fr">Ici, vous pouvez trouver toutes les informations importantes sur nos politiques de livraison, les délais d'expédition et les procédures de retour.</p>
            
            <div class="auth-links">
                <button class="auth-link" id="closeCardModalBtn" data-lang="en">Close</button>
                <button class="auth-link" id="closeCardModalBtn" data-lang="ar">إغلاق</button>
                <button class="auth-link" id="closeCardModalBtn" data-lang="fr">Fermer</button>
            </div>
        </div>
    </div>

    <script>
        // Language switching functionality
        document.addEventListener('DOMContentLoaded', function() {
            const langButtons = document.querySelectorAll('.lang-option');
            const defaultLang = 'en';
            let currentLang = defaultLang;
            
            // Set initial language
            setLanguage(defaultLang);
            
            // Add click event listeners to language options
            langButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const lang = this.getAttribute('data-lang');
                    setLanguage(lang);
                    
                    // Update dropdown button text
                    const langBtn = document.querySelector('.lang-btn');
                    const langTexts = langBtn.querySelectorAll('span');
                    langTexts.forEach(text => {
                        if (text.getAttribute('data-lang') === lang) {
                            text.style.display = '';
                        } else {
                            text.style.display = 'none';
                        }
                    });
                });
            });
            
            function setLanguage(lang) {
                currentLang = lang;
                
                // Update all elements with data-lang attribute
                document.querySelectorAll('[data-lang]').forEach(element => {
                    if (element.getAttribute('data-lang') === lang) {
                        element.style.display = '';
                    } else {
                        element.style.display = 'none';
                    }
                });
                
                // Update HTML direction for RTL languages
                if (lang === 'ar') {
                    document.documentElement.dir = 'rtl';
                    document.documentElement.lang = 'ar';
                } else {
                    document.documentElement.dir = 'ltr';
                    document.documentElement.lang = lang;
                }
            }
            
            // Modal functionality - FIXED CLOSE BUTTONS
            const loginModal = document.getElementById('loginModal');
            const cardModal = document.getElementById('cardModal');
            const complaintBtns = document.querySelectorAll('#submitComplaintBtn');
            const cardModalBtn = document.getElementById('cardModalBtn');
            const closeModal = document.getElementById('closeModal');
            const closeCardModal = document.getElementById('closeCardModal');
            const closeCardModalBtns = document.querySelectorAll('#closeCardModalBtn');
            
            complaintBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    loginModal.style.display = 'flex';
                });
            });
            
            if (cardModalBtn) {
                cardModalBtn.addEventListener('click', function() {
                    cardModal.style.display = 'flex';
                });
            }
            
            // FIX: Proper event listeners for close buttons
            if (closeModal) {
                closeModal.addEventListener('click', function() {
                    loginModal.style.display = 'none';
                });
            }
            
            if (closeCardModal) {
                closeCardModal.addEventListener('click', function() {
                    cardModal.style.display = 'none';
                });
            }
            
            if (closeCardModalBtns) {
                closeCardModalBtns.forEach(btn => {
                    btn.addEventListener('click', function() {
                        cardModal.style.display = 'none';
                    });
                });
            }
            
            // Close modals when clicking outside
            window.addEventListener('click', function(event) {
                if (event.target === loginModal) {
                    loginModal.style.display = 'none';
                }
                if (event.target === cardModal) {
                    cardModal.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>