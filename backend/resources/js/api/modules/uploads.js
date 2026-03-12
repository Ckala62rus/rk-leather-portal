import webAxios from '@/api/webAxios';
import urls from '@/api/urls';

/**
 * Загрузить файл (админ, /admin/uploads).
 * @param {File|Blob} file
 * @returns {Promise<{ url: string, mime_type: string, extension: string, name: string, id: number }>}
 */
const uploadFile = (file) => {
    const data = new FormData();
    data.append('file', file);
    return webAxios.post(urls.adminUploads, data).then((res) => res.data);
};

export default {
    uploadFile,
};
