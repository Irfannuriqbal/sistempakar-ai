# 🧪 Testing Guide - NLP & Diagnosis System

Panduan lengkap untuk testing sistem Pakar NLP Diagnosa Hardware Laptop sebelum submit UAS.

---

## ⚡ Quick Start Testing (5 menit)

### Requirement

- PHP 8.2+
- Laravel 11 sudah di-setup
- Database seeded

### Step 1: Verifikasi Setup

```bash
cd c:\laragon\www\sistem-pakar

# Check database
php artisan tinker
>>> App\Models\Gejala::count()
>>> App\Models\Rule::count()
>>> exit
```

Expected: Minimal 30 Gejala, 20 Rules

### Step 2: Jalankan Test Suite

```bash
# Windows
run-tests.bat

# Linux/Mac
bash run-tests.sh
```

Output akan menampilkan:

- ✅/❌ Database setup status
- ✅/❌ Gemini connection (jika API key ada)
- ✅/❌ Local fallback test
- ✅/❌ NLP extraction scores
- ✅/❌ Diagnosis accuracy

### Step 3: Test Chatbot Manual

```bash
# Start Laravel dev server
php artisan serve

# Buka browser
http://localhost:8000

# Login atau register
# Akses: User → Chatbot

# Test input:
- "Laptop panas"
- "Layar gelap"
- "Laptop rusak" (should trigger clarification)
```

---

## 📊 Detailed Testing Scenarios

### Skenario 1: Keluhan Spesifik - Thermal Problem

**Input:**

```
"Laptop panas banget, kipas berisik, sering mati saat main game"
```

**Expected NLP Output:**

```json
{
    "gejala": ["cepat_panas", "kipas_berisik", "mati_saat_beban_berat"],
    "source": "gemini" // atau "local"
}
```

**Expected Diagnosis:**

```
Diagnosis: Masalah Pendingin / Thermal
Confidence: 66-100%
Matched Gejala: 2-3 dari 3
```

**Validation Checklist:**

- [ ] NLP ekstrak minimal 2 gejala
- [ ] Diagnosis mengidentifikasi Thermal
- [ ] Confidence score > 50%
- [ ] Solusi ditampilkan dengan detail
- [ ] Log menunjukkan Gemini/Local source

---

### Skenario 2: Keluhan Vague - Clarification

**Input:**

```
"Laptop rusak deh"
```

**Expected NLP Output:**

```json
{
    "gejala": [],
    "message": "..."
}
```

**Expected Response:**

```
Saya perlu informasi tambahan untuk membantu diagnosis.

Bagian mana yang bermasalah?
• Layar
• Keyboard
• ...
• Tidak bisa menyala
```

**Validation Checklist:**

- [ ] Tidak ada false positive diagnosis
- [ ] Clarification options muncul
- [ ] User bisa pilih kategori
- [ ] Source: "local"

---

### Skenario 3: Display Problem

**Input:**

```
"Screen saya hitam, tidak ada tampilan"
```

**Expected NLP Output:**

```json
{
    "gejala": ["layar_gelap"],
    "source": "gemini" // atau "local"
}
```

**Expected Diagnosis:**

```
Diagnosis: Kerusakan Layar LCD / Display
Confidence: 50-80%
```

**Validation Checklist:**

- [ ] Terdeteksi layar_gelap
- [ ] Diagnosis menunjuk ke display problem
- [ ] Solusi sesuai (bukan thermal)

---

### Skenario 4: Audio Problem

**Input:**

```
"Mic tidak terdeteksi, tapi speaker OK"
```

**Expected NLP Output:**

```json
{
    "gejala": ["mikrofon_tidak_terdeteksi"],
    "source": "gemini" // atau "local"
}
```

**Expected Diagnosis:**

```
Diagnosis: Kerusakan Mikrofon
Confidence: 50-70%
```

---

## 🔍 Logging & Debugging

### Check Request Logs

```bash
# Terminal 1: Follow logs
tail -f storage/logs/laravel.log

# Terminal 2: Trigger request
curl -X POST http://localhost:8000/user/chatbot/extract-gejala \
  -H "Content-Type: application/json" \
  -d '{"message": "laptop panas"}'
```

### Expected Log Entries

**Gemini Success:**

```
[timestamp] INFO: Gemini request start [model, input_length, prompt_snippet]
[timestamp] INFO: Gemini request completed [status, source:gemini, json]
```

**Gemini Rate Limited:**

```
[timestamp] WARNING: Gemini rate limited, using local fallback
```

**Gemini Failed:**

```
[timestamp] WARNING: Gemini response unsuccessful, using local fallback [status]
[timestamp] WARNING: Gemini response parsing failed, using local fallback
```

**Local Fallback (No API Key):**

```
[timestamp] WARNING: Gemini API key missing, using local fallback
```

---

## 📋 Test Cases Template

Gunakan template ini untuk dokumentasi test results:

