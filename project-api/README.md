# REST API with JWT Authentication - Complete Guide

A secure REST API built with Core PHP following MVC architecture, implementing JWT-based authentication, middleware protection, and proper security practices.

## 🚀 Features

- ✅ MVC Architecture
- ✅ JWT Authentication & Authorization
- ✅ Middleware-based Route Protection
- ✅ Password Hashing (bcrypt)
- ✅ Environment Variables (.env)
- ✅ RESTful API Design
- ✅ Input Validation
- ✅ Error Handling
- ✅ CORS Support

## 📁 Project Structure

```
project-api/
│
├── app/
│   ├── controllers/
│   │   ├── AuthController.php       # Authentication logic
│   │   └── PatientController.php    # Patient CRUD operations
│   │
│   ├── models/
│   │   ├── User.php                 # User database model
│   │   └── Patient.php              # Patient database model
│   │
│   ├── middleware/
│   │   ├── AuthMiddleware.php       # JWT verification
│   │   └── JsonMiddleware.php       # JSON request validation
│   │
│   ├── helpers/
│   │   ├── JWT.php                  # JWT encode/decode
│   │   └── Response.php             # Standardized responses
│   │
│   └── core/
│       ├── Database.php             # PDO connection (Singleton)
│       └── Router.php               # Request routing
│
├── config/
│   └── config.php                   # Load .env variables
│
├── public/
│   └── index.php                    # Entry point & routes
│
├── .env                             # Environment variables
├── .htaccess                        # URL rewriting
├── database.sql                     # Database schema
└── README.md                        # This file
```

## ⚙️ Installation & Setup

### 1. Prerequisites

- WAMP/XAMPP Server
- PHP 7.4 or higher
- MySQL 5.7 or higher

### 2. Clone/Copy Project

Copy the `project-api` folder to your WAMP `www` directory:
```
C:\wamp64\www\project-api
```

### 3. Configure Database

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Import `database.sql` file to create database and tables
3. Or run the SQL manually:

```sql
CREATE DATABASE IF NOT EXISTS health_db;
```

Then import the schema.

### 4. Configure Environment

Edit `.env` file (already configured for WAMP):

```env
DB_HOST=localhost
DB_NAME=health_db
DB_USER=root
DB_PASS=

JWT_SECRET=your_super_secret_jwt_key_change_this_in_production
JWT_EXPIRY=3600
```

**⚠️ IMPORTANT**: Change `JWT_SECRET` in production!

### 5. Configure Apache (if needed)

Ensure `mod_rewrite` is enabled in Apache.

In WAMP:
- Left-click WAMP icon
- Apache → Apache Modules → Ensure `rewrite_module` is checked

### 6. Test Installation

Open browser: `http://localhost/project-api/api`

Expected response:
```json
{
  "success": true,
  "message": "REST API is running",
  "data": {
    "version": "1.0.0",
    "timestamp": "2026-02-09 12:00:00"
  }
}
```

## 📚 API Documentation

### Base URL
```
http://localhost/project-api/api
```

---

## 🔓 Public Endpoints (No Authentication)

### 1. Health Check
**GET** `/api`

**Response:**
```json
{
  "success": true,
  "message": "REST API is running",
  "data": {
    "version": "1.0.0",
    "timestamp": "2026-02-09 12:00:00"
  }
}
```

---

### 2. User Registration
**POST** `/api/register`

**Request Headers:**
```
Content-Type: application/json
```

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123"
}
```

**Success Response (201):**
```json
{
  "success": true,
  "message": "User registered successfully",
  "data": {
    "name": "John Doe",
    "email": "john@example.com"
  }
}
```

**Error Response (409):**
```json
{
  "success": false,
  "message": "Email already exists"
}
```

**Validation Error (422):**
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "email": "Email is required",
    "password": "Password must be at least 6 characters"
  }
}
```

---

### 3. User Login
**POST** `/api/login`

**Request Headers:**
```
Content-Type: application/json
```

