<?php
session_start();
require_once 'config.php';

// Tangani form submission
$form_submitted = false;
$form_message = "";
$form_type = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['jadwal_form'])) {
    // Validasi input
    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
    $tanggal = isset($_POST['tanggal']) ? trim($_POST['tanggal']) : '';
    $jam = isset($_POST['jam']) ? trim($_POST['jam']) : '';
    $lokasi = isset($_POST['lokasi']) ? trim($_POST['lokasi']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';

    
    if ($nama && $email && $tanggal && $jam && $lokasi) {
        // Prepared statement (lebih aman dari SQL Injection)
        $stmt = $conn->prepare("INSERT INTO jadwal_temu (nama, email, tanggal, jam, lokasi, status) VALUES (?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param("sssss", $nama,$email, $tanggal, $jam, $lokasi);
        
        if ($stmt->execute()) {
            $form_submitted = true;
            $form_type = "success";
            $form_message = "Jadwal temu Anda berhasil dibuat! Kami akan menghubungi Anda segera.";
        } else {
            $form_submitted = true;
            $form_type = "error";
            $form_message = "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $form_submitted = true;
        $form_type = "error";
        $form_message = "Semua field harus diisi!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tes Kesehatan Mata Online Gratis - VisiHealth</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Smooth Scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Scroll Animations */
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

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes zoomIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3);
            }
            50% {
                opacity: 1;
                transform: scale(1.05);
            }
            70% {
                transform: scale(0.9);
            }
            100% {
                opacity: 1;
                transform: scale(1);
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

        @keyframes flipInX {
            from {
                opacity: 0;
                transform: perspective(400px) rotateX(90deg);
            }
            to {
                opacity: 1;
                transform: perspective(400px) rotateX(0);
            }
        }

        @keyframes slideInFromRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideInFromBottom {
            from {
                transform: translateY(100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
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

        /* Animation Classes */
        .animate-on-scroll {
            opacity: 0;
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .fade-in-up {
            transform: translateY(50px);
        }

        .fade-in-left {
            transform: translateX(-50px);
        }

        .fade-in-right {
            transform: translateX(50px);
        }

        .zoom-in {
            transform: scale(0.8);
        }

        .bounce-in {
            transform: scale(0.3);
        }

        .slide-in-up {
            transform: translateY(100px);
        }

        .flip-in-x {
            transform: perspective(400px) rotateX(90deg);
        }

        /* When element is in view */
        .animate-on-scroll.animated {
            opacity: 1;
            transform: translate(0) scale(1) rotateX(0);
        }

        /* Stagger Animation Delays */
        .stagger-1 { transition-delay: 0.1s; }
        .stagger-2 { transition-delay: 0.2s; }
        .stagger-3 { transition-delay: 0.3s; }
        .stagger-4 { transition-delay: 0.4s; }
        .stagger-5 { transition-delay: 0.5s; }

        /* Navbar Scroll Effect */
        .navbar {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
        }

        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Progress Bar */
        .scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 3px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6);
            z-index: 1000;
            transition: width 0.3s ease;
        }

        /* Floating Elements */
        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-20px);
            }
        }

        .floating {
            animation: float 6s ease-in-out infinite;
        }

        /* Particle Background */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .particle {
            position: absolute;
            background: rgba(59, 130, 246, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        /* Enhanced Button Animations */
        .btn-primary {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        /* FAQ Styling - IMPROVED */
        .faq-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 16px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .faq-item {
            border-bottom: 1px solid #e0e7ff;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }
        
        .faq-item:before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(74, 144, 226, 0.1), transparent);
            transition: left 0.6s ease;
        }
        
        .faq-item:hover:before {
            left: 100%;
        }
        
        .faq-item:last-child {
            border-bottom: none;
        }
        
        .faq-item.active {
            background: #f0f7ff;
            box-shadow: inset 0 0 0 1px rgba(74, 144, 226, 0.2);
        }
        
        /* IMPROVED FAQ QUESTION BUTTON - More Visible */
        .faq-question {
            width: 100%;
            padding: 25px 30px;
            text-align: left;
            background: none;
            border: none;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
            position: relative;
            border-radius: 8px;
            margin: 5px;
            border: 2px solid transparent;
        }
        
        .faq-question:hover {
            background-color: rgba(74, 144, 226, 0.08);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border-color: rgba(59, 130, 246, 0.2);
        }
        
        .faq-item.active .faq-question {
            background-color: rgba(74, 144, 226, 0.12);
            border-radius: 8px 8px 0 0;
            border-color: rgba(59, 130, 246, 0.3);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
        }
        
        .question-text {
            display: flex;
            align-items: center;
            gap: 20px;
            font-weight: 600;
            font-size: 1.2rem;
            color: #1e3c72;
        }
        
        .question-number {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            color: white;
            border-radius: 50%;
            font-weight: bold;
            font-size: 1rem;
            box-shadow: 0 4px 10px rgba(79, 172, 254, 0.4);
            transition: all 0.3s ease;
        }
        
        .faq-item.active .question-number {
            transform: scale(1.1);
            box-shadow: 0 6px 15px rgba(79, 172, 254, 0.6);
            background: linear-gradient(135deg, #3b82f6, #2563eb);
        }
        
        /* IMPROVED ICON CONTAINER - More Prominent */
        .icon-container {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.27, 1.55);
            box-shadow: 0 4px 10px rgba(79, 172, 254, 0.4);
            position: relative;
        }
        
        .faq-question:hover .icon-container {
            transform: scale(1.1);
            box-shadow: 0 6px 15px rgba(79, 172, 254, 0.6);
        }
        
        .faq-item.active .icon-container {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            transform: scale(1.1);
            box-shadow: 0 6px 15px rgba(59, 130, 246, 0.6);
        }
        
        .icon-arrow {
            font-size: 1.3rem;
            color: white;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        }
        
        .faq-item.active .icon-arrow {
            transform: rotate(180deg);
        }
        
        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.6s ease, padding 0.4s ease;
            background: transparent;
        }
        
        .faq-answer.active {
            max-height: 1000px;
            padding: 0 30px 30px 85px;
        }
        
        .answer-content {
            color: #4a5568;
            line-height: 1.7;
            padding-top: 15px;
        }
        
        .answer-content p {
            margin-bottom: 15px;
        }
        
        .highlight {
            background: linear-gradient(120deg, #a8e6cf 0%, #dcedc1 100%);
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: 600;
            color: #1e3c72;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #e0e7ff 0%, #f0f9ff 100%);
        }

        .hero-bg {
            background: linear-gradient(180deg, #f0f9ff 0%, #e0e7ff 50%, #f0f9ff 100%);
        }

        .accordion-button {
            cursor: pointer;
            transition: all 0.3s ease;
            user-select: none;
        }

        .accordion-button:hover {
            background-color: #f3f4f6;
        }

        .accordion-button.active {
            color: #3b82f6;
            font-weight: 600;
        }

        .accordion-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .accordion-content.open {
            max-height: 500px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(63, 81, 181, 0.3);
        }

        .nav-link {
            position: relative;
            transition: color 0.3s ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #3b82f6;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .alert {
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Custom dropdown styling */
        .custom-select {
            position: relative;
            width: 100%;
            max-width: 100%;
            font-family: inherit;
        }
        .custom-select-button {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            background: linear-gradient(90deg,#ffffff,#f7fbff);
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            box-shadow: 0 6px 18px rgba(59,130,246,0.08);
            cursor: pointer;
            font-weight: 400;
            color: #0f172a;
            transition: transform .12s ease, box-shadow .12s ease;
        }
        .custom-select-button:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(59,130,246,0.12); }

        .custom-select-button .label {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            flex: 1;
            text-align: left;
        }

        .chev {
            width: 20px;
            height: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #00040bff;
            border-radius: 8px;
            color: white;
            flex: 0 0 20px;
            transition: transform .18s ease;
        }
        .custom-select.open .chev { transform: rotate(180deg); }

        .custom-select-list {
            position: absolute;
            left: 0;
            right: 0;
            margin-top: 10px;
            background: white;
            border-radius: 12px;
            border: 1px solid #e6eefc;
            box-shadow: 0 18px 40px rgba(15,23,42,0.09);
            list-style: none;
            padding: 8px;
            max-height: 220px;
            overflow: auto;
            z-index: 50;
            opacity: 0;
            transform-origin: top center;
            transform: translateY(-6px) scale(.98);
            transition: opacity .15s ease, transform .15s ease;
            pointer-events: none;
        }
        .custom-select.open .custom-select-list {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }

        .custom-select-item {
            padding: 10px 12px;
            border-radius: 8px;
            cursor: pointer;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-weight: 500;
        }
        .custom-select-item:hover {
            background: linear-gradient(90deg, rgba(99,102,241,0.06), rgba(59,130,246,0.04));
        }
        .custom-select-item.selected {
            background: linear-gradient(90deg, rgba(79,70,229,0.12), rgba(59,130,246,0.08));
            color: #1e293b;
            font-weight: 700;
        }

        /* small check icon */
        .item-check {
            width: 20px;
            height: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #2563eb;
        }

        /* ensure accessibility focus */
        .custom-select-button:focus, .custom-select-item:focus { outline: 3px solid rgba(59,130,246,0.14); outline-offset: 2px; }

        /* MOBILE MENU STYLES - MODERN WHITE FROSTED GLASS */
        #mobile-menu {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: auto;
            max-height: 85vh;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom-left-radius: 24px;
            border-bottom-right-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            z-index: 9999;
            display: flex;
            flex-direction: column;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-100%);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.3);
            margin-top: -1px;
        }

        #mobile-menu.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .mobile-menu-content {
            width: 100%;
            padding: 24px 20px 32px;
            display: flex;
            flex-direction: column;
        }

        .mobile-menu-header {
            padding: 0 0 20px;
            margin-bottom: 16px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .mobile-menu-logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .mobile-logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .mobile-logo-icon img {
            width: 24px;
            height: 24px;
            filter: brightness(0) invert(1);
        }

        .mobile-logo-text {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1f2937;
            letter-spacing: -0.5px;
        }

        .menu-close-btn {
            width: 40px;
            height: 40px;
            background: rgba(0, 0, 0, 0.05);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #4b5563;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.08);
        }

        .menu-close-btn:hover {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
            transform: rotate(90deg);
            border-color: rgba(59, 130, 246, 0.2);
        }

        .mobile-nav-items {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .mobile-nav-link {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 18px 20px;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 16px;
            color: #374151;
            font-size: 1rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }

        .mobile-nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.08), transparent);
            transition: left 0.6s ease;
        }

        .mobile-nav-link:hover::before {
            left: 100%;
        }

        .mobile-nav-link:hover {
            background: rgba(255, 255, 255, 0.9);
            transform: translateX(8px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            border-color: rgba(59, 130, 246, 0.2);
            color: #3b82f6;
        }

        .mobile-nav-link i {
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
            color: #6b7280;
            transition: all 0.3s ease;
        }

        .mobile-nav-link:hover i {
            color: #3b82f6;
            transform: scale(1.1);
        }

        .mobile-nav-link.active {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.12), rgba(139, 92, 246, 0.08));
            color: #3b82f6;
            border-color: rgba(59, 130, 246, 0.2);
            font-weight: 600;
        }

        .mobile-nav-link.active i {
            color: #3b82f6;
        }

        .mobile-menu-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(0, 0, 0, 0.1), transparent);
            margin: 20px 0;
        }

        .mobile-menu-footer {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid rgba(0, 0, 0, 0.08);
            text-align: center;
        }

        .mobile-footer-text {
            color: #6b7280;
            font-size: 0.85rem;
            line-height: 1.5;
        }

        .mobile-footer-text strong {
            color: #374151;
            font-weight: 600;
        }

        /* Menu overlay */
        .mobile-menu-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(2px);
            z-index: 9998;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .mobile-menu-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        /* Prevent body scroll when mobile menu is open */
        body.menu-open {
            overflow: hidden;
        }

        /* Mobile menu background pattern */
        .mobile-menu-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 90% 10%, rgba(59, 130, 246, 0.03) 2px, transparent 2px),
                radial-gradient(circle at 10% 90%, rgba(139, 92, 246, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            pointer-events: none;
            opacity: 0.5;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .faq-question {
                padding: 20px;
            }
            
            .faq-answer.active {
                padding: 0 20px 20px 70px;
            }
            
            .question-text {
                font-size: 1.1rem;
                gap: 15px;
            }
            
            .question-number {
                width: 32px;
                height: 32px;
            }
            
            .icon-container {
                width: 40px;
                height: 40px;
            }

            .hero-content {
                padding: 20px;
            }

            .hero-image {
                display: none;
            }

            .nav-links {
                display: none;
            }

            /* Mobile menu specific */
            #mobile-menu {
                max-height: 80vh;
            }

            .mobile-menu-content {
                padding: 20px 16px 28px;
            }

            .mobile-nav-link {
                padding: 16px 18px;
                font-size: 0.95rem;
                border-radius: 14px;
            }

            .mobile-logo-icon {
                width: 36px;
                height: 36px;
                border-radius: 10px;
            }

            .mobile-logo-icon img {
                width: 20px;
                height: 20px;
            }

            .mobile-logo-text {
                font-size: 1.1rem;
            }

            .menu-close-btn {
                width: 36px;
                height: 36px;
                font-size: 1.1rem;
            }
        }
        
        @media (max-width: 480px) {
            .faq-question {
                padding: 18px 15px;
            }
            
            .faq-answer.active {
                padding: 0 15px 15px 60px;
            }
            
            .question-text {
                gap: 12px;
                font-size: 1rem;
            }
            
            .question-number {
                width: 28px;
                height: 28px;
                font-size: 0.9rem;
            }
            
            .icon-container {
                width: 36px;
                height: 36px;
            }

            #mobile-menu {
                max-height: 75vh;
                border-bottom-left-radius: 20px;
                border-bottom-right-radius: 20px;
            }

            .mobile-menu-content {
                padding: 18px 14px 24px;
            }

            .mobile-nav-link {
                padding: 14px 16px;
                font-size: 0.9rem;
                border-radius: 12px;
                gap: 14px;
            }

            .mobile-nav-link i {
                font-size: 1.1rem;
                width: 22px;
            }

            .mobile-logo-icon {
                width: 32px;
                height: 32px;
                border-radius: 8px;
            }

            .mobile-logo-icon img {
                width: 18px;
                height: 18px;
            }

            .mobile-logo-text {
                font-size: 1rem;
            }

            .menu-close-btn {
                width: 32px;
                height: 32px;
                font-size: 1rem;
                border-radius: 8px;
            }

            .mobile-footer-text {
                font-size: 0.8rem;
            }
        }

        @media (max-height: 600px) {
            #mobile-menu {
                max-height: 70vh;
            }
            
            .mobile-nav-link {
                padding: 12px 16px;
            }
            
            .mobile-menu-content {
                padding-bottom: 20px;
            }
        }

        /* Hamburger menu icon animation */
        .hamburger-menu {
            width: 28px;
            height: 22px;
            position: relative;
            transform: rotate(0deg);
            transition: .5s ease-in-out;
            cursor: pointer;
        }

        .hamburger-menu span {
            display: block;
            position: absolute;
            height: 3px;
            width: 100%;
            background: #4b5563;
            border-radius: 3px;
            opacity: 1;
            left: 0;
            transform: rotate(0deg);
            transition: .25s ease-in-out;
        }

        .hamburger-menu span:nth-child(1) {
            top: 0px;
        }

        .hamburger-menu span:nth-child(2) {
            top: 9px;
        }

        .hamburger-menu span:nth-child(3) {
            top: 18px;
        }

        .hamburger-menu.active span:nth-child(1) {
            top: 9px;
            transform: rotate(135deg);
        }

        .hamburger-menu.active span:nth-child(2) {
            opacity: 0;
            left: -60px;
        }

        .hamburger-menu.active span:nth-child(3) {
            top: 9px;
            transform: rotate(-135deg);
        }
    </style>
