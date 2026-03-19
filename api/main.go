package main

import (
	"api/app"
	"api/db"
	"fmt"
	"log"
	"net/http"
)

func main() {
	db.NewDB()
	defer db.Conn.Close()

	// Utilisateurs et Session
	http.HandleFunc("GET /login", app.Login)
	http.HandleFunc("POST /logout", app.Logout)

	http.Handle("GET /users", http.HandlerFunc(app.GetAllUsers))
	http.HandleFunc("POST /users", app.CreateUser)
	http.HandleFunc("GET /users/{id}", app.GetUser)
	http.HandleFunc("PUT /users/{id}", app.UpdateUser)
	http.HandleFunc("DELETE /users/{id}", app.DeleteUser)

	// Conteneurs et Depots
	http.HandleFunc("POST /conteneurs", app.CreateConteneur)
	http.HandleFunc("GET /conteneurs", app.GetAllConteneurs)
	http.HandleFunc("GET /conteneurs/{id}", app.GetConteneur)
	http.HandleFunc("PUT /conteneurs/{id}", app.UpdateConteneur)
	http.HandleFunc("DELETE /conteneurs/{id}", app.DeleteConteneur)

	http.HandleFunc("POST /depots", app.CreateDepot)
	http.HandleFunc("GET /depots/{id}", app.GetDepot)
	http.HandleFunc("PUT /depots/{id}", app.UpdateDepot)
	http.HandleFunc("DELETE /depots/{id}", app.DeleteDepot)

	// Objets et Transactions
	http.HandleFunc("POST /objets", app.CreateObjet)
	http.HandleFunc("GET /objets", app.GetAllObjets)
	http.HandleFunc("GET /objets/{id}", app.GetObjet)
	http.HandleFunc("PUT /objets/{id}", app.UpdateObjet)
	http.HandleFunc("DELETE /objets/{id}", app.DeleteObjet)

	http.HandleFunc("POST /transactions", app.CreateTransaction)
	http.HandleFunc("GET /transactions/{id}", app.GetTransaction)
	http.HandleFunc("PUT /transactions/{id}", app.UpdateTransaction)
	http.HandleFunc("DELETE /transactions/{id}", app.DeleteTransaction)

	// Factures
	http.HandleFunc("POST /factures", app.CreateFacture)
	http.HandleFunc("GET /factures/{id}", app.GetFacture)
	http.HandleFunc("PUT /factures/{id}", app.UpdateFacture)
	http.HandleFunc("DELETE /factures/{id}", app.DeleteFacture)

	// Activités et Réservations
	http.HandleFunc("POST /activites", app.CreateActivite)
	http.HandleFunc("GET /activites", app.GetAllActivites)
	http.HandleFunc("GET /activites/{id}", app.GetActivite)
	http.HandleFunc("PUT /activites/{id}", app.UpdateActivite)
	http.HandleFunc("DELETE /activites/{id}", app.DeleteActivite)

	http.HandleFunc("POST /reservations", app.CreateReservation)
	http.HandleFunc("GET /reservations/{id}", app.GetReservation)
	http.HandleFunc("PUT /reservations/{id}", app.UpdateReservation)
	http.HandleFunc("DELETE /reservations/{id}", app.DeleteReservation)

	// Forum
	http.HandleFunc("POST /forums", app.CreateForum)
	http.HandleFunc("GET /forums", app.GetAllForums)
	http.HandleFunc("GET /forums/{id}", app.GetForum)
	http.HandleFunc("PUT /forums/{id}", app.UpdateForum)
	http.HandleFunc("DELETE /forums/{id}", app.DeleteForum)

	http.HandleFunc("POST /sujets", app.CreateSujet)
	http.HandleFunc("GET /sujets/{id}", app.GetSujet)
	http.HandleFunc("PUT /sujets/{id}", app.UpdateSujet)
	http.HandleFunc("DELETE /sujets/{id}", app.DeleteSujet)

	http.HandleFunc("POST /messages", app.CreateMessage)
	http.HandleFunc("GET /messages/{id}", app.GetMessage)
	http.HandleFunc("PUT /messages/{id}", app.UpdateMessage)
	http.HandleFunc("DELETE /messages/{id}", app.DeleteMessage)

	// Articles
	http.HandleFunc("POST /articles", app.CreateArticle)
	http.HandleFunc("GET /articles", app.GetAllArticles)
	http.HandleFunc("GET /articles/{id}", app.GetArticle)
	http.HandleFunc("PUT /articles/{id}", app.UpdateArticle)
	http.HandleFunc("DELETE /articles/{id}", app.DeleteArticle)

	// Abonnements
	http.HandleFunc("GET /type-abonnements", app.GetAllTypeAbonnements)
	http.HandleFunc("POST /abonnements", app.CreateAbonnement)
	http.HandleFunc("GET /abonnements/{id}", app.GetAbonnement)
	http.HandleFunc("PUT /abonnements/{id}", app.UpdateAbonnement)
	http.HandleFunc("DELETE /abonnements/{id}", app.DeleteAbonnement)

	port := ":8080"
	fmt.Printf("API PA2026 sur http://localhost%s\n", port)
	if err := http.ListenAndServe(port, nil); err != nil {
		log.Fatal(err)
	}
}