**Request Body:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
    "token_type": "Bearer",
    "expires_in": 3600,
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com"
    }
  }
}
```

**Error Response (401):**
```json
{
  "success": false,
  "message": "Invalid credentials"
}
```

---

## 🔒 Protected Endpoints (Authentication Required)

**All protected endpoints require:**
```
Authorization: Bearer <your_jwt_token>
```

---

### 4. Get Current User
**GET** `/api/me`

**Request Headers:**
```
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc...
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "User details retrieved",
  "data": {
    "user": {
      "user_id": 1,
      "email": "john@example.com",
      "name": "John Doe",
      "iat": 1707484800,
      "exp": 1707488400
    }
  }
}
```

---

### 5. Get All Patients
**GET** `/api/patients`

**Request Headers:**
```
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc...
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Patients retrieved successfully",
  "data": {
    "patients": [
      {
        "id": 1,
        "name": "Alice Johnson",
        "age": 28,
        "gender": "Female",
        "phone": "1234567890",
        "address": "123 Main St, Springfield",
        "created_at": "2026-02-09 10:00:00",
        "updated_at": "2026-02-09 10:00:00"
      }
    ],
    "count": 1
  }
}
```

---

### 6. Get Single Patient
**GET** `/api/patients/{id}`

Example: `GET /api/patients/1`

**Request Headers:**
```
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc...
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Patient retrieved successfully",
  "data": {
    "patient": {
      "id": 1,
      "name": "Alice Johnson",
      "age": 28,
      "gender": "Female",
      "phone": "1234567890",
      "address": "123 Main St, Springfield",
      "created_at": "2026-02-09 10:00:00",
      "updated_at": "2026-02-09 10:00:00"
    }
  }
}
```

**Error Response (404):**
```json
{
  "success": false,
  "message": "Patient not found"
}
```

---

### 7. Create Patient
**POST** `/api/patients`

**Request Headers:**
```
Content-Type: application/json
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc...
```

**Request Body:**
```json
{
  "name": "Bob Smith",
  "age": 35,
  "gender": "Male",
  "phone": "9876543210",
  "address": "456 Oak Ave, Riverside"
}
```

**Success Response (201):**
```json
{
  "success": true,
  "message": "Patient created successfully",
  "data": {
    "patient": {
      "id": 2,
      "name": "Bob Smith",
      "age": 35,
      "gender": "Male",
      "phone": "9876543210",
      "address": "456 Oak Ave, Riverside",
      "created_at": "2026-02-09 11:00:00",
      "updated_at": "2026-02-09 11:00:00"
    }
  }
}
```

---

### 8. Update Patient
**PUT** `/api/patients/{id}`

Example: `PUT /api/patients/1`

**Request Headers:**
```
Content-Type: application/json
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc...
```

**Request Body:**
```json
{
  "name": "Alice Johnson Updated",
  "age": 29,
  "gender": "Female",
  "phone": "1234567890",
  "address": "123 Main St, Springfield"
}
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Patient updated successfully",
  "data": {
    "patient": {
      "id": 1,
      "name": "Alice Johnson Updated",
      "age": 29,
      "gender": "Female",
      "phone": "1234567890",
      "address": "123 Main St, Springfield",
      "created_at": "2026-02-09 10:00:00",
      "updated_at": "2026-02-09 12:00:00"
    }
  }
}
```

---

### 9. Delete Patient
**DELETE** `/api/patients/{id}`

Example: `DELETE /api/patients/1`

**Request Headers:**
```
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc...
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Patient deleted successfully"
}
```

---

## 🧪 Testing with Postman/Thunder Client

### 1. Test Registration
```
POST http://localhost/project-api/api/register
Content-Type: application/json

{
  "name": "Test User",
  "email": "test@example.com",
  "password": "password123"
}
```

### 2. Test Login
```
POST http://localhost/project-api/api/login
Content-Type: application/json

{
  "email": "test@example.com",
  "password": "password123"
}
```

**Copy the token from response!**

### 3. Test Protected Route
```
GET http://localhost/project-api/api/patients
Authorization: Bearer <paste_token_here>
```

### 4. Test Create Patient
```
POST http://localhost/project-api/api/patients
Content-Type: application/json
Authorization: Bearer <your_token>

{
  "name": "New Patient",
  "age": 30,
  "gender": "Male",
  "phone": "1112223333",
  "address": "789 Elm St"
}
```

---

## 🔐 Security Features

1. **Password Hashing**: Using `PASSWORD_DEFAULT` (bcrypt)
2. **JWT Authentication**: HS256 algorithm with secret key
3. **Token Expiry**: Configurable via .env (default 1 hour)
4. **Input Validation**: All inputs validated before processing
5. **SQL Injection Protection**: Using PDO prepared statements
6. **Environment Variables**: Sensitive data in .env (never commit!)
7. **JSON-only API**: JsonMiddleware ensures proper format

---

## ⚠️ Important Notes

1. **Never commit .env file** - Add to .gitignore
2. **Change JWT_SECRET** in production
3. **Use HTTPS** in production
4. **Enable error logging** instead of display_errors in production
5. **Set proper CORS headers** for production
6. **Rate limiting** recommended for production
7. **Database indexes** recommended for better performance

---

## 🐛 Common Issues & Solutions

### Issue 1: 404 on all routes
**Solution**: Enable `mod_rewrite` in Apache

### Issue 2: Database connection failed
**Solution**: Check .env credentials and ensure MySQL is running

### Issue 3: Invalid JSON error
**Solution**: Ensure `Content-Type: application/json` header is set

### Issue 4: Token expired
**Solution**: Login again to get new token

### Issue 5: Authorization header missing
**Solution**: Add `Authorization: Bearer <token>` header

---

## 📝 Sample Test Data

**Test User (already in database):**
- Email: `john@example.com`
- Password: `password123`

**Sample Patients** (already in database):
- Alice Johnson (ID: 1)
- Bob Smith (ID: 2)
- Carol White (ID: 3)

---

## 📞 Support

For issues or questions, please check:
1. Error logs in browser console
2. PHP error logs
3. Database connection
4. Apache configuration

---

## 🎯 Learning Outcomes

After completing this project, you should understand:

✅ MVC architecture in PHP
✅ RESTful API design principles
✅ JWT authentication flow
✅ Middleware pattern
✅ Database operations with PDO
✅ Password security best practices
✅ Environment variable management
✅ Routing systems
✅ Error handling
✅ API testing

---

**Happy Coding! 🚀**
