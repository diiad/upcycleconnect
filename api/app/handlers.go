// Package app — handlers HTTP de l'API UpcycleConnect.
// Schéma : decodeJSON → appel db → respondJSON.
package app

import (
	"api/db"
	"api/models"
	"api/utils"
	"encoding/json"
	"net/http"
	"strings"
	"time"

	"github.com/google/uuid"
	"golang.org/x/crypto/bcrypt"
)

// userIDFromRequest extrait l'id_user depuis la session associée au token Bearer.
func userIDFromRequest(r *http.Request) string {
	token := strings.TrimPrefix(r.Header.Get("Authorization"), "Bearer ")
	s, err := db.GetSessionByToken(token)
	if err != nil {
		return ""
	}
	return s.IDUser
}

// respondJSON écrit le code HTTP et sérialise data en JSON.
// Le frontend PHP lit la réponse directement via $r['data'] (pas de wrapper).
func respondJSON(w http.ResponseWriter, status int, data interface{}) {
	w.Header().Set("Content-Type", "application/json")
	w.WriteHeader(status)
	json.NewEncoder(w).Encode(data)
}
func decodeJSON(r *http.Request, v interface{}) error {
	return json.NewDecoder(r.Body).Decode(v)
}

// orEmpty évite de renvoyer null au lieu de [] dans le JSON quand la slice est vide.
func orEmpty[T any](s []T) []T {
	if s == nil {
		return []T{}
	}
	return s
}

// users
func Login(w http.ResponseWriter, r *http.Request) {
	var credentials struct {
		Email string `json:"email"`
		MDP   string `json:"mdp"`
	}
	if err := decodeJSON(r, &credentials); err != nil {
		http.Error(w, "Requête invalide", 400)
		return
	}

	u, err := db.GetUserByEmail(credentials.Email)
	if err != nil {
		http.Error(w, "Email ou mot de passe incorrect", 401)
		return
	}

	err = bcrypt.CompareHashAndPassword([]byte(u.MDP), []byte(credentials.MDP))
	if err != nil {
		http.Error(w, "Email ou mot de passe incorrect", 401)
		return
	}

	token, _ := utils.GenerateToken(u.IDUser)

	// session 24h
	idSession := uuid.New().String()
	expiration := time.Now().Add(24 * time.Hour).Format("2006-01-02 15:04:05")
	db.CreateSession(idSession, token, expiration, u.IDUser)

	respondJSON(w, 200, map[string]string{"token": token, "id_user": u.IDUser})
}

func Logout(w http.ResponseWriter, r *http.Request) {
	authHeader := r.Header.Get("Authorization")
	token := strings.TrimPrefix(authHeader, "Bearer ")

	if err := db.DeleteSession(token); err != nil {
		http.Error(w, "Erreur lors de la déconnexion", 500)
		return
	}
	w.WriteHeader(http.StatusOK)
}

func CreateUser(w http.ResponseWriter, r *http.Request) {
	var u models.User
	if err := decodeJSON(r, &u); err != nil {
		http.Error(w, "Données invalides", 400)
		return
	}

	hashedMDP, err := bcrypt.GenerateFromPassword([]byte(u.MDP), bcrypt.DefaultCost)
	if err != nil {
		http.Error(w, "Erreur lors du hachage du mot de passe", 500)
		return
	}
	u.MDP = string(hashedMDP)

	u.IDUser = uuid.New().String()
	if err := db.CreateUser(u); err != nil {
		http.Error(w, "Erreur lors de la création de l'utilisateur", 500)
		return
	}
	respondJSON(w, 201, u)
}

func GetAllUsers(w http.ResponseWriter, r *http.Request) {
	data, err := db.GetAllUsers()
	if err != nil {
		http.Error(w, "Erreur lors de la récupération des utilisateurs", 500)
		return
	}
	respondJSON(w, 200, data)
}

func GetUser(w http.ResponseWriter, r *http.Request) {
	data, err := db.GetUser(r.PathValue("id"))
	if err != nil {
		http.Error(w, "Utilisateur non trouvé", 404)
		return
	}
	respondJSON(w, 200, data)
}

func UpdateUser(w http.ResponseWriter, r *http.Request) {
	var u models.User
	decodeJSON(r, &u)
	u.IDUser = r.PathValue("id")

	old, err := db.GetUser(u.IDUser)
	if err != nil {
		http.Error(w, "Utilisateur non trouvé", 404)
		return
	}

	if u.MDP != "" {
		hashedMDP, _ := bcrypt.GenerateFromPassword([]byte(u.MDP), bcrypt.DefaultCost)
		u.MDP = string(hashedMDP)
	} else {
		u.MDP = old.MDP
	}

	if err := db.UpdateUser(u); err != nil {
		http.Error(w, "Erreur lors de la mise à jour de l'utilisateur", 500)
		return
	}
	respondJSON(w, 200, u)
}

