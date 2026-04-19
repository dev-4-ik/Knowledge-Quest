-- =====================================================
-- رحلة العلم - The Knowledge Quest
-- Database Schema for Educational Quiz Game
-- =====================================================

CREATE DATABASE IF NOT EXISTS knowledge_quest CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE knowledge_quest;

-- =====================================================
-- USERS TABLE
-- =====================================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    photo_profile VARCHAR(255) DEFAULT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- LEVELS TABLE
-- =====================================================
CREATE TABLE levels (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    difficulty ENUM('easy', 'medium', 'hard') NOT NULL DEFAULT 'easy',
    order_num INT DEFAULT 0,
    unlock_score INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- CHARACTERS TABLE
-- =====================================================
CREATE TABLE characters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- CHARACTER MESSAGES TABLE
-- =====================================================
CREATE TABLE character_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    character_id INT NOT NULL,
    message TEXT NOT NULL,
    level_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (character_id) REFERENCES characters(id) ON DELETE CASCADE,
    FOREIGN KEY (level_id) REFERENCES levels(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- QUESTIONS TABLE
-- =====================================================
CREATE TABLE questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question_text TEXT NOT NULL,
    type ENUM('mcq', 'true_false', 'fill_blank') NOT NULL DEFAULT 'mcq',
    level_id INT NOT NULL,
    hint TEXT DEFAULT NULL,
    time_limit INT DEFAULT 15,
    points INT DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (level_id) REFERENCES levels(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- ANSWERS TABLE
-- =====================================================
CREATE TABLE answers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question_id INT NOT NULL,
    answer_text TEXT NOT NULL,
    is_correct BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- SCORES TABLE
-- =====================================================
CREATE TABLE scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    level_id INT DEFAULT NULL,
    score INT DEFAULT 0,
    correct_answers INT DEFAULT 0,
    wrong_answers INT DEFAULT 0,
    time_bonus INT DEFAULT 0,
    completion_time INT DEFAULT 0,
    played_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (level_id) REFERENCES levels(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- ACHIEVEMENTS TABLE
-- =====================================================
CREATE TABLE achievements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(255) DEFAULT NULL,
    requirement_type VARCHAR(50) NOT NULL,
    requirement_value INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- USER ACHIEVEMENTS TABLE
-- =====================================================
CREATE TABLE user_achievements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    achievement_id INT NOT NULL,
    earned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (achievement_id) REFERENCES achievements(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_achievement (user_id, achievement_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- USER PROGRESS TABLE
-- =====================================================
CREATE TABLE user_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    level_id INT NOT NULL,
    is_completed BOOLEAN DEFAULT FALSE,
    is_unlocked BOOLEAN DEFAULT FALSE,
    best_score INT DEFAULT 0,
    completed_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (level_id) REFERENCES levels(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_level (user_id, level_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- POWER-UPS TABLE
-- =====================================================
CREATE TABLE power_ups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(255) DEFAULT NULL,
    effect_type VARCHAR(50) NOT NULL,
    effect_value INT DEFAULT 0,
    cost INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- USER POWER-UPS TABLE
-- =====================================================
CREATE TABLE user_power_ups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    power_up_id INT NOT NULL,
    quantity INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (power_up_id) REFERENCES power_ups(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_powerup (user_id, power_up_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- INSERT DEFAULT DATA
-- =====================================================

-- Default Admin User (password: admin123)
INSERT INTO users (name, email, password, role) VALUES 
('Admin', 'admin@knowledgequest.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Default Levels
INSERT INTO levels (name, description, difficulty, order_num, unlock_score) VALUES
('المستوى الأول - البداية', ' ابدأ رحلتك في عالم المعرفة', 'easy', 1, 0),
('المستوى الثاني - التقدم', 'اختبر معرفتك بشكل أعمق', 'medium', 2, 50),
('المستوى الثالث - التحدي', 'تحدى نفسك مع أسئلة صعبة', 'hard', 3, 120);

-- Default Characters (Abdelhamid Ben Badis and other scholars)
INSERT INTO characters (name, image, description) VALUES
('الشيخ عبد الحميد بن باديس', 'assets/images/benbadis.png', 'عالم جزائري كبير، مؤسس جمعية العلماء المسلمين الجزائريين'),
('الشيخ محمد البشير الإبراهيمي', 'assets/images/ibrahimi.png', 'أحد قادة الحركة الإصلاحية الجزائرية'),
('الشيخ أحمد بوشمال', 'assets/images/bouchmal.png', 'من رواد النهضة العلمية في الجزائر');

-- Character Messages
INSERT INTO character_messages (character_id, message, level_id) VALUES
(1, 'مرحباً أيها الطالب! أنا عبد الحميد بن باديس. هل أنت مستعد لرحلة العلم؟', 1),
(1, 'أحسنت! استمر في التعلم، فالعلم نور.', 1),
(2, 'السلام عليكم! أنا محمد البشير الإبراهيمي. دعنا نختبر معرفتك!', 2),
(2, 'ممتاز! أنت تسير على طريق العلم.', 2),
(3, 'أهلاً بك في التحدي الأخير! أنا أحمد بوشمال. هل أنت مستعد؟', 3),
(3, 'رائع! لقد أثبتت أنك طالب علم حقيقي.', 3);

-- Default Achievements
INSERT INTO achievements (name, description, icon, requirement_type, requirement_value) VALUES
('باحث مبتدئ', 'أكمل أول مستوى في اللعبة', 'badge-beginner.png', 'levels_completed', 1),
('سريع ودقيق', 'أجب على 5 أسئلة بشكل صحيح وأسرع من الوقت المحدد', 'badge-speed.png', 'fast_answers', 5),
('تلميذ بن باديس', 'احصل على 100 نقطة أو أكثر', 'badge-scholar.png', 'total_score', 100),
('خبير العلم', 'أكمل جميع المستويات', 'badge-expert.png', 'levels_completed', 3),
('بطل الاختبار', 'أجب على جميع الأسئلة بشكل صحيح في مستوى واحد', 'badge-perfect.png', 'perfect_level', 1);

-- Default Power-ups
INSERT INTO power_ups (name, description, icon, effect_type, effect_value, cost) VALUES
('حذف إجابتين', 'قم بإزالة إجابتين خاطئتين من الخيارات', 'powerup-50-50.png', 'remove_wrong', 2, 20),
('وقت إضافي', 'أضف 10 ثوانٍ إضافية للإجابة', 'powerup-time.png', 'add_time', 10, 15),
('تلميح', 'عرض تلميح للسؤال الحالي', 'powerup-hint.png', 'show_hint', 1, 10);

-- Sample Questions for Level 1 (Easy)
INSERT INTO questions (question_text, type, level_id, hint, time_limit, points) VALUES
('متى يحتفل بيوم العلم في الجزائر؟', 'mcq', 1, 'هو نفس شهر يوم العلم الوطني', 15, 10),
('من هو مؤسس جمعية العلماء المسلمين الجزائريين؟', 'mcq', 1, 'اسمه يبدأ بـ "عبد الحميد"', 15, 10),
('في أي سنة تأسست جمعية العلماء المسلمين الجزائريين؟', 'mcq', 1, 'في بداية الثلاثينيات', 15, 10),
('ما هي عاصمة الجزائر؟', 'mcq', 1, 'هي مدينة على ساحل البحر الأبيض المتوسط', 10, 10),
('يوم العلم الجزائري هو في 16 أبريل.', 'true_false', 1, 'تذكر التاريخ المهم', 10, 10);

-- Answers for Level 1 Questions
INSERT INTO answers (question_id, answer_text, is_correct) VALUES
(1, '16 أبريل', TRUE),
(1, '5 يوليو', FALSE),
(1, '1 نوفمبر', FALSE),
(1, '20 أغسطس', FALSE),

(2, 'الشيخ عبد الحميد بن باديس', TRUE),
(2, 'الشيخ محمد البشير الإبراهيمي', FALSE),
(2, 'الشيخ أحمد بوشمال', FALSE),
(2, 'الشيخ عبد الله جلول', FALSE),

(3, '1931', TRUE),
(3, '1954', FALSE),
(3, '1962', FALSE),
(3, '1920', FALSE),

(4, 'الجزائر العاصمة', TRUE),
(4, 'وهران', FALSE),
(4, 'قسنطينة', FALSE),
(4, 'عنابة', FALSE),

(5, 'صحيح', TRUE),
(5, 'خطأ', FALSE);

-- Sample Questions for Level 2 (Medium)
INSERT INTO questions (question_text, type, level_id, hint, time_limit, points) VALUES
('ما هو الشعار المشهور للشيخ عبد الحميد بن باديس؟', 'fill_blank', 2, 'يبدأ بـ "الجزائر" وينتهي بـ "العربية"', 15, 15),
('كم استمر الاحتلال الفرنسي للجزائر؟', 'mcq', 2, 'أكثر من 100 عام', 15, 15),
('ما هي اللغة الرسمية للجزائر؟', 'mcq', 2, 'هي لغة القرآن الكريم', 10, 15);

-- Answers for Level 2 Questions
INSERT INTO answers (question_id, answer_text, is_correct) VALUES
(6, 'الجزائر مسلمة عربية', TRUE),
(6, 'الجزائر حرة مستقلة', FALSE),
(6, 'الجزائر للجزائريين', FALSE),

(7, '132 سنة', TRUE),
(7, '100 سنة', FALSE),
(7, '150 سنة', FALSE),
(7, '200 سنة', FALSE),

(8, 'العربية', TRUE),
(8, 'الفرنسية', FALSE),
(8, 'الأمازيغية', FALSE),
(8, 'الإنجليزية', FALSE);

-- Sample Questions for Level 3 (Hard)
INSERT INTO questions (question_text, type, level_id, hint, time_limit, points) VALUES
('في أي سنة توفي الشيخ عبد الحميد بن باديس؟', 'mcq', 3, 'قبل استقلال الجزائر ببضع سنوات', 15, 20),
('ما هو اسم أول جريدة أسسها الشيخ بن باديس؟', 'mcq', 3, 'اسمها يعني "الصوت"', 15, 20),
('كم عدد ولايات الجزائر؟', 'mcq', 3, 'أكثر من 40 ولاية', 10, 20);

-- Answers for Level 3 Questions
INSERT INTO answers (question_id, answer_text, is_correct) VALUES
(9, '1940', TRUE),
(9, '1954', FALSE),
(9, '1962', FALSE),
(9, '1931', FALSE),

(10, 'الشهاب', TRUE),
(10, 'الفجر', FALSE),
(10, 'النهضة', FALSE),
(10, 'البصائر', FALSE),

(11, '58', TRUE),
(11, '48', FALSE),
(11, '50', FALSE),
(11, '60', FALSE);
