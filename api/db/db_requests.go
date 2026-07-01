// Package db — requêtes SQL de l'API UpcycleConnect.
// Chaque fonction retourne (valeur, error). db.Conn est initialisé par db.NewDB().
package db

import (
	"api/models"
	"database/sql"
)

// users

func CreateUser(u models.User) error {
	_, err := Conn.Exec(
		"INSERT INTO utilisateur (id_user, nom, prenom, email, mdp, role, statut) VALUES (?, ?, ?, ?, ?, ?, ?)",
		u.IDUser, u.Nom, u.Prenom, u.Email, u.MDP, u.Role, 1,
	)
	return err
}

func GetUser(id string) (models.User, error) {
	var u models.User
	err := Conn.QueryRow(
		"SELECT id_user, nom, prenom, email, mdp, date_inscription, upcycling_score, role, statut, tutoriel_vu FROM utilisateur WHERE id_user = ?",
		id,
	).Scan(&u.IDUser, &u.Nom, &u.Prenom, &u.Email, &u.MDP, &u.DateInscription, &u.UpcyclingScore, &u.Role, &u.Statut, &u.TutorielVu)
	return u, err
}

func GetUserByEmail(email string) (models.User, error) {
	var u models.User
	err := Conn.QueryRow(
		"SELECT id_user, nom, prenom, email, mdp, date_inscription, upcycling_score, role, statut, tutoriel_vu FROM utilisateur WHERE email = ?",
		email,
	).Scan(&u.IDUser, &u.Nom, &u.Prenom, &u.Email, &u.MDP, &u.DateInscription, &u.UpcyclingScore, &u.Role, &u.Statut, &u.TutorielVu)
	return u, err
}

func MarkTutorielVu(id string) error {
	_, err := Conn.Exec("UPDATE utilisateur SET tutoriel_vu = 1 WHERE id_user = ?", id)
	return err
}

func GetAllUsers() ([]models.User, error) {
	rows, err := Conn.Query("SELECT id_user, nom, prenom, email, date_inscription, upcycling_score, role, statut FROM utilisateur")
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.User
	for rows.Next() {
		var u models.User
		rows.Scan(&u.IDUser, &u.Nom, &u.Prenom, &u.Email, &u.DateInscription, &u.UpcyclingScore, &u.Role, &u.Statut)
		list = append(list, u)
	}
	return list, nil
}

func UpdateUser(u models.User) error {
	_, err := Conn.Exec(
		"UPDATE utilisateur SET nom = ?, prenom = ?, email = ?, role = ?, statut = ?, mdp = ? WHERE id_user = ?",
		u.Nom, u.Prenom, u.Email, u.Role, u.Statut, u.MDP, u.IDUser,
	)
	return err
}

func DeleteUser(id string) error {
	_, err := Conn.Exec("DELETE FROM utilisateur WHERE id_user = ?", id)
	return err
}

// conteneurs & depots

func CreateConteneur(c models.Conteneur) error {
	_, err := Conn.Exec(
		"INSERT INTO conteneur (id_box, localisation, etat) VALUES (?, ?, ?)",
		c.IDBox, c.Localisation, c.Etat,
	)
	return err
}

func GetConteneur(id string) (models.Conteneur, error) {
	var c models.Conteneur
	err := Conn.QueryRow(
		"SELECT id_box, localisation, etat FROM conteneur WHERE id_box = ?",
		id,
	).Scan(&c.IDBox, &c.Localisation, &c.Etat)
	return c, err
}

func GetAllConteneurs() ([]models.Conteneur, error) {
	rows, err := Conn.Query("SELECT id_box, localisation, etat FROM conteneur")
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.Conteneur
	for rows.Next() {
		var c models.Conteneur
		rows.Scan(&c.IDBox, &c.Localisation, &c.Etat)
		list = append(list, c)
	}
	return list, nil
}

func UpdateConteneur(c models.Conteneur) error {
	_, err := Conn.Exec(
		"UPDATE conteneur SET localisation = ?, etat = ? WHERE id_box = ?",
		c.Localisation, c.Etat, c.IDBox,
	)
	return err
}

func DeleteConteneur(id string) error {
	_, err := Conn.Exec("DELETE FROM conteneur WHERE id_box = ?", id)
	return err
}

func CreateDepot(d models.Depot) error {
	_, err := Conn.Exec(
		"INSERT INTO depot (id_depot, code_barre_unique, id_box, id_objet) VALUES (?, ?, ?, ?)",
		d.IDDepot, d.CodeBarreUnique, d.IDBox, d.IDObjet,
	)
	return err
}

func GetDepot(id string) (models.Depot, error) {
	var d models.Depot
	err := Conn.QueryRow(
		"SELECT id_depot, code_barre_unique, date_depot, date_recuperation, id_box, id_objet, COALESCE(id_user_pro,'') FROM depot WHERE id_depot = ?",
		id,
	).Scan(&d.IDDepot, &d.CodeBarreUnique, &d.DateDepot, &d.DateRecuperation, &d.IDBox, &d.IDObjet, &d.IDUserPro)
	return d, err
}

func UpdateDepot(d models.Depot) error {
	_, err := Conn.Exec(
		"UPDATE depot SET code_barre_unique = ?, date_depot = ?, date_recuperation = ?, id_box = ?, id_objet = ?, id_user_pro = ? WHERE id_depot = ?",
		d.CodeBarreUnique, d.DateDepot, d.DateRecuperation, d.IDBox, d.IDObjet, d.IDUserPro, d.IDDepot,
	)
	return err
}