func MarkTutorielVu(w http.ResponseWriter, r *http.Request) {
	id := r.PathValue("id")
	if err := db.MarkTutorielVu(id); err != nil {
		http.Error(w, "Erreur lors de la mise à jour", 500)
		return
	}
	respondJSON(w, 200, map[string]bool{"ok": true})
}

func DeleteUser(w http.ResponseWriter, r *http.Request) {
	if err := db.DeleteUser(r.PathValue("id")); err != nil {
		http.Error(w, "Erreur lors de la suppression de l'utilisateur", 500)
		return
	}
	w.WriteHeader(200)
}

// conteneurs & depots
func CreateConteneur(w http.ResponseWriter, r *http.Request) {
	var c models.Conteneur
	decodeJSON(r, &c)
	c.IDBox = uuid.New().String()
	if err := db.CreateConteneur(c); err != nil {
		http.Error(w, "Erreur lors de la création du conteneur", 500)
		return
	}
	respondJSON(w, 201, c)
}
func GetConteneur(w http.ResponseWriter, r *http.Request) {
	data, err := db.GetConteneur(r.PathValue("id"))
	if err != nil {
		http.Error(w, "Conteneur non trouvé", 404)
		return
	}
	respondJSON(w, 200, data)
}
func GetAllConteneurs(w http.ResponseWriter, r *http.Request) {
	data, _ := db.GetAllConteneurs()
	respondJSON(w, 200, orEmpty(data))
}
func UpdateConteneur(w http.ResponseWriter, r *http.Request) {
	var c models.Conteneur
	decodeJSON(r, &c)
	c.IDBox = r.PathValue("id")
	if err := db.UpdateConteneur(c); err != nil {
		http.Error(w, "Erreur lors de la mise à jour du conteneur", 500)
		return
	}
	respondJSON(w, 200, c)
}
func DeleteConteneur(w http.ResponseWriter, r *http.Request) {
	if err := db.DeleteConteneur(r.PathValue("id")); err != nil {
		http.Error(w, "Erreur lors de la suppression du conteneur", 500)
		return
	}
	w.WriteHeader(200)
}
func CreateDepot(w http.ResponseWriter, r *http.Request) {
	var d models.Depot
	decodeJSON(r, &d)
	d.IDDepot = uuid.New().String()
	if d.CodeBarreUnique == "" {
		d.CodeBarreUnique = "UCB-" + time.Now().Format("20060102") + "-" + strings.ToUpper(uuid.New().String()[:8])
	}
	if err := db.CreateDepot(d); err != nil {
		http.Error(w, "Erreur lors du dépôt", 500)
		return
	}
	respondJSON(w, 201, d)
}
func GetAllDepots(w http.ResponseWriter, r *http.Request) {
	data, _ := db.GetAllDepots()
	respondJSON(w, 200, orEmpty(data))
}
func GetDepotsByBox(w http.ResponseWriter, r *http.Request) {
	data, _ := db.GetDepotsByBox(r.PathValue("id"))
	respondJSON(w, 200, data)
}
func GetDepot(w http.ResponseWriter, r *http.Request) {
	data, err := db.GetDepot(r.PathValue("id"))
	if err != nil {
		http.Error(w, "Dépôt non trouvé", 404)
		return
	}
	respondJSON(w, 200, data)
}
func UpdateDepot(w http.ResponseWriter, r *http.Request) {
	var d models.Depot
	decodeJSON(r, &d)
	d.IDDepot = r.PathValue("id")
	if d.DateRecuperation != nil && d.IDObjet != "" {
		proID := userIDFromRequest(r)
		d.IDUserPro = proID
		db.SetObjetStatut(d.IDObjet, "recupere")
		if objet, err := db.GetObjet(d.IDObjet); err == nil {
			points := utils.CalcUpcyclingScore(objet.Categorie, objet.Etat)
			db.AddUpcyclingScore(proID, points)
		}
	}
	if err := db.UpdateDepot(d); err != nil {
		http.Error(w, "Erreur lors de la mise à jour du dépôt", 500)
		return
	}
	respondJSON(w, 200, d)
}
func DeleteDepot(w http.ResponseWriter, r *http.Request) {
	if err := db.DeleteDepot(r.PathValue("id")); err != nil {
		http.Error(w, "Erreur lors de la suppression du dépôt", 500)
		return
	}
	w.WriteHeader(200)
}

