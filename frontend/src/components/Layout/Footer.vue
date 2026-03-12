<template>
    <footer class="footer-wrapper">
        <div class="container">
            <div class="footer-content">
                <p class="footer-text">Группа компаний "Русская кожа" &copy; 2026. Все права защищены.</p>
                <div class="footer-links">
                    <a href="#">Политика конфиденциальности</a>
                    <a href="#">Техподдержка</a>
                    <a href="#">Сообщить об ошибке</a>
                </div>
            </div>
        </div>
    </footer>
</template>

<style scoped>
.footer-wrapper {
    background: var(--bg-glass);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    padding: 20px 0;
    border-top: 1px solid var(--border-color);
    margin-top: auto;
}

.footer-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.footer-text {
    color: var(--text-muted);
    font-size: 0.8rem;
    margin: 0;
}

.footer-links {
    display: flex;
    gap: 20px;
}

.footer-links a {
    color: var(--text-muted);
    text-decoration: none;
    font-size: 0.8rem;
    transition: color 0.15s ease;
}

.footer-links a:hover {
    color: var(--primary-color);
}
</style>
