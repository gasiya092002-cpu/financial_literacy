<?php
session_start();

class ToolController {
    
    public function calculateBudget() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $income = floatval($_POST['income']);
            $expenses = floatval($_POST['expenses']);
            $remaining = $income - $expenses;
            
            $result = [
                'success' => true,
                'remaining' => $remaining,
                'isPositive' => $remaining >= 0,
                'message' => $remaining >= 0 ? 
                    "You have \$$remaining left for savings!" : 
                    "You're overspending by \$" . abs($remaining)
            ];
            
            header('Content-Type: application/json');
            echo json_encode($result);
            exit();
        }
    }
    
    public function calculateLoan() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $principal = floatval($_POST['principal']);
            $rate = floatval($_POST['rate'] ) / 100 / 12;
            $months = intval($_POST['months']);
            
            $monthlyPayment = $principal * $rate * pow(1 + $rate, $months) / (pow(1 + $rate, $months) - 1);
            $totalPayment = $monthlyPayment * $months;
            $totalInterest = $totalPayment - $principal;
            
            $result = [
                'success' => true,
                'monthlyPayment' => $monthlyPayment,
                'totalPayment' => $totalPayment,
                'totalInterest' => $totalInterest
            ];
            
            header('Content-Type: application/json');
            echo json_encode($result);
            exit();
        }
    }
    
    public function calculateSavings() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $target = floatval($_POST['target']);
            $monthly = floatval($_POST['monthly']);
            
            $months = ceil($target / $monthly);
            $years = floor($months / 12);
            $remainingMonths = $months % 12;
            
            $result = [
                'success' => true,
                'months' => $months,
                'years' => $years,
                'remainingMonths' => $remainingMonths,
                'message' => "You'll reach your goal in " . 
                    ($years > 0 ? "$years years" : "") . 
                    ($remainingMonths > 0 ? " $remainingMonths months" : "")
            ];
            
            header('Content-Type: application/json');
            echo json_encode($result);
            exit();
        }
    }
}

// Route handling
$controller = new ToolController();

if(isset($_POST['tool'])) {
    switch($_POST['tool']) {
        case 'budget':
            $controller->calculateBudget();
            break;
        case 'loan':
            $controller->calculateLoan();
            break;
        case 'savings':
            $controller->calculateSavings();
            break;
    }
}
?>