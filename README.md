# Student Pick-up Management System

A Laravel REST API application for managing student pick-up operations with RFID card integration, real-time WhatsApp notifications, and comprehensive reporting features.

## 🌐 Live Documentation

**API Documentation:** [https://tap.novarentech.web.id/docs](https://tap.novarentech.web.id/docs)

## 📋 Overview

This system manages student pick-up tracking for educational institutions, featuring:

-   **RFID Card Integration**: Secure card-based authentication for guardians
-   **Real-time Notifications**: Automatic WhatsApp messages to parents/guardians
-   **Student & Guardian Management**: Complete CRUD operations
-   **Pick-up History Tracking**: Detailed logs with filtering capabilities
-   **Export Functionality**: Excel and PDF report generation
-   **Dashboard Analytics**: Real-time statistics and visualization
-   **JWT Authentication**: Secure API access with token-based auth

## 🚀 Features

### Core Functionality

-   **Authentication System**

    -   JWT-based login/logout
    -   Token refresh mechanism
    -   User profile management

-   **Student Management**

    -   Create, read, update, delete students
    -   Search by name or class (A1, A2)
    -   Assign guardians to students

-   **Guardian Management**

    -   Guardian CRUD operations
    -   RFID card activation/deactivation
    -   Phone number validation for WhatsApp
    -   Search by name or card status

-   **Pick-up Tracking**

    -   RFID tap-in system
    -   Automatic duplicate detection (same day)
    -   WhatsApp notification to guardians
    -   Message delivery status tracking
    -   Manual message resend capability

-   **Reporting & Analytics**
    -   Dashboard with real-time statistics
    -   Filter by date, student name, or class
    -   Excel export with styling
    -   PDF export for printing
    -   Hourly pick-up distribution chart

## 🛠️ Technology Stack

-   **Framework**: Laravel 12
-   **Authentication**: JWT (tymon/jwt-auth)
-   **API Documentation**: Scramble
-   **Excel/PDF Export**: Maatwebsite Excel, DomPDF
-   **Notifications**: Fonnte WhatsApp API
-   **Database**: SQLite (configurable)
-   **Queue System**: Database driver

## 📦 Installation

### Prerequisites

-   PHP 8.2 or higher
-   Composer
-   Node.js & NPM

### Setup

1. **Clone the repository**

    ```bash
    git clone <repository-url>
    cd <project-directory>
    ```

2. **Run automated setup**

    ```bash
    composer setup
    ```

    This command will:

    - Install PHP dependencies
    - Copy `.env.example` to `.env`
    - Generate application key
    - Run database migrations
    - Install NPM dependencies
    - Build frontend assets

3. **Configure environment variables**

    Edit `.env` file:

    ```env
    JWT_SECRET=your_jwt_secret
    FONNTE_TOKEN=your_fonnte_api_token
    CARD_TOKEN=your_card_reader_token
    SCANNER_TOKEN=your_scanner_token
    ```

4. **Generate JWT secret**

    ```bash
    php artisan jwt:secret
    ```

5. **Seed the database** (optional)
    ```bash
    php artisan db:seed
    ```

## 📚 API Documentation

### Authentication Endpoints

#### Login

```http
POST /api/login
Content-Type: application/json

{
  "email": "admin@admin.com",
  "password": "password"
}
```

#### Get Profile

```http
GET /api/me
Authorization: Bearer {token}
```

#### Refresh Token

```http
POST /api/refresh
Authorization: Bearer {token}
```

#### Logout

```http
POST /api/logout
Authorization: Bearer {token}
```

### Student Endpoints

#### List All Students

```http
GET /api/students
Authorization: Bearer {token}
```

#### Create Student

```http
POST /api/students
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "John Doe",
  "class": "A1"
}
```

#### Search Students

```http
GET /api/students/search?name=John&class=A1
Authorization: Bearer {token}
```

### Guardian Endpoints

#### List All Guardians

```http
GET /api/guardiants
Authorization: Bearer {token}
```

#### Create Guardian

```http
POST /api/guardiants
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Jane Doe",
  "phone": "6281234567890",
  "student_id": 1
}
```

#### Search Guardians

```http
GET /api/guardiants/search?name=Jane&active=true
Authorization: Bearer {token}
```

### Card Management

#### Reserve Card for Activation

```http
POST /api/card/activate/{guardiant_id}
Authorization: Bearer {token}
```

#### Activate Card (RFID Scanner)

```http
POST /api/card/activate
Content-Type: application/json

{
  "uuid": "card-uuid-from-reader",
  "token": "your_card_token"
}
```

#### Deactivate Card

```http
POST /api/card/deactivate/{guardiant_id}
Authorization: Bearer {token}
```

### Pick-up Tracking

#### Tap In (RFID Entry)

```http
POST /api/tap-in
Content-Type: application/json

{
  "uuid": "card-uuid",
  "token": "your_scanner_token"
}
```

#### Get Pick-up History

```http
GET /api/picks?date=2025-11-24&name=John&class=A1
Authorization: Bearer {token}
```

#### Resend WhatsApp Message

```http
POST /api/picks/resend/{pick_id}
Authorization: Bearer {token}
```

### Dashboard

#### Get Dashboard Statistics

```http
GET /api/dashboard
Authorization: Bearer {token}
```

Response:

```json
{
    "success": true,
    "message": "Success",
    "data": {
        "yet": 5,
        "done": 5,
        "total": 10,
        "system": true,
        "today": [
            { "time": "13:00", "total": 2 },
            { "time": "13:05", "total": 3 }
        ]
    }
}
```

### Export Endpoints

#### Export to Excel

```http
GET /api/export/excel?date=2025-11-24&name=John&class=A1
```

#### Export to PDF

```http
GET /api/export/pdf?date=2025-11-24&name=John&class=A1
```

## 🗄️ Database Structure

### Users Table

-   `id`: Primary key
-   `email`: Unique email address
-   `password`: Hashed password
-   `last`: Last login timestamp

### Students Table

-   `id`: Primary key
-   `name`: Student name
-   `class`: Class designation (A1, A2)

### Guardians Table

-   `id`: Primary key
-   `student_id`: Foreign key to students
-   `name`: Guardian name
-   `phone`: WhatsApp-enabled phone number
-   `code`: RFID card UUID (nullable, unique)

### Picks Table

-   `id`: Primary key
-   `student_id`: Foreign key to students
-   `sended`: WhatsApp message delivery status
-   `created_at`: Pick-up timestamp

## 🔒 Security Features

-   JWT authentication with expiration
-   Token refresh mechanism (2 hours max)
-   Authorization checks for protected routes
-   RFID token validation
-   Scanner token validation
-   Password hashing
-   CSRF protection
-   Rate limiting ready

## 📱 WhatsApp Integration

The system uses Fonnte API for WhatsApp notifications:

1. **Number Validation**: Checks if guardian's number is registered on WhatsApp
2. **Automatic Notification**: Sends message when student is picked up
3. **Message Template**:
    ```
    Halo {guardian_name}, anak Anda {student_name} telah dijemput pada pukul {time}.
    Terima kasih atas perhatian Anda.
    ```
4. **Retry Mechanism**: Failed messages can be resent manually
5. **Delivery Status**: Tracks whether messages were successfully sent

## 🎨 Export Features

### Excel Export

-   Formatted headers with bold text
-   Border styling
-   Center alignment for specific columns
-   Auto-sized columns
-   Professional layout

### PDF Export

-   Same formatting as Excel
-   Optimized margins for printing
-   Centered page layout
-   Ready for physical distribution

## 🔄 Queue Processing

The application uses database-driven queues for:

-   WhatsApp message delivery
-   Card reservation expiration (5 minutes)
-   Scheduled tasks

Queue worker runs automatically in development mode or start manually:

```bash
php artisan queue:listen --tries=1
```

## 📅 Scheduled Tasks

The system includes automatic queue processing:

```php
Schedule::command('queue:work --stop-when-empty')
    ->timezone('Asia/Jakarta')
    ->everySecond();
```

## 🚦 API Response Format

### Success Response

```json
{
    "success": true,
    "message": "Success",
    "data": {}
}
```

### Error Response

```json
{
    "success": false,
    "message": "Error message",
    "data": {}
}
```

### HTTP Status Codes

-   `200`: Success
-   `201`: Created
-   `400`: Bad Request
-   `403`: Forbidden/Unauthorized
-   `404`: Not Found

## 👥 Authors

Built with Laravel by the Novarentech team.

## 🐛 Known Issues & Limitations

-   Classes are limited to A1 and A2 (configurable in validation rules)
-   Single pick-up per student per day (duplicates are automatically removed)
-   WhatsApp notifications require Fonnte API subscription
-   Queue processing requires running queue worker

---

For detailed API documentation and testing, visit: [https://tap.novarentech.web.id/docs](https://tap.novarentech.web.id/docs)
