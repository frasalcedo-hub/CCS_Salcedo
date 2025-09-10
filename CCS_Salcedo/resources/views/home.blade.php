@extends('layouts.app')

@section('title', 'Home Page')

@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CSPC-CCS | Home</title>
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
            max-width: 900px;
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
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .divider {
            height: 1px;
            background: #dee2e6;
            width: 80%;
            margin: 30px auto;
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
            min-width: 200px;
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
        
        .features {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .feature {
            flex: 1;
            min-width: 250px;
            padding: 25px 20px;
            background: #f8f9fa;
            border-radius: 8px;
            text-align: center;
        }
        
        .feature-icon {
            font-size: 2rem;
            color: #ffd43b;
            margin-bottom: 15px;
        }
        
        .feature h3 {
            color: #212529;
            margin-bottom: 12px;
            font-size: 1.2rem;
            font-weight: 600;
        }
        
        .feature p {
            color: #495057;
            font-size: 0.95rem;
            line-height: 1.6;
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
            
            .button-container {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
            }
            
            .features {
                flex-direction: column;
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
        <h1>CSPC College of Computer Studies </h1>
        <p class="tagline">Excellence in computing education, innovation, and community service. Preparing future-ready IT professionals with cutting-edge skills and ethical values.</p>
        
        <div class="button-container">
            <a href="/about" class="btn btn-primary">
                <i class="fas fa-info-circle icon"></i> About CCS
            </a>
            <a href="/contact" class="btn btn-outline">
                <i class="fas fa-envelope icon"></i> Contact Us
            </a>
        </div>
        
        <div class="divider"></div>
        
        <div class="features">
            <div class="feature">
                <div class="feature-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h3>Quality Education</h3>
                <p>Industry-relevant programs designed to equip students with the technical expertise needed in the digital economy.</p>
            </div>
            <div class="feature">
                <div class="feature-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>Community Engagement</h3>
                <p>Applying technology to solve real-world problems and contribute to the development of the Bicol region.</p>
            </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            console.log("CSPC-CCS Nabua Home Page Loaded");
            
            // Add subtle animation to buttons
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(btn => {
                btn.addEventListener('mouseenter', () => {
                    btn.style.transform = 'translateY(-2px)';
                });
                
                btn.addEventListener('mouseleave', () => {
                    btn.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</body>
</html>
    @endsection