// objets & transac
func CreateObjet(w http.ResponseWriter, r *http.Request) {
	var o models.Objet
	decodeJSON(r, &o)
	o.IDObjet = uuid.New().String()
	if err := db.CreateObjet(o); err != nil {
		http.Error(w, "Erreur lors de la création de l'objet", 500)
		return
	}
	respondJSON(w, 201, o)
}
func GetObjet(w http.ResponseWriter, r *http.Request) {
	data, err := db.GetObjet(r.PathValue("id"))
	if err != nil {
		http.Error(w, "Objet non trouvé", 404)
		return
	}
	respondJSON(w, 200, data)
}
func GetAllObjets(w http.ResponseWriter, r *http.Request) {
	data, _ := db.GetAllObjets()
	respondJSON(w, 200, orEmpty(data))
}
func UpdateObjet(w http.ResponseWriter, r *http.Request) {
	var o models.Objet
	decodeJSON(r, &o)
	o.IDObjet = r.PathValue("id")
	if err := db.UpdateObjet(o); err != nil {
		http.Error(w, "Erreur lors de la mise à jour de l'objet", 500)
		return
	}
	respondJSON(w, 200, o)
}
func DeleteObjet(w http.ResponseWriter, r *http.Request) {
	if err := db.DeleteObjet(r.PathValue("id")); err != nil {
		http.Error(w, "Erreur lors de la suppression de l'objet", 500)
		return
	}
	w.WriteHeader(200)
}
func SponsoriserObjet(w http.ResponseWriter, r *http.Request) {
	var body struct {
		Sponsorise int `json:"sponsorise"`
	}
	decodeJSON(r, &body)
	if err := db.SetSponsorise(r.PathValue("id"), body.Sponsorise); err != nil {
		http.Error(w, "Erreur lors de la mise à jour", 500)
		return
	}
	respondJSON(w, 200, map[string]bool{"ok": true})
}
func GetAllTransactions(w http.ResponseWriter, r *http.Request) {
	data, _ := db.GetAllTransactions()
	respondJSON(w, 200, orEmpty(data))
}
func CreateTransaction(w http.ResponseWriter, r *http.Request) {
	var t models.Transaction
	decodeJSON(r, &t)
	t.IDTransaction = uuid.New().String()
	if err := db.CreateTransaction(t); err != nil {
		http.Error(w, "Erreur lors de la transaction", 500)
		return
	}
	db.SetObjetStatut(t.IDObjet, "vendu")
	if objet, err := db.GetObjet(t.IDObjet); err == nil && objet.IDUser != "" {
		points := utils.CalcUpcyclingScore(objet.Categorie, objet.Etat)
		db.AddUpcyclingScore(objet.IDUser, points)
	}
	respondJSON(w, 201, t)
}
func GetTransaction(w http.ResponseWriter, r *http.Request) {
	data, err := db.GetTransaction(r.PathValue("id"))
	if err != nil {
		http.Error(w, "Transaction non trouvée", 404)
		return
	}
	respondJSON(w, 200, data)
}
func UpdateTransaction(w http.ResponseWriter, r *http.Request) {
	var t models.Transaction
	decodeJSON(r, &t)
	t.IDTransaction = r.PathValue("id")
	if err := db.UpdateTransaction(t); err != nil {
		http.Error(w, "Erreur lors de la mise à jour de la transaction", 500)
		return
	}
	respondJSON(w, 200, t)
}
func DeleteTransaction(w http.ResponseWriter, r *http.Request) {
	if err := db.DeleteTransaction(r.PathValue("id")); err != nil {
		http.Error(w, "Erreur lors de la suppression de la transaction", 500)
		return
	}
	w.WriteHeader(200)
}

// factures
func CreateFacture(w http.ResponseWriter, r *http.Request) {
	var f models.Facture
	decodeJSON(r, &f)
	f.IDFacture = uuid.New().String()
	if err := db.CreateFacture(f); err != nil {
		http.Error(w, "Erreur lors de la création de la facture", 500)
		return
	}
	respondJSON(w, 201, f)
}
func GetFacture(w http.ResponseWriter, r *http.Request) {
	data, err := db.GetFacture(r.PathValue("id"))
	if err != nil {
		http.Error(w, "Facture non trouvée", 404)
		return
	}
	respondJSON(w, 200, data)
}
func UpdateFacture(w http.ResponseWriter, r *http.Request) {
	var f models.Facture
	decodeJSON(r, &f)
	f.IDFacture = r.PathValue("id")
	if err := db.UpdateFacture(f); err != nil {
		http.Error(w, "Erreur lors de la mise à jour de la facture", 500)
		return
	}
	respondJSON(w, 200, f)
}
func DeleteFacture(w http.ResponseWriter, r *http.Request) {
	if err := db.DeleteFacture(r.PathValue("id")); err != nil {
		http.Error(w, "Erreur lors de la suppression de la facture", 500)
		return
	}
	w.WriteHeader(200)
}

