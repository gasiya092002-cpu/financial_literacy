<?php

class Topic {
    private $db;
    private $table = 'topics';
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY id ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function findById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (title, description, content) VALUES (:title, :description, :content)";
        $stmt = $this->db->prepare($query);
        
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':content', $data['content']);
        
        return $stmt->execute();
    }
    
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " SET title = :title, description = :description, content = :content WHERE id = :id";
        $stmt = $this->db->prepare($query);
        
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':content', $data['content']);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }
    
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }
    
    public function getUserProgress($userId, $topicId) {
        $query = "SELECT * FROM user_progress WHERE user_id = :user_id AND topic_id = :topic_id LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':topic_id', $topicId);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function updateProgress($userId, $topicId, $completed, $score = null) {
        $existing = $this->getUserProgress($userId, $topicId);
        
        if($existing) {
            $query = "UPDATE user_progress SET completed = :completed, quiz_score = :score, completed_at = NOW() WHERE user_id = :user_id AND topic_id = :topic_id";
        } else {
            $query = "INSERT INTO user_progress (user_id, topic_id, completed, quiz_score, completed_at) VALUES (:user_id, :topic_id, :completed, :score, NOW())";
        }
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':topic_id', $topicId);
        $stmt->bindParam(':completed', $completed);
        $stmt->bindParam(':score', $score);
        
        return $stmt->execute();
    }
}
?>