/**
 * Утилиты для работы с localStorage
 * 
 * Используем JSON для сохранения значений
 */
export const setItem = (key, value) => {
    try {
        localStorage.setItem(key, JSON.stringify(value));
    } catch (error) {
        // Ошибки localStorage игнорируем, чтобы не ломать UI
    }
};

export const getItem = (key) => {
    try {
        const raw = localStorage.getItem(key);
        return raw ? JSON.parse(raw) : null;
    } catch (error) {
        return null;
    }
};

export const removeItem = (key) => {
    try {
        localStorage.removeItem(key);
    } catch (error) {
        // Ошибки localStorage игнорируем
    }
};
