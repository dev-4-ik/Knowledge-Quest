# 🎮 رحلة العلم - The Knowledge Quest

An interactive educational quiz game about the Algerian "يوم العلم" and the life of Abdelhamid Ben Badis.

## 📋 Features

### 👥 User Roles

#### Admin Dashboard
- ✅ Add/Edit/Delete Questions
- ✅ Multiple question types (Multiple Choice, True/False, Fill in the Blank)
- ✅ Assign difficulty levels (Easy/Medium/Hard)
- ✅ Add hints for each question
- ✅ Create and manage Levels
- ✅ Add Characters with images and dynamic messages
- ✅ View leaderboard

#### User (Player)
- ✅ Register/Login system
- ✅ Play quiz game with timer
- ✅ Score system with bonuses
- ✅ Levels unlock system
- ✅ Sound effects
- ✅ Progress tracking
- ✅ Achievements system
- ✅ Power-ups

### 🎮 Game Mechanics
- **Story Mode**: Journey to spread knowledge like Abdelhamid Ben Badis
- **Character Dialogs**: Characters appear before each level
- **Timer**: 10-15 seconds per question
- **Scoring**:
  - Correct answer: +10 points
  - Fast answer bonus: +5 points
  - Wrong answer: -5 points

### ⚡ Power-ups
- 🎯 Remove 2 wrong answers
- ⏱️ Add extra time
- 💡 Show hint

### 🏆 Achievements
- 🎖️ Beginner Scholar
- ⚡ Speed Master
- 📚 Student of Ben Badis
- 🌟 Expert of Knowledge
- 💯 Perfect Score

## 🛠️ Tech Stack

- **Frontend**: HTML, CSS (Tailwind-like), JavaScript
- **Backend**: PHP (Pure PHP)
- **Database**: MySQL

## 📁 Project Structure

```
knowledge-quest/
├── assets/
│   ├── css/
│   │   └── style.css          # Main stylesheet
│   ├── js/
│   │   └── game.js            # Game logic
│   ├── images/                # Uploaded images
│   └── sounds/                # Sound effects
├── includes/
│   ├── db.php                 # Database connection
│   ├── functions.php          # Helper functions
│   └── auth.php               # Authentication handler
├── api/
│   ├── questions.php          # Questions API
│   ├── levels.php             # Levels API
│   ├── characters.php         # Characters API
│   ├── scores.php             # Scores API
│   └── powerups.php           # Power-ups API
├── pages/
│   ├── admin/                 # Admin pages
│   │   ├── dashboard.php
│   │   ├── questions.php
│   │   ├── levels.php
│   │   └── characters.php
│   ├── user/                  # User pages
│   │   ├── dashboard.php
│   │   ├── game.php
│   │   └── achievements.php
│   ├── login.php
│   ├── register.php
│   └── leaderboard.php
├── index.php                  # Landing page
├── database.sql               # Database schema
├── .htaccess                  # Apache config
└── README.md                  # This file
```

## 🚀 Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache web server

### Steps

1. **Clone or download the project**
   ```bash
   git clone <repository-url>
   cd knowledge-quest
   ```

2. **Create the database**
   - Open phpMyAdmin or MySQL command line
   - Import the `database.sql` file
   ```bash
   mysql -u root -p < database.sql
   ```

3. **Configure database connection**
   - Open `includes/db.php`
   - Update the database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'knowledge_quest');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   ```

4. **Set up the web server**
   - Point your web server to the project directory
   - Ensure `mod_rewrite` is enabled (for Apache)

5. **Create required directories**
   ```bash
   mkdir -p assets/images assets/sounds
   chmod 755 assets/images assets/sounds
   ```

6. **Access the application**
   - Open your browser
   - Navigate to `http://localhost/knowledge-quest/`

### Default Admin Account
- **Email**: admin@knowledgequest.com
- **Password**: admin123

> ⚠️ **Important**: Change the default admin password after first login!

## 📝 Database Schema

### Tables

- **users**: User accounts (admin/user roles)
- **levels**: Game levels with difficulty
- **questions**: Quiz questions
- **answers**: Question answers
- **characters**: Game characters
- **character_messages**: Character dialog messages
- **scores**: User scores
- **achievements**: Available achievements
- **user_achievements**: User earned achievements
- **user_progress**: Level progress tracking
- **power_ups**: Available power-ups
- **user_power_ups**: User power-up inventory

## 🎨 Customization

### Adding Sound Effects

Place sound files in `assets/sounds/`:
- `correct.mp3` - Correct answer sound
- `wrong.mp3` - Wrong answer sound
- `tick.mp3` - Timer tick sound
- `powerup.mp3` - Power-up sound
- `win.mp3` - Game completion sound

### Adding Character Images

Upload character images through the admin panel or place them in `assets/images/`.

### Customizing Styles

Edit `assets/css/style.css` to customize the appearance.

## 🔒 Security Features

- ✅ Password hashing (bcrypt)
- ✅ CSRF protection
- ✅ SQL injection prevention (prepared statements)
- ✅ XSS protection (output escaping)
- ✅ Input sanitization
- ✅ Session management

## 📱 Responsive Design

The application is fully responsive and works on:
- Desktop computers
- Tablets
- Mobile phones

## 🌐 Browser Support

- Chrome 80+
- Firefox 75+
- Safari 13+
- Edge 80+

## 📄 License

This project is open source and available under the MIT License.

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📧 Contact

For questions or support, please contact: support@knowledgequest.com

---

<p align="center">
  Made with ❤️ for يوم العلم الجزائري
</p>
# Knowledge-Quest
