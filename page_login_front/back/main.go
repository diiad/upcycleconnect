package main

import (
	"upcycleconnect/app"
	"upcycleconnect/db"
	"fmt"
	"net/http"
)

func main() {
	db.Conn = db.NewDB()

	
	http.HandleFunc("GET /{$}", healthCheck)
	http.HandleFunc("POST /login/{$}", app.Login)
	http.HandleFunc("POST /users/{$}", app.CreateUser)

	http.HandleFunc("GET /users/{$}", app.GetAllUsers)
	http.HandleFunc("GET /users/{id}", app.GetUserById)
	http.HandleFunc("PUT /users/{id}", app.UpdateUser)
	http.HandleFunc("DELETE /users/{id}", app.DeleteUser)

	http.HandleFunc("GET /annonces/{$}", app.GetAllAnnonces)
	http.HandleFunc("GET /annonces/{id}", app.GetAnnonceById)
	http.HandleFunc("GET /annonces/user/{userId}", app.GetAnnoncesByUser)
	http.HandleFunc("POST /annonces/{$}", app.CreateAnnonce)
	http.HandleFunc("PUT /annonces/{id}", app.UpdateAnnonce)
	http.HandleFunc("DELETE /annonces/{id}", app.DeleteAnnonce)

	http.HandleFunc("GET /evenements/{$}", app.GetAllEvenements)
	http.HandleFunc("GET /evenements/{id}", app.GetEvenementById)
	http.HandleFunc("POST /evenements/{$}", app.CreateEvenement)
	http.HandleFunc("PUT /evenements/{id}", app.UpdateEvenement)
	http.HandleFunc("DELETE /evenements/{id}", app.DeleteEvenement)
	http.HandleFunc("POST /evenements/{id}/inscrire", app.InscrireEvenement)

	http.HandleFunc("GET /conteneurs/{$}", app.GetAllConteneurs)
	http.HandleFunc("GET /conteneurs/{id}", app.GetConteneurById)
	http.HandleFunc("POST /conteneurs/{$}", app.CreateConteneur)
	http.HandleFunc("PUT /conteneurs/{id}", app.UpdateConteneur)
	http.HandleFunc("POST /conteneurs/{id}/ouvrir", app.OuvrirConteneur)

	fmt.Println("Serveur démarré sur http://localhost:8081")
	http.ListenAndServe(":8081", nil)
}

func healthCheck(w http.ResponseWriter, r *http.Request) {
	err := db.Conn.Ping()
	if err != nil {
		http.Error(w, "Database connection perdu", http.StatusInternalServerError)
		return
	}
	fmt.Fprintf(w, "UpcycleConnect API prete - DB connected")
}