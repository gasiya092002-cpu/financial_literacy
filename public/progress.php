<?php
session_start();
require_once '../includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Progress - Financial Literacy</title>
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
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .progress-overview {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin: 40px 0;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            text-align: center;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .progress-chart {
            margin: 30px 0;
        }
        
        .topic-progress {
            margin: 20px 0;
        }
        
        .topic-name {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        
        .progress-bar-container {
            width: 100%;
            height: 10px;
            background: #e0e0e0;
            border-radius: 5px;
            overflow: hidden;
        }
        
        .progress-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            width: 0%;
            transition: width 0.5s;
        }
        
        .milestone {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            border-left: 4px solid #667eea;
        }
        
        .milestone.completed {
            border-left-color: #4caf50;
            background: #e8f5e9;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 20px;
        }
        
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="page-header">
        <div class="container">
            <h1>📊 Your Learning Progress</h1>
            <p>Track your journey to financial literacy</p>
        </div>
    </div>
    
    <div class="container">
        <div class="progress-overview">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number" id="completedTopics">0</div>
                    <div>Topics Completed</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" id="totalQuizzes">0</div>
                    <div>Quizzes Passed</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" id="overallProgress">0%</div>
                    <div>Overall Progress</div>
                </div>
            </div>
            
            <div class="progress-chart">
                <h3 style="margin-bottom: 20px;">Topic Progress</h3>
                <div id="topicProgressList"></div>
            </div>
            
            <div class="milestones">
                <h3 style="margin-bottom: 20px;">🏆 Achievements & Milestones</h3>
                <div id="milestonesList"></div>
            </div>
            
            <a href="learn.php" class="btn">Continue Learning →</a>
        </div>
    </div>
    
    <script>
        // Simulated progress data
        const topics = [
            'Budgeting Basics',
            'Saving Strategies',
            'Investing 101',
            'Credit Management',
            'Debt Management',
            'Goal Setting'
        ];
        
        // Get progress from localStorage or initialize
        let progress = JSON.parse(localStorage.getItem('financialProgress')) || {
            completedTopics: [],
            quizScores: {},
            milestones: []
        };
        
        function updateProgress() {
            const completedCount = progress.completedTopics.length;
            const overallPercent = (completedCount / topics.length) * 100;
            
            document.getElementById('completedTopics').textContent = completedCount;
            document.getElementById('totalQuizzes').textContent = Object.keys(progress.quizScores).length;
            document.getElementById('overallProgress').textContent = Math.round(overallPercent) + '%';
            
            // Update topic progress list
            const topicList = document.getElementById('topicProgressList');
            topicList.innerHTML = '';
            
            topics.forEach(topic => {
                const isCompleted = progress.completedTopics.includes(topic);
                const percentage = isCompleted ? 100 : 0;
                
                const topicDiv = document.createElement('div');
                topicDiv.className = 'topic-progress';
                topicDiv.innerHTML = `
                    <div class="topic-name">
                        <span>${topic}</span>
                        <span>${percentage}%</span>
                    </div>
                    <div class="progress-bar-container">
                        <div class="progress-bar-fill" style="width: ${percentage}%"></div>
                    </div>
                `;
                topicList.appendChild(topicDiv);
            });
            
            // Update milestones
            const milestonesList = document.getElementById('milestonesList');
            milestonesList.innerHTML = '';
            
            const milestones = [
                { name: 'First Steps', description: 'Complete your first topic', requirement: 1 },
                { name: 'Budget Master', description: 'Complete Budgeting Basics', requirement: 'Budgeting Basics' },
                { name: 'Saving Star', description: 'Complete Saving Strategies', requirement: 'Saving Strategies' },
                { name: 'Halfway Hero', description: 'Complete 3 topics', requirement: 3 },
                { name: 'Financial Expert', description: 'Complete all topics', requirement: topics.length }
            ];
            
            milestones.forEach(milestone => {
                let completed = false;
                
                if(milestone.name === 'First Steps') {
                    completed = progress.completedTopics.length >= milestone.requirement;
                } else if(milestone.name === 'Halfway Hero') {
                    completed = progress.completedTopics.length >= milestone.requirement;
                } else if(milestone.name === 'Financial Expert') {
                    completed = progress.completedTopics.length >= milestone.requirement;
                } else {
                    completed = progress.completedTopics.includes(milestone.requirement);
                }
                
                const milestoneDiv = document.createElement('div');
                milestoneDiv.className = 'milestone' + (completed ? ' completed' : '');
                milestoneDiv.innerHTML = `
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <strong>${milestone.name}</strong><br>
                            <small>${milestone.description}</small>
                        </div>
                        <div>${completed ? '✓' : '🔒'}</div>
                    </div>
                `;
                milestonesList.appendChild(milestoneDiv);
            });
        }
        
        // Simulate marking a topic as completed (for demo purposes)
        function markTopicComplete(topic) {
            if(!progress.completedTopics.includes(topic)) {
                progress.completedTopics.push(topic);
                localStorage.setItem('financialProgress', JSON.stringify(progress));
                updateProgress();
                alert(`🎉 Congratulations! You've completed "${topic}"!`);
            }
        }
        
        // Add some demo data to show progress
        if(progress.completedTopics.length === 0) {
            // This is just for demo - remove in production
            setTimeout(() => {
                if(confirm('Want to see how progress tracking works? Add some demo progress?')) {
                    progress.completedTopics = ['Budgeting Basics'];
                    progress.quizScores = {'Budgeting Basics': 100};
                    localStorage.setItem('financialProgress', JSON.stringify(progress));
                    updateProgress();
                }
            }, 500);
        }
        
        updateProgress();
    </script>
    
    <?php require_once '../includes/footer.php'; ?>
</body>
</html>