</head>
<body>
    <!-- Scroll Progress Bar -->
    <div class="scroll-progress"></div>

    <!-- Particle Background -->
    <div class="particles" id="particles"></div>

    <!-- Mobile Menu Overlay -->
    <div class="mobile-menu-overlay" id="mobile-menu-overlay"></div>

    <!-- Header/Navbar -->
    <header class="sticky top-0 z-50 bg-white shadow-sm navbar">
        <nav class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <!-- Logo -->
            <a href="#" class="flex items-center space-x-2">
                <div class="flex items-center space-x-2">
                    <img src="assets/logo.png" alt="logo" class="h-12 w-auto">
                </div>
            </a>

            <!-- Desktop Nav Links -->
            <div class="hidden md:flex items-center space-x-9">
                <a href="#" class="nav-link text-gray-700 font-medium hover:text-blue-600 transition duration-300">Beranda</a>
                <a href="#informasi" class="nav-link text-gray-700 font-medium hover:text-blue-600 transition duration-300">Informasi</a>
                <a href="#tes" class="nav-link text-gray-700 font-medium hover:text-blue-600 transition duration-300">Tes</a>
                <a href="#jadwal" class="nav-link text-gray-700 font-medium hover:text-blue-600 transition duration-300">Jadwal</a>
            </div>

            <!-- Mobile Menu Button with Animated Hamburger -->
            <button class="md:hidden p-2 text-gray-700 hover:text-blue-600 transition duration-300" onclick="toggleMobileMenu()" aria-label="Toggle menu">
                <div class="hamburger-menu" id="hamburger-menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </button>
        </nav>
    </header>

    <!-- Mobile Menu - Modern White Frosted Glass -->
    <div id="mobile-menu">
        <!-- Background Pattern -->
        <div class="mobile-menu-pattern"></div>
        
        <!-- Menu Content -->
        <div class="mobile-menu-content">
            <!-- Header with Logo and Close Button -->
            <div class="mobile-menu-header">
                <a href="#" class="flex items-center space-x-2">
                <div class="flex items-center space-x-2">
                    <img src="assets/logo.png" alt="logo" class="h-8 w-auto">
                </div>
            </a>
                
                <div class="menu-close-btn" onclick="toggleMobileMenu()">
                    <i class="fas fa-times"></i>
                </div>
            </div>
            
            <!-- Navigation Items -->
            <div class="mobile-nav-items">
                <a href="#" class="mobile-nav-link" onclick="handleMobileNavClick(this)">
                    <i class="fas fa-home"></i>
                    <span>Beranda</span>
                </a>
                
                <a href="#informasi" class="mobile-nav-link" onclick="handleMobileNavClick(this)">
                    <i class="fas fa-info-circle"></i>
                    <span>Informasi</span>
                </a>
                
                <a href="#tes" class="mobile-nav-link" onclick="handleMobileNavClick(this)">
                    <i class="fas fa-eye"></i>
                    <span>Tes Mata</span>
                </a>
                
                <a href="#jadwal" class="mobile-nav-link" onclick="handleMobileNavClick(this)">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Jadwal Temu</span>
                </a>
                
                <div class="mobile-menu-divider"></div>
                
                <a href="test.html" class="mobile-nav-link" onclick="handleMobileNavClick(this)" style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.15), rgba(139, 92, 246, 0.1)); color: #3b82f6; font-weight: 600;">
                    <i class="fas fa-play-circle" style="color: #3b82f6;"></i>
                    <span>Mulai Tes Sekarang</span>
                </a>
            </div>
            
            <!-- Footer -->
            <div class="mobile-menu-footer">
                <p class="mobile-footer-text">
                    <strong>VisiHealth</strong> - Tes kesehatan mata online gratis
                </p>
            </div>
        </div>
    </div>

    <!-- Hero Section -->
 <section class="hero-bg py-20 md:py-18 overflow-hidden">
  <div class="max-w-7xl mx-auto px-4">
    <div class="grid md:grid-cols-2 gap-8 items-center">
      <!-- Left Content -->
      <div class="hero-content space-y-6 animate-on-scroll fade-in-left">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 leading-tight">
          Test Kesehatan Mata Online Gratis!
        </h1>
        <p class="text-lg text-gray-700 leading-relaxed">
          Dapatkan pemeriksaan kesehatan mata berkualitas dari kenyamanan rumah Anda. Deteksi dini kelainan mata dan dapatkan rekomendasi ahli.
        </p>
        <a href="test.html" class="btn-primary px-8 py-4 text-white font-bold rounded-lg inline-block">
          Mulai Test Sekarang</a>

      </div>

      <!-- Right Image -->
      <div class="hero-image relative w-full h-96 flex justify-center items-center animate-on-scroll fade-in-right">
        <img
          src="assets/dokter.png"
          alt="dok"
          class="w-full h-200 object-contain floating"
        />
      </div>
    </div>
  </div>
