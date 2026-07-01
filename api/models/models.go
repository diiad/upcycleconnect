package models

import "time"

type User struct {
	IDUser          string    `json:"id_user"`
	Nom             string    `json:"nom"`
	Prenom          string    `json:"prenom"`
	Email           string    `json:"email"`
	MDP             string    `json:"mdp,omitempty"`
	DateInscription time.Time `json:"date_inscription"`
	UpcyclingScore  int       `json:"upcycling_score"`
	Role            string    `json:"role"`
	Statut          int       `json:"statut"`
	TutorielVu      int       `json:"tutoriel_vu"`
}

type Conteneur struct {
	IDBox        string `json:"id_box"`
	Localisation string `json:"localisation"`
	Etat         string `json:"etat"`
}

type Objet struct {
	IDObjet          string  `json:"id_objet"`
	Titre            string  `json:"titre"`
	Description      string  `json:"description"`
	PhotoURL         string  `json:"photo_url"`
	Prix             float64 `json:"prix"`
	TypeTransaction  string  `json:"type_transaction"`
	StatutValidation string  `json:"statut_validation"`
	Statut           string  `json:"statut"`
	Sponsorise       int     `json:"sponsorise"`
	Categorie        string  `json:"categorie"`
	Etat             string  `json:"etat"`
	IDUser           string  `json:"id_user"`
	IDBox            *string `json:"id_box"`
}

type Depot struct {
	IDDepot          string     `json:"id_depot"`
	CodeBarreUnique  string     `json:"code_barre_unique"`
	DateDepot        *time.Time `json:"date_depot"`
	DateRecuperation *time.Time `json:"date_recuperation"`
	IDBox            string     `json:"id_box"`
	IDObjet          string     `json:"id_objet"`
	IDUserPro        string     `json:"id_user_pro,omitempty"`
}

type Activite struct {
	IDActivite        string    `json:"id_activite"`
	Titre             string    `json:"titre"`
	Description       string    `json:"description"`
	DateActivite      time.Time `json:"date_activite"`
	Lieu              string    `json:"lieu"`
	CapaciteMax       *int      `json:"capacite_max"`
	Prix              float64   `json:"prix"`
	TypeActivite      string    `json:"type_activite"`
	StatutValidation  string    `json:"statut_validation"`
	IDSalarie         string    `json:"id_salarie"`
}

type Reservation struct {
	IDReservation   string    `json:"id_reservation"`
	DateReservation time.Time `json:"date_reservation"`
	StatutPaiement  string    `json:"statut_paiement"`
	IDUser          string    `json:"id_user"`
	IDActivite      string    `json:"id_activite"`
}

type ReservationWithActivite struct {
	IDReservation   string    `json:"id_reservation"`
	DateReservation time.Time `json:"date_reservation"`
	StatutPaiement  string    `json:"statut_paiement"`
	IDUser          string    `json:"id_user"`
	IDActivite      string    `json:"id_activite"`
	Titre           string    `json:"titre"`
	TypeActivite    string    `json:"type_activite"`
}

type ReservationDetail struct {
	IDReservation   string    `json:"id_reservation"`
	DateReservation time.Time `json:"date_reservation"`
	StatutPaiement  string    `json:"statut_paiement"`
	IDUser          string    `json:"id_user"`
	Nom             string    `json:"nom"`
	Prenom          string    `json:"prenom"`
	Email           string    `json:"email"`
}

type TypeAbonnement struct {
	IDTypeAbo       string  `json:"id_type_abo"`
	Libelle         string  `json:"libelle"`
	Prix            float64 `json:"prix"`
	Description     string  `json:"description"`
	QuotaMensuel    int     `json:"quota_mensuel"`
	TauxCommission  float64 `json:"taux_commission"`
}

type Abonnement struct {
	IDAbo     string    `json:"id_abo"`
	DateDebut time.Time `json:"date_debut"`
	DateFin   time.Time `json:"date_fin"`
	IDUserPro string    `json:"id_user_pro"`
	IDTypeAbo string    `json:"id_type_abo"`
}

type Transaction struct {
	IDTransaction   string    `json:"id_transaction"`
	DateTransaction time.Time `json:"date_transaction"`
	Montant         float64   `json:"montant"`
	Commission      float64   `json:"commission"`
	IDObjet         string    `json:"id_objet"`
	IDAcheteur      string    `json:"id_acheteur"`
}

