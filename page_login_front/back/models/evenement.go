package models

import "time"

type Evenement struct {
	Id           int       `json:"id"`
	Titre        string    `json:"titre"`
	Description  string    `json:"description"`
	Type         string    `json:"type"`
	DateDebut    time.Time `json:"date_debut"`
	DateFin      time.Time `json:"date_fin"`
	Lieu         string    `json:"lieu"`
	Adresse      string    `json:"adresse"`
	Ville        string    `json:"ville"`
	CapaciteMax  int       `json:"capacite_max"`
	Prix         float64   `json:"prix"`
	FormateurId  int       `json:"formateur_id"`
	FormateurNom string    `json:"formateur_nom"`
	Statut       string    `json:"statut"`
	DateCreation time.Time `json:"date_creation"`
	Valide       bool      `json:"valide"`
}
