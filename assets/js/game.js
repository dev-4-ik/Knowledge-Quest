/**
 * رحلة العلم - The Knowledge Quest
 * Game Logic & Interactions
 */

// ==================== GAME STATE ====================
const GameState = {
    currentLevel: null,
    currentQuestion: 0,
    questions: [],
    score: 0,
    correctAnswers: 0,
    wrongAnswers: 0,
    timeBonus: 0,
    startTime: null,
    timerInterval: null,
    timeLeft: 0,
    powerUps: {
        '50-50': 1,
        'time': 1,
        'hint': 1
    },
    usedHint: false,
    isAnswered: false,
    answers: []
};

// ==================== SOUND EFFECTS ====================
const SoundEffects = {
    correct: null,
    wrong: null,
    tick: null,
    powerup: null,
    win: null,
    
    getSoundPath(soundName) {
        // Determine correct path based on current page location
        const pathname = window.location.pathname;
        if (pathname.includes('/pages/admin/') || pathname.includes('/pages/user/')) {
            return `../../assets/sounds/${soundName}.mp3`;
        } else if (pathname.includes('/pages/')) {
            return `../assets/sounds/${soundName}.mp3`;
        }
        return `assets/sounds/${soundName}.mp3`;
    },
    
    init() {
        // Create audio elements (will use base64 or external URLs)
        this.correct = new Audio(this.getSoundPath('correct'));
        this.wrong = new Audio(this.getSoundPath('wrong'));
        this.tick = new Audio(this.getSoundPath('tick'));
        this.powerup = new Audio(this.getSoundPath('powerup'));
        this.win = new Audio(this.getSoundPath('win'));
        
        // Set volume
        this.correct.volume = 0.5;
        this.wrong.volume = 0.5;
        this.tick.volume = 0.3;
        this.powerup.volume = 0.5;
        this.win.volume = 0.6;
    },
    
    play(sound) {
        if (this[sound]) {
            this[sound].currentTime = 0;
            this[sound].play().catch(() => {});
        }
    }
};

// ==================== UTILITY FUNCTIONS ====================
function showLoading() {
    const overlay = document.createElement('div');
    overlay.className = 'loading-overlay';
    overlay.id = 'loadingOverlay';
    overlay.innerHTML = `
        <div class="spinner"></div>
        <p class="loading-text">جاري التحميل...</p>
    `;
    document.body.appendChild(overlay);
}

function hideLoading() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) overlay.remove();
}

function showAlert(message, type = 'info') {
    const alert = document.createElement('div');
    alert.className = `alert alert-${type}`;
    alert.innerHTML = `
        <span>${type === 'success' ? '✅' : type === 'error' ? '❌' : type === 'warning' ? '⚠️' : 'ℹ️'}</span>
        <span>${message}</span>
    `;
    
    const container = document.querySelector('.game-container') || document.body;
    container.insertBefore(alert, container.firstChild);
    
    setTimeout(() => alert.remove(), 5000);
}

function formatTime(seconds) {
    return Math.ceil(seconds);
}

