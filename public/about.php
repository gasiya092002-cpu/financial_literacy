<?php
session_start();
require_once '../includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Financial Literacy</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
        }
        
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
            text-align: center;
        }
        
        .page-header h1 {
            font-size: 42px;
            margin-bottom: 15px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .about-content {
            background: white;
            border-radius: 15px;
            padding: 40px;
            margin: 40px 0;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .mission-section {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .mission-section h2 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 32px;
        }
        
        .mission-section p {
            font-size: 18px;
            line-height: 1.8;
            color: #555;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin: 50px 0;
        }
        
        .value-card {
            text-align: center;
            padding: 30px;
            background: #f8f9fa;
            border-radius: 10px;
            transition: transform 0.3s;
        }
        
        .value-card:hover {
            transform: translateY(-5px);
        }
        
        .value-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }
        
        .value-card h3 {
            color: #667eea;
            margin-bottom: 15px;
        }
        
        .team-section {
            margin-top: 50px;
        }
        
        .team-section h2 {
            text-align: center;
            color: #667eea;
            margin-bottom: 40px;
            font-size: 32px;
        }
        
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .team-member {
            text-align: center;
            padding: 30px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .member-image {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 64px;
        }
        
        .team-member h3 {
            margin-bottom: 10px;
            color: #333;
        }
        
        .team-member p {
            color: #666;
        }
        
        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 32px;
            }
            .mission-section p {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="page-header">
        <div class="container">
            <h1>About Financial Literacy Project</h1>
            <p>Empowering individuals with financial knowledge for a better future</p>
        </div>
    </div>
    
    <div class="container">
        <div class="about-content">
            <div class="mission-section">
                <h2>Our Mission</h2>
                <p>To democratize financial education and provide accessible, high-quality resources that help individuals make informed financial decisions, achieve their goals, and build long-term wealth.</p>
            </div>
            
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">📚</div>
                    <h3>Education First</h3>
                    <p>We believe financial literacy is a fundamental life skill that everyone deserves to learn.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">🤝</div>
                    <h3>Accessibility</h3>
                    <p>Free, high-quality resources available to everyone regardless of background.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">💡</div>
                    <h3>Innovation</h3>
                    <p>Using modern technology to make learning engaging and effective.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">🌍</div>
                    <h3>Community</h3>
                    <p>Building a supportive community of learners and financial experts.</p>
                </div>
            </div>
            
            <div class="team-section">
                <h2>Meet Our Team</h2>
                <div class="team-grid">
                    <div class="team-member"> m
                        <div class="member-image">👩‍💼</div>
                        <h3>Sarah Johnson</h3>
                        <p>Founder & CEO</p>
                        <p style="margin-top: 10px;">Financial educator with 15+ years of experience</p>
                    </div>
                    <div class="team-member">
                        <div class="member-image">👨‍💻</div>
                        <h3>Michael Chen</h3>
                        <p>Lead Developer</p>
                        <p style="margin-top: 10px;">Full-stack developer passionate about ed-tech</p>
                    </div>
                    <div class="team-member">
                        <div class="member-image">👩‍🏫</div>
                        <h3>Emily Rodriguez</h3>
                        <p>Content Director</p>
                        <p style="margin-top: 10px;">Former finance professor and curriculum expert</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php require_once '../includes/footer.php'; ?>
</body>
</html>