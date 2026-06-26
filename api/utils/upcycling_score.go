package utils

// UpcyclingScore calcule un score d'impact écologique pour un objet déposé.
//
// Formule : score = coef_categorie × valeur_etat + constante_categorie
//
// coef_categorie — pondère l'état de l'objet selon son potentiel de réutilisation
// constante_categorie — score de base attribué à la catégorie indépendamment de l'état
//
// Catégories reconnues : electronique, mobilier, vetements, jardinage, autre
// États reconnus       : bon, moyen, mauvais

type categorieParams struct {
	Coef      float64
	Constante int
}

// scoreParams définit le coef et la constante par catégorie.
// Les valeurs reflètent l'impact écologique estimé de chaque catégorie :
//   - electronique : coef élevé (déchets dangereux évités), constante haute
//   - mobilier     : coef moyen, constante haute (volume important sauvé)
//   - vetements    : coef moyen, constante modérée
//   - jardinage    : coef faible, constante faible (impact limité)
//   - autre        : valeurs par défaut
var scoreParams = map[string]categorieParams{
	"electronique": {Coef: 4.0, Constante: 30},
	"mobilier":     {Coef: 2.5, Constante: 25},
	"vetements":    {Coef: 2.0, Constante: 15},
	"jardinage":    {Coef: 1.5, Constante: 8},
	"autre":        {Coef: 1.0, Constante: 5},
}

// valeurEtat mappe l'état de l'objet sur un entier utilisé dans le calcul.
var valeurEtat = map[string]int{
	"bon":    3,
	"moyen":  2,
	"mauvais": 1,
}

// CalcUpcyclingScore retourne le score d'upcycling pour un objet donné.
//
// Paramètres :
//   - categorie : catégorie de l'objet (ex. "electronique", "mobilier"...)
//   - etat      : état de l'objet ("bon", "moyen", "mauvais")
//
// Retourne le score calculé (>= 0).
func CalcUpcyclingScore(categorie, etat string) int {
	params, ok := scoreParams[categorie]
	if !ok {
		params = scoreParams["autre"]
	}

	etatVal, ok := valeurEtat[etat]
	if !ok {
		etatVal = 1 // etat inconnu → on prend le minimum
	}

	score := int(params.Coef*float64(etatVal)) + params.Constante
	return score
}
