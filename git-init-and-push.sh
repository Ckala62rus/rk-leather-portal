#!/bin/bash
# Инициализация git, первый коммит по плану, теги по выполненным задачам. Запуск из корня проекта.
# Использование: ./git-init-and-push.sh https://github.com/USER/REPO.git

set -e
REMOTE_URL="${1:-}"

if [ -z "$REMOTE_URL" ]; then
  echo "Использование: ./git-init-and-push.sh https://github.com/USER/REPO.git"
  exit 1
fi

if [ -d .git ]; then
  echo "Репозиторий уже инициализирован."
  exit 0
fi

git init
git remote add origin "$REMOTE_URL"
git add .
git commit -m "Корпоративный портал: Docker, Laravel, Inertia, Vue, AD, админка, RkTube, галерея, документы по отделам, пользователи"

# Теги по выполненным задачам из плана (PLAN.md)
git tag task-docker-laravel-inertia-complete
git tag task-admin-crud-complete
git tag task-rktube-gallery-news-video-complete
git tag task-documents-users-permissions-complete
git tag task-docs-production-checklist-complete

echo "Коммит и теги созданы. Отправка: git branch -M main && git push -u origin main --tags"