// activités & resas
func CreateActivite(w http.ResponseWriter, r *http.Request) {
	var a models.Activite
	decodeJSON(r, &a)
	a.IDActivite = uuid.New().String()
	if err := db.CreateActivite(a); err != nil {
		http.Error(w, "Erreur lors de la création de l'activité", 500)
		return
	}
	respondJSON(w, 201, a)
}
func GetActivite(w http.ResponseWriter, r *http.Request) {
	data, err := db.GetActivite(r.PathValue("id"))
	if err != nil {
		http.Error(w, "Activité non trouvée", 404)
		return
	}
	respondJSON(w, 200, data)
}
func GetAllActivites(w http.ResponseWriter, r *http.Request) {
	data, _ := db.GetAllActivites()
	respondJSON(w, 200, orEmpty(data))
}
func UpdateActivite(w http.ResponseWriter, r *http.Request) {
	var a models.Activite
	decodeJSON(r, &a)
	a.IDActivite = r.PathValue("id")
	if err := db.UpdateActivite(a); err != nil {
		http.Error(w, "Erreur lors de la mise à jour de l'activité", 500)
		return
	}
	respondJSON(w, 200, a)
}
func DeleteActivite(w http.ResponseWriter, r *http.Request) {
	if err := db.DeleteActivite(r.PathValue("id")); err != nil {
		http.Error(w, "Erreur lors de la suppression de l'activité", 500)
		return
	}
	w.WriteHeader(200)
}

func ValiderActivite(w http.ResponseWriter, r *http.Request) {
	var body struct {
		Statut string `json:"statut"`
	}
	decodeJSON(r, &body)
	if body.Statut != "validee" && body.Statut != "refusee" && body.Statut != "en_attente" {
		http.Error(w, "statut invalide", 400)
		return
	}
	if err := db.SetActiviteStatutValidation(r.PathValue("id"), body.Statut); err != nil {
		http.Error(w, "Erreur lors de la validation", 500)
		return
	}
	w.WriteHeader(200)
}

func CreateReservation(w http.ResponseWriter, r *http.Request) {
	var res models.Reservation
	decodeJSON(r, &res)
	res.IDReservation = uuid.New().String()
	if err := db.CreateReservation(res); err != nil {
		http.Error(w, "Erreur lors de la réservation", 500)
		return
	}
	respondJSON(w, 201, res)
}
func GetAllReservations(w http.ResponseWriter, r *http.Request) {
	data, _ := db.GetAllReservations()
	respondJSON(w, 200, orEmpty(data))
}

func GetReservation(w http.ResponseWriter, r *http.Request) {
	data, err := db.GetReservation(r.PathValue("id"))
	if err != nil {
		http.Error(w, "Réservation non trouvée", 404)
		return
	}
	respondJSON(w, 200, data)
}
func UpdateReservation(w http.ResponseWriter, r *http.Request) {
	var res models.Reservation
	decodeJSON(r, &res)
	res.IDReservation = r.PathValue("id")
	if err := db.UpdateReservation(res); err != nil {
		http.Error(w, "Erreur lors de la mise à jour de la réservation", 500)
		return
	}
	respondJSON(w, 200, res)
}
func DeleteReservation(w http.ResponseWriter, r *http.Request) {
	if err := db.DeleteReservation(r.PathValue("id")); err != nil {
		http.Error(w, "Erreur lors de la suppression de la réservation", 500)
		return
	}
	w.WriteHeader(200)
}

func GetReservationsByActivite(w http.ResponseWriter, r *http.Request) {
	data, err := db.GetReservationsByActivite(r.PathValue("id"))
	if err != nil {
		http.Error(w, "Erreur lors de la récupération des inscrits", 500)
		return
	}
	respondJSON(w, 200, orEmpty(data))
}

