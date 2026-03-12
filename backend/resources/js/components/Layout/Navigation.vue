<template>
    <nav class="main-nav navbar navbar-expand-lg">
        <div class="container">
            <div class="navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <Link href="/" class="nav-link" prefetch :class="{ active: $page.url === '/' }">
                            Главная
                        </Link>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" @click.prevent>Новости</a>
                        <ul class="dropdown-menu">
                            <li>
                                <Link href="/news" class="dropdown-item" prefetch :class="{ active: $page.url.startsWith('/news') }">
                                    Все новости
                                </Link>
                            </li>
                            <li><a class="dropdown-item" href="#">Новости компании</a></li>
                            <li><a class="dropdown-item" href="#">Объявления</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" @click.prevent>Медиа</a>
                        <ul class="dropdown-menu">
                            <li>
                                <Link href="/gallery" class="dropdown-item" prefetch :class="{ active: $page.url.startsWith('/gallery') }">
                                    Фотогалерея
                                </Link>
                            </li>
                            <li>
                                <Link href="/rktube" class="dropdown-item" prefetch :class="{ active: $page.url.startsWith('/rktube') }">
                                    RkTube — Видео
                                </Link>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Электронные пропуска</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Документооборот 2.0</a>
                    </li>
                    <li class="nav-item">
                        <Link
                            href="/phonebook"
                            class="nav-link"
                            prefetch
                            :class="{ active: $page.url.startsWith('/phonebook') && !$page.url.startsWith('/phonebook-group') }"
                        >
                            Телефонная книга
                        </Link>
                    </li>
                    <li class="nav-item">
                        <Link href="/phonebook-group" class="nav-link" prefetch :class="{ active: $page.url.startsWith('/phonebook-group') }">
                            Групповые номера
                        </Link>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" @click.prevent>Полезные ресурсы</a>
                        <ul class="dropdown-menu">
                            <li v-for="link in usefulLinks" :key="link.id">
                                <a :href="link.url" class="dropdown-item" target="_blank">
                                    {{ link.title }}
                                </a>
                            </li>
                            <li v-if="usefulLinks.length === 0">
                                <span class="dropdown-item text-muted">Нет ссылок</span>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const usefulLinks = computed(() => page.props.navigation?.useful_links || []);
</script>

<style scoped>
.main-nav {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-bottom: 1px solid rgba(0, 0, 0, 0.08);
    padding: 0;
    position: relative;
    z-index: 10;
}

.main-nav .navbar-nav {
    gap: 4px;
}

.main-nav .navbar-collapse {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
}

.main-nav .nav-link {
    color: #4a4a4a !important;
    font-weight: 500;
    font-size: 0.875rem;
    padding: 14px 18px !important;
    border-radius: 8px;
    transition: all 0.15s ease;
}

.main-nav .nav-link:hover {
    color: #7c2d36 !important;
    background: rgba(124, 45, 54, 0.06);
}

.main-nav .nav-link.active {
    color: #7c2d36 !important;
    background: rgba(124, 45, 54, 0.1);
}

.main-nav .nav-item.dropdown {
    position: relative;
}

.main-nav .dropdown-menu {
    border: 1px solid rgba(0, 0, 0, 0.08);
    border-radius: 12px;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    padding: 8px;
    margin-top: 0;
    background: rgba(255, 255, 255, 0.97);
    top: 100%;
    left: 0;
    pointer-events: auto;
    z-index: 20;
}

.main-nav .dropdown-item {
    color: #4a4a4a;
    font-size: 0.875rem;
    padding: 10px 14px;
    border-radius: 8px;
    transition: all 0.15s ease;
}

.main-nav .dropdown-item:hover {
    background: rgba(124, 45, 54, 0.08);
    color: #7c2d36;
}

.main-nav .nav-item.dropdown:hover > .dropdown-menu,
.main-nav .nav-item.dropdown:focus-within > .dropdown-menu {
    display: block;
}

</style>