type Facture struct {
	IDFacture     string    `json:"id_facture"`
	DateEmission  time.Time `json:"date_emission"`
	MontantTTC    float64   `json:"montant_ttc"`
	Libelle       string    `json:"libelle"`
	UrlPDF        string    `json:"url_pdf,omitempty"`
	IDTransaction *string   `json:"id_transaction,omitempty"`
	IDAbonnement  *string   `json:"id_abonnement,omitempty"`
	IDUser        *string   `json:"id_user,omitempty"`
}

type Publicite struct {
	IDPub        string    `json:"id_pub"`
	IDUserPro    string    `json:"id_user_pro"`
	ImageURL     string    `json:"image_url"`
	Lien         string    `json:"lien"`
	DateDebut    string    `json:"date_debut"`
	DateFin      string    `json:"date_fin"`
	Prix         float64   `json:"prix"`
	Statut       string    `json:"statut"`
	DateCreation time.Time `json:"date_creation"`
}

type Article struct {
	IDArticle   string    `json:"id_article"`
	TypeArticle string    `json:"type_article"`
	Titre       string    `json:"titre"`
	Contenu     string    `json:"contenu"`
	DatePubli   time.Time `json:"date_publi"`
	IDSalarie   string    `json:"id_salarie"`
}

type Forum struct {
	IDForum     string `json:"id_forum"`
	Titre       string `json:"titre"`
	Description string `json:"description"`
}

type SujetForum struct {
	IDSujet      string    `json:"id_sujet"`
	Titre        string    `json:"titre"`
	DateCreation time.Time `json:"date_creation"`
	IDUser       string    `json:"id_user"`
	IDForum      string    `json:"id_forum"`
}

type MessageForum struct {
	IDMessage string    `json:"id_message"`
	Contenu   string    `json:"contenu"`
	DatePost  time.Time `json:"date_post"`
	IDUser    string    `json:"id_user"`
	IDSujet   string    `json:"id_sujet"`
}

type UserSession struct {
	IDSession      string    `json:"id_session"`
	Token          string    `json:"token"`
	DateCreation   time.Time `json:"date_creation"`
	DateExpiration time.Time `json:"date_expiration"`
	IDUser         string    `json:"id_user"`
}

type RecuperationEnAttente struct {
	IDRecup         string    `json:"id_recup"`
	IDDepot         string    `json:"id_depot"`
	IDUserPro       string    `json:"id_user_pro"`
	Titre           string    `json:"titre"`
	Code            string    `json:"code"`
	IDBox           string    `json:"id_box"`
	DateReclamation time.Time `json:"date_reclamation"`
}

type ProjetUpcycling struct {
	IDProjet     string     `json:"id_projet"`
	Titre        string     `json:"titre"`
	Description  string     `json:"description"`
	Categorie    string     `json:"categorie"`
	DateCreation time.Time  `json:"date_creation"`
	IDUser       string     `json:"id_user"`
	Promo        int        `json:"promo"`
	DateFinPromo *time.Time `json:"date_fin_promo,omitempty"`
}

type AbonnementDetail struct {
	IDAbo          string    `json:"id_abo"`
	DateDebut      time.Time `json:"date_debut"`
	DateFin        time.Time `json:"date_fin"`
	IDUserPro      string    `json:"id_user_pro"`
	IDTypeAbo      string    `json:"id_type_abo"`
	Libelle        string    `json:"libelle"`
	Prix           float64   `json:"prix"`
	Description    string    `json:"description"`
	TauxCommission float64   `json:"taux_commission"`
}

type EtapeProjet struct {
	IDEtape      string    `json:"id_etape"`
	IDProjet     string    `json:"id_projet"`
	Titre        string    `json:"titre"`
	EstFait      bool      `json:"est_fait"`
	Ordre        int       `json:"ordre"`
	DateCreation time.Time `json:"date_creation"`
}

type Notification struct {
	IDNotification string    `json:"id_notification"`
	IDUser         string    `json:"id_user"`
	Titre          string    `json:"titre"`
	Message        string    `json:"message"`
	Type           string    `json:"type"`
	Lu             int       `json:"lu"`
	DateCreation   time.Time `json:"date_creation"`
}
