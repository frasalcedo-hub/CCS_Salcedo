@extends('layouts.app')

@section('title', 'About CSPC-CCS')

@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About CSPC-CCS </title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: #f8f9fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #212529;
        }
        
        .container {
            max-width: 1000px;
            width: 100%;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .accent-bar {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: #ffd43b;
        }
        
        .logo {
            font-size: 2.8rem;
            color: #ffd43b;
            margin-bottom: 15px;
        }
        
        h1 {
            color: #212529;
            font-size: 2.2rem;
            margin-bottom: 15px;
            font-weight: 600;
            letter-spacing: -0.5px;
        }
        
        .tagline {
            color: #495057;
            font-size: 1.1rem;
            margin-bottom: 40px;
            font-weight: 400;
            line-height: 1.6;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .divider {
            height: 1px;
            background: #dee2e6;
            width: 80%;
            margin: 30px auto;
        }
        
        .about-content {
            display: flex;
            gap: 30px;
            margin-bottom: 40px;
            text-align: left;
            flex-wrap: wrap;
        }
        
        .about-text {
            flex: 2;
            min-width: 300px;
        }
        
        .about-text p {
            margin-bottom: 20px;
            line-height: 1.6;
            color: #495057;
            font-size: 1rem;
        }
        
        .about-image {
            flex: 1;
            min-width: 250px;
            background: #212529;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffd43b;
            font-size: 4rem;
        }
        
        .mission-vision {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 8px;
            margin: 40px 0;
            text-align: left;
            border-left: 4px solid #ffd43b;
        }
        
        .mission-vision h2 {
            color: #212529;
            text-align: center;
            margin-bottom: 25px;
            font-size: 1.5rem;
        }
        
        .mv-item {
            margin-bottom: 25px;
        }
        
        .mv-item h3 {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            color: #212529;
            font-size: 1.2rem;
        }
        
        .mv-item i {
            margin-right: 10px;
            color: #ffd43b;
        }
        
        .mv-item p {
            color: #495057;
            line-height: 1.6;
            padding-left: 35px;
        }
        
        .button-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 30px;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 28px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
            border: 2px solid transparent;
            min-width: 180px;
        }
        
        .btn-primary {
            background: #212529;
            color: white;
        }
        
        .btn-primary:hover {
            background: #000000;
            transform: translateY(-2px);
        }
        
        .btn-outline {
            background: transparent;
            color: #212529;
            border: 2px solid #212529;
        }
        
        .btn-outline:hover {
            background: #212529;
            color: white;
            transform: translateY(-2px);
        }
        
        .icon {
            margin-right: 8px;
            font-size: 1rem;
        }
        
        .highlight {
            color: #ffd43b;
            font-weight: 600;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 30px 20px;
            }
            
            h1 {
                font-size: 1.8rem;
            }
            
            .tagline {
                font-size: 1rem;
            }
            
            .about-content {
                flex-direction: column;
            }
            
            .button-container {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="accent-bar"></div>
        <div class="logo">
            <i class="fas fa-laptop-code"></i>
        </div>
        <h1>About CSPC College of Computer Studies </h1>
        <p class="tagline">Excellence in computing education, innovation, and community service. Preparing future-ready IT professionals with cutting-edge skills and ethical values.</p>
        
        <div class="about-content">
            <div class="about-text">
                <p>The College of Computer Studies (CCS) at Camarines Sur Polytechnic Colleges - Nabua Campus is committed to providing quality education in the field of information technology and computer science. We aim to produce competent professionals who can contribute to the technological advancement of the Bicol Region and the nation.</p>
                
                <p>Our programs are designed to equip students with both theoretical knowledge and practical skills needed in the rapidly evolving tech industry. With modern facilities and experienced faculty, we provide an environment conducive to learning and innovation.</p>
                
                <p>At CCS Nabua, we believe in the power of technology to transform lives and communities. Our curriculum is regularly updated to keep pace with industry trends and technological advancements, ensuring our graduates are competitive in the global market.</p>
            </div>
            
            <div class="about-image">
                <i class="fas fa-university"></i>
            </div>
        </div>
        
        <div class="mission-vision">
            <h2><i class="fas fa-bullseye"></i> Our Mission & Vision</h2>
            
            <div class="mv-item">
                <h3><i class="fas fa-eye"></i> Vision</h3>
                <p>To be a center of excellence in information technology education in the Bicol Region and a catalyst for technological innovation and sustainable development.</p>
            </div>
            
            <div class="mv-item">
                <h3><i class="fas fa-flag"></i> Mission</h3>
                <p>To provide quality, relevant, and innovative instruction in computing and information technology to produce competent, ethical, and socially responsible professionals who contribute to the digital transformation of the Bicol Region.</p>
            </div>
        </div>
        
        <div class="button-container">
            <a href="/home" class="btn btn-primary">
                <i class="fas fa-home icon"></i> Back to Home
            </a>
            <a href="/contact" class="btn btn-outline">
                <i class="fas fa-envelope icon"></i> Contact Us
            </a>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            console.log("About CSPC-CCS Nabua Page Loaded");
            
            // Add subtle animation to program cards
            const cards = document.querySelectorAll('.program-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.2}s`;
                card.style.animation = 'fadeIn 0.5s ease forwards';
            });
        });
    </script>
</body>
</html>
@endsection