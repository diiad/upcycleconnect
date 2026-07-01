// Package main — point d'entrée de l'API UpcycleConnect (port 8080).
//
// Architecture des packages :
//   app/handlers.go   → logique des handlers HTTP
//   db/db_requests.go → requêtes SQL
//   db/db.go          → connexion MySQL (var Conn *sql.DB)
//   utils/middleware.go → vérification du token de session
//   utils/jwt.go       → génération du JWT
//   utils/upcycling_score.go → calcul du score écologique
//   models/models.go   → structs de données (sérialisés en JSON)
//
// Pour ajouter une nouvelle route :
//   1. Ajouter la fonction SQL dans db/db_requests.go
//   2. Créer le handler dans app/handlers.go
//   3. Enregistrer la route ici avec protected() si authentification requise
package main

import (
	"api/app"
	"api/db"
	"api/utils"
	"fmt"
	"log"
	"net/http"
)

// protected enveloppe un handler avec la vérification de session Bearer token.
// Toutes les routes sauf /login et POST /users doivent passer par là.
func protected(h http.HandlerFunc) http.Handler {
	return utils.CheckSession(http.HandlerFunc(h))
}

func main() {
	db.NewDB()
	defer db.Conn.Close()

	// --- Auth (publiques — pas de token requis) ---
	http.HandleFunc("POST /login", app.Login)
	http.HandleFunc("POST /users", app.CreateUser)
	http.Handle("POST /logout", protected(app.Logout))

	// --- Utilisateurs ---
	http.Handle("GET /users", protected(app.GetAllUsers))
	http.Handle("GET /users/{id}", protected(app.GetUser))
	http.Handle("PUT /users/{id}", protected(app.UpdateUser))
	http.Handle("DELETE /users/{id}", protected(app.DeleteUser))
	http.Handle("POST /users/{id}/tutoriel-vu", protected(app.MarkTutorielVu))

	// --- Conteneurs & Dépôts ---
	http.Handle("POST /conteneurs", protected(app.CreateConteneur))
	http.Handle("GET /conteneurs", protected(app.GetAllConteneurs))
	http.Handle("GET /conteneurs/{id}", protected(app.GetConteneur))
	http.Handle("PUT /conteneurs/{id}", protected(app.UpdateConteneur))
	http.Handle("DELETE /conteneurs/{id}", protected(app.DeleteConteneur))

	http.Handle("POST /depots", protected(app.CreateDepot))
	http.Handle("GET /depots", protected(app.GetAllDepots))
	http.Handle("GET /depots/{id}", protected(app.GetDepot))
	http.Handle("PUT /depots/{id}", protected(app.UpdateDepot))
	http.Handle("DELETE /depots/{id}", protected(app.DeleteDepot))
	http.Handle("GET /conteneurs/{id}/depots", protected(app.GetDepotsByBox))

	// --- Objets & Transactions ---
	http.Handle("POST /objets", protected(app.CreateObjet))
	http.Handle("GET /objets", protected(app.GetAllObjets))
	http.Handle("GET /objets/{id}", protected(app.GetObjet))
	http.Handle("PUT /objets/{id}", protected(app.UpdateObjet))
	http.Handle("DELETE /objets/{id}", protected(app.DeleteObjet))
	http.Handle("PUT /objets/{id}/sponsoriser", protected(app.SponsoriserObjet))

	http.Handle("GET /transactions", protected(app.GetAllTransactions))
	http.Handle("POST /transactions", protected(app.CreateTransaction))
	http.Handle("GET /transactions/{id}", protected(app.GetTransaction))
	http.Handle("PUT /transactions/{id}", protected(app.UpdateTransaction))
	http.Handle("DELETE /transactions/{id}", protected(app.DeleteTransaction))

	// --- Factures ---
	http.Handle("POST /factures", protected(app.CreateFacture))
	http.Handle("GET /factures", protected(app.GetFacturesForUser)) // liste par utilisateur connecté
	http.Handle("GET /factures/{id}", protected(app.GetFacture))
	http.Handle("PUT /factures/{id}", protected(app.UpdateFacture))
	http.Handle("DELETE /factures/{id}", protected(app.DeleteFacture))

	// --- Activités & Réservations ---
	http.Handle("POST /activites", protected(app.CreateActivite))
	http.Handle("GET /activites", protected(app.GetAllActivites))
	http.Handle("GET /activites/{id}", protected(app.GetActivite))
	http.Handle("PUT /activites/{id}", protected(app.UpdateActivite))
	http.Handle("DELETE /activites/{id}", protected(app.DeleteActivite))
	http.Handle("PUT /activites/{id}/valider", protected(app.ValiderActivite))

	http.Handle("POST /reservations", protected(app.CreateReservation))
	http.Handle("GET /reservations", protected(app.GetAllReservations))
	http.Handle("GET /reservations/{id}", protected(app.GetReservation))
	http.Handle("PUT /reservations/{id}", protected(app.UpdateReservation))
	http.Handle("DELETE /reservations/{id}", protected(app.DeleteReservation))
	http.Handle("GET /activites/{id}/reservations", protected(app.GetReservationsByActivite))

	// --- Forum (forums → sujets → messages) ---
	http.Handle("POST /forums", protected(app.CreateForum))
	http.Handle("GET /forums", protected(app.GetAllForums))
	http.Handle("GET /forums/{id}", protected(app.GetForum))
	http.Handle("PUT /forums/{id}", protected(app.UpdateForum))
	http.Handle("DELETE /forums/{id}", protected(app.DeleteForum))

	http.Handle("POST /sujets", protected(app.CreateSujet))
	http.Handle("GET /sujets/{id}", protected(app.GetSujet))
	http.Handle("PUT /sujets/{id}", protected(app.UpdateSujet))
	http.Handle("DELETE /sujets/{id}", protected(app.DeleteSujet))
	http.Handle("GET /forums/{id}/sujets", protected(app.GetSujetsByForum))

	http.Handle("POST /messages", protected(app.CreateMessage))
	http.Handle("GET /messages/{id}", protected(app.GetMessage))
	http.Handle("PUT /messages/{id}", protected(app.UpdateMessage))
	http.Handle("DELETE /messages/{id}", protected(app.DeleteMessage))
	http.Handle("GET /sujets/{id}/messages", protected(app.GetMessagesBySujet))

	// --- Articles (conseils/formations rédigés par les salariés) ---
	http.Handle("POST /articles", protected(app.CreateArticle))
	http.Handle("GET /articles", protected(app.GetAllArticles))
	http.Handle("GET /articles/{id}", protected(app.GetArticle))
	http.Handle("PUT /articles/{id}", protected(app.UpdateArticle))
	http.Handle("DELETE /articles/{id}", protected(app.DeleteArticle))

	// --- Récupérations en attente (flux d'achat Stripe) ---
	// Créé après paiement Stripe (paiement_succes.php), supprimé après confirmation physique
	http.Handle("POST /recuperations-pending", protected(app.CreateRecuperationPending))
	http.Handle("GET /recuperations-pending", protected(app.GetAllRecuperationsPending))
	http.Handle("GET /recuperations-pending/user/{id}", protected(app.GetRecuperationsByUser))
	http.Handle("DELETE /recuperations-pending/{id}", protected(app.DeleteRecuperationPending))

	// --- Projets upcycling (particuliers) ---
	http.Handle("POST /projets", protected(app.CreateProjet))
	http.Handle("GET /projets", protected(app.GetAllProjets))
	http.Handle("GET /projets/{id}", protected(app.GetProjet))
	http.Handle("PUT /projets/{id}", protected(app.UpdateProjet))
	http.Handle("DELETE /projets/{id}", protected(app.DeleteProjet))
	http.Handle("GET /users/{id}/projets", protected(app.GetProjetsByUser))
	http.Handle("PUT /projets/{id}/promo", protected(app.PromoProjet))
	http.HandleFunc("GET /vitrine/{id}", app.GetVitrinePro)

	http.Handle("POST /etapes", protected(app.CreateEtape))
	http.Handle("GET /projets/{id}/etapes", protected(app.GetEtapesByProjet))
	http.Handle("PUT /etapes/{id}", protected(app.UpdateEtape))
	http.Handle("DELETE /etapes/{id}", protected(app.DeleteEtape))

	// --- Abonnements & Quotas (pros) ---
	http.Handle("GET /type-abonnements", protected(app.GetAllTypeAbonnements))
	http.Handle("POST /type-abonnements", protected(app.CreateTypeAbonnement))
	http.Handle("PUT /type-abonnements/{id}", protected(app.UpdateTypeAbonnement))
	http.Handle("DELETE /type-abonnements/{id}", protected(app.DeleteTypeAbonnement))

	http.Handle("GET /abonnements", protected(app.GetAllAbonnements))
	http.Handle("POST /abonnements", protected(app.CreateAbonnement))
	http.Handle("GET /abonnements/{id}", protected(app.GetAbonnement))
	http.Handle("PUT /abonnements/{id}", protected(app.UpdateAbonnement))
	http.Handle("DELETE /abonnements/{id}", protected(app.DeleteAbonnement))
	http.Handle("GET /users/{id}/abonnement-actif", protected(app.GetAbonnementActifForUser))
	http.Handle("GET /users/{id}/quota-restant", protected(app.GetQuotaRestant))

	// --- Notifications ---
	http.Handle("GET /notifications", protected(app.GetNotifications))
	http.Handle("POST /notifications", protected(app.CreateNotification))
	http.Handle("PUT /notifications/{id}/lu", protected(app.MarkNotificationRead))
	http.Handle("DELETE /notifications/{id}", protected(app.DeleteNotification))

	http.Handle("POST /upcycling-score", protected(app.GetUpcyclingScore))

	// --- Publicités ---
	http.Handle("POST /publicites", protected(app.CreatePublicite))
	http.Handle("GET /publicites/active", protected(app.GetPubliciteActive))
	http.Handle("GET /publicites", protected(app.GetPublicites))
	http.Handle("GET /users/{id}/publicites", protected(app.GetPublicitesByPro))
	http.Handle("PUT /publicites/{id}/statut", protected(app.SetPubliciteStatut))
	http.Handle("DELETE /publicites/{id}", protected(app.DeletePublicite))

	port := ":8080"
	fmt.Printf("API PA2026 sur http://localhost%s\n", port)
	if err := http.ListenAndServe(port, nil); err != nil {
		log.Fatal(err)
	}
}
