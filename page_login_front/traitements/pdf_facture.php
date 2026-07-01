<?php
/**
 * Générateur de facture PDF
 *
 * Usage : pdf_facture.php?id=<id_facture>
 */

session_start();
require_once __DIR__ . '/../back/Http.php';


if (empty($_SESSION['id_user']) || empty($_SESSION['token'])) {
    header('Location: ../index.php?erreur=session');
    exit;
}

$token  = $_SESSION['token'];
$userId = $_SESSION['id_user'];


$idFacture = trim($_GET['id'] ?? '');
if ($idFacture === '') {
    header('Location: ../factures.php');
    exit;
}


$rFacture = Http::get("http://localhost:8080/factures/{$idFacture}", [], $token);
if (($rFacture['status'] ?? 0) !== 200 || empty($rFacture['data'])) {
    header('Location: ../factures.php?erreur=facture_introuvable');
    exit;
}
$facture = $rFacture['data'];


$rUser = Http::get("http://localhost:8080/users/{$userId}", [], $token);
$user  = $rUser['data'] ?? [];


$commission    = null;   // null = pas de commission (abonnement)
$idTransaction = $facture['id_transaction'] ?? null;
if ($idTransaction) {
    $rTrans    = Http::get("http://localhost:8080/transactions/{$idTransaction}", [], $token);
    $commission = (float)($rTrans['data']['commission'] ?? 0);
}


$numero    = strtoupper(substr($facture['id_facture'] ?? '?', 0, 8));
$libelle   = $facture['libelle'] ?? 'Facture';
$montantTTC = (float)($facture['montant_ttc'] ?? 0);
$montantHT  = round($montantTTC / 1.20, 2);   // TVA 20 %
$tva        = round($montantTTC - $montantHT, 2);

$ts       = strtotime($facture['date_emission'] ?? '');
$dateFmt  = $ts ? date('d/m/Y', $ts) : date('d/m/Y');
$isAbo    = !empty($facture['id_abonnement']);

$nomClient    = trim(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? ''));
$emailClient  = $user['email'] ?? '—';
$villeClient  = $user['ville'] ?? '';

// Couleurs :
//   Vert principal : RGB(46, 125, 50)
//   Vert clair     : RGB(232, 245, 233)
//   Texte sombre   : RGB(51, 51, 51)
$VERT   = [46, 125, 50];
$LEGR   = [232, 245, 233];
$BLANC  = [255, 255, 255];
$GRIS   = [102, 102, 102];
$NOIR   = [51, 51, 51];
$BLEUF  = [121, 134, 203];

//Création du PDF
require_once __DIR__ . '/../vendor/autoload.php';

$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetMargins(20, 20, 20);
$pdf->SetAutoPageBreak(true, 20);

// HEADER :
$pdf->SetFillColor(...$VERT);
$pdf->Rect(0, 0, 210, 38, 'F');

// texte UpcycleConnect
$pdf->SetTextColor(...$BLANC);
$pdf->SetFont('Arial', 'B', 22);
$pdf->SetXY(20, 10);
$pdf->Cell(0, 10, 'UpcycleConnect', 0, 0, 'L');

// texte FACTURE
$pdf->SetFont('Arial', 'B', 28);
$pdf->SetXY(0, 8);
$pdf->Cell(190, 12, 'FACTURE', 0, 1, 'R');

// text sous logo
$pdf->SetY(44);   // Passer sous le bandeau

$pdf->SetTextColor(...$NOIR);

// Infos de la facture
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetFillColor(...$LEGR);
$pdf->SetXY(20, 48);
$pdf->Cell(80, 7, 'DETAILS DE LA FACTURE', 0, 1, 'L', true);

$pdf->SetFont('Arial', '', 9);
$rowY = $pdf->GetY();

$lignesFacture = [
    ['Numero',  '#' . $numero],
    ['Date',    $dateFmt],
    ['Type',    $isAbo ? 'Abonnement' : 'Achat objet'],
    ['Statut',  'Payee'],
];

foreach ($lignesFacture as [$cle, $val]) {
    $pdf->SetXY(20, $rowY);
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->Cell(30, 6, $cle . ' :', 0, 0, 'L');
    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(50, 6, $val, 0, 1, 'L');
    $rowY = $pdf->GetY();
}

