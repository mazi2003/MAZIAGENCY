# Mazi Agency — XAMPP Quick Launch Script
# Run this after XAMPP is installed
# Right-click -> "Run with PowerShell"

$projectSource = "C:\Users\mazi2\Downloads\filemgr.frs76s.2026-07-18_01_58_58"
$xamppHtdocs   = "C:\xampp\htdocs\mazi"
$xamppDir      = "C:\xampp"

Write-Host "===========================================" -ForegroundColor Cyan
Write-Host "   Mazi Agency — XAMPP Setup Script" -ForegroundColor Yellow
Write-Host "===========================================" -ForegroundColor Cyan
Write-Host ""

# 1. Check XAMPP
if (-not (Test-Path $xamppDir)) {
    Write-Host "❌ XAMPP not found at C:\xampp" -ForegroundColor Red
    Write-Host "Please install XAMPP first from https://www.apachefriends.org/" -ForegroundColor Yellow
    Read-Host "Press Enter to exit"
    exit
}
Write-Host "✅ XAMPP found at C:\xampp" -ForegroundColor Green

# 2. Copy project files
Write-Host ""
Write-Host "📂 Copying project to C:\xampp\htdocs\mazi ..." -ForegroundColor Cyan
if (Test-Path $xamppHtdocs) {
    Remove-Item $xamppHtdocs -Recurse -Force
}
Copy-Item $projectSource $xamppHtdocs -Recurse
Write-Host "✅ Project copied!" -ForegroundColor Green

# 3. Start Apache and MySQL
Write-Host ""
Write-Host "🚀 Starting Apache and MySQL..." -ForegroundColor Cyan
Start-Process "$xamppDir\apache\bin\httpd.exe" -WindowStyle Hidden -ErrorAction SilentlyContinue
Start-Process "$xamppDir\mysql\bin\mysqld.exe" --standalone --WindowStyle Hidden -ErrorAction SilentlyContinue
Start-Sleep -Seconds 3
Write-Host "✅ Apache and MySQL started!" -ForegroundColor Green

# 4. Open browser
Write-Host ""
Write-Host "🌐 Opening browser..." -ForegroundColor Cyan
Start-Sleep -Seconds 1
Start-Process "http://localhost/mazi/setup_local.php"

Write-Host ""
Write-Host "===========================================" -ForegroundColor Cyan
Write-Host "✅ Done! Browser opening setup page..." -ForegroundColor Green
Write-Host ""
Write-Host "Admin Login:" -ForegroundColor Yellow
Write-Host "  URL:      http://localhost/mazi" -ForegroundColor White
Write-Host "  Email:    admin@maziagency.com" -ForegroundColor White
Write-Host "  Password: Mazi@2024" -ForegroundColor White
Write-Host "===========================================" -ForegroundColor Cyan
Write-Host ""
Read-Host "Press Enter to close"
