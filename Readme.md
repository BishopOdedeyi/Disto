# 📄 `README.md`

````markdown
# Disto 🎭  
**Meme-powered TODO app with social accountability**

Disto is not your average TODO list. It’s a productivity app with a *twist*:  
If you fail to complete a task by the deadline, Disto automatically posts a **funny meme** to your social media (currently X/Twitter) — gently roasting you for not finishing.  

Think of it as a mix of **discipline + fun + peer pressure**.  

---

## ✨ Features
- 🐦 **Twitter (X) Login** – sign in with your Twitter account using OAuth 2.0  
- 📋 **Create & Manage Tasks** – add tasks with deadlines  
- ⏰ **Automated Cron Job** – checks deadlines in the background  
- 🤡 **Social Meme Post** – if you miss a deadline, Disto posts a roast meme to your timeline  
- 🔒 **Secure Tokens** – stored safely in the database using PDO  
- 🚪 **Logout Anytime** – switch accounts easily  

---

## 🚀 Project Structure (single-folder setup)
- `config.php` → DB connection + Twitter API config  
- `login.php` → Login with Twitter  
- `callback.php` → Handles OAuth response and saves user  
- `index.php` → View all tasks (main dashboard)  
- `add_task.php` → Add new tasks with deadlines  
- `cron_check.php` → Background script for deadline checks + meme posts  
- `logout.php` → End session and logout  

---

## ⚡ Installation & Setup

### 1. Clone the repo
```bash
git clone https://github.com/BishopOdedeyi/Disto.git
cd Disto
````

### 2. Setup XAMPP

* Install [XAMPP](https://www.apachefriends.org/)
* Move the project into your `htdocs` folder
* Start **Apache** and **MySQL**

### 3. Database

Create the database and tables in phpMyAdmin or MySQL CLI:

```sql
CREATE DATABASE IF NOT EXISTS todo_meme_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE todo_meme_app;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    twitter_id VARCHAR(100) UNIQUE,
    access_token TEXT,
    refresh_token TEXT,
    token_expires_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    task_text TEXT NOT NULL,
    deadline DATETIME NOT NULL,
    status ENUM('pending','completed','failed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### 4. Configure Twitter API

* Go to [Twitter Developer Portal](https://developer.twitter.com/)
* Create an App → Enable **OAuth 2.0 User Authentication**
* Add redirect URI: `http://localhost/callback.php`
* Copy your **Client ID** and **Client Secret** into `config.php`

### 5. Cron Job (Linux / WSL)

Run every minute to check for failed tasks:

```bash
* * * * * /usr/bin/php /path/to/htdocs/Disto/cron_check.php
```

On Windows (XAMPP), you can use **Task Scheduler** instead.

---

## 🎯 Future Plans

* ✅ Current: Twitter integration (login + auto post)
* 🔜 Add Facebook, Instagram, and LinkedIn integrations
* 🖼️ Meme library with randomized roasts
* 📱 Mobile app wrapper (React Native)
* 🌍 Multi-language support

---

## 🛠️ Tech Stack

* **Backend:** PHP 8 + PDO (MySQL)
* **Frontend:** Pure PHP/HTML (no heavy framework yet)
* **Auth:** Twitter OAuth 2.0
* **Scheduler:** Cron jobs / Task Scheduler

---

## 🤝 Contributing

This project is **open-source** (FOSS). Feel free to:

* Fork it
* Submit pull requests
* Build plugins for other social platforms

Let’s make failing fun (and maybe a little embarrassing 😅).

---

## 📌 Repo

🔗 [Disto on GitHub](https://github.com/BishopOdedeyi/Disto)