// forum
func CreateForum(w http.ResponseWriter, r *http.Request) {
	var f models.Forum
	decodeJSON(r, &f)
	f.IDForum = uuid.New().String()
	if err := db.CreateForum(f); err != nil {
		http.Error(w, "Erreur lors de la création du forum", 500)
		return
	}
	respondJSON(w, 201, f)
}
func GetForum(w http.ResponseWriter, r *http.Request) {
	data, err := db.GetForum(r.PathValue("id"))
	if err != nil {
		http.Error(w, "Forum non trouvé", 404)
		return
	}
	respondJSON(w, 200, data)
}
func GetAllForums(w http.ResponseWriter, r *http.Request) {
	data, _ := db.GetAllForums()
	respondJSON(w, 200, orEmpty(data))
}
func UpdateForum(w http.ResponseWriter, r *http.Request) {
	var f models.Forum
	decodeJSON(r, &f)
	f.IDForum = r.PathValue("id")
	if err := db.UpdateForum(f); err != nil {
		http.Error(w, "Erreur lors de la mise à jour du forum", 500)
		return
	}
	respondJSON(w, 200, f)
}
func DeleteForum(w http.ResponseWriter, r *http.Request) {
	if err := db.DeleteForum(r.PathValue("id")); err != nil {
		http.Error(w, "Erreur lors de la suppression du forum", 500)
		return
	}
	w.WriteHeader(200)
}
func CreateSujet(w http.ResponseWriter, r *http.Request) {
	var s models.SujetForum
	decodeJSON(r, &s)
	s.IDSujet = uuid.New().String()
	if err := db.CreateSujet(s); err != nil {
		http.Error(w, "Erreur lors de la création du sujet", 500)
		return
	}
	respondJSON(w, 201, s)
}
func GetSujet(w http.ResponseWriter, r *http.Request) {
	data, err := db.GetSujet(r.PathValue("id"))
	if err != nil {
		http.Error(w, "Sujet non trouvé", 404)
		return
	}
	respondJSON(w, 200, data)
}
func UpdateSujet(w http.ResponseWriter, r *http.Request) {
	var s models.SujetForum
	decodeJSON(r, &s)
	s.IDSujet = r.PathValue("id")
	if err := db.UpdateSujet(s); err != nil {
		http.Error(w, "Erreur lors de la mise à jour du sujet", 500)
		return
	}
	respondJSON(w, 200, s)
}
func DeleteSujet(w http.ResponseWriter, r *http.Request) {
	if err := db.DeleteSujet(r.PathValue("id")); err != nil {
		http.Error(w, "Erreur lors de la suppression du sujet", 500)
		return
	}
	w.WriteHeader(200)
}
func GetSujetsByForum(w http.ResponseWriter, r *http.Request) {
	data, err := db.GetSujetsByForum(r.PathValue("id"))
	if err != nil {
		http.Error(w, "Erreur", 500)
		return
	}
	respondJSON(w, 200, orEmpty(data))
}
func CreateMessage(w http.ResponseWriter, r *http.Request) {
	var m models.MessageForum
	decodeJSON(r, &m)
	m.IDMessage = uuid.New().String()
	if err := db.CreateMessage(m); err != nil {
		http.Error(w, "Erreur lors de l'envoi du message", 500)
		return
	}
	respondJSON(w, 201, m)
}
func GetMessage(w http.ResponseWriter, r *http.Request) {
	data, err := db.GetMessage(r.PathValue("id"))
	if err != nil {
		http.Error(w, "Message non trouvé", 404)
		return
	}
	respondJSON(w, 200, data)
}
func UpdateMessage(w http.ResponseWriter, r *http.Request) {
	var m models.MessageForum
	decodeJSON(r, &m)
	m.IDMessage = r.PathValue("id")
	if err := db.UpdateMessage(m); err != nil {
		http.Error(w, "Erreur lors de la mise à jour du message", 500)
		return
	}
	respondJSON(w, 200, m)
}
func GetMessagesBySujet(w http.ResponseWriter, r *http.Request) {
	data, err := db.GetMessagesBySujet(r.PathValue("id"))
	if err != nil {
		http.Error(w, "Erreur", 500)
		return
	}
	respondJSON(w, 200, orEmpty(data))
}
func DeleteMessage(w http.ResponseWriter, r *http.Request) {
	if err := db.DeleteMessage(r.PathValue("id")); err != nil {
		http.Error(w, "Erreur lors de la suppression du message", 500)
		return
	}
	w.WriteHeader(200)
}

// notifications
func GetNotifications(w http.ResponseWriter, r *http.Request) {
	userID := userIDFromRequest(r)
	if userID == "" {
		http.Error(w, "Session invalide", 401)
		return
	}
	notifs, err := db.GetNotificationsByUser(userID)
	if err != nil {
		http.Error(w, "Erreur récupération notifications", 500)
		return
	}
	respondJSON(w, 200, orEmpty(notifs))
}

func CreateNotification(w http.ResponseWriter, r *http.Request) {
	var n models.Notification
	decodeJSON(r, &n)
	n.IDNotification = uuid.New().String()
	if n.Type == "" {
		n.Type = "info"
	}
	if err := db.CreateNotification(n); err != nil {
		http.Error(w, "Erreur création notification", 500)
		return
	}
	respondJSON(w, 201, n)
}

func MarkNotificationRead(w http.ResponseWriter, r *http.Request) {
	if err := db.MarkNotificationRead(r.PathValue("id")); err != nil {
		http.Error(w, "Erreur mise à jour notification", 500)
		return
	}
	respondJSON(w, 200, map[string]string{"status": "ok"})
}

func DeleteNotification(w http.ResponseWriter, r *http.Request) {
	if err := db.DeleteNotification(r.PathValue("id")); err != nil {
		http.Error(w, "Erreur suppression notification", 500)
		return
	}
	respondJSON(w, 200, map[string]string{"status": "ok"})
}

// GetFacturesForUser liste les factures de l'utilisateur connecté.
// L'id_user vient de la session (pas de l'URL) pour éviter qu'un user lise les factures d'un autre.
func GetFacturesForUser(w http.ResponseWriter, r *http.Request) {
	userID := userIDFromRequest(r)
	if userID == "" {
		http.Error(w, "Session invalide", 401)
		return
	}
	factures, err := db.GetFacturesByUser(userID)
	if err != nil {
		http.Error(w, "Erreur lors de la récupération des factures", 500)
		return
	}
	respondJSON(w, 200, factures)
}

