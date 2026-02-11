<?php
// includes/quiz.php
require_once __DIR__ . '/../config/database.php';

class Quiz {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        
        if ($this->conn === null) {
            throw new Exception("Database connection failed. Please run setup.");
        }
    }

    // ========== QUIZ METHODS ==========
    public function getAllQuizzes() {
        try {
            $query = "SELECT q.*, COUNT(qn.id) as question_count 
                      FROM quizzes q 
                      LEFT JOIN questions qn ON q.id = qn.quiz_id 
                      GROUP BY q.id 
                      ORDER BY q.created_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            error_log("Quiz Error: " . $e->getMessage());
            return [];
        }
    }

    public function getQuizById($quiz_id) {
        try {
            $query = "SELECT * FROM quizzes WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $quiz_id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            error_log("Quiz Error: " . $e->getMessage());
            return null;
        }
    }

    public function getQuizQuestions($quiz_id) {
        try {
            $query = "SELECT * FROM questions WHERE quiz_id = :quiz_id ORDER BY id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':quiz_id', $quiz_id);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            error_log("Quiz Error: " . $e->getMessage());
            return [];
        }
    }

    public function createQuiz($title, $description, $category, $admin_id, $questions) {
        try {
            $this->conn->beginTransaction();
            
            // Insert quiz
            $query = "INSERT INTO quizzes (title, description, category, created_by) 
                      VALUES (:title, :description, :category, :admin_id)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':category', $category);
            $stmt->bindParam(':admin_id', $admin_id);
            $stmt->execute();
            
            $quiz_id = $this->conn->lastInsertId();
            
            // Insert questions
            foreach($questions as $question) {
                $query = "INSERT INTO questions (quiz_id, question_text, option1, option2, option3, option4, correct_answer)
                          VALUES (:quiz_id, :question_text, :option1, :option2, :option3, :option4, :correct_answer)";
                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(':quiz_id', $quiz_id);
                $stmt->bindParam(':question_text', $question['text']);
                $stmt->bindParam(':option1', $question['option1']);
                $stmt->bindParam(':option2', $question['option2']);
                $stmt->bindParam(':option3', $question['option3']);
                $stmt->bindParam(':option4', $question['option4']);
                $stmt->bindParam(':correct_answer', $question['correct_answer']);
                $stmt->execute();
            }
            
            $this->conn->commit();
            return $quiz_id;
        } catch(PDOException $e) {
            $this->conn->rollBack();
            error_log("Quiz Creation Error: " . $e->getMessage());
            return false;
        }
    }

    public function updateQuiz($quiz_id, $title, $description, $category) {
        try {
            $query = "UPDATE quizzes SET title = :title, description = :description, 
                      category = :category, updated_at = CURRENT_TIMESTAMP 
                      WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $quiz_id);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':category', $category);
            return $stmt->execute();
        } catch(PDOException $e) {
            error_log("Quiz Update Error: " . $e->getMessage());
            return false;
        }
    }

    public function deleteQuiz($quiz_id) {
        try {
            $query = "DELETE FROM quizzes WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $quiz_id);
            return $stmt->execute();
        } catch(PDOException $e) {
            error_log("Quiz Delete Error: " . $e->getMessage());
            return false;
        }
    }

    // ========== RESULT METHODS ==========
    public function saveResult($user_id, $quiz_id, $score, $total_questions, $correct_answers) {
        try {
            $query = "INSERT INTO results (user_id, quiz_id, score, total_questions, correct_answers) 
                      VALUES (:user_id, :quiz_id, :score, :total_questions, :correct_answers)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':quiz_id', $quiz_id);
            $stmt->bindParam(':score', $score);
            $stmt->bindParam(':total_questions', $total_questions);
            $stmt->bindParam(':correct_answers', $correct_answers);
            return $stmt->execute();
        } catch(PDOException $e) {
            error_log("Save Result Error: " . $e->getMessage());
            return false;
        }
    }

    public function getUserResults($user_id) {
        try {
            $query = "SELECT r.*, q.title as quiz_title 
                      FROM results r 
                      JOIN quizzes q ON r.quiz_id = q.id 
                      WHERE r.user_id = :user_id 
                      ORDER BY r.taken_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            error_log("Get Results Error: " . $e->getMessage());
            return [];
        }
    }

    public function getUserStats($user_id) {
        try {
            $query = "SELECT 
                        COUNT(*) as total_quizzes,
                        AVG(score) as average_score,
                        MAX(score) as best_score,
                        SUM(correct_answers) as total_correct,
                        SUM(total_questions) as total_questions
                      FROM results 
                      WHERE user_id = :user_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            error_log("Stats Error: " . $e->getMessage());
            return ['total_quizzes' => 0, 'average_score' => 0, 'best_score' => 0];
        }
    }

    public function getQuizStats($quiz_id) {
        try {
            $query = "SELECT 
                        COUNT(*) as total_attempts,
                        AVG(score) as average_score,
                        MAX(score) as highest_score,
                        MIN(score) as lowest_score
                      FROM results 
                      WHERE quiz_id = :quiz_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':quiz_id', $quiz_id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            error_log("Quiz Stats Error: " . $e->getMessage());
            return ['total_attempts' => 0, 'average_score' => 0];
        }
    }

    // ========== ADMIN METHODS ==========
    public function getAllUsers() {
        try {
            $query = "SELECT id, fullname, email, username, role, created_at FROM users ORDER BY created_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            error_log("Get Users Error: " . $e->getMessage());
            return [];
        }
    }

    public function getAllResults() {
        try {
            $query = "SELECT r.*, u.username, u.fullname as user_name, q.title as quiz_title 
                      FROM results r 
                      JOIN users u ON r.user_id = u.id 
                      JOIN quizzes q ON r.quiz_id = q.id 
                      ORDER BY r.taken_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            error_log("Get All Results Error: " . $e->getMessage());
            return [];
        }
    }

    public function getSystemStats() {
        try {
            $stats = [];
            
            // Total users
            $query = "SELECT COUNT(*) as count FROM users";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $stats['total_users'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            // Total quizzes
            $query = "SELECT COUNT(*) as count FROM quizzes";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $stats['total_quizzes'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            // Total questions
            $query = "SELECT COUNT(*) as count FROM questions";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $stats['total_questions'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            // Total results
            $query = "SELECT COUNT(*) as count FROM results";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $stats['total_results'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            // Average score
            $query = "SELECT AVG(score) as avg_score FROM results";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $stats['average_score'] = round($stmt->fetch(PDO::FETCH_ASSOC)['avg_score'] ?? 0, 2);
            
            return $stats;
        } catch(PDOException $e) {
            error_log("System Stats Error: " . $e->getMessage());
            return ['total_users' => 0, 'total_quizzes' => 0, 'total_questions' => 0];
        }
    }
}
?>