<template>
    <nav class="main-nav navbar navbar-expand-lg">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <Link href="/" class="nav-link" :class="{ active: $page.url === '/' }">
                            Главная
                        </Link>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Новости</a>
                        <ul class="dropdown-menu">
                            <li>
                                <Link href="/news" class="dropdown-item" :class="{ active: $page.url.startsWith('/news') }">
                                    Все новости
                                </Link>
                            </li>
                            <li><a class="dropdown-item" href="#">Новости компании</a></li>
                            <li><a class="dropdown-item" href="#">Объявления</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Медиа</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Фотогалерея</a></li>
                            <li><a class="dropdown-item" href="#">Видео</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Электронные пропуска</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Документооборот 2.0</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Полезные ресурсы</a>
                        <ul class="dropdown-menu">
                            <li>
                                <Link href="/phonebook" class="dropdown-item" :class="{ active: $page.url === '/phonebook' }">
                                    Телефонный справочник
                                </Link>
                            </li>
                            <li>
                                <Link href="/phonebook-group" class="dropdown-item" :class="{ active: $page.url === '/phonebook-group' }">
                                    Групповые номера
                                </Link>
                            </li>
                            <li>
                                <Link href="/documents" class="dropdown-item" :class="{ active: $page.url === '/documents' }">
                                    Документы
                                </Link>
                            </li>
                        </ul>
                    </li>
                </ul>
                
                <!-- Панель полезных ссылок -->
                <div class="useful-links-panel">
                    <div class="useful-link-item">
                        <Link href="/director-line" class="useful-link-btn">
                            <i class="bi bi-chat-dots"></i>
                            <span>Прямая линия</span>
                        </Link>
                    </div>
                    <div class="useful-link-item">
                        <button class="useful-link-btn">
                            <i class="bi bi-link-45deg"></i>
                            <span>Полезные ссылки</span>
                            <i class="bi bi-chevron-down" style="font-size: 0.7rem;"></i>
                        </button>
                        <div class="useful-link-dropdown">
                            <a href="#" class="useful-link-dropdown-item">
                                <i class="bi bi-calendar-check"></i>
                                Календарь событий
                            </a>
                            <a href="#" class="useful-link-dropdown-item">
                                <i class="bi bi-file-earmark-text"></i>
                                Шаблоны документов
                            </a>
                            <a href="#" class="useful-link-dropdown-item">
                                <i class="bi bi-question-circle"></i>
                                База знаний
                            </a>
                            <a href="#" class="useful-link-dropdown-item">
                                <i class="bi bi-headset"></i>
                                Техподдержка
                            </a>
                            <a href="#" class="useful-link-dropdown-item">
                                <i class="bi bi-envelope"></i>
                                Корпоративная почта
                            </a>
                            <a href="#" class="useful-link-dropdown-item">
                                <i class="bi bi-cloud"></i>
                                Облачное хранилище
                            </a>
                        </div>
                    </div>
                    <div class="useful-link-item">
                        <button class="useful-link-btn">
                            <i class="bi bi-tools"></i>
                            <span>Инструменты</span>
                            <i class="bi bi-chevron-down" style="font-size: 0.7rem;"></i>
                        </button>
                        <div class="useful-link-dropdown">
                            <a href="#" class="useful-link-dropdown-item">
                                <i class="bi bi-calculator"></i>
                                Калькулятор отпусков
                            </a>
                            <a href="#" class="useful-link-dropdown-item">
                                <i class="bi bi-receipt"></i>
                                Заявки и справки
                            </a>
                            <a href="#" class="useful-link-dropdown-item">
                                <i class="bi bi-clipboard-check"></i>
                                Опросы и анкеты
                            </a>
                            <a href="#" class="useful-link-dropdown-item">
                                <i class="bi bi-graph-up"></i>
                                Отчеты и аналитика
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<style scoped>
.main-nav {
    background: var(--bg-glass);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-bottom: 1px solid var(--border-color);
    padding: 0;
}

.main-nav .navbar-nav {
    gap: 4px;
}

.main-nav .nav-link {
    color: var(--text-medium) !important;
    font-weight: 500;
    font-size: 0.875rem;
    padding: 14px 18px !important;
    border-radius: 8px;
    transition: all 0.15s ease;
}

.main-nav .nav-link:hover {
    color: var(--primary-color) !important;
    background: rgba(124, 45, 54, 0.06);
}

.main-nav .nav-link.active {
    color: var(--primary-color) !important;
    background: rgba(124, 45, 54, 0.1);
}

.main-nav .dropdown-menu {
    border: 1px solid var(--border-color);
    border-radius: 12px;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    padding: 8px;
    margin-top: 4px;
    background: var(--bg-light);
}

.main-nav .dropdown-item {
    color: var(--text-medium);
    font-size: 0.875rem;
    padding: 10px 14px;
    border-radius: 8px;
    transition: all 0.15s ease;
}

.main-nav .dropdown-item:hover {
    background: rgba(124, 45, 54, 0.08);
    color: var(--primary-color);
}

.main-nav .nav-item.dropdown:hover > .dropdown-menu {
    display: block;
}

.useful-links-panel {
    display: flex;
    gap: 8px;
    align-items: center;
    margin-left: auto;
}

.useful-link-item {
    position: relative;
}

.useful-link-btn {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 10px 16px;
    color: var(--text-medium);
    text-decoration: none;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 500;
    transition: all 0.15s ease;
    border: none;
    background: transparent;
    cursor: pointer;
}

.useful-link-btn:hover {
    color: var(--primary-color);
    background: rgba(124, 45, 54, 0.06);
}

.useful-link-dropdown {
    position: absolute;
    top: 100%;
    right: 0;
    min-width: 220px;
    background: var(--bg-light);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    padding: 8px;
    margin-top: 8px;
    display: none;
    z-index: 1000;
}

.useful-link-item:hover .useful-link-dropdown {
    display: block;
    animation: fadeInDown 0.2s ease;
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.useful-link-dropdown-item {
    display: block;
    padding: 10px 14px;
    color: var(--text-medium);
    text-decoration: none;
    border-radius: 8px;
    font-size: 0.875rem;
    transition: all 0.15s ease;
}

.useful-link-dropdown-item:hover {
    background: rgba(124, 45, 54, 0.08);
    color: var(--primary-color);
}

.useful-link-dropdown-item i {
    width: 20px;
    margin-right: 8px;
    color: var(--primary-color);
    opacity: 0.7;
}
</style>
