/**
 * URL-ы API (для фронта)
 */
const urls = {
    login: '/auth/login',
    me: '/v1/auth/me',
    logout: '/v1/auth/logout',
    news: '/v1/news',
    adminUploads: '/admin/uploads',
    /** Base path для UniSharp Laravel File Manager (нужен composer require unisharp/laravel-filemanager) */
    lfm: '/laravel-filemanager',
};

export default urls;
