import { createRouter, createWebHistory } from 'vue-router';
import HomePage from '@/pages/Home.vue';

/**
 * Vue Router конфигурация
 * 
 * Определяет маршруты приложения
 */
const routes = [
    {
        path: '/',
        name: 'home',
        component: HomePage,
    },
    {
        path: '/news',
        name: 'news.index',
        component: () => import('@/pages/News/Index.vue'),
    },
    {
        path: '/news/:id',
        name: 'news.show',
        component: () => import('@/pages/News/Show.vue'),
    },
    {
        path: '/director-line',
        name: 'director-line',
        component: () => import('@/pages/DirectorLine.vue'),
    },
    {
        path: '/contacts',
        name: 'contacts',
        component: () => import('@/pages/Contacts.vue'),
    },
    {
        path: '/documents',
        name: 'documents',
        component: () => import('@/pages/Documents.vue'),
    },
    {
        path: '/phonebook',
        name: 'phonebook',
        component: () => import('@/pages/Phonebook.vue'),
    },
    {
        path: '/phonebook-group',
        name: 'phonebook-group',
        component: () => import('@/pages/PhonebookGroup.vue'),
    },
    {
        path: '/profile',
        name: 'profile',
        component: () => import('@/pages/Profile.vue'),
    },
    {
        path: '/admin',
        name: 'admin',
        component: () => import('@/pages/Admin/Index.vue'),
    },
    {
        path: '/:pathMatch(.*)*',
        name: 'not-found',
        component: () => import('@/pages/NotFound.vue'),
    },
];

const router = createRouter({
    routes,
    history: createWebHistory(),
});

export default router;