func DeleteDepot(id string) error {
	_, err := Conn.Exec("DELETE FROM depot WHERE id_depot = ?", id)
	return err
}

func GetAllDepots() ([]models.Depot, error) {
	rows, err := Conn.Query("SELECT id_depot, code_barre_unique, date_depot, date_recuperation, id_box, id_objet, COALESCE(id_user_pro,'') FROM depot")
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.Depot
	for rows.Next() {
		var d models.Depot
		rows.Scan(&d.IDDepot, &d.CodeBarreUnique, &d.DateDepot, &d.DateRecuperation, &d.IDBox, &d.IDObjet, &d.IDUserPro)
		list = append(list, d)
	}
	return list, nil
}

func GetDepotsByBox(idBox string) ([]models.Depot, error) {
	rows, err := Conn.Query(
		"SELECT id_depot, code_barre_unique, date_depot, date_recuperation, id_box, id_objet, COALESCE(id_user_pro,'') FROM depot WHERE id_box = ?",
		idBox,
	)
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.Depot
	for rows.Next() {
		var d models.Depot
		rows.Scan(&d.IDDepot, &d.CodeBarreUnique, &d.DateDepot, &d.DateRecuperation, &d.IDBox, &d.IDObjet, &d.IDUserPro)
		list = append(list, d)
	}
	return list, nil
}

// objets & transactions

func CreateObjet(o models.Objet) error {
	_, err := Conn.Exec(
		"INSERT INTO objet (id_objet, titre, description, photo_url, prix, type_transaction, statut_validation, sponsorise, categorie, etat, id_user, id_box) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
		o.IDObjet, o.Titre, o.Description, o.PhotoURL, o.Prix, o.TypeTransaction, o.StatutValidation, o.Sponsorise, o.Categorie, o.Etat, o.IDUser, o.IDBox,
	)
	return err
}

func GetObjet(id string) (models.Objet, error) {
	var o models.Objet
	err := Conn.QueryRow(`
		SELECT id_objet, COALESCE(titre,''), COALESCE(description,''), COALESCE(photo_url,''),
		       prix, COALESCE(type_transaction,''), COALESCE(statut_validation,''),
		       COALESCE(statut,'disponible'), sponsorise, COALESCE(categorie,'autre'), COALESCE(etat,'moyen'),
		       id_user, id_box
		FROM objet WHERE id_objet = ?`, id,
	).Scan(&o.IDObjet, &o.Titre, &o.Description, &o.PhotoURL, &o.Prix, &o.TypeTransaction, &o.StatutValidation, &o.Statut, &o.Sponsorise, &o.Categorie, &o.Etat, &o.IDUser, &o.IDBox)
	return o, err
}

func GetAllObjets() ([]models.Objet, error) {
	rows, err := Conn.Query(`
		SELECT id_objet, COALESCE(titre,''), COALESCE(description,''), COALESCE(photo_url,''),
		       prix, COALESCE(type_transaction,''), COALESCE(statut_validation,''),
		       COALESCE(statut,'disponible'), sponsorise, COALESCE(categorie,'autre'), COALESCE(etat,'moyen'),
		       id_user, id_box
		FROM objet ORDER BY sponsorise DESC`)
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.Objet
	for rows.Next() {
		var o models.Objet
		rows.Scan(&o.IDObjet, &o.Titre, &o.Description, &o.PhotoURL, &o.Prix, &o.TypeTransaction, &o.StatutValidation, &o.Statut, &o.Sponsorise, &o.Categorie, &o.Etat, &o.IDUser, &o.IDBox)
		list = append(list, o)
	}
	return list, nil
}

func AddUpcyclingScore(idUser string, points int) error {
	_, err := Conn.Exec("UPDATE utilisateur SET upcycling_score = upcycling_score + ? WHERE id_user = ?", points, idUser)
	return err
}

func SetObjetStatut(id, statut string) error {
	_, err := Conn.Exec("UPDATE objet SET statut = ? WHERE id_objet = ?", statut, id)
	return err
}

func SetSponsorise(id string, val int) error {
	_, err := Conn.Exec("UPDATE objet SET sponsorise = ? WHERE id_objet = ?", val, id)
	return err
}

func UpdateObjet(o models.Objet) error {
	_, err := Conn.Exec(
		"UPDATE objet SET titre = ?, description = ?, photo_url = ?, prix = ?, type_transaction = ?, statut_validation = ?, categorie = ?, etat = ?, id_box = ? WHERE id_objet = ?",
		o.Titre, o.Description, o.PhotoURL, o.Prix, o.TypeTransaction, o.StatutValidation, o.Categorie, o.Etat, o.IDBox, o.IDObjet,
	)
	return err
}

func DeleteObjet(id string) error {
	_, err := Conn.Exec("DELETE FROM objet WHERE id_objet = ?", id)
	return err
}

func GetAllTransactions() ([]models.Transaction, error) {
	rows, err := Conn.Query("SELECT id_transaction, date_transaction, montant, commission, id_objet, id_acheteur FROM `transaction` ORDER BY date_transaction DESC")
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.Transaction
	for rows.Next() {
		var t models.Transaction
		rows.Scan(&t.IDTransaction, &t.DateTransaction, &t.Montant, &t.Commission, &t.IDObjet, &t.IDAcheteur)
		list = append(list, t)
	}
	return list, nil
}

func CreateTransaction(t models.Transaction) error {
	_, err := Conn.Exec(
		"INSERT INTO `transaction` (id_transaction, montant, commission, id_objet, id_acheteur) VALUES (?, ?, ?, ?, ?)",
		t.IDTransaction, t.Montant, t.Commission, t.IDObjet, t.IDAcheteur,
	)
	return err
}

