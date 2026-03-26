<?php
session_start();
require_once '../includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - Financial Literacy</title>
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
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .courses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin: 40px 0;
        }
        
        .course-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .course-card:hover {
            transform: translateY(-5px);
        }
        
        .course-image {
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 64px;
        }
        
        .course-content {
            padding: 25px;
        }
        
        .course-level {
            display: inline-block;
            background: #e3f2fd;
            color: #1976d2;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 15px;
        }
        
        .course-title {
            font-size: 24px;
            margin-bottom: 10px;
            color: #333;
        }
        
        .course-description {
            color: #666;
            margin-bottom: 15px;
            line-height: 1.6;
        }
        
        .course-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            padding: 10px 0;
            border-top: 1px solid #e0e0e0;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .course-detail {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #888;
            font-size: 14px;
        }
        
        .enroll-btn {
            display: inline-block;
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: opacity 0.3s;
        }
        
        .enroll-btn:hover {
            opacity: 0.9;
        }
        
        @media (max-width: 768px) {
            .courses-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="page-header">
        <div class="container">
            <h1>📚 Financial Courses</h1>
            <p>Structured learning paths for financial mastery</p>
        </div>
    </div>
    
    <div class="container">
        <div class="courses-grid">
            <div class="course-card">
                <div class="course-image">💰</div>
                <div class="course-content">
                    <div class="course-level">Beginner</div>
                    <h3 class="course-title">Personal Finance 101</h3>
                    <p class="course-description">Learn the fundamentals of personal finance including budgeting, saving, and basic investing.</p>
                    <div class="course-details">
                        <div class="course-detail">📚 8 Lessons</div>
                        <div class="course-detail">⏱️ 4 Hours</div>
                        <div class="course-detail">🎯 Beginner</div>
                    </div>
                    <a href="learn.php?course=personal-finance" class="enroll-btn">Start Course</a>
                </div>
            </div>
            
            <div class="course-card">
                <div class="course-image">📈</div>
                <div class="course-content">
                    <div class="course-level">Intermediate</div>
                    <h3 class="course-title">Investing Mastery</h3>
                    <p class="course-description">Master the art of investing in stocks, bonds, mutual funds, and building a diversified portfolio.</p>
                    <div class="course-details">
                        <div class="course-detail">📚 12 Lessons</div>
                        <div class="course-detail">⏱️ 6 Hours</div>
                        <div class="course-detail">🎯 Intermediate</div>
                    </div>
                    <a href="learn.php?course=investing" class="enroll-btn">Start Course</a>
                </div>
            </div>
            
            <div class="course-card">
                <div class="course-image">🏠</div>
                <div class="course-content">
                    <div class="course-level">Intermediate</div>
                    <h3 class="course-title">Debt Management</h3>
                    <p class="course-description">Strategies to eliminate debt, improve credit score, and achieve financial freedom.</p>
                    <div class="course-details">
                        <div class="course-detail">📚 6 Lessons</div>
                        <div class="course-detail">⏱️ 3 Hours</div>
                        <div class="course-detail">🎯 Intermediate</div>
                    </div>
                    <a href="learn.php?course=debt" class="enroll-btn">Start Course</a>
                </div>
            </div>
            
            <div class="course-card">
                <div class="course-image">🎯</div>
                <div class="course-content">
                    <div class="course-level">Beginner</div>
                    <h3 class="course-title">Goal Setting</h3>
                    <p class="course-description">Set and achieve your financial goals with proven strategies and tracking methods.</p>
                    <div class="course-details">
                        <div class="course-detail">📚 5 Lessons</div>
                        <div class="course-detail">⏱️ 2.5 Hours</div>
                        <div class="course-detail">🎯 Beginner</div>
                    </div>
                    <a href="learn.php?course=goals" class="enroll-btn">Start Course</a>
                </div>
            </div>
        </div>
    </div>
    
    <?php require_once '../includes/footer.php'; ?>
</body>
</html>