package db

import (
	"database/sql"
	"fmt"

	_ "github.com/go-sql-driver/mysql"
)

var Conn *sql.DB

const (
	DB_USER     = "root"
	DB_PASSWORD = "root"
	DB_HOST     = "localhost"
	DB_PORT     = "3306"
	DB_NAME     = "PA2026"
)

func NewDB() {
	var err error
	dsn := fmt.Sprintf("%s:%s@tcp(%s:%s)/%s?parseTime=true",
		DB_USER, DB_PASSWORD, DB_HOST, DB_PORT, DB_NAME)

	Conn, err = sql.Open("mysql", dsn)
	if err != nil {
		panic("Erreur lors de l'ouverture de la base de données: " + err.Error())
	}
	if err = Conn.Ping(); err != nil {
		panic("Impossible de joindre la base de données: " + err.Error())
	}
}