func GetTransaction(id string) (models.Transaction, error) {
	var t models.Transaction
	err := Conn.QueryRow(
		"SELECT id_transaction, date_transaction, montant, commission, id_objet, id_acheteur FROM `transaction` WHERE id_transaction = ?",
		id,
	).Scan(&t.IDTransaction, &t.DateTransaction, &t.Montant, &t.Commission, &t.IDObjet, &t.IDAcheteur)
	return t, err
}

func UpdateTransaction(t models.Transaction) error {
	_, err := Conn.Exec(
		"UPDATE `transaction` SET montant = ?, commission = ? WHERE id_transaction = ?",
		t.Montant, t.Commission, t.IDTransaction,
	)
	return err
}

func DeleteTransaction(id string) error {
	_, err := Conn.Exec("DELETE FROM `transaction` WHERE id_transaction = ?", id)
	return err
}

// factures

// nullStr convertit *string en nil pour les colonnes FK nullable de facture.
func nullStr(s *string) interface{} {
	if s == nil {
		return nil
	}
	return *s
}

func CreateFacture(f models.Facture) error {
	_, err := Conn.Exec(
		"INSERT INTO facture (id_facture, montant_ttc, libelle, url_pdf, id_transaction, id_abonnement, id_user) VALUES (?, ?, ?, ?, ?, ?, ?)",
		f.IDFacture, f.MontantTTC, f.Libelle, f.UrlPDF, nullStr(f.IDTransaction), nullStr(f.IDAbonnement), nullStr(f.IDUser),
	)
	return err
}

func GetFacture(id string) (models.Facture, error) {
	var f models.Facture
	var idTrans, idAbo sql.NullString
	err := Conn.QueryRow(
		"SELECT id_facture, date_emission, montant_ttc, libelle, url_pdf, id_transaction, id_abonnement FROM facture WHERE id_facture = ?",
		id,
	).Scan(&f.IDFacture, &f.DateEmission, &f.MontantTTC, &f.Libelle, &f.UrlPDF, &idTrans, &idAbo)
	if idTrans.Valid {
		f.IDTransaction = &idTrans.String
	}
	if idAbo.Valid {
		f.IDAbonnement = &idAbo.String
	}
	return f, err
}

func UpdateFacture(f models.Facture) error {
	_, err := Conn.Exec(
		"UPDATE facture SET montant_ttc = ?, libelle = ?, url_pdf = ? WHERE id_facture = ?",
		f.MontantTTC, f.Libelle, f.UrlPDF, f.IDFacture,
	)
	return err
}

func DeleteFacture(id string) error {
	_, err := Conn.Exec("DELETE FROM facture WHERE id_facture = ?", id)
	return err
}

func GetFacturesByUser(userID string) ([]models.Facture, error) {
	rows, err := Conn.Query(`
		SELECT f.id_facture, f.date_emission, f.montant_ttc, f.libelle, f.url_pdf, f.id_transaction, f.id_abonnement, f.id_user
		FROM facture f
		LEFT JOIN `+"`transaction`"+` t ON f.id_transaction = t.id_transaction
		LEFT JOIN abonnement a ON f.id_abonnement = a.id_abo
		WHERE t.id_acheteur = ? OR a.id_user_pro = ? OR f.id_user = ?
		ORDER BY f.date_emission DESC`, userID, userID, userID)
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.Facture
	for rows.Next() {
		var f models.Facture
		var idTrans, idAbo, idUser sql.NullString
		if err := rows.Scan(&f.IDFacture, &f.DateEmission, &f.MontantTTC, &f.Libelle, &f.UrlPDF, &idTrans, &idAbo, &idUser); err != nil {
			return nil, err
		}
		if idTrans.Valid {
			f.IDTransaction = &idTrans.String
		}
		if idAbo.Valid {
			f.IDAbonnement = &idAbo.String
		}
		if idUser.Valid {
			f.IDUser = &idUser.String
		}
		list = append(list, f)
	}
	if list == nil {
		list = []models.Facture{}
	}
	return list, nil
}

// activités & réservations

func CreateActivite(a models.Activite) error {
	_, err := Conn.Exec(
		"INSERT INTO activite (id_activite, titre, description, date_activite, lieu, capacite_max, prix, type_activite, statut_validation, id_salarie) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'en_attente', ?)",
		a.IDActivite, a.Titre, a.Description, a.DateActivite, a.Lieu, a.CapaciteMax, a.Prix, a.TypeActivite, a.IDSalarie,
	)
	return err
}

func GetActivite(id string) (models.Activite, error) {
	var a models.Activite
	err := Conn.QueryRow(
		"SELECT id_activite, titre, description, date_activite, lieu, capacite_max, prix, type_activite, statut_validation, id_salarie FROM activite WHERE id_activite = ?",
		id,
	).Scan(&a.IDActivite, &a.Titre, &a.Description, &a.DateActivite, &a.Lieu, &a.CapaciteMax, &a.Prix, &a.TypeActivite, &a.StatutValidation, &a.IDSalarie)
	return a, err
}

func GetAllActivites() ([]models.Activite, error) {
	rows, err := Conn.Query("SELECT id_activite, titre, description, date_activite, lieu, capacite_max, prix, type_activite, statut_validation, id_salarie FROM activite")
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.Activite
	for rows.Next() {
		var a models.Activite
		rows.Scan(&a.IDActivite, &a.Titre, &a.Description, &a.DateActivite, &a.Lieu, &a.CapaciteMax, &a.Prix, &a.TypeActivite, &a.StatutValidation, &a.IDSalarie)
		list = append(list, a)
	}
	return list, nil
}

