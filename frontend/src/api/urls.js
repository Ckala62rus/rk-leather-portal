/**
 * Константы URL для API запросов
 * 
 * Все URL централизованы здесь для удобства управления
 */
const urls = {
    // Авторизация
    registration: '/user/registration',
    login: '/auth/login',
    me: '/auth/me',
    logout: '/auth/logout',
    
    // Новости
    news: '/v1/news',
    newsById: (id) => `/v1/news/${id}`,
    
    // Сообщения директору
    directorMessages: '/v1/director-messages',
    directorMessagesUnread: '/v1/director-messages/unread',
    directorMessageRead: (id) => `/v1/director-messages/${id}/read`,
    
    // Документы
    documents: '/v1/documents',
    documentsByDepartment: (departmentId) => `/v1/documents?department_id=${departmentId}`,
    
    // Контакты
    contacts: '/v1/contacts',
    contactsByDepartment: (departmentId) => `/v1/contacts?department_id=${departmentId}`,
    
    // Телефонный справочник
    phonebook: '/v1/phonebook',
    phonebookGroups: '/v1/phonebook-groups',
    
    // Департаменты
    departments: '/v1/departments',
    
    // Дни рождения
    birthdays: '/v1/birthdays',
    birthdaysToday: '/v1/birthdays/today',
    birthdaysUpcoming: '/v1/birthdays/upcoming',
    
    // Полезные ссылки
    usefulLinks: '/v1/useful-links',
};

export default urls;