// ==================== AUTHENTICATION ====================
const Auth = {
    getAuthPath() {
        // Determine correct path based on current page location
        const pathname = window.location.pathname;
        if (pathname.includes('/pages/admin/')) {
            return '../../includes/auth.php';
        } else if (pathname.includes('/pages/user/')) {
            return '../../includes/auth.php';
        } else if (pathname.includes('/pages/')) {
            return '../includes/auth.php';
        }
        return 'includes/auth.php';
    },
    
    async login(email, password) {
        try {
            const authPath = this.getAuthPath();
            
            const response = await fetch(authPath, {
                method: 'POST',
                credentials: 'include',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=login&email=${encodeURIComponent(email)}&password=${encodeURIComponent(password)}`
            });
            
            const text = await response.text();
            console.log('Server response:', text);
            
            let data;
            try {
                data = JSON.parse(text);
            } catch (e) {
                showAlert('خطأ في الخادم: استجابة غير صحيحة - ' + text.substring(0, 100), 'error');
                console.error('Failed to parse response:', text);
                return { success: false };
            }
            
            if (data.success) {
                window.location.href = data.redirect;
            } else {
                showAlert(data.error || 'حدث خطأ أثناء تسجيل الدخول', 'error');
            }
            
            return data;
        } catch (error) {
            console.error('Login error:', error);
            showAlert('حدث خطأ أثناء تسجيل الدخول: ' + error.message, 'error');
            return { success: false };
        }
    },
    
    async register(name, email, password, confirmPassword) {
        try {
            const authPath = this.getAuthPath();
            
            const response = await fetch(authPath, {
                method: 'POST',
                credentials: 'include',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=register&name=${encodeURIComponent(name)}&email=${encodeURIComponent(email)}&password=${encodeURIComponent(password)}&confirm_password=${encodeURIComponent(confirmPassword)}`
            });
            
            const text = await response.text();
            console.log('Server response:', text);
            
            let data;
            try {
                data = JSON.parse(text);
            } catch (e) {
                showAlert('خطأ في الخادم: استجابة غير صحيحة - ' + text.substring(0, 100), 'error');
                console.error('Failed to parse response:', text);
                return { success: false };
            }
            
            if (data.success) {
                window.location.href = data.redirect;
            } else {
                showAlert(data.error || 'حدث خطأ أثناء إنشاء الحساب', 'error');
            }
            
            return data;
        } catch (error) {
            console.error('Register error:', error);
            showAlert('حدث خطأ أثناء إنشاء الحساب: ' + error.message, 'error');
            return { success: false };
        }
    },
    
    async logout() {
        try {
            const authPath = this.getAuthPath();
            
            const response = await fetch(authPath, {
                method: 'POST',
                credentials: 'include',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'action=logout'
            });
            
            const text = await response.text();
            console.log('Logout response:', text);
            
            let data;
            try {
                data = JSON.parse(text);
            } catch (e) {
                showAlert('خطأ في الخادم: استجابة غير صحيحة', 'error');
                console.error('Failed to parse logout response:', text);
                return { success: false };
            }
            
            if (data.success) {
                window.location.href = data.redirect;
            } else {
                showAlert(data.error || 'فشل تسجيل الخروج', 'error');
            }
            
            return data;
        } catch (error) {
            console.error('Logout error:', error);
            showAlert('حدث خطأ أثناء تسجيل الخروج: ' + error.message, 'error');
            return { success: false };
        }
    }
};

