<template>
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="admin-brand">
                <div class="admin-brand-title">Админ-панель</div>
                <div class="admin-brand-subtitle">Корпоративный портал</div>
            </div>

            <nav class="admin-nav">
                <div class="admin-section">КОНТЕНТ</div>
                <Link href="/admin" prefetch class="admin-link" :class="{ active: $page.url === '/admin' }">
                    <i class="bi bi-speedometer2"></i>
                    Главная панель
                </Link>
                <Link href="/admin/news/create" prefetch class="admin-link" :class="{ active: $page.url === '/admin/news/create' }">
                    <i class="bi bi-plus-circle"></i>
                    Создать новость
                </Link>
                <Link href="/admin/news" prefetch class="admin-link" :class="{ active: $page.url === '/admin/news' }">
                    <i class="bi bi-newspaper"></i>
                    Все новости
                </Link>
                <Link href="/admin/documents" prefetch class="admin-link" :class="{ active: $page.url.startsWith('/admin/documents') }">
                    <i class="bi bi-folder2"></i>
                    Документы
                </Link>
                <Link href="/admin/rktube/categories" prefetch class="admin-link" :class="{ active: $page.url.startsWith('/admin/rktube/categories') }">
                    <i class="bi bi-collection-play"></i>
                    RkTube: Категории
                </Link>
                <Link href="/admin/rktube/playlists" prefetch class="admin-link" :class="{ active: $page.url.startsWith('/admin/rktube/playlists') }">
                    <i class="bi bi-list-ul"></i>
                    RkTube: Плейлисты
                </Link>
                <Link href="/admin/gallery" prefetch class="admin-link" :class="{ active: $page.url.startsWith('/admin/gallery') }">
                    <i class="bi bi-images"></i>
                    Фотогалерея
                </Link>
                <Link href="/admin/useful-links" prefetch class="admin-link" :class="{ active: $page.url.startsWith('/admin/useful-links') }">
                    <i class="bi bi-link-45deg"></i>
                    Полезные ресурсы
                </Link>
                <Link href="/admin/departments" class="admin-link is-disabled">
                    <i class="bi bi-diagram-3"></i>
                    Отделы и подразделения
                </Link>

                <div class="admin-section">СПРАВОЧНИКИ</div>
                <Link href="/admin/companies" prefetch class="admin-link" :class="{ active: $page.url.startsWith('/admin/companies') }">
                    <i class="bi bi-building"></i>
                    Компании
                </Link>
                <Link href="/admin/phonebook" prefetch class="admin-link" :class="{ active: $page.url.startsWith('/admin/phonebook') && !$page.url.startsWith('/admin/phonebook-groups') }">
                    <i class="bi bi-telephone"></i>
                    Телефонная книга
                </Link>
                <Link href="/admin/phonebook-groups" prefetch class="admin-link" :class="{ active: $page.url.startsWith('/admin/phonebook-groups') }">
                    <i class="bi bi-collection"></i>
                    Групповые номера
                </Link>
                <Link href="/admin/contacts" prefetch class="admin-link" :class="{ active: $page.url.startsWith('/admin/contacts') }">
                    <i class="bi bi-person-lines-fill"></i>
                    Контакты сотрудников
                </Link>
                <Link href="/admin/birthdays" prefetch class="admin-link" :class="{ active: $page.url.startsWith('/admin/birthdays') }">
                    <i class="bi bi-gift"></i>
                    Дни рождения
                </Link>

                <div class="admin-section">ПОЛЬЗОВАТЕЛИ</div>
                <Link href="/admin/users" prefetch class="admin-link" :class="{ active: $page.url.startsWith('/admin/users') }">
                    <i class="bi bi-people"></i>
                    Пользователи
                </Link>
                <Link href="/admin/roles" class="admin-link is-disabled">
                    <i class="bi bi-shield-check"></i>
                    Роли и права
                </Link>

                <div class="admin-section">НАСТРОЙКИ</div>
                <Link href="/admin/settings" prefetch class="admin-link" :class="{ active: $page.url === '/admin/settings' }">
                    <i class="bi bi-sliders"></i>
                    Настройки портала
                </Link>
                <a href="/horizon" target="_blank" rel="noopener" class="admin-link">
                    <i class="bi bi-diagram-3"></i>
                    Laravel Horizon
                </a>
                <a href="/admin/logs" target="_blank" rel="noopener" class="admin-link">
                    <i class="bi bi-journal-text"></i>
                    Логи (Log Viewer)
                </a>

                <div class="admin-footer">
                    <Link href="/" prefetch class="admin-link">
                        <i class="bi bi-arrow-left-circle"></i>
                        Вернуться на сайт
                    </Link>
                </div>
            </nav>
        </aside>

        <div class="admin-content">
            <header class="admin-topbar">
                <div class="admin-topbar-title">
                    <slot name="title" />
                </div>
                <div class="admin-topbar-actions">
                    <div class="admin-user">
                        Администратор: <strong>{{ $page.props.auth.user?.name || '—' }}</strong>
                    </div>
                    <Link href="/" class="admin-view-site">
                        <i class="bi bi-eye"></i>
                        Просмотр сайта
                    </Link>
                </div>
            </header>

            <main class="admin-main">
                <slot />
            </main>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<style scoped>
.admin-layout {
    min-height: 100vh;
    display: flex;
    background: #f5f7fb;
}

.admin-sidebar {
    width: 260px;
    background: #1f2937;
    color: #cbd5f5;
    display: flex;
    flex-direction: column;
}

.admin-brand {
    padding: 20px 18px;
    background: #7c2d36;
    color: #fff;
}

.admin-brand-title {
    font-weight: 700;
    font-size: 0.95rem;
}

.admin-brand-subtitle {
    font-size: 0.75rem;
    opacity: 0.85;
}

.admin-nav {
    padding: 12px 10px 18px;
    display: flex;
    flex-direction: column;
    gap: 4px;
    flex: 1;
}

.admin-section {
    margin: 12px 8px 6px;
    font-size: 0.65rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: rgba(203, 213, 245, 0.6);
}

.admin-link {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 8px;
    text-decoration: none;
    color: #cbd5f5;
    font-size: 0.85rem;
    transition: background 0.15s ease, color 0.15s ease;
}

.admin-link i {
    width: 18px;
    text-align: center;
}

.admin-link:hover {
    background: rgba(255, 255, 255, 0.08);
    color: #fff;
}

.admin-link.active {
    background: rgba(124, 45, 54, 0.35);
    color: #fff;
}

.admin-link.is-disabled {
    opacity: 0.45;
    cursor: default;
    pointer-events: none;
}

.admin-footer {
    margin-top: auto;
}

.admin-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.admin-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 24px;
    background: #fff;
    border-bottom: 1px solid #e5e7eb;
}

.admin-topbar-title {
    font-size: 1.2rem;
    font-weight: 600;
    color: #111827;
}

.admin-topbar-actions {
    display: flex;
    align-items: center;
    gap: 16px;
    font-size: 0.85rem;
    color: #6b7280;
}

.admin-view-site {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border: 1px solid #e5e7eb;
    padding: 6px 12px;
    border-radius: 8px;
    text-decoration: none;
    color: #374151;
    background: #fff;
    transition: border-color 0.15s ease, color 0.15s ease;
}

.admin-view-site:hover {
    border-color: #7c2d36;
    color: #7c2d36;
}

.admin-main {
    padding: 22px 24px 40px;
}
</style>