func SetActiviteStatutValidation(id, statut string) error {
	_, err := Conn.Exec("UPDATE activite SET statut_validation = ? WHERE id_activite = ?", statut, id)
	return err
}

func UpdateActivite(a models.Activite) error {
	_, err := Conn.Exec(
		"UPDATE activite SET titre = ?, description = ?, date_activite = ?, lieu = ?, capacite_max = ?, prix = ?, type_activite = ? WHERE id_activite = ?",
		a.Titre, a.Description, a.DateActivite, a.Lieu, a.CapaciteMax, a.Prix, a.TypeActivite, a.IDActivite,
	)
	return err
}

func DeleteActivite(id string) error {
	_, err := Conn.Exec("DELETE FROM activite WHERE id_activite = ?", id)
	return err
}

func CreateReservation(r models.Reservation) error {
	_, err := Conn.Exec(
		"INSERT INTO reservation (id_reservation, id_user, id_activite) VALUES (?, ?, ?)",
		r.IDReservation, r.IDUser, r.IDActivite,
	)
	return err
}

func GetAllReservations() ([]models.ReservationWithActivite, error) {
	rows, err := Conn.Query(`
		SELECT r.id_reservation, r.date_reservation, r.statut_paiement, r.id_user, r.id_activite,
		       COALESCE(a.titre, ''), COALESCE(a.type_activite, '')
		FROM reservation r
		LEFT JOIN activite a ON r.id_activite = a.id_activite`)
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.ReservationWithActivite
	for rows.Next() {
		var r models.ReservationWithActivite
		rows.Scan(&r.IDReservation, &r.DateReservation, &r.StatutPaiement, &r.IDUser, &r.IDActivite, &r.Titre, &r.TypeActivite)
		list = append(list, r)
	}
	return list, nil
}

func GetReservation(id string) (models.Reservation, error) {
	var r models.Reservation
	err := Conn.QueryRow(
		"SELECT id_reservation, date_reservation, statut_paiement, id_user, id_activite FROM reservation WHERE id_reservation = ?",
		id,
	).Scan(&r.IDReservation, &r.DateReservation, &r.StatutPaiement, &r.IDUser, &r.IDActivite)
	return r, err
}

func UpdateReservation(r models.Reservation) error {
	_, err := Conn.Exec(
		"UPDATE reservation SET statut_paiement = ? WHERE id_reservation = ?",
		r.StatutPaiement, r.IDReservation,
	)
	return err
}

func DeleteReservation(id string) error {
	_, err := Conn.Exec("DELETE FROM reservation WHERE id_reservation = ?", id)
	return err
}

func GetReservationsByActivite(idActivite string) ([]models.ReservationDetail, error) {
	rows, err := Conn.Query(`
		SELECT r.id_reservation, r.date_reservation, r.statut_paiement,
		       u.id_user, u.nom, u.prenom, u.email
		FROM reservation r
		JOIN utilisateur u ON u.id_user = r.id_user
		WHERE r.id_activite = ?
		ORDER BY r.date_reservation ASC`, idActivite)
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.ReservationDetail
	for rows.Next() {
		var rd models.ReservationDetail
		rows.Scan(&rd.IDReservation, &rd.DateReservation, &rd.StatutPaiement, &rd.IDUser, &rd.Nom, &rd.Prenom, &rd.Email)
		list = append(list, rd)
	}
	return list, nil
}

// forum

func CreateForum(f models.Forum) error {
	_, err := Conn.Exec(
		"INSERT INTO forum (id_forum, titre, description) VALUES (?, ?, ?)",
		f.IDForum, f.Titre, f.Description,
	)
	return err
}

func GetForum(id string) (models.Forum, error) {
	var f models.Forum
	err := Conn.QueryRow(
		"SELECT id_forum, titre, description FROM forum WHERE id_forum = ?",
		id,
	).Scan(&f.IDForum, &f.Titre, &f.Description)
	return f, err
}

func GetAllForums() ([]models.Forum, error) {
	rows, err := Conn.Query("SELECT id_forum, titre, description FROM forum")
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.Forum
	for rows.Next() {
		var f models.Forum
		rows.Scan(&f.IDForum, &f.Titre, &f.Description)
		list = append(list, f)
	}
	return list, nil
}

func UpdateForum(f models.Forum) error {
	_, err := Conn.Exec(
		"UPDATE forum SET titre = ?, description = ? WHERE id_forum = ?",
		f.Titre, f.Description, f.IDForum,
	)
	return err
}

func DeleteForum(id string) error {
	_, err := Conn.Exec("DELETE FROM forum WHERE id_forum = ?", id)
	return err
}

func CreateSujet(s models.SujetForum) error {
	_, err := Conn.Exec(
		"INSERT INTO sujet_forum (id_sujet, titre, id_user, id_forum) VALUES (?, ?, ?, ?)",
		s.IDSujet, s.Titre, s.IDUser, s.IDForum,
	)
	return err
}

func GetSujet(id string) (models.SujetForum, error) {
	var s models.SujetForum
	err := Conn.QueryRow(
		"SELECT id_sujet, titre, date_creation, id_user, id_forum FROM sujet_forum WHERE id_sujet = ?",
		id,
	).Scan(&s.IDSujet, &s.Titre, &s.DateCreation, &s.IDUser, &s.IDForum)
	return s, err
}