// Infos client
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetXY(115, 48);
$pdf->Cell(75, 7, 'CLIENT', 0, 1, 'L', true);

$lignesClient = [
    ['Nom',   $nomClient ?: '—'],
    ['Email', $emailClient],
];
if ($villeClient) {
    $lignesClient[] = ['Ville', $villeClient];
}

$rowY2 = 55;
foreach ($lignesClient as [$cle, $val]) {
    $pdf->SetXY(115, $rowY2);
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->Cell(20, 6, $cle . ' :', 0, 0, 'L');
    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(55, 6, $val, 0, 1, 'L');
    $rowY2 = $pdf->GetY();
}

// CORPS DE LA FACTURE
$pdf->SetY(max($rowY, $rowY2) + 10);


$pdf->SetFillColor(...$VERT);
$pdf->SetTextColor(...$BLANC);
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(90, 8, 'DESIGNATION', 1, 0, 'C', true);
$pdf->Cell(30, 8, 'MONTANT HT', 1, 0, 'C', true);
$pdf->Cell(25, 8, 'TVA (20%)', 1, 0, 'C', true);
$pdf->Cell(30, 8, 'MONTANT TTC', 1, 1, 'C', true);

// Ligne de prestation
$pdf->SetFillColor(...$BLANC);
$pdf->SetTextColor(...$NOIR);
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(90, 8, $libelle, 1, 0, 'L');
$pdf->Cell(30, 8, number_format($montantHT, 2, ',', ' ') . ' EUR', 1, 0, 'C');
$pdf->Cell(25, 8, number_format($tva, 2, ',', ' ') . ' EUR', 1, 0, 'C');
$pdf->Cell(30, 8, number_format($montantTTC, 2, ',', ' ') . ' EUR', 1, 1, 'C');


//BLOC TOTALE
$pdf->SetY($pdf->GetY() + 6);

// Lignes récapitulatives alignées à droite
$recaps = [
    ['Total HT',   number_format($montantHT, 2, ',', ' ') . ' EUR'],
    ['TVA (20 %)', number_format($tva,        2, ',', ' ') . ' EUR'],
];
if ($commission !== null && $commission > 0) {
    $recaps[] = ['Commission plateforme', number_format($commission, 2, ',', ' ') . ' EUR'];
}
foreach ($recaps as [$label, $val]) {
    $pdf->SetX(110);
    $pdf->SetFont('Arial', '', 9);
    $pdf->SetTextColor(...$GRIS);
    $pdf->Cell(35, 6, $label, 0, 0, 'L');
    $pdf->SetTextColor(...$NOIR);
    $pdf->Cell(30, 6, $val, 0, 1, 'R');
}

// Total TTC — en grand, sur fond vert clair
$pdf->SetX(110);
$pdf->SetFillColor(...$LEGR);
$pdf->SetFont('Arial', 'B', 11);
$pdf->SetTextColor(...$VERT);
$pdf->Cell(65, 9, 'TOTAL TTC   ' . number_format($montantTTC, 2, ',', ' ') . ' EUR', 0, 1, 'R', true);

// ┌─────────────────────────────────────────────────────────────────────────┐
$pdf->SetY($pdf->GetY() + 14);
$pdf->SetDrawColor(...$VERT);
$pdf->Line(20, $pdf->GetY(), 190, $pdf->GetY());   // ligne de séparation
$pdf->SetY($pdf->GetY() + 4);

$pdf->SetFont('Arial', 'B', 8);
$pdf->SetTextColor(...$VERT);
$pdf->Cell(0, 5, 'Mentions legales', 0, 1, 'L');

$pdf->SetFont('Arial', '', 7.5);
$pdf->SetTextColor(...$GRIS);
$pdf->MultiCell(0, 4,
    "UpcycleConnect | Plateforme communautaire de upcycling et de recyclage.\n",
    0, 'L'
);

// ── 8. Envoi du PDF au navigateur
$filename = 'facture_' . $numero . '_' . date('Ymd') . '.pdf';
$pdf->Output('I', $filename);   // 'D' pour telechargement direct, 'I' pour affichage dans navigateur
exit;
