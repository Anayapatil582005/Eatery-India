<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>India's Flavor Journey - Same Dish, Different Names</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #f8f4e9 0%, #fff5e6 100%);
            overflow-x: hidden;
        }
        
        .container {
            width: 95%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px 0;
        }
        
        /* Header Styles */
        .site-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: rgba(45, 52, 54, 0.95);
            backdrop-filter: blur(10px);
            z-index: 1000;
            padding: 15px 0;
            transition: all 0.3s ease;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: white;
            text-decoration: none;
            font-weight: 700;
        }
        
        .logo span {
            color: #fdcb6e;
        }
        
        .nav-menu {
            display: flex;
            list-style: none;
        }
        
        .nav-menu li {
            margin-left: 2rem;
        }
        
        .nav-menu a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
            position: relative;
        }
        
        .nav-menu a:hover {
            color: #fdcb6e;
        }
        
        .nav-menu a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: #fdcb6e;
            transition: width 0.3s;
        }
        
        .nav-menu a:hover::after {
            width: 100%;
        }
        
        .login-icon {
            color: white;
            font-size: 1.3rem;
            cursor: pointer;
            transition: all 0.3s;
            padding: 8px 15px;
            border-radius: 20px;
            background: rgba(253, 203, 110, 0.2);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .login-icon:hover {
            background: rgba(253, 203, 110, 0.4);
            transform: translateY(-2px);
        }
        
        /* Hero Section with YouTube Video Background */
        .hero {
            position: relative;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            margin-bottom: 3rem;
            overflow: hidden;
        }
        
        .video-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -2;
        }
        
        .video-background iframe {
            width: 100vw;
            height: 56.25vw; /* Given a 16:9 aspect ratio, 9/16*100 = 56.25 */
            min-height: 100vh;
            min-width: 177.77vh; /* Given a 16:9 aspect ratio, 16/9*100 = 177.77 */
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
        }
        
        .video-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6);
            z-index: -1;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
            color: white;
            max-width: 800px;
            padding: 0 20px;
            animation: slideInUp 1.2s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
            opacity: 0;
            transform: translateY(100px);
        }
        
        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            margin-bottom: 1.5rem;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.8);
            background: linear-gradient(45deg, #ff6b6b, #feca57, #48dbfb, #1dd1a1);
            background-size: 300% 300%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradientShift 8s ease infinite, fadeIn 1.5s ease-out 0.5s forwards;
            opacity: 0;
        }
        
        .hero p {
            font-size: 1.4rem;
            margin-bottom: 2rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
            animation: fadeIn 2s ease-out 1s forwards;
            opacity: 0;
            line-height: 1.8;
        }
        
        /* Floating Spices Animation */
        .floating-spices {
            position: absolute;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }
        
        .spice {
            position: absolute;
            font-size: 2rem;
            opacity: 0.6;
            animation: float 6s ease-in-out infinite;
        }
        
        .spice:nth-child(1) { top: 20%; left: 10%; animation-delay: 0s; }
        .spice:nth-child(2) { top: 60%; left: 80%; animation-delay: 1s; }
        .spice:nth-child(3) { top: 40%; left: 25%; animation-delay: 2s; }
        .spice:nth-child(4) { top: 70%; left: 60%; animation-delay: 3s; }
        .spice:nth-child(5) { top: 30%; left: 75%; animation-delay: 4s; }
        
        /* Scroll Down Indicator */
        .scroll-down {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            color: white;
            animation: bounce 2s infinite;
            z-index: 2;
        }
        
        .scroll-down i {
            font-size: 2rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        
        /* Dish Showcase Section */
        .dish-showcase {
            padding: 5rem 0;
            background: linear-gradient(180deg, #fff5e6 0%, #ffffff 100%);
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 4rem;
            opacity: 0;
            transform: translateY(50px);
            animation: fadeInUp 1s ease-out forwards;
            animation-delay: 0.5s;
        }
        
        .section-title h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            color: #2d3436;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #110805, #130d03);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            position: relative;
            display: inline-block;
        }
        
        .section-title h2::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, #030101, #0b0802);
            border-radius: 2px;
            animation: expandLine 1.5s ease-out forwards;
        }
        
        .section-title p {
            font-size: 1.2rem;
            color: #636e72;
            margin-bottom: 0.5rem;
            line-height: 1.8;
        }
        
        .dish-card {
            background: linear-gradient(145deg, #ffffff, #f8f8f8);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            margin-bottom: 4rem;
            transition: all 0.6s cubic-bezier(0.25, 0.8, 0.25, 1);
            opacity: 0;
            transform: translateY(50px) rotateX(10deg);
            perspective: 1000px;
        }
        
        .dish-card.animate {
            opacity: 1;
            transform: translateY(0) rotateX(0);
        }
        
        .dish-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 30px 60px rgba(0,0,0,0.15);
        }
        
        .dish-header {
            background: linear-gradient(135deg, #eeddd7, #eee6da);
            color: rgb(16, 7, 7);
            padding: 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .dish-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            animation: shimmer 3s infinite;
        }
        
        .dish-header h3 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 1;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .dish-variation-wrapper {
            display: flex;
            flex-wrap: wrap;
        }
        
        .dish-variation {
            display: flex;
            width: 100%;
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
            transition: all 0.5s;
            position: relative;
        }
        
        .dish-variation:nth-child(odd) {
            flex-direction: row-reverse;
            background: linear-gradient(90deg, #fefaf5 0%, #fff9f0 100%);
        }
        
        .dish-variation:nth-child(even) {
            background: linear-gradient(90deg, #fff9f0 0%, #fefaf5 100%);
        }
        
        .dish-variation-image {
            flex: 1;
            min-width: 300px;
            min-height: 350px;
            background-size: cover;
            background-position: center;
            transition: all 0.8s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: relative;
            overflow: hidden;
        }
        
        .dish-variation-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(0,0,0,0.1), rgba(0,0,0,0));
            transition: all 0.5s;
        }
        
        .dish-variation-image:hover {
            transform: scale(1.08);
        }
        
        .dish-variation-image:hover::before {
            background: linear-gradient(45deg, rgba(0,0,0,0.2), rgba(0,0,0,0.1));
        }
        
        .dish-variation-content {
            flex: 1;
            min-width: 300px;
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .dish-variation h4 {
            font-size: 1.8rem;
            color: #2d3436;
            margin-bottom: 1.2rem;
            display: flex;
            align-items: center;
            font-family: 'Playfair Display', serif;
        }
        
        .dish-variation h4 span {
            background: linear-gradient(135deg, #e17055, #fdcb6e);
            color: white;
            padding: 0.3rem 1rem;
            border-radius: 25px;
            font-size: 0.9rem;
            margin-left: 1rem;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(225, 112, 85, 0.3);
        }
        
        .dish-variation p {
            color: #636e72;
            line-height: 1.9;
            font-size: 1.1rem;
            margin-bottom: 0;
            text-align: justify;
        }
        
        /* Benefits Section */
        .benefits-section {
            padding: 5rem 0;
            background: linear-gradient(135deg, rgba(225, 112, 85, 0.05), rgba(253, 203, 110, 0.1));
            text-align: center;
        }
        
        .benefits-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .benefits-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            color: #2d3436;
            margin-bottom: 3rem;
            background: linear-gradient(135deg, #e17055, #fdcb6e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .benefits {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            margin-bottom: 60px;
        }
        
        .benefit {
            background: white;
            border-radius: 15px;
            padding: 35px 30px;
            text-align: center;
            width: 320px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .benefit:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .benefit-icon {
            font-size: 3.8rem;
            margin-bottom: 25px;
            display: block;
            transition: transform 0.3s ease;
        }
        
        .benefit:hover .benefit-icon {
            transform: scale(1.1);
        }
        
        .benefit-title {
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 18px;
            color: #2c3e50;
        }
        
        .benefit-description {
            color: #666;
            font-size: 1.1rem;
            line-height: 1.5;
            margin-bottom: 25px;
        }
        
        .benefit-link {
            display: inline-block;
            padding: 12px 25px;
            background-color: #e67e22;
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        
        .benefit-link:hover {
            background-color: #d35400;
            transform: translateY(-2px);
        }
        
        /* Explore Section */
        .explore-section {
            text-align: center;
            padding: 6rem 0;
            background: linear-gradient(135deg, rgba(225, 112, 85, 0.1), rgba(253, 203, 110, 0.2));
            margin: 4rem 0;
            border-radius: 30px;
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(50px);
            animation: fadeInUp 1s ease-out forwards;
            animation-delay: 0.8s;
        }
        
        .explore-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: url('https://images.unsplash.com/photo-1606787366850-de6330128bfc?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80') center/cover;
            opacity: 0.05;
            z-index: -1;
            animation: rotateBackground 40s linear infinite;
        }
        
        .explore-section h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            color: #2d3436;
            margin-bottom: 2rem;
            background: linear-gradient(135deg, #e17055, #fdcb6e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .explore-section p {
            max-width: 800px;
            margin: 0 auto 2.5rem;
            color: #636e72;
            font-size: 1.3rem;
            line-height: 1.9;
        }
        
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #e17055, #fdcb6e);
            color: white;
            padding: 1.2rem 3rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.6s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: relative;
            overflow: hidden;
            border: none;
            cursor: pointer;
            box-shadow: 0 10px 30px rgba(225, 112, 85, 0.4);
            animation: pulse 2s infinite;
        }
        
        .btn:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 40px rgba(225, 112, 85, 0.6);
            animation: none;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: all 0.6s;
            z-index: -1;
        }
        
        .btn:hover::before {
            left: 100%;
        }
        
        /* Footer */
        .site-footer {
            background: linear-gradient(135deg, #2d3436, #1e272e);
            color: white;
            padding: 4rem 5%;
            font-family: 'Poppins', sans-serif;
            border-top: 5px solid #e17055;
            position: relative;
            overflow: hidden;
        }
        
        .site-footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1555939594-58d7cb561ad1?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80') center/cover;
            opacity: 0.1;
            z-index: 0;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 3rem;
            position: relative;
            z-index: 1;
        }

        .footer-header {
            grid-column: 1 / -1;
            text-align: center;
            margin-bottom: 3rem;
        }

        .footer-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: white;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .footer-header p {
            font-size: 1.1rem;
            color: #b2bec3;
        }

        .footer-section {
            margin-bottom: 2rem;
        }

        .footer-section h3 {
            font-size: 1.3rem;
            color: #fdcb6e;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .footer-section h3:after {
            content: '';
            position: absolute;
            width: 60px;
            height: 3px;
            background: #e17055;
            bottom: 0;
            left: 0;
            animation: expandLine 1.5s ease-out;
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
        }

        .footer-section li {
            margin-bottom: 1rem;
            transform: translateX(-20px);
            opacity: 0;
            animation: slideInRight 0.6s ease-out forwards;
        }

        .footer-section li:nth-child(1) { animation-delay: 0.1s; }
        .footer-section li:nth-child(2) { animation-delay: 0.2s; }
        .footer-section li:nth-child(3) { animation-delay: 0.3s; }
        .footer-section li:nth-child(4) { animation-delay: 0.4s; }
        .footer-section li:nth-child(5) { animation-delay: 0.5s; }

        .footer-section a {
            color: #b2bec3;
            text-decoration: none;
            font-size: 1rem;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: relative;
            display: inline-block;
        }

        .footer-section a:hover {
            color: #e17055;
            padding-left: 15px;
            transform: translateX(5px);
        }

        .footer-section a::before {
            content: '🍛';
            position: absolute;
            left: -25px;
            opacity: 0;
            transition: all 0.4s;
            filter: grayscale(100%) brightness(400%);
        }

        .footer-section a:hover::before {
            left: -20px;
            opacity: 1;
        }

        .footer-copyright {
            grid-column: 1 / -1;
            text-align: center;
            margin-top: 3rem;
            padding-top: 3rem;
            border-top: 1px solid #636e72;
            font-size: 0.9rem;
            color: #b2bec3;
            animation: fadeIn 2s ease-out;
        }
        
        /* Login Modal Styles */
        .login-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }
        
        .login-modal.active {
            display: flex;
            animation: fadeIn 0.3s ease-out;
        }
        
        .login-container {
            background: white;
            border-radius: 20px;
            width: 90%;
            max-width: 450px;
            padding: 2.5rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            position: relative;
            transform: scale(0.9);
            opacity: 0;
            animation: modalAppear 0.4s ease-out forwards;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .login-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: #2d3436;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #e17055, #fdcb6e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .login-header p {
            color: #636e72;
            font-size: 1rem;
        }
        
        .login-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
        }
        
        .form-group label {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #2d3436;
        }
        
        .form-group input {
            padding: 1rem;
            border: 2px solid #eee;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .form-group input:focus {
            border-color: #fdcb6e;
            outline: none;
            box-shadow: 0 0 0 3px rgba(253, 203, 110, 0.2);
        }
        
        .login-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 1rem 0;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .remember-me input {
            width: auto;
        }
        
        .forgot-password {
            color: #e17055;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s;
        }
        
        .forgot-password:hover {
            color: #d35400;
        }
        
        .login-btn {
            background: linear-gradient(135deg, #e17055, #fdcb6e);
            color: white;
            border: none;
            padding: 1rem;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 1rem;
        }
        
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(225, 112, 85, 0.3);
        }
        
        .signup-link {
            text-align: center;
            margin-top: 1.5rem;
            color: #636e72;
        }
        
        .signup-link a {
            color: #e17055;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        
        .signup-link a:hover {
            color: #d35400;
        }
        
        .close-modal {
            position: absolute;
            top: 1rem;
            right: 1.5rem;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #636e72;
            cursor: pointer;
            transition: color 0.3s;
        }
        
        .close-modal:hover {
            color: #e17055;
        }
        
        .social-login {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 1.5rem;
        }
        
        .social-btn {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .social-btn.google {
            background: #db4437;
        }
        
        .social-btn.facebook {
            background: #3b5998;
        }
        
        .social-btn.twitter {
            background: #1da1f2;
        }
        
        .social-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        /* Enhanced Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes fadeInUp {
            from { 
                opacity: 0;
                transform: translateY(50px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideInUp {
            from { 
                opacity: 0;
                transform: translateY(100px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideInRight {
            from { 
                opacity: 0;
                transform: translateX(-20px);
            }
            to { 
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes expandLine {
            from { width: 0; }
            to { width: 60px; }
        }
        
        @keyframes rotateBackground {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 10px 30px rgba(225, 112, 85, 0.4); }
            50% { transform: scale(1.05); box-shadow: 0 15px 40px rgba(225, 112, 85, 0.6); }
            100% { transform: scale(1); box-shadow: 0 10px 30px rgba(225, 112, 85, 0.4); }
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0) translateX(-50%); }
            40% { transform: translateY(-20px) translateX(-50%); }
            60% { transform: translateY(-10px) translateX(-50%); }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }
        
        @keyframes modalAppear {
            from { 
                transform: scale(0.9);
                opacity: 0;
            }
            to { 
                transform: scale(1);
                opacity: 1;
            }
        }
        
        /* Responsive adjustments */
        @media (max-width: 1024px) {
            .hero h1 { font-size: 3rem; }
            .section-title h2 { font-size: 2.8rem; }
            .explore-section h2 { font-size: 2.5rem; }
            .benefits-title { font-size: 2.5rem; }
        }
        
        @media (max-width: 768px) {
            .hero { height: 80vh; }
            .hero h1 { font-size: 2.5rem; }
            .hero p { font-size: 1.1rem; }
            
            .dish-variation, .dish-variation:nth-child(odd) {
                flex-direction: column;
            }
            
            .dish-variation-image {
                min-height: 300px;
            }
            
            .dish-header h3 { font-size: 2rem; }
            .dish-variation h4 { font-size: 1.5rem; }
            
            .footer-container {
                grid-template-columns: 1fr 1fr;
                gap: 2rem;
            }
            
            .section-title h2 { font-size: 2.2rem; }
            .explore-section h2 { font-size: 2rem; }
            .explore-section p { font-size: 1.1rem; }
            .benefits-title { font-size: 2.2rem; }
            
            .benefits {
                flex-direction: column;
                align-items: center;
            }
            
            .benefit {
                width: 100%;
                max-width: 400px;
            }
            
            .nav-menu {
                display: none;
            }
            
            .mobile-menu-btn {
                display: block;
                background: none;
                border: none;
                color: white;
                font-size: 1.5rem;
                cursor: pointer;
            }
        }
        
        @media (max-width: 480px) {
            .hero h1 { font-size: 2rem; }
            .section-title h2 { font-size: 1.8rem; }
            .explore-section h2 { font-size: 1.8rem; }
            .benefits-title { font-size: 1.8rem; }
            
            .footer-container {
                grid-template-columns: 1fr;
            }
            
            .btn {
                padding: 1rem 2rem;
                font-size: 1rem;
            }
            
            .dish-variation-content {
                padding: 1.5rem;
            }
            
            .login-container {
                padding: 1.5rem;
            }
            
            .login-header h2 {
                font-size: 1.8rem;
            }
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <!-- Header with Login Icon -->
    <header class="site-header">
        <div class="header-container">
            <a href="#" class="logo">Eatery<span>India</span></a>
            
            <a href="login.html" class="login-icon" id="loginTrigger" aria-label="Sign in">
               <i class="fas fa-user"></i>
            </a>

                
            </div>
        </div>
    </header>


               
    <!-- Hero Section with YouTube Video Background -->
    <section class="hero">
        <div class="video-background">
            <iframe src="https://www.youtube.com/embed/9OquUp6x5IU?si=mMdU5AVrPFLPREQY&autoplay=1&mute=1&loop=1&playlist=9OquUp6x5IU&controls=0&modestbranding=1&rel=0&showinfo=0" 
                    frameborder="0" 
                    allow="autoplay; encrypted-media" 
                    allowfullscreen>
            </iframe>
        </div>
        <div class="video-overlay"></div>
        
        <div class="hero-content">
            <h1>India's Flavor Journey | Eatery India</h1>
            <p>Indian food is a vibrant blend of flavors, colors, and aromas, where every dish tells a story of tradition and culture. From spicy curries to sweet delights, it's a celebration of diversity on a plate.</p>
        </div>
        <div class="scroll-down">
            <i class="fas fa-chevron-down"></i>
        </div>
    </section>

    <section class="dish-showcase">
        <div class="container">
            <div class="section-title">
                <h2>Culinary Twins Across India</h2>
                <p>Explore these dishes that change names but keep their soul as you travel across India</p>
                <p>"सुगन्धि-रसोद्गारः,रङ्ग-वर्ण-समुज्ज्वलः। प्रत्येकं कौर्यमध्ये,भारती-स्नेह-संपुटः॥"</p>
                <p>Fragrance and flavors rise in delight, Bright with colors vivid and light. In every bite, a treasure true, India's love shines through and through.</p>
            </div>
            
            <!-- Dish 1 -->
            <div class="dish-card">
                <div class="dish-header">
                    <h3>The Steamed Rice Cake</h3>
                </div>
                <div class="dish-variation-wrapper">
                    <div class="dish-variation">
                        <div class="dish-variation-image" style="background-image: url('https://www.thestatesman.com/wp-content/uploads/2019/04/idli.jpg');"></div>
                        <div class="dish-variation-content">
                            <h4>Idli <span>Karnataka, Tamil Nadu</span></h4>
                            <p>Imagine biting into cloud-soft pillows of fermented rice that melt on your tongue, their slight tang perfectly balanced by creamy coconut chutney and aromatic sambar. The South Indian breakfast staple that has conquered hearts worldwide with its delicate texture and wholesome goodness.</p>
                        </div>
                    </div>
                    
                    <div class="dish-variation">
                        <div class="dish-variation-image" style="background-image: url('https://www.palatesdesire.com/wp-content/uploads/2020/08/kara_kadbu@palates_desire-1536x1155.jpg');"></div>
                        <div class="dish-variation-content">
                            <h4>Pitha <span>West Bengal, Odisha</span></h4>
                            <p>Close your eyes and picture this: warm, slightly chewy rice cakes that reveal sweet surprises of molten jaggery and shredded coconut, or savory bursts of spiced lentils wrapped in their tender embrace. During winter festivals, Bengali homes fill with the comforting aroma.</p>
                        </div>
                    </div>
                    
                    <div class="dish-variation">
                        <div class="dish-variation-image" style="background-image: url('https://www.vegrecipesofindia.com/wp-content/uploads/2018/09/kozhukattai-recipe-736x981.jpg');"></div>
                        <div class="dish-variation-content">
                            <h4>Kozhukattai <span>Kerala</span></h4>
                            <p>These plump, dumpling-shaped treasures have a satisfying chewiness that gives way to sweet or savory fillings. The traditional Modak version, offered to Lord Ganesha, contains a heavenly mixture of jaggery and coconut that oozes out with each bite.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Dish 2 -->
            <div class="dish-card">
                <div class="dish-header">
                    <h3>The Crispy Lentil Pancake</h3>
                </div>
                <div class="dish-variation-wrapper">
                    <div class="dish-variation">
                        <div class="dish-variation-image" style="background-image: url('https://wallpapers.com/images/hd/crispy-masala-dosa-indian-food-4zixiqaarbeupwuy.jpg');"></div>
                        <div class="dish-variation-content">
                            <h4>Dosa <span>Tamil Nadu, Karnataka</span></h4>
                            <p>Hear that satisfying crunch as you break into the golden-brown, lace-like crepe? That's the sound of South India's most famous export - a paper-thin marvel that shatters delicately to reveal a soft interior. The magic lies in the overnight fermentation.</p>
                        </div>
                    </div>
                    
                    <div class="dish-variation">
                        <div class="dish-variation-image" style="background-image: url('https://static.toiimg.com/photo/93469014.cms');"></div>
                        <div class="dish-variation-content">
                            <h4>Cheela <span>Rajasthan, Gujarat</span></h4>
                            <p>North India's heartier version welcomes you with its comforting thickness and flexibility. Made with besan (chickpea flour), these golden pancakes have a nutty flavor that pairs beautifully with tangy mint chutney or sweet tamarind sauce.</p>
                        </div>
                    </div>
                    
                    <div class="dish-variation">
                        <div class="dish-variation-image" style="background-image: url('https://static.vecteezy.com/system/resources/previews/016/584/470/non_2x/cheela-chilla-or-chila-is-a-rajasthani-breakfast-dish-generally-made-with-gram-flour-or-besan-free-photo.jpg');"></div>
                        <div class="dish-variation-content">
                            <h4>Chila <span>Chhattisgarh</span></h4>
                            <p>The tribal version tells a story of simplicity and flavor. Smaller and thicker than its southern cousin, each chila has a satisfying heft and slight sourness from fermentation. What makes it truly special are the accompaniments.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Dish 3 -->
            <div class="dish-card">
                <div class="dish-header">
                    <h3>The Stuffed Wheat Delight</h3>
                </div>
                <div class="dish-variation-wrapper">
                    <div class="dish-variation">
                        <div class="dish-variation-image" style="background-image: url('https://indianyoghurt.com.au/wp-content/themes/skyoghurt/img/15jun23-1.jpg');"></div>
                        <div class="dish-variation-content">
                            <h4>Paratha <span>Punjab, North India</span></h4>
                            <p>Picture this: layers upon layers of flaky, buttery bread that shatter at the touch, revealing a warmly spiced potato filling or crumbled paneer mixed with aromatic herbs. The paratha is North India's gift to breakfast lovers - substantial enough to fuel a day's work yet so delicious you'll want to eat it just for pleasure.</p>
                        </div>
                    </div>
                    
                    <div class="dish-variation">
                        <div class="dish-variation-image" style="background-image: url('https://shwetainthekitchen.com/wp-content/uploads/2020/03/IMG_7944-scaled.jpg');"></div>
                        <div class="dish-variation-content">
                            <h4>Puran Poli <span>Maharashtra, Gujarat</span></h4>
                            <p>Imagine thin sheets of wheat dough stretched delicately to enclose a sweet mixture of chana dal and jaggery that's been flavored with cardamom and nutmeg. As it cooks on the griddle, the sugar caramelizes slightly, creating pockets of gooey sweetness that contrast beautifully with the slightly chewy outer layer.</p>
                        </div>
                    </div>
                    
                    <div class="dish-variation">
                        <div class="dish-variation-image" style="background-image: url('https://static.wixstatic.com/media/05c508_9d48d0b49f82427fb02bfc5c65fee4d3~mv2.jpg/v1/fill/w_1000,h_1000,al_c,q_90,usm_0.66_1.00_0.01/05c508_9d48d0b49f82427fb02bfc5c65fee4d3~mv2.jpg');"></div>
                        <div class="dish-variation-content">
                            <h4>Bakarkhani <span>Kashmir</span></h4>
                            <p>Close your eyes and breathe in the aroma of this slightly sweet, layered bread baking in a tandoor - the scent of cardamom and ghee wafting through the air. Each bite reveals countless delicate layers that practically dissolve on your tongue, leaving behind traces of saffron and dry fruits.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Dish 4 -->
            <div class="dish-card">
                <div class="dish-header">
                    <h3>The Fermented Rice Cake</h3>
                </div>
                <div class="dish-variation-wrapper">
                    <div class="dish-variation">
                        <div class="dish-variation-image" style="background-image: url('https://images.herzindagi.info/image/2019/Jun/easy-instant-dhokla-recipe.jpg');"></div>
                        <div class="dish-variation-content">
                            <h4>Dhokla <span>Gujarat</span></h4>
                            <p>Imagine biting into a spongy, golden cake that's simultaneously light and satisfying, with a delicate sweet-sour flavor that tingles your taste buds. The dhokla is Gujarat's pride - steamed to perfection so it practically floats off the plate, then topped with a tempering of mustard seeds and green chilies that pop with flavor.</p>
                        </div>
                    </div>
                    
                    <div class="dish-variation">
                        <div class="dish-variation-image" style="background-image: url('https://img.freepik.com/free-photo/gujarati-khaman-dhokla-made-using-chana-dal-served-with-green-chutney-selective-focus_466689-71723.jpg?size=626&ext=jpg');"></div>
                        <div class="dish-variation-content">
                            <h4>Khaman <span>Gujarat</span></h4>
                            <p>The dhokla's fluffier cousin welcomes you with its bright yellow color and porous texture that soaks up flavors like a sponge. What makes khaman special is its slightly sweeter profile and the way it practically melts in your mouth, followed by the delightful crunch of mustard seeds and fresh coriander in the tempering.</p>
                        </div>
                    </div>
                    
                    <div class="dish-variation">
                        <div class="dish-variation-image" style="background-image: url('https://img.freepik.com/premium-photo/patra-paatra-patrode-alu-vadi-is-popular-maharashtrian-gujrati-snack-recipe-made-using-colocasia-leaves-rice-flour-flavourings-spices-tamarind-jaggery_466689-72123.jpg?w=2000');"></div>
                        <div class="dish-variation-content">
                            <h4>Patrode <span>Konkan, Karnataka</span></h4>
                            <p>Picture colocasia leaves carefully smeared with a spiced rice-lentil paste, rolled up like precious scrolls, and steamed to perfection. When sliced, each piece reveals concentric circles of green and beige - a visual feast that precedes the explosion of flavors. The earthy taste of the leaves combines beautifully with the tangy-spicy batter.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Dish 5 -->
            <div class="dish-card">
                <div class="dish-header">
                    <h3>The Sweet Milk Pudding</h3>
                </div>
                <div class="dish-variation-wrapper">
                    <div class="dish-variation">
                        <div class="dish-variation-image" style="background-image: url('https://thumbs.dreamstime.com/b/delicious-payasam-kerala-cuisine-delicious-payasam-98979877.jpg');"></div>
                        <div class="dish-variation-content">
                            <h4>Payasam <span>Kerala, Tamil Nadu</span></h4>
                            <p>Imagine a creamy, fragrant milk pudding where each spoonful carries the caramel-like sweetness of jaggery, the floral notes of cardamom, and the satisfying texture of rice or vermicelli. The South Indian version is often lighter than its northern counterparts, allowing the flavors to shine through clearly.</p>
                        </div>
                    </div>
                    
                    <div class="dish-variation">
                        <div class="dish-variation-image" style="background-image: url('https://aartimadan.com/wp-content/uploads/2019/07/rice-kheer-recipe-images-6.jpg');"></div>
                        <div class="dish-variation-content">
                            <h4>Kheer <span>North India</span></h4>
                            <p>Close your eyes and savor the rich, creamy texture of milk that's been slowly reduced to concentrate its sweetness, with plump grains of basmati rice adding substance. The North Indian version is often flavored with saffron that tints it a pale gold and adds a subtle floral note.</p>
                        </div>
                    </div>
                    
                    <div class="dish-variation">
                        <div class="dish-variation-image" style="background-image: url('https://rumkisgoldenspoon.com/wp-content/uploads/2023/04/Phirni.jpg');"></div>
                        <div class="dish-variation-content">
                            <h4>Phirni <span>Punjab, Mughlai</span></h4>
                            <p>The aristocratic cousin of kheer welcomes you with its ultra-smooth texture and delicate flavoring of rose water or kewra. Ground rice gives it a velvety consistency that coats your tongue luxuriously, while the chilled serving temperature makes it perfect for warm evenings.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dish 6 - Additional Dish -->
            <div class="dish-card">
                <div class="dish-header">
                    <h3>The Savory Dumplings</h3>
                </div>
                <div class="dish-variation-wrapper">
                    <div class="dish-variation">
                        <div class="dish-variation-image" style="background-image: url('https://www.thespruceeats.com/thmb/DXZoAJoKTPS7BKEyk4H-Gw3puhc=/6016x4016/filters:fill(auto,1)/steamed-momos-wontons-1957616-hero-01-1c59e22bad0347daa8f0dfe12894bc3c.jpg');"></div>
                        <div class="dish-variation-content">
                            <h4>Momos <span>Sikkim, North East</span></h4>
                            <p>Delicate steamed dumplings filled with spiced meat or vegetables, served with fiery red chutney. Each bite releases a burst of flavorful broth and perfectly seasoned filling, making them irresistible street food favorites across the Himalayan region.</p>
                        </div>
                    </div>
                    
                    <div class="dish-variation">
                        <div class="dish-variation-image" style="background-image: url('https://carveyourcraving.com/wp-content/uploads/2021/09/Best-Malai-Kofta-recipe.jpg');"></div>
                        <div class="dish-variation-content">
                            <h4>Kofta <span>North India</span></h4>
                            <p>Succulent balls of minced meat or vegetables, gently simmered in rich, aromatic gravy. The melt-in-your-mouth texture combined with complex spice blends creates a dish fit for royalty, often served at special occasions and celebrations.</p>
                        </div>
                    </div>
                    
                    <div class="dish-variation">
                        <div class="dish-variation-image" style="background-image: url('https://www.clubmahindra.com/blog/images/Aloo-Kachori-resized.jpg');"></div>
                        <div class="dish-variation-content">
                            <h4>Kachori <span>Rajasthan, UP</span></h4>
                            <p>Flaky, deep-fried pastries stuffed with spicy lentil or potato fillings. The crisp exterior gives way to a flavorful, moist interior, making them perfect breakfast items when paired with sweet and tangy chutneys.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Benefits Section -->
    <section class="benefits-section">
        <div class="benefits-container">
            <h2 class="benefits-title">Why Choose Eatery India?</h2>
            <div class="benefits">
                <div class="benefit">
                    <div class="benefit-icon">🍛</div>
                    <div class="benefit-title">Authentic Recipes</div>
                    <div class="benefit-description">Traditional dishes from every region of India</div>
                    <a href=authi.html class="benefit-link">Explore Recipes</a>
                </div>
                <div class="benefit">
                    <div class="benefit-icon">👨‍🍳</div>
                    <div class="benefit-title">Cooking Tips</div>
                    <div class="benefit-description">Expert advice from master chefs</div>
                    <a href="#tips" class="benefit-link">Learn Tips</a>
                </div>
                <div class="benefit">
                    <div class="benefit-icon">📬</div>
                    <div class="benefit-title">Weekly Updates</div>
                    <div class="benefit-description">Delivered straight to your inbox</div>
                    <a href="#updates" class="benefit-link">Subscribe Now</a>
                </div>
            </div>
        </div>
    </section>

    <section class="explore-section">
        <div class="container">
            <h2>Hungry for More Flavor Adventures?</h2>
            <p>India's culinary map is filled with such fascinating variations - dishes that change names and slight characteristics as you cross state borders but retain their delicious soul. Each version tells a story of local tastes, traditions, and the creativity of generations of home cooks.</p>
            <p>Which of these mouthwatering variations would you try first?</p>
            <a href=home.html class="btn">Discover More Culinary Treasures</a>
        </div>
    </section>

<footer class="site-footer">
    <div class="footer-container">
        <div class="footer-header">
            <h2>EATERY INDIA</h2>
            <p>Discover the rich culinary heritage of India</p>
        </div>

        <div class="footer-section">
            <h3>EXPLORE STATES</h3>
            <ul>
                <li><a href="{{ url_for('state_page', state_name='punjab') }}">Punjab</a></li>
                <li><a href="{{ url_for('state_page', state_name='jammu-kashmir') }}">Jammu & Kashmir</a></li>
                <li><a href="{{ url_for('state_page', state_name='himachal') }}">Himachal Pradesh</a></li>
                <li><a href="{{ url_for('state_page', state_name='uttarakhand') }}">Uttarakhand</a></li>
                <li><a href="{{ url_for('state_page', state_name='haryana') }}">Haryana</a></li>
                <li><a href="{{ url_for('state_page', state_name='delhi') }}">Delhi</a></li>
                <li><a href="{{ url_for('state_page', state_name='up') }}">Uttar Pradesh</a></li>
                <li><a href="{{ url_for('state_page', state_name='rajasthan') }}">Rajasthan</a></li>
                <li><a href="{{ url_for('state_page', state_name='tamilnadu') }}">Tamil Nadu</a></li>
            </ul>
        </div>

        <div class="footer-section">
            <h3>MORE STATES</h3>
            <ul>
                <li><a href="{{ url_for('state_page', state_name='kerala') }}">Kerala</a></li>
                <li><a href="{{ url_for('state_page', state_name='karnataka') }}">Karnataka</a></li>
                <li><a href="{{ url_for('state_page', state_name='andhra') }}">Andhra Pradesh</a></li>
                <li><a href="{{ url_for('state_page', state_name='telangana') }}">Telangana</a></li>
                <li><a href="{{ url_for('state_page', state_name='west-bengal') }}">West Bengal</a></li>
                <li><a href="{{ url_for('state_page', state_name='odisha') }}">Odisha</a></li>
                <li><a href="{{ url_for('state_page', state_name='bihar') }}">Bihar</a></li>
                <li><a href="{{ url_for('state_page', state_name='jharkhand') }}">Jharkhand</a></li>
                <li><a href="{{ url_for('state_page', state_name='maharashtra') }}">Maharashtra</a></li>
                <li><a href="{{ url_for('state_page', state_name='gujarat') }}">Gujarat</a></li>
                <li><a href="{{ url_for('state_page', state_name='goa') }}">Goa</a></li>
                <li><a href="{{ url_for('state_page', state_name='chhattisgarh') }}">Chhattisgarh</a></li>
                <li><a href="{{ url_for('state_page', state_name='sikkim') }}">Sikkim</a></li>
            </ul>
        </div>

        <div class="footer-section">
            <h3>CUISINE TYPES</h3>
            <ul>
                <li><a href="#" class="filter-spicy">Spicy Cuisines</a></li>
                <li><a href="#" class="filter-sweet">Sweet Specialties</a></li>
                <li><a href="#" class="filter-vegetarian">Vegetarian Delights</a></li>
                <li><a href="#" class="filter-seafood">Coastal Seafood</a></li>
                <li><a href="#" class="filter-streetfood">Street Food</a></li>
                <li><a href="{{ url_for('state_page', state_name='royal-cuisine') }}">Royal Cuisines</a></li>
                <li><a href="{{ url_for('state_page', state_name='tribal-food') }}">Tribal Specialties</a></li>
            </ul>
        </div>

        <div class="footer-section">
            <h3>ABOUT US</h3>
            <ul>
                <li><a href="{{ url_for('home_page') }}">Our Story</a></li>
                <li><a href="{{ url_for('team_page') }}">Our Team</a></li>
                <li><a href="{{ url_for('mission_page') }}">Our Mission</a></li>
                <li><a href="{{ url_for('partners_page') }}">Partners</a></li>
                <li><a href="{{ url_for('careers_page') }}">Careers</a></li>
                <li><a href="{{ url_for('contact_page') }}">Contact Us</a></li>
                <li><a href="{{ url_for('privacy_page') }}">Privacy Policy</a></li>
            </ul>
        </div>

        <div class="footer-copyright">
            <p>Copyright © 2025 Eatery India. | Celebrating the delicious diversity of Indian cuisine</p>
        </div>
    </div>
</footer>

    <script>
        // Enhanced animations
        document.addEventListener('DOMContentLoaded', function() {
            const dishCards = document.querySelectorAll('.dish-card');
            const footerItems = document.querySelectorAll('.footer-section li');
            
            // Animate dish cards on scroll
            const animateOnScroll = function() {
                dishCards.forEach((card, index) => {
                    const cardPosition = card.getBoundingClientRect().top;
                    const windowHeight = window.innerHeight;
                    
                    if (cardPosition < windowHeight - 100) {
                        setTimeout(() => {
                            card.classList.add('animate');
                        }, index * 200);
                    }
                });
            };
            
            // Animate footer items
            footerItems.forEach((item, index) => {
                setTimeout(() => {
                    item.style.animation = `slideInRight 0.6s ease-out ${index * 0.1}s forwards`;
                }, 500);
            });
            
            // Smooth scroll for navigation
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
            
            // Scroll down button
            document.querySelector('.scroll-down').addEventListener('click', function() {
                document.querySelector('.dish-showcase').scrollIntoView({
                    behavior: 'smooth'
                });
            });
            
            // Add hover effects to dish variations
            const dishVariations = document.querySelectorAll('.dish-variation');
            dishVariations.forEach(variation => {
                variation.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(10px)';
                    this.style.boxShadow = '0 10px 30px rgba(0,0,0,0.1)';
                });
                variation.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0)';
                    this.style.boxShadow = 'none';
                });
            });

            // Add loading animation for images
            const images = document.querySelectorAll('.dish-variation-image');
            images.forEach(img => {
                img.style.opacity = '0';
                img.style.transition = 'opacity 0.8s ease-in-out';
                
                const tempImg = new Image();
                tempImg.src = img.style.backgroundImage.replace('url("', '').replace('")', '');
                tempImg.onload = function() {
                    img.style.opacity = '1';
                };
            });

            // Login Modal Functionality
            const loginTrigger = document.getElementById('loginTrigger');
            const loginModal = document.getElementById('loginModal');
            const closeModal = document.getElementById('closeModal');
            
            if (loginTrigger && loginModal && closeModal) {
                loginTrigger.addEventListener('click', function() {
                    loginModal.classList.add('active');
                    document.body.style.overflow = 'hidden';
                });
                
                closeModal.addEventListener('click', function() {
                    loginModal.classList.remove('active');
                    document.body.style.overflow = 'auto';
                });
                
                // Close modal when clicking outside
                loginModal.addEventListener('click', function(e) {
                    if (e.target === loginModal) {
                        loginModal.classList.remove('active');
                        document.body.style.overflow = 'auto';
                    }
                });
                
                // Close modal with Escape key
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && loginModal.classList.contains('active')) {
                        loginModal.classList.remove('active');
                        document.body.style.overflow = 'auto';
                    }
                });
            }

  
            
            // Run animations
            animateOnScroll();
            window.addEventListener('scroll', animateOnScroll);
        });
    </script>
</body>
</html>