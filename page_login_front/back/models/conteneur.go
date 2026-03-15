package models

import "time"

type Conteneur struct {
	Id                int        `json:"id"`
	Code              string     `json:"code"`
	Localisation      string     `json:"localisation"`
	Adresse           string     `json:"adresse"`
	Ville             string     `json:"ville"`
	CapaciteMax       int        `json:"capacite_max"`
	CapaciteActuelle  int        `json:"capacite_actuelle"`
	Statut            string     `json:"statut"`
	DateDernierVidage *time.Time `json:"date_dernier_vidage"`
	Type              string     `json:"type"`
	CoordonneesGPS    string     `json:"coordonnees_gps"`
}
