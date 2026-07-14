@echo off
REM ===================================================================
REM  StudentDesk - build the GitHub history
REM
REM  BEFORE RUNNING THIS:
REM    1. Install Git for Windows:  https://git-scm.com/download/win
REM       (click Next on everything, defaults are fine)
REM    2. Go to github.com and create a NEW repository named: studentdesk
REM       - make it PUBLIC
REM       - do NOT tick "Add a README" (this script adds one)
REM    3. Copy the repo URL, it looks like:
REM       https://github.com/YOURNAME/studentdesk.git
REM    4. Put this file inside your studentdesk folder, and double-click it.
REM ===================================================================

echo.
echo   StudentDesk - GitHub setup
echo   ==========================
echo.
set /p REPOURL="Paste your GitHub repo URL and press Enter: "
echo.
set /p GHNAME="Your name (for the commits): "
set /p GHMAIL="Your GitHub email: "
echo.

git init
git branch -M main
git config user.name "%GHNAME%"
git config user.email "%GHMAIL%"

echo.
echo   Building commit history...
echo.

git add .gitignore README.md
git commit -m "add readme and gitignore"

git add db.sql
git commit -m "add database schema and sample data"

git add config/db.php
git commit -m "add database connection"

git add includes/auth.php
git commit -m "add login and admin access checks"

git add includes/header.php includes/sidebar.php includes/footer.php includes/helpers.php
git commit -m "add shared header, sidebar, footer and helper functions"

git add assets/style.css
git commit -m "add stylesheet and theme"

git add login.php logout.php index.php
git commit -m "add login and logout with session handling"

git add student/dashboard.php
git commit -m "add student dashboard with status counts"

git add student/new_request.php
git commit -m "add new request form, saves request as pending"

git add student/my_requests.php
git commit -m "add my requests list for the logged in student"

git add student/view_request.php
git commit -m "add student request details page"

git add admin/dashboard.php
git commit -m "add admin dashboard with totals per status"

git add admin/requests.php
git commit -m "add admin requests list with status and service filters"

git add admin/view_request.php
git commit -m "add update request status and admin note"

git add admin/services.php
git commit -m "add services list for admin"

git add admin/add_service.php admin/edit_service.php
git commit -m "add create and edit service"

git add admin/delete_service.php
git commit -m "add delete service with confirmation step"

git add SETUP.txt
git commit -m "add setup instructions"

git add -A
git commit -m "final cleanup" 2>nul

echo.
echo   Pushing to GitHub...
echo.
git remote add origin %REPOURL%
git push -u origin main

echo.
echo   ==========================
echo   DONE. Open your repo on github.com and check the Commits tab.
echo   You should see about 18 commits, not one.
echo.
pause
