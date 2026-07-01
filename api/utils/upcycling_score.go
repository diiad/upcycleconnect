package utils

// Formule : score = coef_categorie × valeur_etat + constante_categorie
//
//
// Catégories : electronique, mobilier, vetements, jardinage, autre
// États      : bon, moyen, mauvais

type categorieParams struct {
	Coef      float64
	Constante int
}

var scoreParams = map[string]categorieParams{
	"electronique": {Coef: 4.0, Constante: 30},
	"mobilier":     {Coef: 2.5, Constante: 25},
	"vetements":    {Coef: 2.0, Constante: 15},
	"jardinage":    {Coef: 1.5, Constante: 8},
	"autre":        {Coef: 1.0, Constante: 5},
}

var valeurEtat = map[string]int{
	"bon":    3,
	"moyen":  2,
	"mauvais": 1,
}

// CalcUpcyclingScore retourne le score d'upcycling pour un objet donné
func CalcUpcyclingScore(categorie, etat string) int {
	params, ok := scoreParams[categorie]
	if !ok {
		params = scoreParams["autre"]
	}

	etatVal, ok := valeurEtat[etat]
	if !ok {
		etatVal = 1 // si inconnu -> on prend le min
	}

	score := int(params.Coef*float64(etatVal)) + params.Constante
	return score
}