func UpdateSujet(s models.SujetForum) error {
	_, err := Conn.Exec("UPDATE sujet_forum SET titre = ? WHERE id_sujet = ?", s.Titre, s.IDSujet)
	return err
}

func DeleteSujet(id string) error {
	_, err := Conn.Exec("DELETE FROM sujet_forum WHERE id_sujet = ?", id)
	return err
}

func GetSujetsByForum(idForum string) ([]models.SujetForum, error) {
	rows, err := Conn.Query(
		"SELECT id_sujet, titre, date_creation, id_user, id_forum FROM sujet_forum WHERE id_forum = ? ORDER BY date_creation DESC",
		idForum,
	)
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.SujetForum
	for rows.Next() {
		var s models.SujetForum
		rows.Scan(&s.IDSujet, &s.Titre, &s.DateCreation, &s.IDUser, &s.IDForum)
		list = append(list, s)
	}
	return list, nil
}

func CreateMessage(m models.MessageForum) error {
	_, err := Conn.Exec(
		"INSERT INTO message_forum (id_message, contenu, id_user, id_sujet) VALUES (?, ?, ?, ?)",
		m.IDMessage, m.Contenu, m.IDUser, m.IDSujet,
	)
	return err
}

func GetMessage(id string) (models.MessageForum, error) {
	var m models.MessageForum
	err := Conn.QueryRow(
		"SELECT id_message, contenu, date_post, id_user, id_sujet FROM message_forum WHERE id_message = ?",
		id,
	).Scan(&m.IDMessage, &m.Contenu, &m.DatePost, &m.IDUser, &m.IDSujet)
	return m, err
}

func UpdateMessage(m models.MessageForum) error {
	_, err := Conn.Exec("UPDATE message_forum SET contenu = ? WHERE id_message = ?", m.Contenu, m.IDMessage)
	return err
}

func DeleteMessage(id string) error {
	_, err := Conn.Exec("DELETE FROM message_forum WHERE id_message = ?", id)
	return err
}

func GetMessagesBySujet(idSujet string) ([]models.MessageForum, error) {
	rows, err := Conn.Query(
		"SELECT id_message, contenu, date_post, id_user, id_sujet FROM message_forum WHERE id_sujet = ? ORDER BY date_post ASC",
		idSujet,
	)
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.MessageForum
	for rows.Next() {
		var m models.MessageForum
		rows.Scan(&m.IDMessage, &m.Contenu, &m.DatePost, &m.IDUser, &m.IDSujet)
		list = append(list, m)
	}
	return list, nil
}

// articles

func CreateArticle(ar models.Article) error {
	_, err := Conn.Exec(
		"INSERT INTO article (id_article, type_article, titre, contenu, id_salarie) VALUES (?, ?, ?, ?, ?)",
		ar.IDArticle, ar.TypeArticle, ar.Titre, ar.Contenu, ar.IDSalarie,
	)
	return err
}

func GetArticle(id string) (models.Article, error) {
	var ar models.Article
	err := Conn.QueryRow(
		"SELECT id_article, type_article, titre, contenu, date_publi, id_salarie FROM article WHERE id_article = ?",
		id,
	).Scan(&ar.IDArticle, &ar.TypeArticle, &ar.Titre, &ar.Contenu, &ar.DatePubli, &ar.IDSalarie)
	return ar, err
}

func GetAllArticles() ([]models.Article, error) {
	rows, err := Conn.Query("SELECT id_article, type_article, titre, contenu, date_publi, id_salarie FROM article")
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.Article
	for rows.Next() {
		var ar models.Article
		rows.Scan(&ar.IDArticle, &ar.TypeArticle, &ar.Titre, &ar.Contenu, &ar.DatePubli, &ar.IDSalarie)
		list = append(list, ar)
	}
	return list, nil
}

func UpdateArticle(ar models.Article) error {
	_, err := Conn.Exec(
		"UPDATE article SET type_article = ?, titre = ?, contenu = ? WHERE id_article = ?",
		ar.TypeArticle, ar.Titre, ar.Contenu, ar.IDArticle,
	)
	return err
}

func DeleteArticle(id string) error {
	_, err := Conn.Exec("DELETE FROM article WHERE id_article = ?", id)
	return err
}

// types d'abonnements & abonnements

func CreateTypeAbonnement(t models.TypeAbonnement) error {
	_, err := Conn.Exec(
		"INSERT INTO type_abonnement (id_type_abo, libelle, prix, description, quota_mensuel, taux_commission) VALUES (?, ?, ?, ?, ?, ?)",
		t.IDTypeAbo, t.Libelle, t.Prix, t.Description, t.QuotaMensuel, t.TauxCommission,
	)
	return err
}

func GetTypeAbonnement(id string) (models.TypeAbonnement, error) {
	var t models.TypeAbonnement
	err := Conn.QueryRow(
		"SELECT id_type_abo, libelle, prix, description, quota_mensuel, taux_commission FROM type_abonnement WHERE id_type_abo = ?",
		id,
	).Scan(&t.IDTypeAbo, &t.Libelle, &t.Prix, &t.Description, &t.QuotaMensuel, &t.TauxCommission)
	return t, err
}

func UpdateTypeAbonnement(t models.TypeAbonnement) error {
	_, err := Conn.Exec(
		"UPDATE type_abonnement SET libelle = ?, prix = ?, description = ?, quota_mensuel = ?, taux_commission = ? WHERE id_type_abo = ?",
		t.Libelle, t.Prix, t.Description, t.QuotaMensuel, t.TauxCommission, t.IDTypeAbo,
	)
	return err
}

