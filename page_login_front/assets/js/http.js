/**
 * Fonction utilitaire pour effectuer des requêtes HTTP
 * @param {string} url - L'URL de la requête
 * @param {Object} options - Options de la requête
 * @param {string} options.method - Méthode HTTP (GET, POST, PUT, DELETE, etc.)
 * @param {Object} options.data - Données à envoyer (sera converti en JSON)
 * @param {Object} options.headers - Headers personnalisés
 * @returns {Promise} - Promesse avec la réponse
 */
async function http(url, options = {}) {
    const config = {
        method: options.method || 'GET',
        headers: {
            'Content-Type': 'application/json',
            ...options.headers
        }
    };

    if (options.data && ['POST', 'PUT', 'PATCH'].includes(config.method.toUpperCase())) {
        config.body = JSON.stringify(options.data);
    }

    try {
        const response = await fetch(url, config);
        const data = await response.json();

        if (!response.ok) {
            throw {
                status: response.status,
                message: data.message || 'Une erreur est survenue',
                data: data
            };
        }

        return data;
    } catch (error) {
        if (error.status) {
            throw error;
        }
        throw {
            status: 0,
            message: 'Erreur de connexion',
            data: null
        };
    }
}

// Méthodes raccourcies
const httpClient = {
    get: (url, headers = {}) => http(url, { method: 'GET', headers }),
    post: (url, data, headers = {}) => http(url, { method: 'POST', data, headers }),
    put: (url, data, headers = {}) => http(url, { method: 'PUT', data, headers }),
    delete: (url, headers = {}) => http(url, { method: 'DELETE', headers })
};
