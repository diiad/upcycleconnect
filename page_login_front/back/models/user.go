package models

import "time"

type User struct {
	Id           int       `json:"id"`
	Email        string    `json:"email"`
	Username     string    `json:"username"`
	Password     string    `json:"password,omitempty"`
	Nom          string    `json:"nom"`
	Prenom       string    `json:"prenom"`
	Type         string    `json:"type"`
	Adresse      string    `json:"adresse"`
	Ville        string    `json:"ville"`
	CodePostal   string    `json:"code_postal"`
	Telephone    string    `json:"telephone"`
	DateCreation time.Time `json:"date_creation"`
	Abonnement   string    `json:"abonnement"`
	ScoreUpcycle int       `json:"score_upcycle"`
	Actif        bool      `json:"actif"`
}
