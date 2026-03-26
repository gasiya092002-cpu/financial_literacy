<?php

class Progress {
    private $db;
    private $table = 'user_progress';
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    public function getUserProgress($userId) {
        $query = "SELECT p.*, t.title FROM " . $this->table . " p 
                  JOIN topics t ON p.topic_id = t.id 
                  WHERE p.user_id = :user_id 
                  ORDER BY p.completed_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getOverallProgress($userId) {
        $query = "SELECT 
                    COUNT(*) as total_topics,
                    SUM(CASE WHEN completed = 1 THEN 1 ELSE 0 END) as completed_topics,
                    AVG(quiz_score) as avg_score
                  FROM " . $this->table . " 
                  WHERE user_id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return [
            'total_topics' => $result['total_topics'] ?? 0,
            'completed_topics' => $result['completed_topics'] ?? 0,
            'avg_score' => round($result['avg_score'] ?? 0, 2),
            'completion_percentage' => $result['total_topics'] > 0 ? 
                round(($result['completed_topics'] / $result['total_topics']) * 100, 2) : 0
        ];
    }
    
    public function getAchievements($userId) {
        $progress = $this->getOverallProgress($userId);
        $achievements = [];
        
        // First topic completed
        if($progress['completed_topics'] >= 1) {
            $achievements[] = [
                'name' => 'First Steps',
                'description' => 'Completed your first topic',
                'icon' => '🎯',
                'earned' => true
            ];
        }
        
        // Budget Master
        $query = "SELECT COUNT(*) as count FROM " . $this->table . " 
                  WHERE user_id = :user_id AND topic_id = 1 AND completed = 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($result['count'] > 0) {
            $achievements[] = [
                'name' => 'Budget Master',
                'description' => 'Completed Budgeting Basics',
                'icon' => '💰',
                'earned' => true
            ];
        }
        
        // Halfway Hero
        if($progress['completed_topics'] >= 3) {
            $achievements[] = [
                'name' => 'Halfway Hero',
                'description' => 'Completed 3 topics',
                'icon' => '⭐',
                'earned' => true
            ];
        }
        
        // Financial Expert
        if($progress['completed_topics'] >= 6) {
            $achievements[] = [
                'name' => 'Financial Expert',
                'description' => 'Completed all topics',
                'icon' => '🏆',
                'earned' => true
            ];
        }
        
        // Perfect Score
        if($progress['avg_score'] >= 90) {
            $achievements[] = [
                'name' => 'Perfect Score',
                'description' => 'Scored 90% or higher on quizzes',
                'icon' => '📚',
                'earned' => true
            ];
        }
        
        return $achievements;
    }
    
    public function saveQuizResult($userId, $topicId, $score, $totalQuestions) {
        $percentage = ($score / $totalQuestions) * 100;
        
        $query = "INSERT INTO " . $this->table . " 
                  (user_id, topic_id, quiz_score, completed_at) 
                  VALUES (:user_id, :topic_id, :score, NOW()) 
                  ON DUPLICATE KEY UPDATE 
                  quiz_score = :score, completed_at = NOW()";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':topic_id', $topicId);
        $stmt->bindParam(':score', $percentage);
        
        return $stmt->execute();
    }
    
    public function markTopicComplete($userId, $topicId) {
        $query = "INSERT INTO " . $this->table . " 
                  (user_id, topic_id, completed, completed_at) 
                  VALUES (:user_id, :topic_id, 1, NOW()) 
                  ON DUPLICATE KEY UPDATE 
                  completed = 1, completed_at = NOW()";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':topic_id', $topicId);
        
        return $stmt->execute();
    }
}
?>