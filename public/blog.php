<?php
session_start();
require_once '../includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Blog - Financial Literacy</title>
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
        
        .blog-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 40px;
            margin: 40px 0;
        }
        
        .main-content {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .blog-post {
            border-bottom: 1px solid #e0e0e0;
            padding: 30px 0;
        }
        
        .blog-post:last-child {
            border-bottom: none;
        }
        
        .post-category {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 15px;
        }
        
        .post-title {
            font-size: 28px;
            margin-bottom: 15px;
            color: #333;
        }
        
        .post-meta {
            color: #888;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .post-excerpt {
            line-height: 1.8;
            color: #555;
            margin-bottom: 20px;
        }
        
        .read-more {
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
        }
        
        .sidebar {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .sidebar-section {
            margin-bottom: 40px;
        }
        
        .sidebar-section h3 {
            color: #667eea;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .category-list {
            list-style: none;
        }
        
        .category-list li {
            margin-bottom: 10px;
        }
        
        .category-list a {
            color: #555;
            text-decoration: none;
        }
        
        .popular-post {
            margin-bottom: 15px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .newsletter {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        
        .newsletter input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: none;
            border-radius: 5px;
        }
        
        .newsletter button {
            background: white;
            color: #667eea;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        
        @media (max-width: 768px) {
            .blog-grid {
                grid-template-columns: 1fr;
            }
            .post-title {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="page-header">
        <div class="container">
            <h1>Financial Blog</h1>
            <p>Insights, tips, and strategies for financial success</p>
        </div>
    </div>
    
    <div class="container">
        <div class="blog-grid">
            <div class="main-content">
                <div class="blog-post">
                    <div class="post-category">Budgeting</div>
                    <h2 class="post-title">10 Simple Ways to Save Money Every Month</h2>
                    <div class="post-meta">By Sarah Johnson • January 15, 2026 • 5 min read</div>
                    <div class="post-excerpt">
                        Discover practical tips to cut expenses without sacrificing quality of life. From automating savings to negotiating bills, these strategies can help you save hundreds each month.
                    </div>
                    <a href="#" class="read-more">Read More →</a>
                </div>
                
                <div class="blog-post">
                    <div class="post-category">Investing</div>
                    <h2 class="post-title">Beginner's Guide to Stock Market Investing</h2>
                    <div class="post-meta">By Michael Chen • January 10, 2026 • 8 min read</div>
                    <div class="post-excerpt">
                        Learn the fundamentals of stock market investing, including how to start, risk management, and building a diversified portfolio for long-term growth.
                    </div>
                    <a href="#" class="read-more">Read More →</a>
                </div>
                
                <div class="blog-post">
                    <div class="post-category">Debt Management</div>
                    <h2 class="post-title">How to Pay Off Credit Card Debt Fast</h2>
                    <div class="post-meta">By Emily Rodriguez • January 5, 2026 • 6 min read</div>
                    <div class="post-excerpt">
                        Effective strategies to eliminate credit card debt, including the snowball and avalanche methods, balance transfers, and negotiation techniques.
                    </div>
                    <a href="#" class="read-more">Read More →</a>
                </div>
            </div>
            
            <div class="sidebar">
                <div class="sidebar-section">
                    <h3>Categories</h3>
                    <ul class="category-list">
                        <li><a href="#">Budgeting (12)</a></li>
                        <li><a href="#">Saving (8)</a></li>
                        <li><a href="#">Investing (15)</a></li>
                        <li><a href="#">Debt Management (6)</a></li>
                        <li><a href="#">Retirement (9)</a></li>
                    </ul>
                </div>
                
                <div class="sidebar-section">
                    <h3>Popular Posts</h3>
                    <div class="popular-post">
                        <a href="#" style="text-decoration: none; color: #333;">Emergency Fund: Why You Need One</a>
                    </div>
                    <div class="popular-post">
                        <a href="#" style="text-decoration: none; color: #333;">Understanding Credit Scores</a>
                    </div>
                    <div class="popular-post">
                        <a href="#" style="text-decoration: none; color: #333;">Retirement Planning in Your 20s</a>
                    </div>
                </div>
                
                <div class="sidebar-section">
                    <div class="newsletter">
                        <h3 style="color: white;">Newsletter</h3>
                        <p>Get weekly financial tips!</p>
                        <form onsubmit="subscribeNewsletter(event)">
                            <input type="email" placeholder="Your email" id="newsletterEmail" required>
                            <button type="submit">Subscribe</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function subscribeNewsletter(event) {
            event.preventDefault();
            const email = document.getElementById('newsletterEmail').value;
            alert(`Thank you for subscribing with ${email}! You'll receive our weekly newsletter.`);
            document.getElementById('newsletterEmail').value = '';
        }
    </script>
    
    <?php require_once '../includes/footer.php'; ?>
</body>
</html>