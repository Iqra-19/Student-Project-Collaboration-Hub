# Technical Documentation

# Student Project Collaboration Hub

## Technology Stack

### Frontend

- HTML5
- CSS3
- Bootstrap 5
- JavaScript (ES6)

### Backend

- PHP 8.x

### Database

- MySQL

### Development Environment

- XAMPP
- Visual Studio Code
- phpMyAdmin
- Git & GitHub

---

# System Architecture

The Student Project Collaboration Hub follows a three-tier architecture.

```
Presentation Layer
        │
        ▼
Frontend (HTML, CSS, Bootstrap, JavaScript)
        │
        ▼
Backend (PHP)
        │
        ▼
Database (MySQL)
```

- **Presentation Layer:** User interface for students, project creators, and administrators.
- **Application Layer:** Handles business logic such as authentication, project management, task assignment, and notifications.
- **Data Layer:** Stores users, projects, tasks, skills, notifications, and contribution records.

---

# Functional Modules

## 1. Authentication Module

### Features

- User Registration
- Login
- Logout
- Forgot Password
- Email Verification
- Student Verification

---

## 2. User Profile Module

### Features

- Personal Information
- Educational Details
- Skills
- Portfolio Links
- GitHub Profile
- LinkedIn Profile
- Resume Upload

---

## 3. Skill Management Module

### Features

- Add Skills
- Edit Skills
- Remove Skills
- Skill Categories
- Experience Level

---

## 4. Project Management Module

### Features

- Create Project
- Update Project
- Delete Project
- Project Requirements
- Team Size
- Project Duration
- Project Status

---

## 5. Project Discovery Module

### Features

- Search Projects
- Filter by Skills
- Filter by Category
- Sort Projects

---

## 6. Join Request Module

### Features

- Send Join Request
- View Requests
- Accept Request
- Reject Request
- Cancel Request

---

## 7. Team Workspace Module

### Features

- Team Members
- Shared Dashboard
- Project Timeline
- Team Resources

---

## 8. Task Management Module

### Features

- Create Tasks
- Assign Tasks
- Update Progress
- Mark Completion
- Deadline Management

---

## 9. Communication Module

### Features

- Team Chat
- Project Announcements
- Discussion Board

---

## 10. Notification Module

### Features

- Join Request Updates
- Task Assignment Notifications
- Project Invitations
- Announcement Alerts

---

## 11. Contribution Tracking Module

### Features

- Activity Logs
- Completed Tasks
- Participation Score
- Contribution History

---

## 12. Rating & Review Module

### Features

- Team Ratings
- Feedback
- Project Reviews

---

## 13. Portfolio Module

### Features

- Completed Projects
- Certificates
- Achievements
- Contribution Summary

---

## 14. Admin Module

### Features

- User Management
- Project Monitoring
- Report Handling
- Verification Approval
- Dashboard Analytics

---

# Database Design

## Users

| Field               | Type         |
| ------------------- | ------------ |
| user_id             | INT (PK)     |
| full_name           | VARCHAR(100) |
| email               | VARCHAR(100) |
| password            | VARCHAR(255) |
| college             | VARCHAR(150) |
| profile_image       | VARCHAR(255) |
| verification_status | ENUM         |
| created_at          | TIMESTAMP    |

---

## Skills

| Field      | Type         |
| ---------- | ------------ |
| skill_id   | INT (PK)     |
| skill_name | VARCHAR(100) |

---

## User_Skills

| Field       | Type     |
| ----------- | -------- |
| id          | INT (PK) |
| user_id     | INT (FK) |
| skill_id    | INT (FK) |
| proficiency | ENUM     |

---

## Projects

| Field           | Type         |
| --------------- | ------------ |
| project_id      | INT (PK)     |
| creator_id      | INT (FK)     |
| title           | VARCHAR(150) |
| description     | TEXT         |
| category        | VARCHAR(100) |
| required_skills | TEXT         |
| team_size       | INT          |
| duration        | VARCHAR(50)  |
| status          | ENUM         |
| created_at      | TIMESTAMP    |

---

## Join_Requests

| Field        | Type      |
| ------------ | --------- |
| request_id   | INT (PK)  |
| project_id   | INT (FK)  |
| applicant_id | INT (FK)  |
| status       | ENUM      |
| applied_at   | TIMESTAMP |

---

## Team_Members

| Field      | Type        |
| ---------- | ----------- |
| member_id  | INT (PK)    |
| project_id | INT (FK)    |
| user_id    | INT (FK)    |
| role       | VARCHAR(50) |

---

## Tasks

| Field       | Type         |
| ----------- | ------------ |
| task_id     | INT (PK)     |
| project_id  | INT (FK)     |
| assigned_to | INT (FK)     |
| title       | VARCHAR(150) |
| description | TEXT         |
| deadline    | DATE         |
| status      | ENUM         |

---

## Notifications

| Field           | Type      |
| --------------- | --------- |
| notification_id | INT (PK)  |
| user_id         | INT (FK)  |
| message         | TEXT      |
| is_read         | BOOLEAN   |
| created_at      | TIMESTAMP |

---

## Reviews

| Field       | Type     |
| ----------- | -------- |
| review_id   | INT (PK) |
| reviewer_id | INT (FK) |
| reviewee_id | INT (FK) |
| rating      | INT      |
| feedback    | TEXT     |

---

# Security Features

- Password Hashing
- Email Verification
- Student Verification Badge
- Session-Based Authentication
- Role-Based Access Control
- Input Validation
- SQL Injection Prevention (Prepared Statements)
- XSS Protection
- CSRF Protection
- File Upload Validation

---

# Workflow

1. User registers an account.
2. Email verification is completed.
3. User updates profile and skills.
4. Project creator creates a new project.
5. Students browse available projects.
6. Interested users submit join requests.
7. Project creator reviews applicants.
8. Selected members join the team workspace.
9. Tasks are assigned and tracked.
10. Team collaborates until project completion.
11. Contributions are recorded.
12. Completed projects are added to user portfolios.

---

# Non-Functional Requirements

## Performance

- Fast page loading
- Efficient database queries

## Scalability

- Supports thousands of users and projects

## Reliability

- Secure authentication
- Data integrity
- Backup support

## Usability

- Responsive interface
- Easy navigation
- Mobile-friendly design

## Maintainability

- Modular code structure
- Reusable components
- Clean documentation

---

# Future Enhancements

- AI-Based Team Recommendation
- GitHub Repository Integration
- Resume Builder
- Internship Recommendations
- Hackathon Discovery
- Video Meeting Integration
- Certificate Generation
- Mobile Application
- Advanced Analytics Dashboard

---

# Conclusion

The Student Project Collaboration Hub provides a centralized platform for students and developers to discover projects, recruit suitable teammates, collaborate effectively, track individual contributions, and build professional portfolios. The modular architecture, secure authentication, structured project management, and scalable design make the system suitable for academic institutions, hackathons, startup teams, and collaborative software development.
