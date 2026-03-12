<template>
    <div class="app-layout">
        <Header :auth="$page.props.auth" />
        <Navigation />
        <main class="main-content">
            <slot />
        </main>
        <Footer />
    </div>
</template>

<script setup>
import { usePage } from '@inertiajs/vue3';
import Header from './Header.vue';
import Navigation from './Navigation.vue';
import Footer from './Footer.vue';

const page = usePage();
</script>

<style scoped>
.app-layout {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

.main-content {
    flex: 1;
    padding: 24px 0;
    min-height: calc(100vh - 180px);
}
</style>
