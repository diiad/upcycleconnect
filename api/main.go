package main

import (
	"api/app"
	"api/db"
	"api/utils"
	"fmt"
	"log"
	"net/http"
)

func main() {
	db.NewDB()
	defer db.Conn.Close()

	// Utilisateurs et Session
	http.HandleFunc("POST /login", app.Login)
	http.HandleFunc("POST /logout", app.Logout)

	http.Handle("GET /users", utils.CheckSession(http.HandlerFunc(app.GetAllUsers)))
	http.HandleFunc("POST /users", app.CreateUser)
	http.HandleFunc("GET /users/{id}", app.GetUser)
	http.HandleFunc("UPDATE /users/{id}", app.UpdateUser)
	http.HandleFunc("DELETE /users/{id}", app.DeleteUser)

	// Conteneurs et Depots
	http.HandleFunc("POST /conteneurs", app.CreateConteneur)
	http.HandleFunc("GET /conteneurs", app.GetAllConteneurs)
	http.HandleFunc("GET /conteneurs/{id}", app.GetConteneur)
	http.HandleFunc("UPDATE /conteneurs/{id}", app.UpdateConteneur)
	http.HandleFunc("DELETE /conteneurs/{id}", app.DeleteConteneur)

	http.HandleFunc("POST /depots", app.CreateDepot)
	http.HandleFunc("GET /depots/{id}", app.GetDepot)
	http.HandleFunc("UPDATE /depots/{id}", app.UpdateDepot)
	http.HandleFunc("DELETE /depots/{id}", app.DeleteDepot)

	// Objets et Transactions
	http.HandleFunc("POST /objets", app.CreateObjet)
	http.HandleFunc("GET /objets", app.GetAllObjets)
	http.HandleFunc("GET /objets/{id}", app.GetObjet)
	http.HandleFunc("UPDATE /objets/{id}", app.UpdateObjet)
	http.HandleFunc("DELETE /objets/{id}", app.DeleteObjet)

	http.HandleFunc("POST /transactions", app.CreateTransaction)
	http.HandleFunc("GET /transactions/{id}", app.GetTransaction)
	http.HandleFunc("UPDATE /transactions/{id}", app.UpdateTransaction)
	http.HandleFunc("DELETE /transactions/{id}", app.DeleteTransaction)

	// Factures
	http.HandleFunc("POST /factures", app.CreateFacture)
	http.HandleFunc("GET /factures/{id}", app.GetFacture)
	http.HandleFunc("UPDATE /factures/{id}", app.UpdateFacture)
	http.HandleFunc("DELETE /factures/{id}", app.DeleteFacture)

	// Activités et Réservations
	http.HandleFunc("POST /activites", app.CreateActivite)
	http.HandleFunc("GET /activites", app.GetAllActivites)
	http.HandleFunc("GET /activites/{id}", app.GetActivite)
	http.HandleFunc("UPDATE /activites/{id}", app.UpdateActivite)
	http.HandleFunc("DELETE /activites/{id}", app.DeleteActivite)

	http.HandleFunc("POST /reservations", app.CreateReservation)
	http.HandleFunc("GET /reservations/{id}", app.GetReservation)
	http.HandleFunc("UPDATE /reservations/{id}", app.UpdateReservation)
	http.HandleFunc("DELETE /reservations/{id}", app.DeleteReservation)

	// Forum
	http.HandleFunc("POST /forums", app.CreateForum)
	http.HandleFunc("GET /forums", app.GetAllForums)
	http.HandleFunc("GET /forums/{id}", app.GetForum)
	http.HandleFunc("UPDATE /forums/{id}", app.UpdateForum)
	http.HandleFunc("DELETE /forums/{id}", app.DeleteForum)

	http.HandleFunc("POST /sujets", app.CreateSujet)
	http.HandleFunc("GET /sujets/{id}", app.GetSujet)
	http.HandleFunc("UPDATE /sujets/{id}", app.UpdateSujet)
	http.HandleFunc("DELETE /sujets/{id}", app.DeleteSujet)

	http.HandleFunc("POST /messages", app.CreateMessage)
	http.HandleFunc("GET /messages/{id}", app.GetMessage)
	http.HandleFunc("UPDATE /messages/{id}", app.UpdateMessage)
	http.HandleFunc("DELETE /messages/{id}", app.DeleteMessage)

	// Articles
	http.HandleFunc("POST /articles", app.CreateArticle)
	http.HandleFunc("GET /articles", app.GetAllArticles)
	http.HandleFunc("GET /articles/{id}", app.GetArticle)
	http.HandleFunc("UPDATE /articles/{id}", app.UpdateArticle)
	http.HandleFunc("DELETE /articles/{id}", app.DeleteArticle)

	// Abonnements
	http.HandleFunc("GET /type-abonnements", app.GetAllTypeAbonnements)
	http.HandleFunc("POST /abonnements", app.CreateAbonnement)
	http.HandleFunc("GET /abonnements/{id}", app.GetAbonnement)
	http.HandleFunc("UPDATE /abonnements/{id}", app.UpdateAbonnement)
	http.HandleFunc("DELETE /abonnements/{id}", app.DeleteAbonnement)

	port := ":8080"
	fmt.Printf("API PA2026 sur http://localhost%s\n", port)
	if err := http.ListenAndServe(port, nil); err != nil {
		log.Fatal(err)
	}
}