</section>


    <!-- Informasi Section -->
    <section id="informasi" class="py-8 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="mb-12 pb-8 border-b-4 border-blue-400 animate-on-scroll fade-in-up">
                <h2 class="text-2xl font-bold text-gray-900">Informasi</h2>
            </div>

            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="animate-on-scroll fade-in-left">
                    <img src="assets/tes.png" alt="tes">
                    <svg viewBox="0 0 1000 255" class="w-full max-w-xs">
                    </svg>
                </div>

                <div class="space-y-6 animate-on-scroll fade-in-right">
                    <h3 class="text-2xl font-bold text-gray-900">Periksa penglihatan anda secara online</h3>
                    <p class="text-gray-700 leading-relaxed">
                        Penglihatan yang lebih baik juga berarti kualitas hidup yang lebih baik, karena penglihatan adalah organ sensorik terpenting kita. 
            80 persen kesan yang kita terima dari lingkungan sekitar diperoleh melalui mata. Mata disebut "jendela dunia" karena alasan yang sangat baik. 
            Memeriksakan mata secara teratur oleh ahli optik yang berkualifikasi harus menjadi bagian integral dari perawatan kesehatan preventif. 
            Tidak hanya untuk diri sendiri, tetapi juga untuk keselamatan orang lain jika Anda mengemudi di jalan raya, misalnya. Secara umum, jika kita tidak memiliki masalah mata yang ada atau diketahui, kita harus memeriksakan mata kita setiap dua tahun sekali.
                    </p>

                    <div class="space-y-4">
                        <h3 class="text-2xl font-bold text-gray-900">Kapan anda harus memeriksa kesehatan mata anda?</h3>
    
                        <h4 class="font-bold text-gray-900">Orang dewasa (tanpa masalah mata yang ada atau diketahui) harus memeriksakan matanya secara teratur</h4>
                        <ul class="space-y-3">
                            <li class="flex items-start space-x-3">
                                <span class="text-blue-500 font-bold mt-1">•</span>
                                <span class="text-gray-700">berusia antara 20 dan 39 tahun setidaknya 5-10 kali selama periode ini</span>
                            </li>
                            <li class="flex items-start space-x-3">
                                <span class="text-blue-500 font-bold mt-1">•</span>
                                <span class="text-gray-700">sejak usia 40 tahun ke atas: sekali setiap 2-3 tahun</span>
                            </li>
                            <li class="flex items-start space-x-3">
                                <span class="text-blue-500 font-bold mt-1">•</span>
                                <span class="text-gray-700">mulai usia 65 tahun ke atas setiap 1-2 tahun.</span>
                            </li>
                           
                        </ul>
                        <h4 class="font-bold text-gray-900">Anak-anak harus memeriksakan matanya secara teratur ke ahli optik:</h4>
                        <ul class="space-y-3">
                            <li class="flex items-start space-x-3">
                                <span class="text-blue-500 font-bold mt-1">•</span>
                                <span class="text-gray-700">Pemeriksaan pertama: paling lambat berusia antara 2 dan 3 1/2 tahun </span>
                            </li>
                            <li class="flex items-start space-x-3">
                                <span class="text-blue-500 font-bold mt-1">•</span>
                                <span class="text-gray-255">Ujian kedua: sebelum mereka mulai sekolah</span>
                            </li>
                            <li class="flex items-start space-x-3">
                                <span class="text-blue-500 font-bold mt-1">•</span>
                                <span class="text-gray-700">Kemudian setiap dua tahun-bahkan jika mereka tidak memiliki masalah mata yang jelas-untuk memastikan bahwa sinyal peringatan dini terhadap setiap penurunan penglihatan mereka terdeteksi pada tahap awal.</span>
                            </li>
                            <li class="flex items-start space-x-3">
                                <span class="text-blue-500 font-bold mt-1">•</span>
                                <span class="text-gray-700">Semua bayi prematur dan semua anak yang orang tua atau saudara kandungnya juling atau memiliki gangguan penglihatan berat harus diperiksa sedini mungkin – antara usia  6 dan 12 bulan  – dan kemudian secara teratur setelahnya.</span>
                           
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section - IMPROVED -->
    <section class="py-16 bg-gradient-to-b from-white to-indigo-50">
        <div class="max-w-4xl mx-auto px-4">
            <div class="text-center mb-12 animate-on-scroll fade-in-up">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Pemeriksaan Mata yang Tersedia</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Jelajahi berbagai jenis pemeriksaan mata yang tersedia untuk menjaga kesehatan penglihatan Anda dengan teknologi terkini</p>
            </div>
            
            <div class="faq-container animate-on-scroll zoom-in">
                <div class="faq-item">
                    <button class="faq-question">
                        <div class="question-text">
                            <span class="question-number">1</span>
                            <span>Pemeriksaan Kelainan Penglihatan</span>
                        </div>
                        <div class="icon-container">
                            <i class="fas fa-chevron-down icon-arrow"></i>
                        </div>
                    </button>
                    <div class="faq-answer">
                        <div class="answer-content">
                            <p>Ini tentu saja pemeriksaan yang paling penting. Semua pemakai kacamata familiar dengan tes ini. Ahli optik meminta Anda membaca huruf atau angka dan mengidentifikasi arah bukaan pada cincin khusus (cincin Landolt) – masing-masing dengan ukuran berbeda pada permukaan proyeksi.</p>
                            <p>Ahli optik memeriksa ukuran berbagai elemen sehingga Anda dapat mengidentifikasinya tanpa kesulitan. Proses yang dikenal sebagai <span class="highlight">refraksi subjektif</span> juga dilakukan setelah ini oleh ahli optik. Setelah berbagai lensa dengan kekuatan berbeda dimasukkan ke dalam alat yang dikenal sebagai bingkai percobaan, kami menunjukkan apakah kami melihat lebih baik atau lebih buruk dengan setiap lensa.</p>
                            <p>Di <span class="highlight">Bagian 1</span> pemeriksaan online gratis kami, kami mensimulasikan pengujian kinerja visual Anda di layar. Ini tidak dimaksudkan sebagai pengganti tes yang dilakukan oleh ahli optik Anda. Namun, Anda akan mendapatkan gambaran awal tentang kualitas penglihatan Anda.</p>
                        </div>
                    </div>
                </div>
                
                <div class="faq-item">
                    <button class="faq-question">
                        <div class="question-text">
                            <span class="question-number">2</span>
                            <span>Pemeriksaan Penglihatan Kontras</span>
                        </div>
                        <div class="icon-container">
                            <i class="fas fa-chevron-down icon-arrow"></i>
                        </div>
                    </button>
                    <div class="faq-answer">
                        <div class="answer-content">
                            <p>Awalnya, Anda mungkin berpikir bahwa tes ini tidak terlalu penting. Namun, <span class="highlight">penglihatan kontras</span> sangat penting untuk kenyamanan penglihatan. Jika kita tidak dapat membedakan perbedaan dalam kontras, kelelahan mata mungkin hasilnya.</p>
                            <p>Kita semua tahu bagaimana rasanya ketika kontras tidak diatur dengan benar di layar komputer kita, atau jika kita mencoba membaca dalam cahaya yang buruk.</p>
                            <p>Memeriksa penglihatan kontras penting untuk mengidentifikasi perubahan apa pun yang terjadi pada penglihatan kita. Perubahan sensitivitas kontras dapat, misalnya, menjadi indikasi <span class="highlight">glaukoma</span>.</p>
                            <p>Di <span class="highlight">Bagian 2</span> pemeriksaan penyaringan online kami mensimulasikan penglihatan kontras. Tes ini mungkin memberi Anda indikasi awal bahwa penglihatan kontras Anda tidak sebaik yang seharusnya.</p>
                        </div>
                    </div>
                </div>
                
                <div class="faq-item">
                    <button class="faq-question">
                        <div class="question-text">
                            <span class="question-number">3</span>
                            <span>Tes Penglihatan Warna</span>
                        </div>
                        <div class="icon-container">
                            <i class="fas fa-chevron-down icon-arrow"></i>
                        </div>
                    </button>
                    <div class="faq-answer">
                        <div class="answer-content">
                            <p>Apa yang kita kenal sebagai <span class="highlight">"buta warna"</span> memengaruhi lebih banyak pria daripada wanita. Ini adalah cacat genetik yang memengaruhi hingga 180 juta orang di seluruh dunia. Berbagai jenis lensa tersedia.</p>
                            <p>Orang dengan kondisi ini hanya memiliki kemampuan terbatas untuk mengenali warna-warna tertentu. Semua sel sensorik – kerucut merah, hijau, dan biru – terdapat di dalam retina, tetapi beberapa di antaranya tidak berfungsi dengan baik. Bentuk paling umum dari kondisi ini adalah <span class="highlight">kebutaan merah/hijau</span>.</p>
                            <p><strong>Buta warna parsial:</strong> Pada bentuk gangguan ini, beberapa sel sensorik tidak ada sama sekali atau tidak berfungsi. Orang yang terkena hanya memiliki dua jenis reseptor yang masih berfungsi.</p>
                            <p><strong>Buta warna total:</strong> Gangguan yang dikenal sebagai <span class="highlight">akromatopsia</span> sangat langka. Orang dengan kondisi ini tidak dapat melihat nuansa warna sama sekali.</p>
                        </div>
                    </div>
                </div>
                
                <div class="faq-item">
                    <button class="faq-question">
                        <div class="question-text">
                            <span class="question-number">4</span>
                            <span>Pemeriksaan Astigmatisme</span>
                        </div>
                        <div class="icon-container">
                            <i class="fas fa-chevron-down icon-arrow"></i>
                        </div>
                    </button>
                    <div class="faq-answer">
                        <div class="answer-content">
                            <p><span class="highlight">Astigmatisme</span> adalah jenis kesalahan bias mata manusia di mana titik fokus tidak merata di sepanjang meridian. Seperti kesalahan bias lainnya, astigmatisme dapat berubah secara bertahap misalnya seiring bertambahnya usia.</p>
                            <p>Gejala astigmatisme dapat berupa <span class="highlight">kelelahan mata, sakit kepala, atau kesulitan mengemudi di malam hari</span>. Astigmatisme dapat diperbaiki dengan kacamata atau kontak yang dipasang dengan benar.</p>
                            <p>Di <span class="highlight">Bagian 4</span> anda dapat memeriksa mata Anda untuk Astigmatisme. Pemeriksaan tersebut memberikan simbol yang berisi kelompok garis hitam dengan orientasi berbeda. Garis-garis ini dirancang untuk muncul dalam nuansa abu-abu yang berbeda jika mata Anda memiliki beberapa astigmatisme.</p>
                        </div>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">
                        <div class="question-text">
                            <span class="question-number">5</span>
                            <span>Pemeriksaan Rabun Senja</span>
                        </div>
                        <div class="icon-container">
                            <i class="fas fa-chevron-down icon-arrow"></i>
                        </div>
                    </button>
                    <div class="faq-answer">
                        <div class="answer-content">
                            <p><span class="highlight">Rabun senja </span> adalah gangguan mata yang menyebabkan penderitanya sulit melihat pada malam hari atau saat berada di tempat yang gelap. Rabun senja bukan merupakan suatu penyakit, tetapi gejala yang disebabkan oleh penyakit tertentu.</p>
                            <p>Rabun senja atau nyctalopia dapat disebabkan oleh <span class="highlight">kekurangan vitamin A atau penyakit lain, seperti katarak, rabun jauh, dan glaukoma.</span>. Penyebab utama rabun senja adalah kerusakan di sel batang retina.</p>
                            <p>Pencegahan Rabun Senja tidak selalu bisa dicegah, terutama yang disebabkan oleh faktor genetik. Namun, ada beberapa cara yang dapat dilakukan untuk menekan keparahan kondisinya. Beberapa cara tersebut adalah:
                                    <li>
                                        Mengonsumsi makanan yang mengandung antioksidan dan mineral
                                    </li>
                                    <li>
                                        Memakai kacamata untuk rabun jauh
                                    </li>
                                    <li>
                                        Menjalani kontrol dan pengobatan rutin ke dokter jika menderita penyakit kronis, seperti diabetes</p>
                                    </li>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tes Mata Section -->
