/**
 * Вспомогательные функции для работы с localStorage
 * 
 * Обеспечивают безопасное сохранение и получение данных из localStorage
 */

/**
 * Сохранить значение в localStorage
 * 
 * @param key Ключ
 * @param value Значение
 */
export const setItem = (key, value) => {
    try {
        localStorage.setItem(key, JSON.stringify(value));
    } catch (e) {
        console.error('Ошибка при сохранении в localStorage', e);
    }
};

/**
 * Получить значение из localStorage
 * 
 * @param key Ключ
 * @returns {any|null} Значение или null
 */
export const getItem = (key) => {
    try {
        const item = localStorage.getItem(key);
        return item ? JSON.parse(item) : null;
    } catch (e) {
        console.error('Ошибка при чтении из localStorage', e);
        return null;
    }
};

/**
 * Удалить значение из localStorage
 * 
 * @param key Ключ
 */
export const removeItem = (key) => {
    try {
        localStorage.removeItem(key);
    } catch (e) {
        console.error('Ошибка при удалении из localStorage', e);
    }
};

/**
 * Очистить весь localStorage
 */
export const clear = () => {
    try {
        localStorage.clear();
    } catch (e) {
        console.error('Ошибка при очистке localStorage', e);
    }
};
