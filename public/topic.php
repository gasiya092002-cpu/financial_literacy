<?php
session_start();
require_once '../includes/header.php';

$topic = isset($_GET['topic']) ? $_GET['topic'] : 'Budgeting Basics';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($topic); ?> - Financial Literacy</title>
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
        
        .topic-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
            text-align: center;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .topic-content {
            background: white;
            padding: 40px;
            border-radius: 15px;
            margin: 40px 0;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .topic-content h2 {
            color: #667eea;
            margin: 25px 0 15px;
        }
        
        .topic-content h3 {
            color: #764ba2;
            margin: 20px 0 10px;
        }
        
        .topic-content p {
            line-height: 1.8;
            margin-bottom: 15px;
            color: #555;
        }
        
        .topic-content ul, .topic-content ol {
            margin: 15px 0 15px 30px;
        }
        
        .topic-content li {
            margin: 10px 0;
            line-height: 1.6;
        }
        
        .quiz-section {
            background: #f0f4ff;
            padding: 30px;
            border-radius: 15px;
            margin: 30px 0;
        }
        
        .quiz-question {
            margin: 20px 0;
            padding: 15px;
            background: white;
            border-radius: 10px;
        }
        
        .quiz-question p {
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .quiz-option {
            margin: 10px 0;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .quiz-option:hover {
            background: #e9ecef;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 20px;
        }
        
        .btn:hover {
            background: #764ba2;
        }
        
        .navigation {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        
        .nav-btn {
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        
        @media (max-width: 768px) {
            .topic-content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="topic-header">
        <div class="container">
            <h1><?php echo htmlspecialchars($topic); ?></h1>
            <p>Learn at your own pace and test your knowledge</p>
        </div>
    </div>
    
    <div class="container">
        <div class="topic-content">
            <?php
            if($topic == 'Budgeting Basics') {
                echo '<h2>What is Budgeting?</h2>';
                echo '<p>Budgeting is the process of creating a plan to spend your money. This spending plan is called a budget. Creating this spending plan allows you to determine in advance whether you will have enough money to do the things you need to do or would like to do.</p>';
                
                echo '<h2>Why is Budgeting Important?</h2>';
                echo '<ul>';
                echo '<li>Helps you control your spending</li>';
                echo '<li>Helps you save for goals</li>';
                echo '<li>Prevents debt accumulation</li>';
                echo '<li>Reduces financial stress</li>';
                echo '<li>Helps you prepare for emergencies</li>';
                echo '</ul>';
                
                echo '<h2>The 50/30/20 Rule</h2>';
                echo '<p>A popular budgeting method that divides your after-tax income into three categories:</p>';
                echo '<ul>';
                echo '<li><strong>50% for Needs:</strong> Rent, utilities, groceries, transportation</li>';
                echo '<li><strong>30% for Wants:</strong> Dining out, entertainment, hobbies</li>';
                echo '<li><strong>20% for Savings:</strong> Emergency fund, retirement, investments</li>';
                echo '</ul>';
                
                echo '<h2>Steps to Create a Budget</h2>';
                echo '<ol>';
                echo '<li>Calculate your monthly income</li>';
                echo '<li>Track your expenses for a month</li>';
                echo '<li>Set realistic financial goals</li>';
                echo '<li>Create your budget plan</li>';
                echo '<li>Monitor and adjust regularly</li>';
                echo '</ol>';
            } elseif($topic == 'Saving Strategies') {
                echo '<h2>Why Save Money?</h2>';
                echo '<p>Saving money provides financial security and freedom. It helps you achieve your goals and handle unexpected expenses.</p>';
                
                echo '<h2>Types of Savings Goals</h2>';
                echo '<ul>';
                echo '<li><strong>Emergency Fund:</strong> 3-6 months of expenses</li>';
                echo '<li><strong>Short-term Goals:</strong> Vacation, new phone, holiday gifts</li>';
                echo '<li><strong>Long-term Goals:</strong> House down payment, retirement, children\'s education</li>';
                echo '</ul>';
                
                echo '<h2>Smart Saving Strategies</h2>';
                echo '<ul>';
                echo '<li>Pay yourself first - automate savings</li>';
                echo '<li>Use high-yield savings accounts</li>';
                echo '<li>Cut unnecessary subscriptions</li>';
                echo '<li>Cook at home instead of eating out</li>';
                echo '<li>Use cashback apps and rewards programs</li>';
                echo '</ul>';
            } else {
                echo '<h2>Coming Soon!</h2>';
                echo '<p>This topic is being prepared. Check back soon for comprehensive content!</p>';
            }
            ?>
            
            <div class="quiz-section">
                <h3>📝 Test Your Knowledge</h3>
                <div class="quiz-question">
                    <p>1. What is the recommended percentage for savings in the 50/30/20 rule?</p>
                    <div class="quiz-option" onclick="checkAnswer(this, '20%')">A) 10%</div>
                    <div class="quiz-option" onclick="checkAnswer(this, '20%')">B) 20%</div>
                    <div class="quiz-option" onclick="checkAnswer(this, '20%')">C) 30%</div>
                    <div class="quiz-option" onclick="checkAnswer(this, '20%')">D) 40%</div>
                </div>
                
                <div class="quiz-question">
                    <p>2. How many months of expenses should an emergency fund typically cover?</p>
                    <div class="quiz-option" onclick="checkAnswer(this, '3-6 months')">A) 1-2 months</div>
                    <div class="quiz-option" onclick="checkAnswer(this, '3-6 months')">B) 3-6 months</div>
                    <div class="quiz-option" onclick="checkAnswer(this, '3-6 months')">C) 6-12 months</div>
                    <div class="quiz-option" onclick="checkAnswer(this, '3-6 months')">D) 12+ months</div>
                </div>
                
                <button class="btn" onclick="submitQuiz()">Submit Answers</button>
                <div id="quiz-result" style="margin-top: 20px; font-weight: bold;"></div>
            </div>
            
            <div class="navigation">
                <a href="learn.php" class="nav-btn">← Back to Topics</a>
                <a href="progress.php" class="nav-btn">Track Progress →</a>
            </div>
        </div>
    </div>
    
    <script>
        let selectedAnswers = {};
        
        function checkAnswer(element, correctAnswer) {
            const parent = element.parentElement;
            const options = parent.querySelectorAll('.quiz-option');
            options.forEach(opt => {
                opt.style.background = '#f8f9fa';
            });
            element.style.background = '#e3f2fd';
            selectedAnswers[parent.querySelector('p').innerText] = correctAnswer;
        }
        
        function submitQuiz() {
            let score = 0;
            let total = 2;
            
            if(selectedAnswers['1. What is the recommended percentage for savings in the 50/30/20 rule?'] === '20%') score++;
            if(selectedAnswers['2. How many months of expenses should an emergency fund typically cover?'] === '3-6 months') score++;
            
            const result = document.getElementById('quiz-result');
            result.innerHTML = `You scored ${score} out of ${total}! ${score === total ? '🎉 Perfect! Great job!' : '📚 Keep learning and try again!'}`;
            result.style.color = score === total ? '#4caf50' : '#ff9800';
        }
    </script>
    
    <?php require_once '../includes/footer.php'; ?>
</body>
</html>