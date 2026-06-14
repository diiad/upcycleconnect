package main

import (
	"api/app"
	"api/db"
	"api/utils"
	"fmt"
	"log"
	"net/http"
)

// middleware session
func protected(h http.HandlerFunc) http.Handler {
	return utils.CheckSession(http.HandlerFunc(h))
}

func main() {
	db.NewDB()
	defer db.Conn.Close()

	// routes publiques
	http.HandleFunc("POST /login", app.Login)
	http.HandleFunc("POST /users", app.CreateUser)

	// routes protegées
	http.Handle("POST /logout", protected(app.Logout))

	http.Handle("GET /users", protected(app.GetAllUsers))
	http.Handle("GET /users/{id}", protected(app.GetUser))
	http.Handle("PUT /users/{id}", protected(app.UpdateUser))
	http.Handle("DELETE /users/{id}", protected(app.DeleteUser))
	http.Handle("POST /users/{id}/tutoriel-vu", protected(app.MarkTutorielVu))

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

	http.Handle("POST /factures", protected(app.CreateFacture))
	http.Handle("GET /factures", protected(app.GetFacturesForUser))
	http.Handle("GET /factures/{id}", protected(app.GetFacture))
	http.Handle("PUT /factures/{id}", protected(app.UpdateFacture))
	http.Handle("DELETE /factures/{id}", protected(app.DeleteFacture))

	http.Handle("POST /activites", protected(app.CreateActivite))
	http.Handle("GET /activites", protected(app.GetAllActivites))
	http.Handle("GET /activites/{id}", protected(app.GetActivite))
	http.Handle("PUT /activites/{id}", protected(app.UpdateActivite))
	http.Handle("DELETE /activites/{id}", protected(app.DeleteActivite))

	http.Handle("POST /reservations", protected(app.CreateReservation))
	http.Handle("GET /reservations", protected(app.GetAllReservations))
	http.Handle("GET /reservations/{id}", protected(app.GetReservation))
	http.Handle("PUT /reservations/{id}", protected(app.UpdateReservation))
	http.Handle("DELETE /reservations/{id}", protected(app.DeleteReservation))
	http.Handle("GET /activites/{id}/reservations", protected(app.GetReservationsByActivite))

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

	http.Handle("POST /articles", protected(app.CreateArticle))
	http.Handle("GET /articles", protected(app.GetAllArticles))
	http.Handle("GET /articles/{id}", protected(app.GetArticle))
	http.Handle("PUT /articles/{id}", protected(app.UpdateArticle))
	http.Handle("DELETE /articles/{id}", protected(app.DeleteArticle))

	http.Handle("POST /recuperations-pending", protected(app.CreateRecuperationPending))
	http.Handle("GET /recuperations-pending", protected(app.GetAllRecuperationsPending))
	http.Handle("GET /recuperations-pending/user/{id}", protected(app.GetRecuperationsByUser))
	http.Handle("DELETE /recuperations-pending/{id}", protected(app.DeleteRecuperationPending))

	http.Handle("POST /projets", protected(app.CreateProjet))
	http.Handle("GET /projets", protected(app.GetAllProjets))
	http.Handle("GET /projets/{id}", protected(app.GetProjet))
	http.Handle("PUT /projets/{id}", protected(app.UpdateProjet))
	http.Handle("DELETE /projets/{id}", protected(app.DeleteProjet))
	http.Handle("GET /users/{id}/projets", protected(app.GetProjetsByUser))

	http.Handle("POST /etapes", protected(app.CreateEtape))
	http.Handle("GET /projets/{id}/etapes", protected(app.GetEtapesByProjet))
	http.Handle("PUT /etapes/{id}", protected(app.UpdateEtape))
	http.Handle("DELETE /etapes/{id}", protected(app.DeleteEtape))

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

	http.Handle("GET /notifications", protected(app.GetNotifications))

	http.Handle("POST /upcycling-score", protected(app.GetUpcyclingScore))

	port := ":8080"
	fmt.Printf("API PA2026 sur http://localhost%s\n", port)
	if err := http.ListenAndServe(port, nil); err != nil {
		log.Fatal(err)
	}
}
