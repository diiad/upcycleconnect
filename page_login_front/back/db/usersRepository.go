package db

import (
	"database/sql"
	"fmt"
	"upcycleconnect/models"
)

func GetAllUsers() ([]models.User, error) {
	query := "SELECT id, email, username, nom, prenom, type, adresse, ville, code_postal, telephone, date_creation, abonnement, score_upcycle, actif FROM user"
	rows, err := Conn.Query(query)
	if err != nil {
		return nil, fmt.Errorf("GetAllUsers: %v", err)
	}
	defer rows.Close()

	var users []models.User
	for rows.Next() {
		var u models.User
		err := rows.Scan(&u.Id, &u.Email, &u.Username, &u.Nom, &u.Prenom, &u.Type,
			&u.Adresse, &u.Ville, &u.CodePostal, &u.Telephone,
			&u.DateCreation, &u.Abonnement, &u.ScoreUpcycle, &u.Actif)
		if err != nil {
			return nil, fmt.Errorf("GetAllUsers scan: %v", err)
		}
		users = append(users, u)
	}
	return users, nil
}

func GetUserById(id int) (*models.User, error) {
	query := "SELECT id, email, username, nom, prenom, type, adresse, ville, code_postal, telephone, date_creation, abonnement, score_upcycle, actif FROM user WHERE id = ?"
	row := Conn.QueryRow(query, id)

	var u models.User
	err := row.Scan(&u.Id, &u.Email, &u.Username, &u.Nom, &u.Prenom, &u.Type,
		&u.Adresse, &u.Ville, &u.CodePostal, &u.Telephone,
		&u.DateCreation, &u.Abonnement, &u.ScoreUpcycle, &u.Actif)
	if err == sql.ErrNoRows {
		return nil, fmt.Errorf("utilisateur non trouvé")
	}
	if err != nil {
		return nil, fmt.Errorf("GetUserById: %v", err)
	}
	return &u, nil
}

func GetUserByEmail(email string) (*models.User, error) {
	query := "SELECT id, email, username, password, type FROM user WHERE email = ?"
	row := Conn.QueryRow(query, email)

	var u models.User
	err := row.Scan(&u.Id, &u.Email, &u.Username, &u.Password, &u.Type)
	if err == sql.ErrNoRows {
		return nil, nil
	}
	if err != nil {
		return nil, fmt.Errorf("GetUserByEmail: %v", err)
	}
	return &u, nil
}

func CreateUser(user models.User) error {
	query := "INSERT INTO user (email, username, password, nom, prenom, type, adresse, ville, code_postal, telephone, date_creation, abonnement, score_upcycle, actif) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
	_, err := Conn.Exec(query, user.Email, user.Username, user.Password, user.Nom, user.Prenom,
		user.Type, user.Adresse, user.Ville, user.CodePostal, user.Telephone,
		user.DateCreation, user.Abonnement, user.ScoreUpcycle, user.Actif)
	if err != nil {
		return fmt.Errorf("CreateUser: %v", err)
	}
	return nil
}

func UpdateUser(user models.User) error {
	query := "UPDATE user SET email=?, username=?, nom=?, prenom=?, type=?, adresse=?, ville=?, code_postal=?, telephone=?, abonnement=?, actif=? WHERE id=?"
	_, err := Conn.Exec(query, user.Email, user.Username, user.Nom, user.Prenom,
		user.Type, user.Adresse, user.Ville, user.CodePostal, user.Telephone,
		user.Abonnement, user.Actif, user.Id)
	if err != nil {
		return fmt.Errorf("UpdateUser: %v", err)
	}
	return nil
}

func DeleteUser(id int) error {
	query := "DELETE FROM user WHERE id=?"
	_, err := Conn.Exec(query, id)
	if err != nil {
		return fmt.Errorf("DeleteUser: %v", err)
	}
	return nil
}

func AuthenticateUser(email, password string) (*models.User, error) {
	query := "SELECT id, email, username, type, nom, prenom, abonnement, score_upcycle FROM user WHERE email = ? AND password = ?"
	row := Conn.QueryRow(query, email, password)

	var u models.User
	err := row.Scan(&u.Id, &u.Email, &u.Username, &u.Type, &u.Nom, &u.Prenom, &u.Abonnement, &u.ScoreUpcycle)
	if err == sql.ErrNoRows {
		return nil, fmt.Errorf("authentification échouée")
	}
	if err != nil {
		return nil, fmt.Errorf("AuthenticateUser: %v", err)
	}
	return &u, nil
}
