package utils

import (
	"os"
	"time"

	"github.com/golang-jwt/jwt/v5"
)

// SecretKey lit JWT_SECRET depuis l'environnement ; fallback en dur pour le dev local.
// En production, définir JWT_SECRET dans les variables d'environnement.
var SecretKey = func() []byte {
	if s := os.Getenv("JWT_SECRET"); s != "" {
		return []byte(s)
	}
	return []byte("ma_cle_secrete_hyper_protegee")
}()

// GenerateToken crée un JWT signé valable 6h.
// Note : la validation se fait via la table user_session (voir middleware.go),
// pas en vérifiant la signature JWT — ce qui permet de révoquer les tokens au logout.
func GenerateToken(userID string) (string, error) {
	token := jwt.NewWithClaims(jwt.SigningMethodHS256, jwt.MapClaims{
		"user_id": userID,
		"exp":     time.Now().Add(time.Hour * 6).Unix(),
	})

	return token.SignedString(SecretKey)
}
