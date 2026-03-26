<?php
session_start();
require_once '../includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learn - Financial Literacy</title>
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
        
        .topics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            padding: 60px 0;
        }
        
        .topic-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            cursor: pointer;
        }
        
        .topic-card:hover {
            transform: translateY(-5px);
        }
        
        .topic-image {
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 64px;
        }
        
        .topic-content {
            padding: 25px;
        }
        
        .topic-content h3 {
            color: #333;
            margin-bottom: 10px;
            font-size: 24px;
        }
        
        .topic-content p {
            color: #666;
            margin-bottom: 15px;
            line-height: 1.6;
        }
        
        .read-more {
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            margin-top: 10px;
        }
        
        .read-more:hover {
            color: #764ba2;
        }
        
        .progress-bar {
            width: 100%;
            height: 8px;
            background: #e0e0e0;
            border-radius: 4px;
            overflow: hidden;
            margin: 15px 0;
        }
        
        .progress-fill {
            height: 100%;
            background: #4caf50;
            width: 0%;
            transition: width 0.3s;
        }
        
        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 32px;
            }
            .topics-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="page-header">
        <div class="container">
            <h1>📖 Learn Financial Literacy</h1>
            <p>Master the essential skills for financial success</p>
        </div>
    </div>
    
    <div class="container">
        <div class="topics-grid">
            <?php
            $topics = [
                ['icon' => '💰', 'title' => 'Budgeting Basics', 'desc' => 'Learn how to create and maintain a budget that works for you.', 'progress' => 0],
                ['icon' => '🏦', 'title' => 'Saving Strategies', 'desc' => 'Discover effective ways to save money and build an emergency fund.', 'progress' => 0],
                ['icon' => '📈', 'title' => 'Investing 101', 'desc' => 'Understand the basics of investing and grow your wealth.', 'progress' => 0],
                ['icon' => '💳', 'title' => 'Credit Management', 'desc' => 'Learn how to build and maintain good credit.', 'progress' => 0],
                ['icon' => '🏠', 'title' => 'Debt Management', 'desc' => 'Strategies to pay off debt and stay debt-free.', 'progress' => 0],
                ['icon' => '🎯', 'title' => 'Goal Setting', 'desc' => 'Set and achieve your financial goals effectively.', 'progress' => 0]
            ];
            
            foreach($topics as $topic) {
                echo '<div class="topic-card">';
                echo '<div class="topic-image">' . $topic['icon'] . '</div>';
                echo '<div class="topic-content">';
                echo '<h3>' . $topic['title'] . '</h3>';
                echo '<p>' . $topic['desc'] . '</p>';
                echo '<div class="progress-bar">';
                echo '<div class="progress-fill" style="width: ' . $topic['progress'] . '%"></div>';
                echo '</div>';
                echo '<a href="topic.php?topic=' . urlencode($topic['title']) . '" class="read-more">Start Learning →</a>';
                echo '</div>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
    
    <?php require_once '../includes/footer.php'; ?>
</body>
</html>