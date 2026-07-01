# 🚀 QUICK START GUIDE

Panduan singkat untuk **setup, run, dan test** sistem dalam **< 10 menit**.

---

## 📦 Prerequisites

```
✓ PHP 8.2+
✓ Laravel 11
✓ MySQL/MariaDB
✓ Composer
✓ (Optional) Google Gemini API Key
```

---

## ⚡ Setup (3 menit)

### 1. Install & Configure

```bash
cd c:\laragon\www\sistem-pakar

# Install dependencies
composer install

# Setup environment
cp .env.example .env
php artisan key:generate

# Configure database (update .env DB_* values)
# DB_HOST=localhost
# DB_DATABASE=sistem_pakar
# DB_USERNAME=root
# DB_PASSWORD=
```

### 2. Database & Seeding

```bash
# Create database & tables
php artisan migrate

# Seed data (30+ gejala, 10+ kerusakan, 20+ rules)
php artisan db:seed
```

### 3. (Optional) Add Gemini API

Edit `.env`:

```
GEMINI_API_KEY=your-api-key-here
```

**Tanpa API key?** Sistem tetap bekerja dengan local fallback ✅

---

## 🎮 Run (2 menit)

```bash
# Start server
php artisan serve

# Browser: http://localhost:8000
```

---

## 🧪 Test (3 menit)

### Option 1: Automated Test Suite

```bash
# Windows
run-tests.bat

# Linux/Mac
bash run-tests.sh
```

### Option 2: Manual Testing

**Test 1: Check Gemini Connection**

```
http://localhost:8000/test-gemini
```

Expected: "Gemini Connection OK" atau error message

**Test 2: Chatbot Diagnosis**

```
1. Login / Register
2. Go to: User → Chatbot
3. Input: "Laptop panas"
4. Expected: Diagnosis dengan "Masalah Pendingin"
```

**Test 3: Check Logs**

```bash
tail -f storage/logs/laravel.log

# Should see entries like:
# "Gemini request start"
# "Gemini request completed" atau "LOCAL_FALLBACK_USED"
```

---

## 📊 Expected Results

| Test           | Expected                         | Status |
| -------------- | -------------------------------- | ------ |
| Database       | 30+ Gejala, 20+ Rules            | ✅     |
| NLP Extraction | "laptop panas" → ["cepat_panas"] | ✅     |
| Diagnosis      | Gejala → Kerusakan + Confidence  | ✅     |
| Fallback       | Berfungsi tanpa API key          | ✅     |
| Clarification  | Trigger pada input vague         | ✅     |
| Logging        | Semua event tercatat             | ✅     |

---

## 🎯 Key Files for Evaluator

- 📄 `README.md` — Project overview & features
- 🏗️ `ARCHITECTURE_AND_TESTING.md` — Architecture & detailed guide
- 🧪 `TESTING_GUIDE.md` — Testing procedures & checklist
- ⚙️ `app/Services/GeminiService.php` — NLP + Fallback logic
- 🔗 `app/Services/BackwardChainingService.php` — Diagnosis engine
- 📊 `run-tests.bat/sh` — Automated test suite

---

## 🐞 Troubleshooting

### "Database error"

```bash
php artisan migrate:reset
php artisan migrate
php artisan db:seed
```

### "No symptoms detected"

- Check database seeded properly
- Verify gejala exist: `php artisan tinker` → `Gejala::count()`

### "Gemini fails but local works"

- This is OK! System automatically falls back to local
- Check `.env` for API key

### "Tests won't run"

```bash
# Clear cache
php artisan config:cache

# Try again
run-tests.bat
```

---

## ✅ Submission Checklist

- [ ] `php artisan serve` runs without errors
- [ ] Chatbot works (test input & get diagnosis)
- [ ] Logs show NLP activity
- [ ] Test suite passes
- [ ] README & documentation complete
- [ ] No hardcoded secrets in code
- [ ] `.env` configured (optional Gemini key)

---

## 📞 Support Files

For more details, refer to:

1. **Setup Issues** → README.md → "Setup & Installation"
2. **Architecture Questions** → ARCHITECTURE_AND_TESTING.md → "Arsitektur Sistem"
3. **Testing Guide** → TESTING_GUIDE.md → "Detailed Testing Scenarios"
4. **API Documentation** → ARCHITECTURE_AND_TESTING.md → "API Endpoints"
5. **Debugging** → ARCHITECTURE_AND_TESTING.md → "Troubleshooting"

---

## 🎓 For Evaluator

**TL;DR:**

Ini adalah sistem pakar dengan:

- **NLP**: Gemini API + local fallback keyword matching
- **Diagnosis**: Backward chaining dengan rule-based reasoning
- **Fallback**: 100% functional tanpa API key (local NLP + diagnosis tetap jalan)
- **Logging**: Transparent tracking dari Gemini vs local source

Run: `php artisan serve` → test di http://localhost:8000/user/chatbot

Untuk full automation: `run-tests.bat` → lihat hasil & logs

---

**Silakan di-test! 🚀**

For quick demo:

```
Input: "Laptop panas dan kipas berisik"
Expected: Diagnosis = "Masalah Pendingin / Thermal"
```