// upcycling score
func GetUpcyclingScore(w http.ResponseWriter, r *http.Request) {
	var body struct {
		Categorie string `json:"categorie"`
		Etat      string `json:"etat"`
	}
	if err := decodeJSON(r, &body); err != nil || body.Categorie == "" || body.Etat == "" {
		http.Error(w, "Champs manquants : categorie et etat requis", 400)
		return
	}
	score := utils.CalcUpcyclingScore(body.Categorie, body.Etat)
	respondJSON(w, 200, map[string]interface{}{
		"categorie": body.Categorie,
		"etat":      body.Etat,
		"score":     score,
	})
}

// articles
func CreateArticle(w http.ResponseWriter, r *http.Request) {
	var article models.Article
	decodeJSON(r, &article)
	article.IDArticle = uuid.New().String()
	if err := db.CreateArticle(article); err != nil {
		http.Error(w, "Erreur lors de la création de l'article", 500)
		return
	}
	respondJSON(w, 201, article)
}
func GetArticle(w http.ResponseWriter, r *http.Request) {
	data, err := db.GetArticle(r.PathValue("id"))
	if err != nil {
		http.Error(w, "Article non trouvé", 404)
		return
	}
	respondJSON(w, 200, data)
}
func GetAllArticles(w http.ResponseWriter, r *http.Request) {
	data, _ := db.GetAllArticles()
	respondJSON(w, 200, orEmpty(data))
}
func UpdateArticle(w http.ResponseWriter, r *http.Request) {
	var ar models.Article
	decodeJSON(r, &ar)
	ar.IDArticle = r.PathValue("id")
	if err := db.UpdateArticle(ar); err != nil {
		http.Error(w, "Erreur lors de la mise à jour de l'article", 500)
		return
	}
	respondJSON(w, 200, ar)
}
func DeleteArticle(w http.ResponseWriter, r *http.Request) {
	if err := db.DeleteArticle(r.PathValue("id")); err != nil {
		http.Error(w, "Erreur lors de la suppression de l'article", 500)
		return
	}
	w.WriteHeader(200)
}

// types abo
func GetAllTypeAbonnements(w http.ResponseWriter, r *http.Request) {
	data, _ := db.GetAllTypeAbonnements()
	respondJSON(w, 200, orEmpty(data))
}
func CreateTypeAbonnement(w http.ResponseWriter, r *http.Request) {
	var t models.TypeAbonnement
	decodeJSON(r, &t)
	t.IDTypeAbo = uuid.New().String()
	if err := db.CreateTypeAbonnement(t); err != nil {
		http.Error(w, "Erreur lors de la création", 500)
		return
	}
	respondJSON(w, 201, t)
}
func UpdateTypeAbonnement(w http.ResponseWriter, r *http.Request) {
	t, err := db.GetTypeAbonnement(r.PathValue("id"))
	if err != nil {
		http.Error(w, "Type d'abonnement introuvable", 404)
		return
	}
	decodeJSON(r, &t)
	t.IDTypeAbo = r.PathValue("id")
	if err := db.UpdateTypeAbonnement(t); err != nil {
		http.Error(w, "Erreur lors de la mise à jour", 500)
		return
	}
	respondJSON(w, 200, t)
}
func DeleteTypeAbonnement(w http.ResponseWriter, r *http.Request) {
	if err := db.DeleteTypeAbonnement(r.PathValue("id")); err != nil {
		http.Error(w, "Erreur lors de la suppression", 500)
		return
	}
	w.WriteHeader(200)
}

// abos
func GetAllAbonnements(w http.ResponseWriter, r *http.Request) {
	data, _ := db.GetAllAbonnements()
	respondJSON(w, 200, orEmpty(data))
}
func CreateAbonnement(w http.ResponseWriter, r *http.Request) {
	var abonnement models.Abonnement
	decodeJSON(r, &abonnement)
	abonnement.IDAbo = uuid.New().String()
	if err := db.CreateAbonnement(abonnement); err != nil {
		http.Error(w, "Erreur lors de la création de l'abonnement", 500)
		return
	}
	respondJSON(w, 201, abonnement)
}
func GetAbonnement(w http.ResponseWriter, r *http.Request) {
	data, err := db.GetAbonnement(r.PathValue("id"))
	if err != nil {
		http.Error(w, "Abonnement non trouvé", 404)
		return
	}
	respondJSON(w, 200, data)
}
func GetAbonnementActifForUser(w http.ResponseWriter, r *http.Request) {
	data, err := db.GetAbonnementActifByUser(r.PathValue("id"))
	if err != nil {
		http.Error(w, "Aucun abonnement actif", 404)
		return
	}
	respondJSON(w, 200, data)
}
func UpdateAbonnement(w http.ResponseWriter, r *http.Request) {
	var a models.Abonnement
	decodeJSON(r, &a)
	a.IDAbo = r.PathValue("id")
	if err := db.UpdateAbonnement(a); err != nil {
		http.Error(w, "Erreur lors de la mise à jour de l'abonnement", 500)
		return
	}
	respondJSON(w, 200, a)
}
func DeleteAbonnement(w http.ResponseWriter, r *http.Request) {
	if err := db.DeleteAbonnement(r.PathValue("id")); err != nil {
		http.Error(w, "Erreur lors de la suppression de l'abonnement", 500)
		return
	}
	w.WriteHeader(200)
}

