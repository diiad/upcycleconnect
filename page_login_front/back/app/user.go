package app

import (
	"encoding/json"
	"net/http"
	"strconv"
	"strings"
	"time"
	"upcycleconnect/db"
	"upcycleconnect/models"
)

func GetAllUsers(w http.ResponseWriter, r *http.Request) {
	users, err := db.GetAllUsers()
	if err != nil {
		http.Error(w, "Erreur de récupération des utilisateurs", http.StatusInternalServerError)
		return
	}
	w.Header().Set("Content-Type", "application/json")
	json.NewEncoder(w).Encode(users)
}

func GetUserById(w http.ResponseWriter, r *http.Request) {
	idStr := r.PathValue("id")
	id, err := strconv.Atoi(idStr)
	if err != nil {
		http.Error(w, "ID invalide", http.StatusBadRequest)
		return
	}

	user, err := db.GetUserById(id)
	if err != nil {
		http.Error(w, "Utilisateur non trouvé", http.StatusNotFound)
		return
	}

	w.Header().Set("Content-Type", "application/json")
	json.NewEncoder(w).Encode(user)
}

func CreateUser(w http.ResponseWriter, r *http.Request) {
	var user models.User
	err := json.NewDecoder(r.Body).Decode(&user)
	if err != nil {
		http.Error(w, "Format de requête invalide", http.StatusBadRequest)
		return
	}

	// Validation
	var errMsgs []string
	if len(user.Email) < 5 || !strings.Contains(user.Email, "@") {
		errMsgs = append(errMsgs, "Email invalide")
	}
	if len(user.Username) < 3 || len(user.Username) > 50 {
		errMsgs = append(errMsgs, "Le nom d'utilisateur doit faire entre 3 et 50 caractères")
	}
	if len(user.Password) < 6 {
		errMsgs = append(errMsgs, "Le mot de passe doit faire au moins 6 caractères")
	}
	if user.Type != "particulier" && user.Type != "professionnel" && user.Type != "salarie" {
		errMsgs = append(errMsgs, "Type d'utilisateur invalide")
	}

	if len(errMsgs) > 0 {
		w.Header().Set("Content-Type", "application/json")
		w.WriteHeader(http.StatusBadRequest)
		json.NewEncoder(w).Encode(errMsgs)
		return
	}

	existing, _ := db.GetUserByEmail(user.Email)
	if existing != nil {
		http.Error(w, "Cet email est déjà utilisé", http.StatusConflict)
		return
	}

	user.DateCreation = time.Now()
	user.Actif = true
	user.Abonnement = "gratuit"
	user.ScoreUpcycle = 0

	err = db.CreateUser(user)
	if err != nil {
		http.Error(w, "Erreur lors de la création", http.StatusInternalServerError)
		return
	}

	w.WriteHeader(http.StatusCreated)
	json.NewEncoder(w).Encode(map[string]string{"message": "Utilisateur créé avec succès"})
}

func UpdateUser(w http.ResponseWriter, r *http.Request) {
	idStr := r.PathValue("id")
	id, err := strconv.Atoi(idStr)
	if err != nil {
		http.Error(w, "ID invalide", http.StatusBadRequest)
		return
	}

	var user models.User
	err = json.NewDecoder(r.Body).Decode(&user)
	if err != nil {
		http.Error(w, "Format invalide", http.StatusBadRequest)
		return
	}

	user.Id = id
	err = db.UpdateUser(user)
	if err != nil {
		http.Error(w, "Erreur de mise à jour", http.StatusInternalServerError)
		return
	}

	w.WriteHeader(http.StatusOK)
	json.NewEncoder(w).Encode(map[string]string{"message": "Utilisateur mis à jour"})
}

func DeleteUser(w http.ResponseWriter, r *http.Request) {
	idStr := r.PathValue("id")
	id, err := strconv.Atoi(idStr)
	if err != nil {
		http.Error(w, "ID invalide", http.StatusBadRequest)
		return
	}

	err = db.DeleteUser(id)
	if err != nil {
		http.Error(w, "Erreur de suppression", http.StatusInternalServerError)
		return
	}

	w.WriteHeader(http.StatusOK)
	json.NewEncoder(w).Encode(map[string]string{"message": "Utilisateur supprimé"})
}

func Login(w http.ResponseWriter, r *http.Request) {
	var credentials struct {
		Email    string `json:"email"`
		Password string `json:"password"`
	}

	err := json.NewDecoder(r.Body).Decode(&credentials)
	if err != nil {
		http.Error(w, "Format invalide", http.StatusBadRequest)
		return
	}

	user, err := db.AuthenticateUser(credentials.Email, credentials.Password)
	if err != nil {
		http.Error(w, "Email ou mot de passe incorrect", http.StatusUnauthorized)
		return
	}

	w.Header().Set("Content-Type", "application/json")
	json.NewEncoder(w).Encode(map[string]interface{}{
		"message": "Connexion réussie",
		"user":    user,
		"token":   "jwt_token_placeholder",
	})
}