func DeleteTypeAbonnement(id string) error {
	_, err := Conn.Exec("DELETE FROM type_abonnement WHERE id_type_abo = ?", id)
	return err
}

func GetAllTypeAbonnements() ([]models.TypeAbonnement, error) {
	rows, err := Conn.Query("SELECT id_type_abo, libelle, prix, description, quota_mensuel, taux_commission FROM type_abonnement")
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.TypeAbonnement
	for rows.Next() {
		var t models.TypeAbonnement
		rows.Scan(&t.IDTypeAbo, &t.Libelle, &t.Prix, &t.Description, &t.QuotaMensuel, &t.TauxCommission)
		list = append(list, t)
	}
	return list, nil
}

func GetAllAbonnements() ([]models.Abonnement, error) {
	rows, err := Conn.Query("SELECT id_abo, date_debut, date_fin, id_user_pro, id_type_abo FROM abonnement")
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.Abonnement
	for rows.Next() {
		var a models.Abonnement
		rows.Scan(&a.IDAbo, &a.DateDebut, &a.DateFin, &a.IDUserPro, &a.IDTypeAbo)
		list = append(list, a)
	}
	return list, nil
}

func CreateAbonnement(a models.Abonnement) error {
	_, err := Conn.Exec(
		"INSERT INTO abonnement (id_abo, date_debut, date_fin, id_user_pro, id_type_abo) VALUES (?, ?, ?, ?, ?)",
		a.IDAbo, a.DateDebut, a.DateFin, a.IDUserPro, a.IDTypeAbo,
	)
	return err
}

func GetAbonnement(id string) (models.Abonnement, error) {
	var a models.Abonnement
	err := Conn.QueryRow(
		"SELECT id_abo, date_debut, date_fin, id_user_pro, id_type_abo FROM abonnement WHERE id_abo = ?",
		id,
	).Scan(&a.IDAbo, &a.DateDebut, &a.DateFin, &a.IDUserPro, &a.IDTypeAbo)
	return a, err
}

func UpdateAbonnement(a models.Abonnement) error {
	_, err := Conn.Exec(
		"UPDATE abonnement SET date_debut = ?, date_fin = ?, id_type_abo = ? WHERE id_abo = ?",
		a.DateDebut, a.DateFin, a.IDTypeAbo, a.IDAbo,
	)
	return err
}

func DeleteAbonnement(id string) error {
	_, err := Conn.Exec("DELETE FROM abonnement WHERE id_abo = ?", id)
	return err
}

func GetAbonnementActifByUser(idUser string) (models.AbonnementDetail, error) {
	var a models.AbonnementDetail
	err := Conn.QueryRow(`
		SELECT a.id_abo, a.date_debut, a.date_fin, a.id_user_pro, a.id_type_abo,
		       t.libelle, t.prix, t.description, t.taux_commission
		FROM abonnement a
		JOIN type_abonnement t ON a.id_type_abo = t.id_type_abo
		WHERE a.id_user_pro = ? AND a.date_fin >= NOW()
		ORDER BY a.date_fin DESC LIMIT 1`, idUser,
	).Scan(&a.IDAbo, &a.DateDebut, &a.DateFin, &a.IDUserPro, &a.IDTypeAbo,
		&a.Libelle, &a.Prix, &a.Description, &a.TauxCommission)
	return a, err
}

// quota

// GetQuotaMensuelForUser retourne le quota mensuel d'achats. -1 = illimité. Sans abonnement actif → 1 (freemium).
func GetQuotaMensuelForUser(idUser string) (int, error) {
	var quota int
	err := Conn.QueryRow(`
		SELECT t.quota_mensuel
		FROM abonnement a
		JOIN type_abonnement t ON a.id_type_abo = t.id_type_abo
		WHERE a.id_user_pro = ? AND a.date_fin >= NOW()
		ORDER BY a.date_fin DESC LIMIT 1`, idUser,
	).Scan(&quota)
	if err != nil {
		return 1, nil // pas d'abonnement actif → quota freemium
	}
	return quota, nil
}

// CountRecuperationsThisMonth compte les achats du mois depuis `transaction` (permanent),
// pas depuis recuperation_en_attente qui est vidée après chaque confirmation physique.
func CountRecuperationsThisMonth(idUser string) (int, error) {
	var count int
	err := Conn.QueryRow(
		`SELECT COUNT(*) FROM `+"`transaction`"+`
		 WHERE id_acheteur = ?
		   AND MONTH(date_transaction) = MONTH(NOW())
		   AND YEAR(date_transaction) = YEAR(NOW())`,
		idUser,
	).Scan(&count)
	return count, err
}

// récupérations en attente

func CreateRecuperationPending(r models.RecuperationEnAttente) error {
	_, err := Conn.Exec(
		"INSERT INTO recuperation_en_attente (id_recup, id_depot, id_user_pro, titre, code, id_box) VALUES (?, ?, ?, ?, ?, ?)",
		r.IDRecup, r.IDDepot, r.IDUserPro, r.Titre, r.Code, r.IDBox,
	)
	return err
}

func GetAllRecuperationsPending() ([]models.RecuperationEnAttente, error) {
	rows, err := Conn.Query("SELECT id_recup, id_depot, id_user_pro, titre, code, id_box, date_reclamation FROM recuperation_en_attente ORDER BY date_reclamation DESC")
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.RecuperationEnAttente
	for rows.Next() {
		var rec models.RecuperationEnAttente
		rows.Scan(&rec.IDRecup, &rec.IDDepot, &rec.IDUserPro, &rec.Titre, &rec.Code, &rec.IDBox, &rec.DateReclamation)
		list = append(list, rec)
	}
	return list, nil
}

