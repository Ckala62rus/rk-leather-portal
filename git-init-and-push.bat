@echo off
chcp 65001 >nul
set REMOTE_URL=%~1
if "%REMOTE_URL%"=="" (
  echo Использование: git-init-and-push.bat https://github.com/USER/REPO.git
  exit /b 1
)
if exist .git (
  echo Репозиторий уже инициализирован.
  exit /b 0
)
git init
git remote add origin "%REMOTE_URL%"
git add .
git commit -m "Корпоративный портал: Docker, Laravel, Inertia, Vue, AD, админка, RkTube, галерея, документы по отделам, пользователи"
git tag task-docker-laravel-inertia-complete
git tag task-admin-crud-complete
git tag task-rktube-gallery-news-video-complete
git tag task-documents-users-permissions-complete
git tag task-docs-production-checklist-complete
echo Коммит и теги созданы. Отправка: git branch -M main ^&^& git push -u origin main --tags