// recup pending — déclenché après un paiement Stripe réussi (paiement_succes.php)

// CreateRecuperationPending crée une entrée "en attente de récupération" après paiement.
// Quota : -1 = illimité (abonnement premium). Si le quota du mois est atteint → 429.
// Le quota est compté depuis la table `transaction` (permanente), pas depuis cette table
// qui est supprimée dès confirmation de récupération.
func CreateRecuperationPending(w http.ResponseWriter, r *http.Request) {
	var rec models.RecuperationEnAttente
	if err := decodeJSON(r, &rec); err != nil {
		http.Error(w, "Données invalides", 400)
		return
	}
	quota, _ := db.GetQuotaMensuelForUser(rec.IDUserPro)
	if quota != -1 {
		count, _ := db.CountRecuperationsThisMonth(rec.IDUserPro)
		if count >= quota {
			http.Error(w, "Quota mensuel d'achats atteint", 429)
			return
		}
	}
	rec.IDRecup = uuid.New().String()
	if err := db.CreateRecuperationPending(rec); err != nil {
		http.Error(w, "Erreur lors de la création de la récupération en attente", 500)
		return
	}
	respondJSON(w, 201, rec)
}

// GetQuotaRestant retourne {"quota": N, "utilise": N, "restant": N}.
// quota = -1 signifie illimité (abonnement sans limite) → restant vaut aussi -1.
func GetQuotaRestant(w http.ResponseWriter, r *http.Request) {
	id := r.PathValue("id")
	quota, _ := db.GetQuotaMensuelForUser(id)
	count, _ := db.CountRecuperationsThisMonth(id)
	restant := quota - count
	if quota == -1 {
		restant = -1
	}
	respondJSON(w, 200, map[string]int{"quota": quota, "utilise": count, "restant": restant})
}

func GetAllRecuperationsPending(w http.ResponseWriter, r *http.Request) {
	data, _ := db.GetAllRecuperationsPending()
	respondJSON(w, 200, orEmpty(data))
}

func GetRecuperationsByUser(w http.ResponseWriter, r *http.Request) {
	data, err := db.GetRecuperationsByUser(r.PathValue("id"))
	if err != nil {
		http.Error(w, "Erreur lors de la récupération", 500)
		return
	}
	respondJSON(w, 200, orEmpty(data))
}

func DeleteRecuperationPending(w http.ResponseWriter, r *http.Request) {
	if err := db.DeleteRecuperationPending(r.PathValue("id")); err != nil {
		http.Error(w, "Erreur lors de la suppression", 500)
		return
	}
	w.WriteHeader(200)
}

// projets upcycling
func CreateProjet(w http.ResponseWriter, r *http.Request) {
	var p models.ProjetUpcycling
	decodeJSON(r, &p)
	p.IDProjet = uuid.New().String()
	if err := db.CreateProjet(p); err != nil {
		http.Error(w, "Erreur lors de la création du projet", 500)
		return
	}
	respondJSON(w, 201, p)
}

func GetAllProjets(w http.ResponseWriter, r *http.Request) {
	data, _ := db.GetAllProjets()
	respondJSON(w, 200, orEmpty(data))
}

func GetProjet(w http.ResponseWriter, r *http.Request) {
	p, err := db.GetProjet(r.PathValue("id"))
	if err != nil {
		http.Error(w, "Projet non trouvé", 404)
		return
	}
	respondJSON(w, 200, p)
}

func GetProjetsByUser(w http.ResponseWriter, r *http.Request) {
	data, err := db.GetProjetsByUser(r.PathValue("id"))
	if err != nil {
		http.Error(w, "Erreur lors de la récupération", 500)
		return
	}
	respondJSON(w, 200, orEmpty(data))
}

func UpdateProjet(w http.ResponseWriter, r *http.Request) {
	var p models.ProjetUpcycling
	decodeJSON(r, &p)
	p.IDProjet = r.PathValue("id")
	if err := db.UpdateProjet(p); err != nil {
		http.Error(w, "Erreur lors de la mise à jour", 500)
		return
	}
	respondJSON(w, 200, p)
}