func GetRecuperationsByUser(idUser string) ([]models.RecuperationEnAttente, error) {
	rows, err := Conn.Query(
		"SELECT id_recup, id_depot, id_user_pro, titre, code, id_box, date_reclamation FROM recuperation_en_attente WHERE id_user_pro = ? ORDER BY date_reclamation DESC",
		idUser,
	)
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.RecuperationEnAttente
	for rows.Next() {
		var rec models.RecuperationEnAttente
		rows.Scan(&rec.IDRecup, &rec.IDDepot, &rec.IDUserPro, &rec.Titre, &rec.Code, &rec.IDBox, &rec.DateReclamation)
		list = append(list, rec)
	}
	return list, nil
}

func DeleteRecuperationPending(idRecup string) error {
	_, err := Conn.Exec("DELETE FROM recuperation_en_attente WHERE id_recup = ?", idRecup)
	return err
}

// sessions

func CreateSession(idSession, token, expiration, idUser string) error {
	_, err := Conn.Exec(
		"INSERT INTO user_session (id_session, token, date_expiration, id_user) VALUES (?, ?, ?, ?)",
		idSession, token, expiration, idUser,
	)
	return err
}

func GetSessionByToken(token string) (models.UserSession, error) {
	var s models.UserSession
	err := Conn.QueryRow(
		"SELECT id_session, token, date_creation, date_expiration, id_user FROM user_session WHERE token = ? AND date_expiration > CURRENT_TIMESTAMP",
		token,
	).Scan(&s.IDSession, &s.Token, &s.DateCreation, &s.DateExpiration, &s.IDUser)
	return s, err
}

func DeleteSession(token string) error {
	_, err := Conn.Exec("DELETE FROM user_session WHERE token = ?", token)
	return err
}

// projets upcycling

func CreateProjet(p models.ProjetUpcycling) error {
	_, err := Conn.Exec(
		"INSERT INTO projet_upcycling (id_projet, titre, description, categorie, id_user) VALUES (?, ?, ?, ?, ?)",
		p.IDProjet, p.Titre, p.Description, p.Categorie, p.IDUser,
	)
	return err
}

func expirePromos() {
	Conn.Exec("UPDATE projet_upcycling SET promo = 0, date_fin_promo = NULL WHERE promo = 1 AND date_fin_promo IS NOT NULL AND date_fin_promo < NOW()")
}

func scanProjet(row interface{ Scan(...any) error }) (models.ProjetUpcycling, error) {
	var p models.ProjetUpcycling
	err := row.Scan(&p.IDProjet, &p.Titre, &p.Description, &p.Categorie, &p.DateCreation, &p.IDUser, &p.Promo, &p.DateFinPromo)
	return p, err
}

const projetCols = "id_projet, titre, description, categorie, date_creation, id_user, promo, date_fin_promo"

func GetProjet(id string) (models.ProjetUpcycling, error) {
	expirePromos()
	return scanProjet(Conn.QueryRow("SELECT "+projetCols+" FROM projet_upcycling WHERE id_projet = ?", id))
}

func GetAllProjets() ([]models.ProjetUpcycling, error) {
	expirePromos()
	rows, err := Conn.Query("SELECT " + projetCols + " FROM projet_upcycling ORDER BY promo DESC, date_creation DESC")
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.ProjetUpcycling
	for rows.Next() {
		if p, err := scanProjet(rows); err == nil {
			list = append(list, p)
		}
	}
	return list, nil
}

func GetProjetsByUser(idUser string) ([]models.ProjetUpcycling, error) {
	expirePromos()
	rows, err := Conn.Query(
		"SELECT "+projetCols+" FROM projet_upcycling WHERE id_user = ? ORDER BY promo DESC, date_creation DESC",
		idUser,
	)
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.ProjetUpcycling
	for rows.Next() {
		if p, err := scanProjet(rows); err == nil {
			list = append(list, p)
		}
	}
	return list, nil
}

func GetProjetsPromoByUser(idUser string) ([]models.ProjetUpcycling, error) {
	expirePromos()
	rows, err := Conn.Query(
		"SELECT "+projetCols+" FROM projet_upcycling WHERE id_user = ? AND promo = 1 ORDER BY date_creation DESC",
		idUser,
	)
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.ProjetUpcycling
	for rows.Next() {
		if p, err := scanProjet(rows); err == nil {
			list = append(list, p)
		}
	}
	return list, nil
}

func SetProjetPromo(id string, val int, dureeJours int) error {
	if val == 1 {
		_, err := Conn.Exec(
			"UPDATE projet_upcycling SET promo = 1, date_fin_promo = DATE_ADD(NOW(), INTERVAL ? DAY) WHERE id_projet = ?",
			dureeJours, id,
		)
		return err
	}
	_, err := Conn.Exec("UPDATE projet_upcycling SET promo = 0, date_fin_promo = NULL WHERE id_projet = ?", id)
	return err
}

func UpdateProjet(p models.ProjetUpcycling) error {
	_, err := Conn.Exec(
		"UPDATE projet_upcycling SET titre = ?, description = ?, categorie = ? WHERE id_projet = ?",
		p.Titre, p.Description, p.Categorie, p.IDProjet,
	)
	return err
}

func DeleteProjet(id string) error {
	_, err := Conn.Exec("DELETE FROM projet_upcycling WHERE id_projet = ?", id)
	return err
}