```markdown
## Test Case: [Nama Test]

**Date:** [Tanggal]
**Tester:** [Nama]
**Environment:** [Local/Server]

### Input

- User Message: "..."
- Expected Gejala: ["...", "..."]
- Expected Diagnosis: "..."

### Execution

- [ ] NLP extraction success
- [ ] Gejala mapping correct
- [ ] Diagnosis accurate
- [ ] Source logged correctly

### Result

- Actual Gejala: ["...", "..."]
- Actual Diagnosis: "..."
- Confidence: XX%
- Source: gemini/local

### Screenshots

- Screenshot 1: NLP extraction
- Screenshot 2: Diagnosis result
- Screenshot 3: Log output

### Status

- ✅ PASS / ❌ FAIL

### Notes

[Additional observations]
```

---

## 🎯 Acceptance Criteria

Sistem harus pass semua test ini untuk siap submit UAS:

### ✅ Mandatory Tests

- [ ] Database seeding: ≥ 30 gejala, ≥ 20 rules
- [ ] NLP extraction: ≥ 75% accuracy pada test cases
- [ ] Diagnosis engine: ≥ 80% accuracy pada test cases
- [ ] Local fallback: berfungsi tanpa Gemini API key
- [ ] Clarification: trigger pada keluhan vague
- [ ] Logging: semua event tercatat di laravel.log
- [ ] No crashes: sistem stabil untuk 20+ test iterations

### ✅ Strongly Recommended Tests

- [ ] Gemini API connection test: /test-gemini endpoint
- [ ] Response time: < 5 detik dengan Gemini, < 100ms local
- [ ] Concurrent users: minimal 5 users simultaneous
- [ ] Admin panel: create/edit/delete gejala & rules
- [ ] User history: riwayat diagnosis tersimpan

### ⭐ Nice-to-Have Tests

- [ ] Performance under load (20+ concurrent requests)
- [ ] CSS/UI responsive di mobile
- [ ] Error handling & recovery
- [ ] API rate limit handling

---

## 🐛 Common Issues & Fixes

### Issue 1: "Gejala not found in database"

**Fix:**

```bash
php artisan db:seed --class=GejalaSeeder
php artisan db:seed --class=RuleSeeder
```

### Issue 2: "Gemini API connection timeout"

**Fix:**

- Check internet connection
- Check API key validity
- Wait 1-2 minutes (rate limit)
- Check Gemini quota in Google Console

### Issue 3: "Diagnosis always empty"

**Fix:**

```bash
php artisan tinker
>>> App\Models\Rule::with('gejalas')->count()
>>> App\Models\Gejala::count()
```

Ensure rules dan gejala exist dan properly linked.

### Issue 4: "Source always 'local' even with API key"

**Fix:**

- Check `.env` has `GEMINI_API_KEY=...`
- Run `php artisan config:cache` (clear cache)
- Check API key in Google Console is still active
- Test with `/test-gemini` endpoint

---

## 📸 Screenshot Evidence Checklist

Dokumentasikan dengan screenshot:

- [ ] NLP extraction dengan Gemini success
- [ ] NLP extraction dengan local fallback
- [ ] Diagnosis result (thermal problem)
- [ ] Diagnosis result (display problem)
- [ ] Clarification options (vague input)
- [ ] Admin panel - manage gejala
- [ ] Admin panel - manage rules
- [ ] Logs showing Gemini request/response
- [ ] Test script output
- [ ] /test-gemini endpoint response

---

## 📝 Final Submission Checklist

Sebelum submit ke dosen:

- [ ] README.md lengkap
- [ ] ARCHITECTURE_AND_TESTING.md lengkap
- [ ] Test script berjalan tanpa error
- [ ] Minimal 10 test cases documented dengan screenshot
- [ ] Database seeded dengan data lengkap
- [ ] Logs menunjukkan NLP activity
- [ ] `.env` sudah dikonfigurasi (optional API key)
- [ ] Semua source code ter-commit dengan git
- [ ] No hardcoded credentials di code
- [ ] No sensitive data di public folder

---

## 🎓 Presentation Tips

Saat present ke dosen:

1. **Show Architecture Diagram**
    - Jelaskan NLP pipeline
    - Jelaskan backward chaining
    - Jelaskan fallback mechanism

2. **Live Demo**
    - Jalankan `/test-gemini` endpoint
    - Input beberapa test cases di chatbot
    - Tunjukkan riwayat diagnosis
    - Tunjukkan admin panel

3. **Show Logs**
    - Tunjukkan Gemini request/response di logs
    - Tunjukkan fallback mechanism bekerja
    - Tunjukkan source tracking

4. **Test Results**
    - Tunjukkan test suite output
    - Tunjukkan accuracy scores
    - Tunjukkan comparison Gemini vs Local

---

## 💡 Pro Tips

1. **Keep detailed notes** saat testing untuk dokumentasi
2. **Screenshot everything** sebagai evidence
3. **Test edge cases**: empty input, very long input, special characters
4. **Monitor logs** continuously saat testing
5. **Back up database** sebelum melakukan destructive tests
6. **Test both with & without API key** untuk membuktikan fallback

---

**Happy Testing! 🚀**

Jika ada yang tidak jelas, refer ke ARCHITECTURE_AND_TESTING.md atau check laravel.log untuk debugging.
