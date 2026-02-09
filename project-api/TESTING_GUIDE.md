# Quick Testing Guide

## Setup Steps

1. **Copy project to WAMP**
   ```
   C:\wamp64\www\project-api
   ```

2. **Import Database**
   - Open phpMyAdmin: http://localhost/phpmyadmin
   - Import `database.sql` file

3. **Start WAMP Server**
   - Ensure Apache and MySQL are running (green icon)

4. **Test API**
   - Open browser: http://localhost/project-api/api
   - Should see: "REST API is running"

---

## Testing Flow (Postman/Thunder Client)

### Step 1: Register a New User

**Request:**
```
POST http://localhost/project-api/api/register
Content-Type: application/json

Body:
{
  "name": "Test User",
  "email": "test@example.com",
  "password": "password123"
}
```

**Expected:** Success message with user details

---

### Step 2: Login

**Request:**
```
POST http://localhost/project-api/api/login
Content-Type: application/json

Body:
{
  "email": "test@example.com",
  "password": "password123"
}
```

**Expected:** JWT token in response
**Action:** Copy the token!

---

### Step 3: Get All Patients (Protected Route)

**Request:**
```
GET http://localhost/project-api/api/patients
Authorization: Bearer <paste_your_token_here>
```

**Expected:** List of patients

---

### Step 4: Create Patient (Protected Route)

**Request:**
```
POST http://localhost/project-api/api/patients
Content-Type: application/json
Authorization: Bearer <your_token>

Body:
{
  "name": "New Patient",
  "age": 30,
  "gender": "Male",
  "phone": "1112223333",
  "address": "789 Elm St"
}
```

**Expected:** Success with created patient details

---

### Step 5: Update Patient

**Request:**
```
PUT http://localhost/project-api/api/patients/1
Content-Type: application/json
Authorization: Bearer <your_token>

Body:
{
  "name": "Updated Name",
  "age": 31,
  "gender": "Male",
  "phone": "1112223333",
  "address": "Updated Address"
}
```

**Expected:** Success with updated patient

---

### Step 6: Delete Patient

**Request:**
```
DELETE http://localhost/project-api/api/patients/1
Authorization: Bearer <your_token>
```

**Expected:** Success message

---

## Test Cases to Verify

### ✅ Authentication Tests

1. **Register with duplicate email** → Should return 409 error
2. **Register with invalid email** → Should return validation error
3. **Register with short password** → Should return validation error
4. **Login with wrong password** → Should return 401 error
5. **Login with non-existent email** → Should return 401 error
6. **Successful login** → Should return token

### ✅ Authorization Tests

7. **Access protected route without token** → Should return 401
8. **Access protected route with invalid token** → Should return 401
9. **Access protected route with expired token** → Should return 401
10. **Access protected route with valid token** → Should return data

### ✅ Patient CRUD Tests

11. **Get all patients with valid token** → Should return list
12. **Get single patient that doesn't exist** → Should return 404
13. **Create patient with missing fields** → Should return validation error
14. **Create patient with valid data** → Should create and return patient
15. **Update patient with valid data** → Should update and return patient
16. **Delete patient** → Should delete successfully

### ✅ Middleware Tests

17. **POST request without Content-Type header** → Should return 400
18. **POST request with invalid JSON** → Should return 400
19. **POST request with empty body** → Should return 400

---

## Using Postman Collection

1. Import `postman_collection.json` into Postman
2. The collection automatically saves the token after login
3. All protected routes will use the saved token
4. Just run the requests in order!

---

## Troubleshooting

**Issue:** 404 on all routes
- **Fix:** Check if `mod_rewrite` is enabled in Apache
- **WAMP:** Left-click icon → Apache → Modules → rewrite_module

**Issue:** Database connection error
- **Fix:** Verify MySQL is running and .env credentials are correct

**Issue:** Token expired
- **Fix:** Login again to get a new token

**Issue:** CORS error (if testing from frontend)
- **Fix:** Headers are already set in index.php

---

## Quick Commands for Testing

**Health Check:**
```bash
curl http://localhost/project-api/api
```

**Register:**
```bash
curl -X POST http://localhost/project-api/api/register \
  -H "Content-Type: application/json" \
  -d '{"name":"Test","email":"test@test.com","password":"password123"}'
```

**Login:**
```bash
curl -X POST http://localhost/project-api/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@test.com","password":"password123"}'
```

**Get Patients (replace TOKEN):**
```bash
curl http://localhost/project-api/api/patients \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

---

**Happy Testing! 🧪**
