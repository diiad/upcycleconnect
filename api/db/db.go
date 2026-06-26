// Package db gère la connexion MySQL et expose Conn (*sql.DB) utilisé par db_requests.go.
//
// Configuration par variables d'environnement (valeurs par défaut pour dev local) :
//   DB_USER     → root
//   DB_PASSWORD → root
//   DB_HOST     → 127.0.0.1
//   DB_PORT     → 3306
//   DB_NAME     → PA2026
package db

import (
	"database/sql"
	"fmt"
	"os"

	_ "github.com/go-sql-driver/mysql"
)

var Conn *sql.DB

func getEnv(key, fallback string) string {
	if v := os.Getenv(key); v != "" {
		return v
	}
	return fallback
}

func NewDB() {
	var err error
	dbUser := getEnv("DB_USER", "root")
	dbPassword := getEnv("DB_PASSWORD", "root")
	dbHost := getEnv("DB_HOST", "127.0.0.1")
	dbPort := getEnv("DB_PORT", "3306")
	dbName := getEnv("DB_NAME", "PA2026")
	dsn := fmt.Sprintf("%s:%s@tcp(%s:%s)/%s?parseTime=true",
		dbUser, dbPassword, dbHost, dbPort, dbName)

	Conn, err = sql.Open("mysql", dsn)
	if err != nil {
		panic("Erreur lors de l'ouverture de la base de données: " + err.Error())
	}
	if err = Conn.Ping(); err != nil {
		panic("Impossible de joindre la base de données: " + err.Error())
	}
}
