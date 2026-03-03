# West Prime Horizon Institute Inc. (WPHII) Enrollment System

> [!WARNING]
> **UNDER PRODUCTION**: This system is currently in active development. Features and UI are subject to change. Some advanced analytics and reporting functions are being processed.

## 📖 About the System
The WPHII Enrollment System is a modern, high-contrast, and mobile-responsive web application designed to streamline the academic registration process for West Prime Horizon Institute Inc. It provides a seamless interface for both prospective students to apply and administrators to manage institutional data.

The system emphasizes a **premium, clean, and boxy aesthetic**, ensuring clarity and professional appeal across all portals.

## 🛠 Tech Stack
- **Backend**: PHP 8.x (Procedural)
- **Database**: MySQL (MariaDB)
- **Frontend**: 
    - HTML5 & CSS3 (Vanilla)
    - Bootstrap 5 (UI Framework)
    - jQuery (AJAX & Interactivity)
- **Utilities**:
    - **Chart.js**: Enrollment data visualization.
    - **SweetAlert2**: Modern user feedback & notifications.
    - **Font Awesome 6**: Vector icons.
    - **Animate.css**: Subtle UI transitions.

## ✨ Core Functions

### 👨‍🎓 Student Portal
- **3-Step Smart Enrollment**: A guided process covering Personal, Contact, and Account details.
- **Application Tracking**: Real-time status monitoring (Pending, Approved, Rejected).
- **Secure Authentication**: Multi-identifier login (Email or Username).

### 👩‍💼 Administrator Suite
- **Insights Hub**: Dashboard with key institutional metrics and enrollment trends.
- **Student Registry**: Complete management of student applications with detailed dossiers.
- **Academic Configuration**:
    - **Programs**: Manage College Courses and Senior High Strands.
    - **Sections**: Organize students into institutional class groupings.
    - **Subjects**: Define and manage curricula per academic program.

## 🚀 Getting Started

### Prerequisites
- **XAMPP** or any local PHP/MySQL environment.
- PHP version 7.4 or higher.

### Installation & Setup
1. **Clone the Repository**:
   ```bash
   git clone [repository-url]
   ```
2. **Move to Web Root**:
   Place the `Enrollment_System` folder inside your `htdocs` (XAMPP) or `www` directory.
   
3. **Database Setup**:
   - Open **phpMyAdmin**.
   - Create a new database named `wphi_enrollment_db`.
   - Import the `database/schema.sql` file provided in the repository.

4. **Configuration**:
   - Check `includes/db_conn.php` to ensure the database credentials match your local setup.

### Default Credentials
| Role | Username | Email | Password |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin` | `admin@wphii.edu.ph` | `admin123` |

## 📐 Design Principles
- **Strict 3-Color Palette**: Emerald Green, Charcoal, and Pure White.
- **Box-Clean Layout**: Unified container components for consistent spacing.
- **Single Logo Policy**: Streamlined branding focused on the navigation header.

---
&copy; 2026 West Prime Horizon Institute Inc. | *Excellence Beyond Frontiers*