// ==================== GAME FUNCTIONS ====================
const Game = {
    getAPIPath(endpoint) {
        // Determine correct path based on current page location
        const pathname = window.location.pathname;
        if (pathname.includes('/pages/admin/') || pathname.includes('/pages/user/')) {
            return `../../api/${endpoint}`;
        } else if (pathname.includes('/pages/')) {
            return `../api/${endpoint}`;
        }
        return `api/${endpoint}`;
    },
    
    async startLevel(levelId) {
        showLoading();
        
        try {
            const apiPath = this.getAPIPath(`questions.php?level_id=${levelId}`);
            console.log('Fetching from:', apiPath);
            
            const response = await fetch(apiPath, {
                method: 'GET',
                credentials: 'include',
                headers: {
                    'Accept': 'application/json'
                }
            });
            
            const text = await response.text();
            console.log('API Response:', text);
            
            let data;
            try {
                data = JSON.parse(text);
            } catch (e) {
                hideLoading();
                showAlert('خطأ في الخادم: استجابة الـ API غير صحيحة', 'error');
                console.error('Failed to parse API response:', text);
                return;
            }
            
            if (data.success && data.questions && data.questions.length > 0) {
                GameState.currentLevel = levelId;
                GameState.questions = data.questions;
                GameState.currentQuestion = 0;
                GameState.score = 0;
                GameState.correctAnswers = 0;
                GameState.wrongAnswers = 0;
                GameState.timeBonus = 0;
                GameState.answers = [];
                GameState.startTime = Date.now();
                
                // Hide character intro
                const charIntro = document.getElementById('characterIntro');
                if (charIntro) {
                    charIntro.style.display = 'none';
                }
                
                // Load power-ups
                await this.loadPowerUps();
                
                hideLoading();
                this.showQuestion();
            } else {
                hideLoading();
                showAlert(data.error || 'لم يتم العثور على أسئلة لهذا المستوى', 'error');
            }
        } catch (error) {
            hideLoading();
            console.error('Game start error:', error);
            showAlert('حدث خطأ أثناء تحميل الأسئلة: ' + error.message, 'error');
        }
    },
    
    async loadPowerUps() {
        try {
            const apiPath = this.getAPIPath('powerups.php');
            const response = await fetch(apiPath, {
                method: 'GET',
                credentials: 'include',
                headers: {
                    'Accept': 'application/json'
                }
            });
            const data = await response.json();
            
            if (data.success && data.powerups) {
                data.powerups.forEach(pu => {
                    GameState.powerUps[pu.effect_type] = pu.quantity;
                });
            }
        } catch (error) {
            console.error('Failed to load power-ups:', error);
        }
    },
    
    showQuestion() {
        const question = GameState.questions[GameState.currentQuestion];
        const container = document.getElementById('gameContainer');
        
        if (!question) {
            this.endGame();
            return;
        }
        
        // Remove hidden class to show the game container
        container.classList.remove('hidden');
        
        GameState.isAnswered = false;
        GameState.usedHint = false;
        GameState.timeLeft = question.time_limit;
        
        // Update progress
        const progress = ((GameState.currentQuestion) / GameState.questions.length) * 100;
        
        let answersHtml = '';
        
        if (question.type === 'mcq') {
            answersHtml = `
                <div class="answers-grid">
                    ${question.answers.map((answer, index) => `
                        <div class="answer-option" data-answer-id="${answer.id}" onclick="Game.selectAnswer(${answer.id}, ${answer.is_correct})">
                            <span class="answer-letter">${String.fromCharCode(65 + index)}</span>
                            <span class="answer-text">${answer.answer_text}</span>
                        </div>
                    `).join('')}
                </div>
            `;
        } else if (question.type === 'true_false') {
            answersHtml = `
                <div class="tf-buttons">
                    <button class="tf-btn true" onclick="Game.selectAnswer(${question.answers.find(a => a.answer_text === 'صحيح')?.id}, 1)">
                        ✓ صحيح
                    </button>
                    <button class="tf-btn false" onclick="Game.selectAnswer(${question.answers.find(a => a.answer_text === 'خطأ')?.id}, 0)">
                        ✗ خطأ
                    </button>
                </div>
            `;
        } else if (question.type === 'fill_blank') {
            answersHtml = `
                <input type="text" 
                       class="form-input fill-blank-input" 
                       id="fillBlankInput" 
                       placeholder="اكتب إجابتك هنا..."
                       onkeypress="if(event.key==='Enter')Game.submitFillBlank()">
                <button class="btn btn-primary" onclick="Game.submitFillBlank()" style="margin-top: 1rem;">
                    إرسال الإجابة
                </button>
            `;
        }
        
        container.innerHTML = `
            <div class="game-header">
                <div class="game-stats">
                    <div class="stat-item">
                        <span class="stat-icon">⭐</span>
                        <span class="stat-value">${GameState.score}</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-icon">📊</span>
                        <span class="stat-value">${GameState.currentQuestion + 1}/${GameState.questions.length}</span>
                    </div>
                </div>
                <div class="timer-container">
                    <div class="timer-bar">
                        <div class="timer-progress" id="timerProgress" style="width: 100%"></div>
                    </div>
                </div>
            </div>
            
            <div class="progress-container">
                <div class="progress-bar">
                    <div class="progress-fill" style="width: ${progress}%"></div>
                </div>
                <p class="progress-text">تقدم اللعبة</p>
            </div>
            
            <div class="powerups-bar">
                <button class="powerup-btn ${GameState.powerUps['remove_wrong'] > 0 ? '' : 'disabled'}" 
                        onclick="Game.usePowerUp('50-50')" 
                        ${GameState.powerUps['remove_wrong'] > 0 ? '' : 'disabled'}>
                    <span class="powerup-icon">🎯</span>
                    <span class="powerup-name">حذف إجابتين</span>
                    <span class="powerup-count">×${GameState.powerUps['remove_wrong'] || 0}</span>
                </button>
                <button class="powerup-btn ${GameState.powerUps['add_time'] > 0 ? '' : 'disabled'}" 
                        onclick="Game.usePowerUp('time')" 
                        ${GameState.powerUps['add_time'] > 0 ? '' : 'disabled'}>
                    <span class="powerup-icon">⏱️</span>
                    <span class="powerup-name">وقت إضافي</span>
                    <span class="powerup-count">×${GameState.powerUps['add_time'] || 0}</span>
                </button>
                <button class="powerup-btn ${GameState.powerUps['show_hint'] > 0 && !GameState.usedHint ? '' : 'disabled'}" 
                        onclick="Game.usePowerUp('hint')" 
                        ${GameState.powerUps['show_hint'] > 0 && !GameState.usedHint ? '' : 'disabled'}>
                    <span class="powerup-icon">💡</span>
                    <span class="powerup-name">تلميح</span>
                    <span class="powerup-count">×${GameState.powerUps['show_hint'] || 0}</span>
                </button>
            </div>
            
            <div id="hintBox" class="hint-box hidden">
                <span class="hint-icon">💡</span>
                <span class="hint-text">${question.hint || 'لا يوجد تلميح'}</span>
            </div>
            
            <div class="question-card">
                <span class="question-number">السؤال ${GameState.currentQuestion + 1}</span>
                <h2 class="question-text">${question.question_text}</h2>
                ${answersHtml}
            </div>
        `;
        
        this.startTimer();
    },
    
    startTimer() {
        const timerProgress = document.getElementById('timerProgress');
        const question = GameState.questions[GameState.currentQuestion];
        const totalTime = question.time_limit;
        
        if (GameState.timerInterval) {
            clearInterval(GameState.timerInterval);
        }
        
        GameState.timerInterval = setInterval(() => {
            if (GameState.isAnswered) {
                clearInterval(GameState.timerInterval);
                return;
            }
            
            GameState.timeLeft--;
            const percentage = (GameState.timeLeft / totalTime) * 100;
            
            if (timerProgress) {
                timerProgress.style.width = percentage + '%';
                
                if (percentage <= 30) {
                    timerProgress.classList.add('danger');
                    SoundEffects.play('tick');
                } else if (percentage <= 60) {
                    timerProgress.classList.add('warning');
                }
            }
            
            if (GameState.timeLeft <= 0) {
                clearInterval(GameState.timerInterval);
                this.handleTimeout();
            }
        }, 1000);
    },
    
    selectAnswer(answerId, isCorrect) {
        if (GameState.isAnswered) return;
        
        GameState.isAnswered = true;
        clearInterval(GameState.timerInterval);
        
        const question = GameState.questions[GameState.currentQuestion];
        const timeBonus = Math.ceil(GameState.timeLeft / 3);
        
        // Record answer
        GameState.answers.push({
            question_id: question.id,
            answer_id: answerId,
            is_correct: isCorrect,
            time_taken: question.time_limit - GameState.timeLeft
        });
        
        // Update UI
        const options = document.querySelectorAll('.answer-option, .tf-btn');
        options.forEach(opt => {
            opt.classList.add('disabled');
            
            if (opt.dataset.answerId == answerId) {
                opt.classList.add(isCorrect ? 'correct' : 'wrong');
            }
        });
        
        // Highlight correct answer if wrong selected
        if (!isCorrect) {
            const correctOption = document.querySelector(`[data-answer-id="${question.answers.find(a => a.is_correct).id}"]`);
            if (correctOption) correctOption.classList.add('correct');
        }
        
        // Update score
        if (isCorrect) {
            GameState.score += question.points + timeBonus;
            GameState.correctAnswers++;
            GameState.timeBonus += timeBonus;
            SoundEffects.play('correct');
        } else {
            GameState.score = Math.max(0, GameState.score - 5);
            GameState.wrongAnswers++;
            SoundEffects.play('wrong');
        }
        
        // Show next button
        setTimeout(() => {
            this.nextQuestion();
        }, 1500);
    },
    
    submitFillBlank() {
        if (GameState.isAnswered) return;
        
        const input = document.getElementById('fillBlankInput');
        const userAnswer = input.value.trim().toLowerCase();
        
        if (!userAnswer) {
            showAlert('الرجاء إدخال إجابة', 'warning');
            return;
        }
        
        const question = GameState.questions[GameState.currentQuestion];
        const correctAnswer = question.answers.find(a => a.is_correct);
        const isCorrect = userAnswer === correctAnswer.answer_text.toLowerCase();
        
        this.selectAnswer(correctAnswer.id, isCorrect ? 1 : 0);
    },
    
    handleTimeout() {
        GameState.isAnswered = true;
        GameState.wrongAnswers++;
        GameState.score = Math.max(0, GameState.score - 5);
        
        SoundEffects.play('wrong');
        showAlert('انتهى الوقت!', 'warning');
        
        // Highlight correct answer
        const question = GameState.questions[GameState.currentQuestion];
        const correctOption = document.querySelector(`[data-answer-id="${question.answers.find(a => a.is_correct).id}"]`);
        if (correctOption) correctOption.classList.add('correct');
        
        setTimeout(() => {
            this.nextQuestion();
        }, 2000);
    },
    
    usePowerUp(type) {
        if (GameState.isAnswered) return;
        
        const question = GameState.questions[GameState.currentQuestion];
        
        switch (type) {
            case '50-50':
                if (question.type === 'mcq') {
                    const wrongAnswers = question.answers.filter(a => !a.is_correct);
                    const toRemove = wrongAnswers.sort(() => 0.5 - Math.random()).slice(0, 2);
                    
                    toRemove.forEach(answer => {
                        const option = document.querySelector(`[data-answer-id="${answer.id}"]`);
                        if (option) option.classList.add('hidden');
                    });
                    
                    GameState.powerUps['remove_wrong']--;
                    SoundEffects.play('powerup');
                }
                break;
                
            case 'time':
                GameState.timeLeft += 10;
                GameState.powerUps['add_time']--;
                SoundEffects.play('powerup');
                showAlert('تم إضافة 10 ثوانٍ!', 'success');
                break;
                
            case 'hint':
                document.getElementById('hintBox').classList.remove('hidden');
                GameState.usedHint = true;
                GameState.powerUps['show_hint']--;
                SoundEffects.play('powerup');
                break;
        }
        
        // Update power-up buttons
        this.updatePowerUpButtons();
    },
    
    updatePowerUpButtons() {
        const buttons = document.querySelectorAll('.powerup-btn');
        buttons.forEach(btn => {
            const type = btn.onclick.toString().match(/'([^']+)'/)?.[1];
            if (type && GameState.powerUps[type] <= 0) {
                btn.disabled = true;
                btn.classList.add('disabled');
            }
        });
    },
    
    nextQuestion() {
        GameState.currentQuestion++;
        
        if (GameState.currentQuestion >= GameState.questions.length) {
            this.endGame();
        } else {
            this.showQuestion();
        }
    },
    
    async endGame() {
        SoundEffects.play('win');
        
        const completionTime = Math.floor((Date.now() - GameState.startTime) / 1000);
        
        // Save score
        try {
            const apiPath = this.getAPIPath('scores.php');
            await fetch(apiPath, {
                method: 'POST',
                credentials: 'include',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `level_id=${GameState.currentLevel}&score=${GameState.score}&correct_answers=${GameState.correctAnswers}&wrong_answers=${GameState.wrongAnswers}&time_bonus=${GameState.timeBonus}&completion_time=${completionTime}`
            });
        } catch (error) {
            console.error('Failed to save score:', error);
        }
        
        // Show results
        const percentage = (GameState.correctAnswers / GameState.questions.length) * 100;
        let resultTitle = '';
        let resultClass = '';
        
        if (percentage >= 80) {
            resultTitle = 'ممتاز! 🎉';
            resultClass = 'excellent';
        } else if (percentage >= 60) {
            resultTitle = 'جيد! 👍';
            resultClass = 'good';
        } else {
            resultTitle = 'يحتاج تحسين 📚';
            resultClass = 'needs-improvement';
        }
        
        const container = document.getElementById('gameContainer');
        container.innerHTML = `
            <div class="results-container">
                <h1 class="results-title ${resultClass}">${resultTitle}</h1>
                
                <div class="score-circle">
                    <span class="score-value">${GameState.score}</span>
                    <span class="score-label">النقاط</span>
                </div>
                
                <div class="results-stats">
                    <div class="result-stat">
                        <div class="result-stat-value" style="color: var(--secondary);">${GameState.correctAnswers}</div>
                        <div class="result-stat-label">إجابات صحيحة</div>
                    </div>
                    <div class="result-stat">
                        <div class="result-stat-value" style="color: var(--danger);">${GameState.wrongAnswers}</div>
                        <div class="result-stat-label">إجابات خاطئة</div>
                    </div>
                    <div class="result-stat">
                        <div class="result-stat-value" style="color: var(--accent);">${GameState.timeBonus}</div>
                        <div class="result-stat-label">نقاط السرعة</div>
                    </div>
                    <div class="result-stat">
                        <div class="result-stat-value">${formatTime(completionTime)}ث</div>
                        <div class="result-stat-label">وقت الإكمال</div>
                    </div>
                </div>
                
                <div class="hero-buttons">
                    <a href="dashboard.php" class="btn btn-primary btn-lg">
                        🏠 العودة للرئيسية
                    </a>
                    <a href="../leaderboard.php" class="btn btn-secondary btn-lg">
                        🏆 لوحة المتصدرين
                    </a>
                </div>
            </div>
        `;
    }
};

