<?php

class CalculatorService {
    
    /**
     * Calculate compound interest
     */
    public function calculateCompoundInterest($principal, $rate, $time, $compoundFrequency = 12) {
        $rateDecimal = $rate / 100;
        $amount = $principal * pow(1 + ($rateDecimal / $compoundFrequency), $compoundFrequency * $time);
        $interest = $amount - $principal;
        
        return [
            'principal' => $principal,
            'rate' => $rate,
            'time' => $time,
            'amount' => $amount,
            'interest' => $interest
        ];
    }
    
    /**
     * Calculate loan payments
     */
    public function calculateLoanPayment($principal, $annualRate, $years) {
        $monthlyRate = $annualRate / 100 / 12;
        $months = $years * 12;
        
        $monthlyPayment = $principal * $monthlyRate * pow(1 + $monthlyRate, $months) / (pow(1 + $monthlyRate, $months) - 1);
        $totalPayment = $monthlyPayment * $months;
        $totalInterest = $totalPayment - $principal;
        
        return [
            'monthlyPayment' => $monthlyPayment,
            'totalPayment' => $totalPayment,
            'totalInterest' => $totalInterest,
            'months' => $months
        ];
    }
    
    /**
     * Calculate retirement savings
     */
    public function calculateRetirementSavings($currentAge, $retirementAge, $currentSavings, $monthlyContribution, $annualReturn) {
        $years = $retirementAge - $currentAge;
        $months = $years * 12;
        $monthlyRate = $annualReturn / 100 / 12;
        
        $futureValue = $currentSavings * pow(1 + $monthlyRate, $months);
        
        if($monthlyContribution > 0) {
            $futureValue += $monthlyContribution * ((pow(1 + $monthlyRate, $months) - 1) / $monthlyRate);
        }
        
        return [
            'futureValue' => $futureValue,
            'years' => $years,
            'monthlyContribution' => $monthlyContribution,
            'annualReturn' => $annualReturn
        ];
    }
    
    /**
     * Calculate emergency fund needed
     */
    public function calculateEmergencyFund($monthlyExpenses, $months = 6) {
        return [
            'emergencyFund' => $monthlyExpenses * $months,
            'months' => $months,
            'monthlyExpenses' => $monthlyExpenses
        ];
    }
    
    /**
     * Calculate debt payoff timeline
     */
    public function calculateDebtPayoff($debtAmount, $monthlyPayment, $interestRate) {
        $monthlyRate = $interestRate / 100 / 12;
        $months = 0;
        $balance = $debtAmount;
        
        while($balance > 0 && $months < 360) {
            $interest = $balance * $monthlyRate;
            $principalPayment = $monthlyPayment - $interest;
            if($principalPayment <= 0) {
                return ['error' => 'Monthly payment too low to cover interest'];
            }
            $balance -= $principalPayment;
            $months++;
        }
        
        return [
            'months' => $months,
            'years' => round($months / 12, 1),
            'totalPaid' => $monthlyPayment * $months,
            'totalInterest' => ($monthlyPayment * $months) - $debtAmount
        ];
    }
}
?>