# Student Pick-up Management System

[![Laravel 12](https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![WhatsApp](https://img.shields.io/badge/Notification-WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://fonnte.com)

> **A project by Novaren Tech**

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


---

## 🏢 About Novaren Tech
Novaren Tech is a digital innovation company that turns ideas into scalable, secure, and reliable technology.

- **Website**: [novarentech.com](https://novarentech.com)
- **Email**: [business@novarentech.com](mailto:business@novarentech.com)

Developed with passion by the Novaren Tech team.