// ==================== FORM HANDLERS ====================
document.addEventListener('DOMContentLoaded', () => {
    // Initialize sound effects
    SoundEffects.init();
    
    // Login form
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            await Auth.login(email, password);
        });
    }
    
    // Register form
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            await Auth.register(name, email, password, confirmPassword);
        });
    }
    
    // Logout button
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', () => Auth.logout());
    }
    
    // Modal handlers
    const modalTriggers = document.querySelectorAll('[data-modal]');
    modalTriggers.forEach(trigger => {
        trigger.addEventListener('click', () => {
            const modalId = trigger.dataset.modal;
            const modal = document.getElementById(modalId);
            if (modal) modal.classList.add('active');
        });
    });
    
    const modalCloses = document.querySelectorAll('.modal-close, .modal-close-btn');
    modalCloses.forEach(close => {
        close.addEventListener('click', (e) => {
            e.preventDefault();
            const modal = close.closest('.modal-overlay');
            if (modal) {
                modal.classList.remove('active');
            }
        });
    });
    
    // Close modal when clicking on overlay background
    const modalOverlays = document.querySelectorAll('.modal-overlay');
    modalOverlays.forEach(overlay => {
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) {
                overlay.classList.remove('active');
            }
        });
    });
    
    // Character message animation
    const characterMessages = document.querySelectorAll('.character-message');
    characterMessages.forEach((msg, index) => {
        setTimeout(() => {
            msg.style.opacity = '1';
            msg.style.transform = 'translateY(0)';
        }, index * 500);
    });
});

