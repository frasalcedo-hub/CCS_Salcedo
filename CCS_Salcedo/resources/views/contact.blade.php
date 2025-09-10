@extends('layouts.app')

@section('title', 'Contact CSPC-CCS')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact CSPC-CCS Nabua</title>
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
        
        .contact-container {
            display: flex;
            gap: 30px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .contact-info {
            flex: 1;
            min-width: 250px;
            text-align: left;
            padding: 25px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .contact-info h2 {
            color: #212529;
            margin-bottom: 20px;
            font-size: 1.5rem;
            text-align: center;
        }
        
        .contact-detail {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
        }
        
        .contact-icon {
            width: 40px;
            height: 40px;
            background: #212529;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: #ffd43b;
            flex-shrink: 0;
        }
        
        .contact-text h3 {
            color: #212529;
            margin-bottom: 5px;
            font-size: 1rem;
        }
        
        .contact-text p {
            color: #495057;
            font-size: 0.95rem;
            line-height: 1.5;
        }
        
        .contact-form {
            flex: 2;
            min-width: 300px;
        }
        
        form {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 8px;
        }
        
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #212529;
        }
        
        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.3s;
            background: white;
        }
        
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #ffd43b;
        }
        
        textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .btn-submit {
            background: #212529;
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s;
            border: 2px solid #212529;
        }
        
        .btn-submit:hover {
            background: #000000;
            transform: translateY(-2px);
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
            .contact-container {
                flex-direction: column;
            }
            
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
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="accent-bar"></div>
        <div class="logo">
            <i class="fas fa-envelope"></i>
        </div>
        <h1>Contact </h1>
        <p class="tagline">Reach out to the College of Computer Studies. We're here to answer your questions and help you navigate your educational journey.</p>
        
        <div class="contact-container">
            <div class="contact-info">
                <h2>Get In Touch</h2>
                
                <div class="contact-detail">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="contact-text">
                        <h3>Address</h3>
                        <p>CSPC Nabua Campus<br>San Miguel, Nabua<br>Camarines Sur, Philippines 4434</p>
                    </div>
                </div>
                
                <div class="contact-detail">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="contact-text">
                        <h3>Phone</h3>
                        <p>+63 (054) 123-4567</p>
                    </div>
                </div>
                
                <div class="contact-detail">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-text">
                        <h3>Email</h3>
                        <p>ccs@cspc.edu.ph</p>
                    </div>
                </div>
                
                <div class="contact-detail">
                    <div class="contact-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="contact-text">
                        <h3>Office Hours</h3>
                        <p>Monday to Friday<br>7:30 AM - 5:00 PM</p>
                    </div>
                </div>
                
                <div class="contact-detail">
                    <div class="contact-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="contact-text">
                        <h3>Dean's Office</h3>
                        <p>2nd Floor, CCS Building<br>Room 201</p>
                    </div>
                </div>
            </div>
            
            <div class="contact-form">
                <form action="#" method="POST" id="contactForm">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="inquiry">Inquiry Type</label>
                        <select id="inquiry" name="inquiry" class="form-control" required>
                            <option value="">Select inquiry type</option>
                            <option value="admission">Admission Requirements</option>
                            <option value="academic">Academic Programs</option>
                            <option value="scholarship">Scholarship & Financial Aid</option>
                            <option value="research">Research Collaboration</option>
                            <option value="industry">Industry Partnership</option>
                            <option value="other">Other Concerns</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" class="form-control" required placeholder="Please provide details about your inquiry..."></textarea>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane icon"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
        
        <div class="button-container">
            <a href="/home" class="btn btn-primary">
                <i class="fas fa-home icon"></i> Back to Home
            </a>
            <a href="/about" class="btn btn-outline">
                <i class="fas fa-info-circle icon"></i> About CCS
            </a>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            console.log("Contact CSPC-CCS Nabua Page Loaded");

            const form = document.getElementById("contactForm");
            form.addEventListener("submit", function(e) {
                e.preventDefault();
                
                const name = document.getElementById('name').value;
                const email = document.getElementById('email').value;
                const inquiry = document.getElementById('inquiry').value;
                const message = document.getElementById('message').value;
                
                if (name && email && inquiry && message) {
                    const button = form.querySelector('button');
                    button.innerHTML = '<i class="fas fa-check"></i> Message Sent!';
                    button.style.background = '#28a745';
                    button.style.borderColor = '#28a745';
                    
                    setTimeout(() => {
                        alert("Thank you for contacting CSPC-CCS Nabua! We will respond to your inquiry within 2-3 business days.");
                        form.reset();
                        button.innerHTML = '<i class="fas fa-paper-plane icon"></i> Send Message';
                        button.style.background = '#212529';
                        button.style.borderColor = '#212529';
                    }, 1500);
                }
            });
        });
    </script>
</body>
</html>
@endsection