<section id="tes" class="py-16 bg-gradient-to-b from-indigo-50 to-white">
        <div class="max-w-4xl mx-auto px-4">
            <div class="mb-8 pb-4 border-b-4 border-blue-400 animate-on-scroll fade-in-up">
                <h2 class="text-2xl font-bold text-gray-900">Tes Mata</h2>
            </div>

            <div class="text-center mb-8 animate-on-scroll fade-in-up">
                <p class="text-gray-700">Mulai tes mata Anda sekarang dan dapatkan hasil dalam beberapa menit</p>
            </div>

            <div class="text-center mb-8 animate-on-scroll zoom-in">
                <img src="assets/teslogo.png" alt="tes" viewBox="0 0 150 150" class="w-26 h-40 mx-auto mb-4 floating">
                
            </div>

            <div class="flex justify-center mb-8 animate-on-scroll fade-in-up">
                <a href="test.html" class="inline-block px-8 py-3 btn-primary text-white font-bold rounded-lg text-center hover:scale-105 transform transition duration-300 shadow-lg hover:shadow-xl">
                    Mulai seluruh Test
                </a>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <button class="p-4 border-2 border-gray-200 rounded-lg hover:bg-blue-50 transition font-semibold text-gray-800 animate-on-scroll fade-in-left stagger-1">
                    Pemeriksaan Kelainan Penglihatan
                </button>
                <button class="p-4 border-2 border-gray-200 rounded-lg hover:bg-blue-50 transition font-semibold text-gray-800 animate-on-scroll fade-in-right stagger-1">
                    Pemeriksaan Penglihatan Kontras
                </button>
                <button class="p-4 border-2 border-gray-200 rounded-lg hover:bg-blue-50 transition font-semibold text-gray-800 animate-on-scroll fade-in-left stagger-2">
                    Pemeriksaan Astigmatisme
                </button>
                <button class="p-4 border-2 border-gray-200 rounded-lg hover:bg-blue-50 transition font-semibold text-gray-800 animate-on-scroll fade-in-right stagger-2">
                    Tes Buta Warna
                </button>
                <button class="w-full max-w-xl p-4 border-2 border-gray-200 rounded-lg hover:bg-blue-50 transition font-semibold text-gray-800 col-span-2 justify-self-center animate-on-scroll fade-in-up stagger-3">
                   Pemeriksaan Rabun Senja 
                </button>
            </div>
        </div>
    </section>

    <!-- Jadwal Temu Section -->
    <section id="jadwal" class="py-16 bg-white">
           <div class="max-w-4xl mx-auto px-4">
            <h2 class="text-2xl font-bold text-gray-900 mb-12 animate-on-scroll fade-in-up">Jadwal Temu</h2>

            <?php if ($form_submitted): ?>
            <div class="mb-8 alert p-4 rounded-lg <?= $form_type === 'success' ? 'bg-green-100 border border-green-400 text-green-700' : 'bg-red-100 border border-red-400 text-red-700' ?> animate-on-scroll fade-in-up">
                <?= $form_message ?>
            </div>
            <?php endif; ?>

            <div class="grid md:grid-cols-2 gap-12">
                <!-- Form -->
                <div class="space-y-4 animate-on-scroll fade-in-left">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">LOPLOPMATA</h3>
                    
                    <form method="POST" class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Pasien</label>
                            <input type="text" name="nama" placeholder="Masukkan nama lengkap Anda" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" 
                                   required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" placeholder="Masukkan alamat email Anda" 
       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" 
       required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal</label>
                            <input type="date" name="tanggal" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" 
                                   required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Waktu</label>
                            <input type="time" name="jam" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" 
                                   required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Layanan</label>

                            <div class="custom-select" id="custom-lokasi" data-name="lokasi" role="listbox" tabindex="0">
                                <input type="hidden" name="lokasi" value="">
                                <button type="button" class="custom-select-button" aria-haspopup="listbox" aria-expanded="false">
                                    <span class="label">Pilih Layanan</span>
                                    <span class="chev" aria-hidden="true">
                                        <!-- nice chevron icon -->
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="6 9 12 15 18 9"></polyline>
                                        </svg>
                                    </span>
                                </button>

                                <ul class="custom-select-list" role="presentation" aria-hidden="true">
                                    <li class="custom-select-item selected" data-value="">Pilih Layanan</li>
                                    <li class="custom-select-item" data-value="Pemeriksaan Mata Umum">Pemeriksaan Mata Umum <span class="item-check" aria-hidden="true"></span></li>
                                    <li class="custom-select-item" data-value="Konsultasi Kacamata">Konsultasi Kacamata <span class="item-check" aria-hidden="true"></span></li>
                                    <li class="custom-select-item" data-value="Tes Mata Komprehensif">Tes Mata Komprehensif <span class="item-check" aria-hidden="true"></span></li>
                                    <li class="custom-select-item" data-value="Lensa Kontak">Lensa Kontak <span class="item-check" aria-hidden="true"></span></li>
                                </ul>
                            </div>
                        </div>

                        <input type="hidden" name="jadwal_form" value="1">

                        <button class="block mx-auto px-8 py-3 btn-primary text-white font-bold rounded-lg mb-8">
                            Buat Jadwal</button>
                    </form>
                </div>

                <!-- Image -->
                <div class="animate-on-scroll fade-in-right">
                    <svg viewBox="0 0 400 115" class="w-full max-w-xs">
                        <img src="assets/jadwal.png" alt="jadwal">
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>© 2024 VisiHealth - Tes Kesehatan Mata Online Gratis. Semua hak cipta dilindungi.</p>
        </div>
    </footer>

    <script>
        // Mobile Menu Functionality
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            const overlay = document.getElementById('mobile-menu-overlay');
            const hamburger = document.getElementById('hamburger-menu');
            const body = document.body;
            
            const isActive = mobileMenu.classList.toggle('active');
            
            if (isActive) {
                overlay.classList.add('active');
                hamburger.classList.add('active');
                body.classList.add('menu-open');
            } else {
                overlay.classList.remove('active');
                hamburger.classList.remove('active');
                body.classList.remove('menu-open');
            }
        }

        // Handle mobile nav link clicks
        function handleMobileNavClick(element) {
            // Remove active class from all links
            document.querySelectorAll('.mobile-nav-link').forEach(link => {
                link.classList.remove('active');
            });
            
            // Add active class to clicked link
            element.classList.add('active');
            
            // If it's an anchor link, handle smooth scroll
            const href = element.getAttribute('href');
            if (href && href.startsWith('#')) {
                // Close menu first
                toggleMobileMenu();
                
                // Then scroll to target
                setTimeout(() => {
                    const targetElement = document.querySelector(href);
                    if (targetElement) {
                        targetElement.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }, 300);
            } else if (href === 'test.html') {
                // For test page, wait a moment before navigating
                setTimeout(() => {
                    toggleMobileMenu();
                }, 200);
            }
        }

        // Close menu on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const mobileMenu = document.getElementById('mobile-menu');
                if (mobileMenu.classList.contains('active')) {
                    toggleMobileMenu();
                }
            }
        });

        // Close menu when clicking outside of mobile menu
        document.addEventListener('click', (e) => {
            const mobileMenu = document.getElementById('mobile-menu');
            const hamburger = document.getElementById('hamburger-menu');
            const overlay = document.getElementById('mobile-menu-overlay');
            
            // Check if menu is active
            if (mobileMenu.classList.contains('active')) {
                // Check if click is on overlay (outside menu)
                if (overlay.contains(e.target)) {
                    toggleMobileMenu();
                    return;
                }
                
                // Check if click is outside both menu and hamburger button
                const isClickInsideMenu = mobileMenu.contains(e.target);
                const isClickOnHamburger = hamburger.contains(e.target) || 
                                          (hamburger.parentElement && hamburger.parentElement.contains(e.target));
                
                // If click is outside menu AND not on hamburger button, close menu
                if (!isClickInsideMenu && !isClickOnHamburger) {
                    toggleMobileMenu();
                }
            }
        });

        // Close menu when clicking on overlay
        document.getElementById('mobile-menu-overlay').addEventListener('click', (e) => {
            // Only close if click is directly on overlay, not on menu
            if (e.target === document.getElementById('mobile-menu-overlay')) {
                toggleMobileMenu();
            }
        });

        // IMPROVED FAQ functionality
        document.addEventListener('DOMContentLoaded', function() {
            const faqItems = document.querySelectorAll('.faq-item');
            
            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question');
                const answer = item.querySelector('.faq-answer');
                
                question.addEventListener('click', () => {
                    const isActive = item.classList.contains('active');
                    
                    // Close all other FAQ items
                    if (!isActive) {
                        faqItems.forEach(otherItem => {
                            otherItem.classList.remove('active');
                            otherItem.querySelector('.faq-answer').classList.remove('active');
                        });
                    }
                    
                    // Toggle current item
                    item.classList.toggle('active');
                    answer.classList.toggle('active');
                });
            });
        });

        // Custom dropdown behavior
        (function() {
            function closeAll() {
                document.querySelectorAll('.custom-select.open').forEach(el => {
                    el.classList.remove('open');
                    el.querySelector('.custom-select-button').setAttribute('aria-expanded', 'false');
                    el.querySelector('.custom-select-list').setAttribute('aria-hidden', 'true');
                });
            }

            document.addEventListener('click', function(e) {
                // close when clicking outside
                if (!e.target.closest('.custom-select')) closeAll();
            });

            document.querySelectorAll('.custom-select').forEach(function(wrapper) {
                const btn = wrapper.querySelector('.custom-select-button');
                const list = wrapper.querySelector('.custom-select-list');
                const hidden = wrapper.querySelector('input[type="hidden"]');
                const label = wrapper.querySelector('.label');
                const items = wrapper.querySelectorAll('.custom-select-item');

                btn.addEventListener('click', function(e) {
                    const isOpen = wrapper.classList.toggle('open');
                    btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                    list.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
                });

                items.forEach(item => {
                    item.addEventListener('click', function(e) {
                        const val = item.getAttribute('data-value') || '';
                        const text = item.textContent.trim();
                        // set hidden input
                        hidden.value = val;
                        // update label
                        label.textContent = text;
                        // mark selected visually
                        items.forEach(i => i.classList.remove('selected'));
                        item.classList.add('selected');
                        // put check icon
                        items.forEach(i => {
                            const chk = i.querySelector('.item-check');
                            if (chk) chk.innerHTML = i.classList.contains('selected')
                                ? '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>'
                                : '';
                        });
                        // close
                        wrapper.classList.remove('open');
                        btn.setAttribute('aria-expanded', 'false');
                        list.setAttribute('aria-hidden', 'true');
                    });

                    // keyboard support
                    item.addEventListener('keydown', function(ev) {
                        if (ev.key === 'Enter' || ev.key === ' ') {
                            ev.preventDefault();
                            item.click();
                        }
                    });
                });

                // keyboard: open via Enter/Space on button
                btn.addEventListener('keydown', function(ev) {
                    if (ev.key === 'Enter' || ev.key === ' ') {
                        ev.preventDefault();
                        btn.click();
                    } else if (ev.key === 'Escape') {
                        closeAll();
                    }
                });
            });
        })();

        // Scroll Animation Implementation
        document.addEventListener('DOMContentLoaded', function() {
            // Create particles
            createParticles();
            
            // Scroll progress bar
            window.addEventListener('scroll', function() {
                // Progress bar
                const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
                const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                const scrolled = (winScroll / height) * 100;
                document.querySelector('.scroll-progress').style.width = scrolled + '%';
                
                // Navbar effect
                const navbar = document.querySelector('.navbar');
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
                
                // Scroll animations
                animateOnScroll();
            });
            
            // Initial animation check
            animateOnScroll();
        });

        // Create particle background
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 20;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                
                // Random size and position
                const size = Math.random() * 60 + 10;
                const posX = Math.random() * 100;
                const posY = Math.random() * 100;
                const delay = Math.random() * 5;
                
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                particle.style.left = `${posX}%`;
                particle.style.top = `${posY}%`;
                particle.style.animationDelay = `${delay}s`;
                particle.style.opacity = Math.random() * 0.3 + 0.1;
                
                particlesContainer.appendChild(particle);
            }
        }

        // Scroll animation function
        function animateOnScroll() {
            const elements = document.querySelectorAll('.animate-on-scroll');
            
            elements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const elementVisible = 150;
                
                if (elementTop < window.innerHeight - elementVisible) {
                    element.classList.add('animated');
                }
            });
        }
    </script>
</body>
</html>