// ==================== ADMIN FUNCTIONS ====================
const Admin = {
    getAPIPath(endpoint) {
        // Determine correct path based on current page location
        const pathname = window.location.pathname;
        if (pathname.includes('/pages/admin/') || pathname.includes('/pages/user/')) {
            return `../../api/${endpoint}`;
        } else if (pathname.includes('/pages/')) {
            return `../api/${endpoint}`;
        }
        return `api/${endpoint}`;
    },
    
    async deleteQuestion(questionId) {
        if (!confirm('هل أنت متأكد من حذف هذا السؤال؟')) return;
        
        try {
            const apiPath = this.getAPIPath('questions.php');
            const response = await fetch(apiPath, {
                method: 'DELETE',
                credentials: 'include',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `id=${questionId}`
            });
            
            const data = await response.json();
            
            if (data.success) {
                showAlert('تم حذف السؤال بنجاح', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showAlert(data.error || 'فشل حذف السؤال', 'error');
            }
        } catch (error) {
            showAlert('حدث خطأ أثناء حذف السؤال', 'error');
        }
    },
    
    async deleteLevel(levelId) {
        if (!confirm('هل أنت متأكد من حذف هذا المستوى؟ سيتم حذف جميع الأسئلة المرتبطة به.')) return;
        
        try {
            const apiPath = this.getAPIPath('levels.php');
            const response = await fetch(apiPath, {
                method: 'DELETE',
                credentials: 'include',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `id=${levelId}`
            });
            
            const data = await response.json();
            
            if (data.success) {
                showAlert('تم حذف المستوى بنجاح', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showAlert(data.error || 'فشل حذف المستوى', 'error');
            }
        } catch (error) {
            showAlert('حدث خطأ أثناء حذف المستوى', 'error');
        }
    },
    
    async deleteCharacter(characterId) {
        if (!confirm('هل أنت متأكد من حذف هذا الشخصية؟')) return;
        
        try {
            const apiPath = this.getAPIPath('characters.php');
            const response = await fetch(apiPath, {
                method: 'DELETE',
                credentials: 'include',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `id=${characterId}`
            });
            
            const data = await response.json();
            
            if (data.success) {
                showAlert('تم حذف الشخصية بنجاح', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showAlert(data.error || 'فشل حذف الشخصية', 'error');
            }
        } catch (error) {
            showAlert('حدث خطأ أثناء حذف الشخصية', 'error');
        }
    },
    
    addAnswerField() {
        const container = document.getElementById('answersContainer');
        const answerCount = container.children.length;
        
        const answerDiv = document.createElement('div');
        answerDiv.className = 'form-group';
        answerDiv.innerHTML = `
            <div class="flex gap-md items-center">
                <input type="text" 
                       name="answers[]" 
                       class="form-input" 
                       placeholder="الإجابة ${answerCount + 1}" 
                       required>
                <label class="flex items-center gap-sm" style="white-space: nowrap;">
                    <input type="radio" name="correct_answer" value="${answerCount}" ${answerCount === 0 ? 'checked' : ''}>
                    <span>صحيحة</span>
                </label>
                <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.form-group').remove()">حذف</button>
            </div>
        `;
        
        container.appendChild(answerDiv);
    },
    
    updateQuestionType() {
        const type = document.getElementById('questionType').value;
        const answersContainer = document.getElementById('answersContainer');
        const addAnswerBtn = document.getElementById('addAnswerBtn');
        
        if (type === 'true_false') {
            answersContainer.innerHTML = `
                <div class="form-group">
                    <label class="form-label">الإجابة الصحيحة</label>
                    <div class="flex gap-md">
                        <label class="flex items-center gap-sm">
                            <input type="radio" name="correct_answer" value="0" checked>
                            <span>صحيح</span>
                        </label>
                        <label class="flex items-center gap-sm">
                            <input type="radio" name="correct_answer" value="1">
                            <span>خطأ</span>
                        </label>
                    </div>
                </div>
            `;
            if (addAnswerBtn) addAnswerBtn.style.display = 'none';
        } else if (type === 'fill_blank') {
            answersContainer.innerHTML = `
                <div class="form-group">
                    <label class="form-label">الإجابة الصحيحة</label>
                    <input type="text" name="correct_answer_text" class="form-input" placeholder="أدخل الإجابة الصحيحة" required>
                </div>
            `;
            if (addAnswerBtn) addAnswerBtn.style.display = 'none';
        } else {
            answersContainer.innerHTML = '';
            if (addAnswerBtn) {
                addAnswerBtn.style.display = 'inline-flex';
                this.addAnswerField();
                this.addAnswerField();
            }
        }
    }
};
