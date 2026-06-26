package utils

import (
	"api/db"
	"net/http"
	"strings"
)

// CheckSession valide le token Bearer en le cherchant dans la table user_session.
// On vérifie la BDD (pas seulement la signature JWT) pour pouvoir révoquer les tokens
// immédiatement lors du logout — un JWT valide mais absent de la BDD est rejeté.
func CheckSession(next http.Handler) http.Handler {
	return http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		authHeader := r.Header.Get("Authorization")
		if authHeader == "" {
			http.Error(w, "Accès refusé : Token manquant", http.StatusUnauthorized)
			return
		}

		token := strings.TrimPrefix(authHeader, "Bearer ")

		_, err := db.GetSessionByToken(token)
		if err != nil {
			http.Error(w, "Session invalide ou expirée", http.StatusUnauthorized)
			return
		}

		next.ServeHTTP(w, r)
	})
}
