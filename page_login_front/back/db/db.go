package db

import (
	"database/sql"
	"fmt"

	_ "github.com/go-sql-driver/mysql"
)

const (
	driver   = "mysql"
	host     = "localhost"
	port     = 3306
	user     = "upcycle_user"
	password = "Upcycle2026"
	dbname   = "upcycledb"
)

var Conn *sql.DB

func NewDB() *sql.DB {
	connStr := fmt.Sprintf("%s:%s@tcp(%s:%d)/%s?parseTime=true",
		user, password, host, port, dbname)

	conn, err := sql.Open(driver, connStr)
	if err != nil {
		panic("Erreur de connexion à la BDD: " + err.Error())
	}

	err = conn.Ping()
	if err != nil {
		panic("Impossible de ping la BDD: " + err.Error())
	}

	fmt.Println("Connecté à la base de données MySQL")
	return conn
}