func DeleteProjet(w http.ResponseWriter, r *http.Request) {
	if err := db.DeleteProjet(r.PathValue("id")); err != nil {
		http.Error(w, "Erreur lors de la suppression", 500)
		return
	}
	w.WriteHeader(200)
}

func PromoProjet(w http.ResponseWriter, r *http.Request) {
	var body struct {
		Promo int `json:"promo"`
		Duree int `json:"duree"`
	}
	decodeJSON(r, &body)
	if body.Promo != 0 && body.Promo != 1 {
		http.Error(w, "valeur invalide", 400)
		return
	}
	duree := body.Duree
	if duree <= 0 {
		duree = 15
	}
	if err := db.SetProjetPromo(r.PathValue("id"), body.Promo, duree); err != nil {
		http.Error(w, "Erreur lors de la mise à jour", 500)
		return
	}
	w.WriteHeader(200)
}

func GetVitrinePro(w http.ResponseWriter, r *http.Request) {
	idUser := r.PathValue("id")
	user, err := db.GetUser(idUser)
	if err != nil {
		http.Error(w, "Utilisateur non trouvé", 404)
		return
	}
	projets, _ := db.GetProjetsPromoByUser(idUser)
	respondJSON(w, 200, map[string]any{
		"user":    user,
		"projets": projets,
	})
}

// etapes de projet
func CreateEtape(w http.ResponseWriter, r *http.Request) {
	var e models.EtapeProjet
	decodeJSON(r, &e)
	e.IDEtape = uuid.New().String()
	if err := db.CreateEtape(e); err != nil {
		http.Error(w, "Erreur lors de la création de l'étape", 500)
		return
	}
	respondJSON(w, 201, e)
}

func GetEtapesByProjet(w http.ResponseWriter, r *http.Request) {
	data, err := db.GetEtapesByProjet(r.PathValue("id"))
	if err != nil {
		http.Error(w, "Erreur lors de la récupération", 500)
		return
	}
	respondJSON(w, 200, orEmpty(data))
}

func UpdateEtape(w http.ResponseWriter, r *http.Request) {
	var e models.EtapeProjet
	decodeJSON(r, &e)
	e.IDEtape = r.PathValue("id")
	if err := db.UpdateEtape(e); err != nil {
		http.Error(w, "Erreur lors de la mise à jour", 500)
		return
	}
	respondJSON(w, 200, e)
}

func DeleteEtape(w http.ResponseWriter, r *http.Request) {
	if err := db.DeleteEtape(r.PathValue("id")); err != nil {
		http.Error(w, "Erreur lors de la suppression", 500)
		return
	}
	w.WriteHeader(200)
}

func CreatePublicite(w http.ResponseWriter, r *http.Request) {
	var p models.Publicite
	decodeJSON(r, &p)
	p.IDPub = uuid.New().String()
	if err := db.CreatePublicite(p); err != nil {
		http.Error(w, "Erreur lors de la création", 500)
		return
	}
	respondJSON(w, 201, p)
}

func GetPublicites(w http.ResponseWriter, r *http.Request) {
	data, err := db.GetAllPublicites()
	if err != nil {
		http.Error(w, "Erreur lors de la récupération", 500)
		return
	}
	respondJSON(w, 200, orEmpty(data))
}

func GetPublicitesByPro(w http.ResponseWriter, r *http.Request) {
	data, err := db.GetPublicitesByPro(r.PathValue("id"))
	if err != nil {
		http.Error(w, "Erreur lors de la récupération", 500)
		return
	}
	respondJSON(w, 200, orEmpty(data))
}

func GetPubliciteActive(w http.ResponseWriter, r *http.Request) {
	p, err := db.GetPubliciteActive()
	if err != nil {
		respondJSON(w, 204, nil)
		return
	}
	respondJSON(w, 200, p)
}

func SetPubliciteStatut(w http.ResponseWriter, r *http.Request) {
	var body struct {
		Statut string  `json:"statut"`
		Prix   float64 `json:"prix"`
	}
	decodeJSON(r, &body)
	if body.Statut == "" {
		http.Error(w, "Statut manquant", 400)
		return
	}
	var err error
	if body.Statut == "validee" && body.Prix > 0 {
		err = db.SetPubliciteValidee(r.PathValue("id"), body.Prix)
	} else {
		err = db.SetPubliciteStatut(r.PathValue("id"), body.Statut)
	}
	if err != nil {
		http.Error(w, "Erreur lors de la mise à jour", 500)
		return
	}
	w.WriteHeader(200)
}

func DeletePublicite(w http.ResponseWriter, r *http.Request) {
	if err := db.DeletePublicite(r.PathValue("id")); err != nil {
		http.Error(w, "Erreur lors de la suppression", 500)
		return
	}
	w.WriteHeader(200)
}
