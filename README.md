# 🎓 AI Advisor – Smart Course Registration System

## 📌 Overview
AI Advisor is an **intelligent web-based system** designed to streamline university course registration by providing **personalized, error-free course recommendations**. The system analyzes student academic records, program requirements, and course prerequisites to generate optimal study plans while ensuring compliance with university regulations.

Developed for the **ITA-SDGs Hackathon at Damietta University**, this solution addresses common registration challenges like scheduling conflicts and prerequisite violations.

---

## 🎯 Key Features
- **Personalized Course Recommendations**  
  Suggests courses based on completed prerequisites and academic progress

- **Smart Schedule Builder**  
  Automatically detects and avoids time conflicts between courses

- **Credit Hour Management**  
  Enforces credit limits based on student GPA (12–19 credit range)

- **Multi-Program Support**  
  Handles different specializations (AI, CS, DS, SS) from semester 3 onward

- **Intuitive Dashboard**  
  Clean interface for viewing schedules, registering courses, and tracking progress

---

## 🖥️ System Components

### Frontend
- Responsive web interface (HTML5, CSS3, JavaScript)
- User-friendly forms for course selection
- Visual schedule display with day/time breakdown

### Backend
- PHP-based server logic
- Session management for user authentication
- Business rules enforcement (prerequisites, credit limits)

### Database (MySQL)
- **Users Table**: Student credentials and academic status  
- **Courses Table**: Course details, prerequisites, and scheduling info  
- **Student Schedule**: Registered courses with timing details  
- **Completed Courses**: Tracks passed courses for prerequisite validation

---

## ⚙️ Core Functionality

1. **User Authentication**
   - Secure login for students and administrators
   - Role-based access (student vs admin views)

2. **Course Registration**
   - Semester/program-based course filtering
   - Real-time conflict detection
   - Credit hour calculation and validation

3. **Academic Tracking**
   - GPA-based credit limit enforcement
   - Prerequisite verification
   - Completed course recording

4. **Admin Panel**
   - Course schedule management
   - Instructor/room assignment
   - Program configuration

---

## 📂 Project Structure

### Frontend Files
```
hakthon/
├── admin_page.php       # Admin control panel
├── home.php             # Student dashboard
├── login.php            # Authentication system
├── register.php         # Course registration interface
├── schedule.php         # Weekly schedule viewer
└── student_page.php     # Academic progress tracker
```

### Database Files
```
hakthon/database/
├── control_table.frm     # Course control structure
├── control_table.ibd     # Course control data
├── electivecourses.frm   # Elective courses structure
├── electivecourses.ibd   # Elective courses data
├── make_schedule.frm     # Schedule template structure
├── make_schedule.ibd     # Schedule template data
├── student_schedule.frm  # Student schedules structure
├── student_schedule.ibd  # Student schedules data
├── students_done.frm     # Completed courses structure
├── students_done.ibd     # Completed courses data
├── subjects.frm          # Subject catalog structure
├── subjects.ibd          # Subject catalog data
├── users.frm             # User accounts structure
└── users.ibd             # User accounts data
```

#### 🔑 Key Tables
- `control_table`: Master course list with prerequisites and credit constraints  
- `make_schedule`: Template schedules by program and semester  
- `student_schedule`: Tracks registered courses per student  
- `students_done`: Stores completed/passed courses  
- `users`: Student and admin account information

---

## 🚀 Getting Started

### Prerequisites
- PHP 7.0+
- MySQL 5.7+
- Web server (Apache or Nginx)

### Installation Steps
1. **Clone the repository**
   ```bash
   git clone https://github.com/your-repo/ai-advisor.git
   cd ai-advisor
   ```

2. **Import the database schema**
   ```bash
   mysql -u root -p hakthon < database/*.sql
   ```

3. **Configure database connection**
   Edit `login.php` and other files with DB access:
   ```php
   $servername = "localhost";
   $username = "your_username";
   $password = "your_password";
   $dbname = "hakthon";
   ```

4. **Run the app**
   - Deploy the project to your web server's `htdocs` or equivalent
   - Access via `http://localhost/ai-advisor/login.php`

---

## 📹 Demo Video
🎥 [Watch Demo – ITA-SDGs Hackathon – Damietta University](https://youtu.be/UHyNWYPCRsQ)

[![Demo Thumbnail](https://img.youtube.com/vi/UHyNWYPCRsQ/0.jpg)](https://youtu.be/UHyNWYPCRsQ)

---

## 📜 License
This project is licensed under the **MIT License** – you're free to use, modify, and distribute it.

---

## ✨ Author
Developed by **Farah Nasr**  
For the **ITA-SDGs Hackathon – Damietta University**