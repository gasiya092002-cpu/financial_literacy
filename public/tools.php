<?php
session_start();
require_once '../includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Tools - Financial Literacy</title>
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
        
        .tools-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 30px;
            padding: 60px 0;
        }
        
        .tool-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .tool-card h2 {
            color: #667eea;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }
        
        input, select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        button {
            background: #667eea;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background 0.3s;
        }
        
        button:hover {
            background: #764ba2;
        }
        
        .result {
            margin-top: 20px;
            padding: 15px;
            background: #f0f4ff;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            text-align: center;
        }
        
        @media (max-width: 768px) {
            .tools-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="page-header">
        <div class="container">
            <h1>🛠️ Financial Tools</h1>
            <p>Calculate and plan your financial future</p>
        </div>
    </div>
    
    <div class="container">
        <div class="tools-grid">
            <!-- Budget Calculator -->
            <div class="tool-card">
                <h2>💰 Budget Calculator</h2>
                <form id="budgetForm" onsubmit="calculateBudget(event)">
                    <div class="form-group">
                        <label>Monthly Income ($)</label>
                        <input type="number" id="income" required placeholder="Enter your monthly income">
                    </div>
                    <div class="form-group">
                        <label>Monthly Expenses ($)</label>
                        <input type="number" id="expenses" required placeholder="Enter your monthly expenses">
                    </div>
                    <button type="submit">Calculate Budget</button>
                </form>
                <div id="budgetResult" class="result" style="display:none;"></div>
            </div>
            
            <!-- Savings Goal Calculator -->
            <div class="tool-card">
                <h2>🎯 Savings Goal Calculator</h2>
                <form id="savingsForm" onsubmit="calculateSavings(event)">
                    <div class="form-group">
                        <label>Target Amount ($)</label>
                        <input type="number" id="targetAmount" required placeholder="How much do you want to save?">
                    </div>
                    <div class="form-group">
                        <label>Monthly Contribution ($)</label>
                        <input type="number" id="monthlyContribution" required placeholder="How much can you save per month?">
                    </div>
                    <button type="submit">Calculate Time Needed</button>
                </form>
                <div id="savingsResult" class="result" style="display:none;"></div>
            </div>
            
            <!-- Loan Calculator -->
            <div class="tool-card">
                <h2>🏦 Loan Calculator</h2>
                <form id="loanForm" onsubmit="calculateLoan(event)">
                    <div class="form-group">
                        <label>Loan Amount ($)</label>
                        <input type="number" id="loanAmount" required placeholder="Loan amount">
                    </div>
                    <div class="form-group">
                        <label>Annual Interest Rate (%)</label>
                        <input type="number" id="interestRate" step="0.1" required placeholder="Interest rate">
                    </div>
                    <div class="form-group">
                        <label>Loan Term (years)</label>
                        <input type="number" id="loanTerm" required placeholder="Number of years">
                    </div>
                    <button type="submit">Calculate Monthly Payment</button>
                </form>
                <div id="loanResult" class="result" style="display:none;"></div>
            </div>
        </div>
    </div>
    
    <script>
        function calculateBudget(event) {
            event.preventDefault();
            const income = parseFloat(document.getElementById('income').value);
            const expenses = parseFloat(document.getElementById('expenses').value);
            
            if(isNaN(income) || isNaN(expenses)) return;
            
            const remaining = income - expenses;
            const resultDiv = document.getElementById('budgetResult');
            
            if(remaining >= 0) {
                resultDiv.innerHTML = `✅ You have $${remaining.toFixed(2)} left for savings and investments!`;
                resultDiv.style.background = '#d4edda';
                resultDiv.style.color = '#155724';
            } else {
                resultDiv.innerHTML = `⚠️ You are overspending by $${Math.abs(remaining).toFixed(2)}. Review your expenses!`;
                resultDiv.style.background = '#f8d7da';
                resultDiv.style.color = '#721c24';
            }
            resultDiv.style.display = 'block';
        }
        
        function calculateSavings(event) {
            event.preventDefault();
            const target = parseFloat(document.getElementById('targetAmount').value);
            const monthly = parseFloat(document.getElementById('monthlyContribution').value);
            
            if(isNaN(target) || isNaN(monthly) || monthly <= 0) return;
            
            const months = Math.ceil(target / monthly);
            const years = Math.floor(months / 12);
            const remainingMonths = months % 12;
            
            let timeString = '';
            if(years > 0) timeString += `${years} year${years > 1 ? 's' : ''}`;
            if(remainingMonths > 0) {
                if(years > 0) timeString += ' and ';
                timeString += `${remainingMonths} month${remainingMonths > 1 ? 's' : ''}`;
            }
            
            const resultDiv = document.getElementById('savingsResult');
            resultDiv.innerHTML = `🎯 You'll reach your goal in ${timeString}!`;
            resultDiv.style.display = 'block';
        }
        
        function calculateLoan(event) {
            event.preventDefault();
            const principal = parseFloat(document.getElementById('loanAmount').value);
            const rate = parseFloat(document.getElementById('interestRate').value) / 100 / 12;
            const months = parseFloat(document.getElementById('loanTerm').value) * 12;
            
            if(isNaN(principal) || isNaN(rate) || isNaN(months)) return;
            
            const monthlyPayment = principal * rate * Math.pow(1 + rate, months) / (Math.pow(1 + rate, months) - 1);
            const totalPayment = monthlyPayment * months;
            const totalInterest = totalPayment - principal;
            
            const resultDiv = document.getElementById('loanResult');
            resultDiv.innerHTML = `
                💵 Monthly Payment: $${monthlyPayment.toFixed(2)}<br>
                📊 Total Interest: $${totalInterest.toFixed(2)}<br>
                💰 Total Payment: $${totalPayment.toFixed(2)}
            `;
            resultDiv.style.display = 'block';
        }
    </script>
    
    <?php require_once '../includes/footer.php'; ?>
</body>
</html>