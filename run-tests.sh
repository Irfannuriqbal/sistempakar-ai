#!/bin/bash

# Test Script Runner for NLP & Diagnosis System
# Usage: ./run-tests.sh

echo "╔═══════════════════════════════════════════════════════════════╗"
echo "║    NLP & DIAGNOSIS SYSTEM - TEST SUITE RUNNER                  ║"
echo "╚═══════════════════════════════════════════════════════════════╝"
echo ""

# Check if Laravel is installed
if [ ! -f "artisan" ]; then
    echo "❌ Laravel not found. Make sure you're in the project root directory."
    exit 1
fi

echo "Running comprehensive NLP & Diagnosis tests..."
echo ""

# Run the test
php artisan tinker << 'EOF'
include 'tests/manual_test_nlp_diagnosis.php';
EOF

echo ""
echo "✅ Test completed!"
echo ""
echo "📋 For detailed logs, check: storage/logs/laravel.log"
echo "🌐 Start chatbot: php artisan serve"
