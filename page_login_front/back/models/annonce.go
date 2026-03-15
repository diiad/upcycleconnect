package models

import "time"

type Annonce struct {
	Id             int        `json:"id"`
	UserId         int        `json:"user_id"`
	Titre          string     `json:"titre"`
	Description    string     `json:"description"`
	Categorie      string     `json:"categorie"`
	Etat           string     `json:"etat"`
	Photos         string     `json:"photos"`
	Localisation   string     `json:"localisation"`
	TypeAnnonce    string     `json:"type_annonce"`
	Prix           float64    `json:"prix"`
	DateDepot      time.Time  `json:"date_depot"`
	DateValidation *time.Time `json:"date_validation"`
	Validee        bool       `json:"validee"`
	CodeBarre      string     `json:"code_barre"`
	ConteneurId    *int       `json:"conteneur_id"`
	Statut         string     `json:"statut"`
}
