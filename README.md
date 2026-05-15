Enterprise Authentication & Phone Intelligence Platform
A production-ready, portfolio-grade project demonstrating enterprise-level practices in web authentication and telecommunications data processing.

Features

Task 2: Secure Authentication System (PHP + MySQL)
Secure user registration and login
Password hashing with password_hash()
Prepared statements (SQL injection prevention)
Session management with regeneration
CSRF protection
Input validation and sanitization
Clean, responsive UI (Tailwind CSS)
Professional error handling

Task 3: Network Service Provider Detection (Python)
Detects mobile carrier from phone number
Supports international numbers
CLI + REST API modes
Uses phonenumbers + carrier lookup
Clean, testable code structure
Ready for integration with the PHP system
Tech Stack
Backend: PHP 8.2+, Python 3.11+
Database: MySQL 8.0
Frontend: Tailwind CSS 3.4
Python Libraries: phonenumbers, Flask (for API)
Project Structure


.
├── auth-system/           # PHP Login & Registration System
├── phone-detector/        # Python Carrier Detection Service
├── README.md
└── docker-compose.yml     # (Optional) Easy setup

Quick Start
1. PHP Authentication System
Bash

cd auth-system
# Set up your database (see config/database.php)

2. Python Phone Detector
Bash

cd phone-detector
pip install -r requirements.txt
python app.py          # Runs Flask API on port 5000
# OR
python detector.py --phone +2348031234567
Portfolio Highlights
Follows security best practices (OWASP)
Clean code architecture
Well-documented
Production-ready patterns
Scalable design
This project is ideal for showcasing backend development, security knowledge, and integration skills.
