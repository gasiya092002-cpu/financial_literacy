<?php

class Expense {
    private $db;
    private $table = 'expenses';
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    public function addExpense($userId, $amount, $category, $description, $date) {
        $query = "INSERT INTO " . $this->table . " 
                  (user_id, amount, category, description, date) 
                  VALUES (:user_id, :amount, :category, :description, :date)";
        $stmt = $this->db->prepare($query);
        
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':date', $date);
        
        return $stmt->execute();
    }
    
    public function getUserExpenses($userId, $startDate = null, $endDate = null) {
        $query = "SELECT * FROM " . $this->table . " WHERE user_id = :user_id";
        $params = [':user_id' => $userId];
        
        if($startDate && $endDate) {
            $query .= " AND date BETWEEN :start_date AND :end_date";
            $params[':start_date'] = $startDate;
            $params[':end_date'] = $endDate;
        }
        
        $query .= " ORDER BY date DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getExpenseSummary($userId, $month = null, $year = null) {
        $query = "SELECT 
                    category,
                    SUM(amount) as total,
                    COUNT(*) as count,
                    AVG(amount) as average
                  FROM " . $this->table . " 
                  WHERE user_id = :user_id";
        $params = [':user_id' => $userId];
        
        if($month && $year) {
            $query .= " AND MONTH(date) = :month AND YEAR(date) = :year";
            $params[':month'] = $month;
            $params[':year'] = $year;
        }
        
        $query .= " GROUP BY category ORDER BY total DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getTotalExpenses($userId, $startDate = null, $endDate = null) {
        $query = "SELECT SUM(amount) as total FROM " . $this->table . " WHERE user_id = :user_id";
        $params = [':user_id' => $userId];
        
        if($startDate && $endDate) {
            $query .= " AND date BETWEEN :start_date AND :end_date";
            $params[':start_date'] = $startDate;
            $params[':end_date'] = $endDate;
        }
        
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result['total'] ?? 0;
    }
    
    public function deleteExpense($id, $userId) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id AND user_id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':user_id', $userId);
        
        return $stmt->execute();
    }
    
    public function updateExpense($id, $userId, $data) {
        $fields = [];
        $params = [':id' => $id, ':user_id' => $userId];
        
        if(isset($data['amount'])) {
            $fields[] = "amount = :amount";
            $params[':amount'] = $data['amount'];
        }
        
        if(isset($data['category'])) {
            $fields[] = "category = :category";
            $params[':category'] = $data['category'];
        }
        
        if(isset($data['description'])) {
            $fields[] = "description = :description";
            $params[':description'] = $data['description'];
        }
        
        if(isset($data['date'])) {
            $fields[] = "date = :date";
            $params[':date'] = $data['date'];
        }
        
        if(empty($fields)) {
            return false;
        }
        
        $query = "UPDATE " . $this->table . " SET " . implode(', ', $fields) . " WHERE id = :id AND user_id = :user_id";
        $stmt = $this->db->prepare($query);
        
        return $stmt->execute($params);
    }
    
    public function getCategories() {
        return [
            'Housing' => ['Rent', 'Mortgage', 'Utilities', 'Maintenance'],
            'Transportation' => ['Car Payment', 'Gas', 'Insurance', 'Maintenance'],
            'Food' => ['Groceries', 'Dining Out', 'Coffee'],
            'Utilities' => ['Electricity', 'Water', 'Internet', 'Phone'],
            'Healthcare' => ['Insurance', 'Medications', 'Doctor Visits'],
            'Entertainment' => ['Movies', 'Games', 'Hobbies'],
            'Shopping' => ['Clothing', 'Electronics', 'Gifts'],
            'Education' => ['Tuition', 'Books', 'Courses'],
            'Savings' => ['Emergency Fund', 'Retirement', 'Investments'],
            'Other' => ['Miscellaneous']
        ];
    }
}
?>