func CreateEtape(e models.EtapeProjet) error {
	_, err := Conn.Exec(
		"INSERT INTO etape_projet (id_etape, id_projet, titre, ordre) VALUES (?, ?, ?, ?)",
		e.IDEtape, e.IDProjet, e.Titre, e.Ordre,
	)
	return err
}

func GetEtapesByProjet(idProjet string) ([]models.EtapeProjet, error) {
	rows, err := Conn.Query(
		"SELECT id_etape, id_projet, titre, est_fait, ordre, date_creation FROM etape_projet WHERE id_projet = ? ORDER BY ordre ASC, date_creation ASC",
		idProjet,
	)
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.EtapeProjet
	for rows.Next() {
		var e models.EtapeProjet
		rows.Scan(&e.IDEtape, &e.IDProjet, &e.Titre, &e.EstFait, &e.Ordre, &e.DateCreation)
		list = append(list, e)
	}
	return list, nil
}

func UpdateEtape(e models.EtapeProjet) error {
	_, err := Conn.Exec(
		"UPDATE etape_projet SET titre = ?, est_fait = ? WHERE id_etape = ?",
		e.Titre, e.EstFait, e.IDEtape,
	)
	return err
}

func DeleteEtape(id string) error {
	_, err := Conn.Exec("DELETE FROM etape_projet WHERE id_etape = ?", id)
	return err
}

// notifications

func GetNotificationsByUser(userID string) ([]models.Notification, error) {
	rows, err := Conn.Query(
		"SELECT id_notification, id_user, titre, message, type, lu, date_creation FROM notification WHERE id_user = ? ORDER BY date_creation DESC",
		userID,
	)
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.Notification
	for rows.Next() {
		var n models.Notification
		if err := rows.Scan(&n.IDNotification, &n.IDUser, &n.Titre, &n.Message, &n.Type, &n.Lu, &n.DateCreation); err != nil {
			return nil, err
		}
		list = append(list, n)
	}
	return list, nil
}

func CreateNotification(n models.Notification) error {
	_, err := Conn.Exec(
		"INSERT INTO notification (id_notification, id_user, titre, message, type) VALUES (?, ?, ?, ?, ?)",
		n.IDNotification, n.IDUser, n.Titre, n.Message, n.Type,
	)
	return err
}

func MarkNotificationRead(id string) error {
	_, err := Conn.Exec("UPDATE notification SET lu = 1 WHERE id_notification = ?", id)
	return err
}

func DeleteNotification(id string) error {
	_, err := Conn.Exec("DELETE FROM notification WHERE id_notification = ?", id)
	return err
}

// publicités

func CreatePublicite(p models.Publicite) error {
	_, err := Conn.Exec(
		"INSERT INTO publicite (id_pub, id_user_pro, image_url, lien, date_debut, date_fin, statut) VALUES (?, ?, ?, ?, NULLIF(?,''), NULLIF(?,''), 'en_attente')",
		p.IDPub, p.IDUserPro, p.ImageURL, p.Lien, p.DateDebut, p.DateFin,
	)
	return err
}

func GetAllPublicites() ([]models.Publicite, error) {
	rows, err := Conn.Query("SELECT id_pub, id_user_pro, image_url, lien, COALESCE(date_debut,''), COALESCE(date_fin,''), COALESCE(prix,0), statut, date_creation FROM publicite ORDER BY date_creation DESC")
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.Publicite
	for rows.Next() {
		var p models.Publicite
		if err := rows.Scan(&p.IDPub, &p.IDUserPro, &p.ImageURL, &p.Lien, &p.DateDebut, &p.DateFin, &p.Prix, &p.Statut, &p.DateCreation); err != nil {
			return nil, err
		}
		list = append(list, p)
	}
	return list, nil
}

func GetPublicitesByPro(idUserPro string) ([]models.Publicite, error) {
	rows, err := Conn.Query(
		"SELECT id_pub, id_user_pro, image_url, lien, COALESCE(date_debut,''), COALESCE(date_fin,''), COALESCE(prix,0), statut, date_creation FROM publicite WHERE id_user_pro = ? ORDER BY date_creation DESC",
		idUserPro,
	)
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var list []models.Publicite
	for rows.Next() {
		var p models.Publicite
		if err := rows.Scan(&p.IDPub, &p.IDUserPro, &p.ImageURL, &p.Lien, &p.DateDebut, &p.DateFin, &p.Prix, &p.Statut, &p.DateCreation); err != nil {
			return nil, err
		}
		list = append(list, p)
	}
	return list, nil
}

func GetPubliciteActive() (models.Publicite, error) {
	var p models.Publicite
	err := Conn.QueryRow(
		"SELECT id_pub, id_user_pro, image_url, lien, COALESCE(date_debut,''), COALESCE(date_fin,''), COALESCE(prix,0), statut, date_creation FROM publicite WHERE statut = 'active' ORDER BY RAND() LIMIT 1",
	).Scan(&p.IDPub, &p.IDUserPro, &p.ImageURL, &p.Lien, &p.DateDebut, &p.DateFin, &p.Prix, &p.Statut, &p.DateCreation)
	return p, err
}

func SetPubliciteStatut(id, statut string) error {
	_, err := Conn.Exec("UPDATE publicite SET statut = ? WHERE id_pub = ?", statut, id)
	return err
}

func SetPubliciteValidee(id string, prix float64) error {
	_, err := Conn.Exec("UPDATE publicite SET statut = 'validee', prix = ? WHERE id_pub = ?", prix, id)
	return err
}

func DeletePublicite(id string) error {
	_, err := Conn.Exec("DELETE FROM publicite WHERE id_pub = ?", id)
	return err
}
