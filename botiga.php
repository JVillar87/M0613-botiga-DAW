<?php
/*
 * Nom: Yuki Villar
 * Grup: DAW
 * Data: 24/11/2026
 */

// ---- DADES DE PARTIDA ----
$nomBotiga = "DAW Shop";
$ivaPercentatge = 21;
$pressupost = 60.0;
$alias = null;
$metodeEnviament = "express"; // estandard | express | recollida

$client = [
    "nom" => "Marta Puig",
    "email" => "marta@example.com",
    "ciutat" => "Sabadell",
    "registrat" => true,
    "vip" => true
];


// Els preus arriben com a TEXT
$productes = [
    ["nom" => "Teclat mecànic",      "categoria" => "perifèrics",  "preu" => "49.90",  "estoc" => 12],
    ["nom" => "Ratolí sense fil",    "categoria" => "perifèrics",  "preu" => "19.95",  "estoc" => 0],
    ["nom" => "Monitor 24 polzades", "categoria" => "pantalles",   "preu" => "129.00", "estoc" => 5],
    ["nom" => "Cable HDMI",          "categoria" => "cables",      "preu" => "7.50",   "estoc" => 40],
    ["nom" => "Webcam HD",           "categoria" => "perifèrics",  "preu" => "34.99",  "estoc" => 3],
    ["nom" => "Alfombreta",          "categoria" => "complements", "preu" => "9.90",   "estoc" => 25]
];

// "codi" = posició del producte dins de $productes. La quantitat també arriba com a TEXT.
$comanda = [
    ["codi" => 0, "quantitat" => "2"],
    ["codi" => 3, "quantitat" => "3"],
    ["codi" => 4, "quantitat" => "1"],
    ["codi" => 1, "quantitat" => "1"]
];

// --- APARTAT 7: Bucles i funcions ---
//  Calcula l'IVA d'un import i el retorna arrodonit a dos decimals.
function calculaIVA($base, $percentatge) {
    $importIVA = $base * $percentatge / 100;
    //base és un paràmetre local. Fora la funció no és pot accedir.
    return round($importIVA, 2);
}

//  Calcula la mitjana dels preus d'una llista.
function preuMig($llistaPreus) {
    $suma = 0;

    foreach ($llistaPreus as $preu) {
        $suma += $preu;
    }

    return $suma / count($llistaPreus);
}

//  Numera les línies consecutivament conservant el comptador.
function numeraLinia() {
    static $numero = 0;
    $numero++;

    return $numero;
}

// Mostra un avís amb el nom de la botiga.
function mostraAvis($text) {
    global $nomBotiga;

    echo "<p>[$nomBotiga] $text</p>";
}


// --- APARTAT 1: Capçalera i salutació ---
$nomMajuscules = strtoupper($nomBotiga);
$dataAvui = date("d/m/Y");
$hora = (int) date("H");

if ($hora < 12) {
    $salutacio = "Bon dia";
} elseif ($hora < 20) {
    $salutacio = "Bona tarda";
} else {
    $salutacio = "Bona nit";
}

// --- APARTAT 2: Fitxa de variables i tipus ---
// Preparem valor booleà, array i null abans de pintar la taula
$valorRegistrat = $client["registrat"] ? "Sí" : "No";
$valorComanda = "array de " . count($comanda) . " elements";
$valorAlias = ($alias === null) ? "sense valor" : $alias;

// Primera línia de la comanda (arriba com a string "2")
$quantitatPrimeraLinia = $comanda[0]["quantitat"];


// --- APARTAT 3: Dades del client ---
// Convertim els booleans a "Sí" o "No" perquè no es mostrin com a 1 o buit en HTML
$dadesClientLlista = [];
foreach ($client as $clau => $valor) {
    $valorFormatat = is_bool($valor) ? ($valor ? "Sí" : "No") : $valor;
    $dadesClientLlista[$clau] = $valorFormatat;
}
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>DAW Shop</title>
</head>
<body>
    <h2>Apartat 1: Capçalera i salutació</h2>
    <h1><?php echo $nomMajuscules; ?></h1>
    <p>Data d'avui: <?php echo $dataAvui; ?></p>
    <p><?php echo $salutacio . ", " . $client["nom"]; ?></p>

    <h2>Apartat 2: Fitxa de variables i tipus</h2>
    <table border="1">
    <tr>
        <th>Variable</th>
        <th>Valor</th>
        <th>Tipus</th>
    </tr>

    <tr>
        <td>$nomBotiga</td>
        <td><?php echo $nomBotiga; ?></td>
        <td><?php echo gettype($nomBotiga); ?></td>
    </tr>


    <tr>
        <td>$ivaPercentatge</td>
        <td><?php echo $ivaPercentatge; ?></td>
        <td><?php echo gettype($ivaPercentatge); ?></td>
    </tr>

    <tr>
        <td>$pressupost</td>
        <td><?php echo $pressupost; ?></td>
        <td><?php echo gettype($pressupost); ?></td>
    </tr>
      <tr>
        <td>$client["registrat"]</td>
        <td><?php echo $valorRegistrat; ?></td>
        <td><?php echo gettype($client["registrat"]); ?></td>
    </tr>

    <tr>
        <td>$comanda</td>
        <td><?php echo $valorComanda; ?></td>
        <td><?php echo gettype($comanda); ?></td>
    </tr>

    <tr>
        <td>$alias</td>
        <td><?php echo $valorAlias; ?></td>
        <td><?php echo gettype($alias); ?></td>
    </tr>
</table>
    <p><?php echo "Botiga: $nomBotiga"; ?></p>
    <p>Abans de convertir:
        <?php var_dump($quantitatPrimeraLinia === 2); ?>
    </p>
    <p><?php echo 'Botiga: $nomBotiga'; ?></p>
    <p>Després de convertir:
        <?php var_dump(intval($quantitatPrimeraLinia) === 2); ?>
    </p>

    <h2>Apartat 3: Dades del client</h2>
        <ul>
            <?php foreach ($dadesClientLlista as $clau => $valor): ?>
            <li><?php echo $clau . ": " . $valor; ?></li>
            <?php endforeach; ?>    
        </ul>
        
    <h2>Apartat 4: Catàleg</h2>
    <table border="1">
        <tr>
            <th>#</th>
            <th>Nom</th>
            <th>Categoria</th>
            <th>Preu (€)</th>
            <th>Estoc</th>
            <th>Disponibilitat</th>
            <th>Secció</th>
        </tr>

        <?php foreach ($productes as $index => $producte): ?>
            <?php
            $preuDecimal = floatval($producte["preu"]);
                switch ($producte["categoria"]) {
                    case "perifèrics":
                        $seccio = "A";
                        break;

                    case "pantalles":
                        $seccio = "B";
                        break;

                    case "cables":
                    case "complements":
                        $seccio = "C";
                        break;

                    default:
                        $seccio = "Sense assignar";
                }
            ?>

            <tr style="background-color: <?php echo (($index + 1) % 2 == 0) ? '#eeeeee' : 'white'; ?>">
                <td><?php echo $index + 1; ?></td>
                <td><?php echo $producte["nom"]; ?></td>
                <td><?php echo $producte["categoria"]; ?></td>
                <td><?php echo number_format($preuDecimal, 2); ?></td>
                <td><?php echo $producte["estoc"]; ?></td>
                <td><?php echo ($producte["estoc"] > 0) ? "Disponible" : "Esgotat"; ?></td>
                <td><?php echo $seccio; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
        <?php
        $categories = [];

        foreach ($productes as $producte) {
            if (!in_array($producte["categoria"], $categories)) {
                $categories[] = $producte["categoria"];
            }
        }

        sort($categories);
        ?>

    <h3>Categories del catàleg:</h3>
    <p>                   
    <?php echo implode(", ", $categories); ?>
    (Total: <?php echo count($categories); ?>)
    </p>

    <h3>TOP 3: Preus més alts</h3>
    <?php
    $preus = [];

    foreach ($productes as $producte) {
        $preus[] = floatval($producte["preu"]);
    }
    rsort($preus);
    ?>
    <ol>
        <?php for ($i = 0; $i < 3; $i++): ?>
            <li><?php echo number_format($preus[$i], 2); ?> €</li>
        <?php endfor; ?>
    </ol>
    <h3>Preu mitjà del catàleg</h3>
    <p><?php echo number_format(preuMig($preus), 2); ?> €</p>
    
<h2>Apartat 5: Resum de la comanda</h2>

<?php
    $subtotal = 0;
    $resumLinies = "";
    $avisos = [];
    $liniesAcceptades = 0;

    foreach ($comanda as $index => $linia) {

        // Busquem el producte a partir del codi
        $producte = $productes[$linia["codi"]];

        // Convertim la quantitat i el preu
        $quantitat = intval($linia["quantitat"]);
        $preu = floatval($producte["preu"]);

        // Número de línia
        $numeroLinia = numeraLinia();

        if ($quantitat > $producte["estoc"]) {

            // Rebutgem la línia
            $avis = "Línia $numeroLinia: " . $producte["nom"]
                  . " - sense estoc suficient (demanats $quantitat, disponibles "
                  . $producte["estoc"] . ")";

            array_push($avisos, $avis);

        } else {

            // Calculem l'import
            $import = $preu * $quantitat;

            // Acumulem el subtotal
            $subtotal += $import;

            // Comptem les línies acceptades
            $liniesAcceptades++;

            // Afegim la línia al resum
            $resumLinies .= "Línia $numeroLinia: "
                          . $producte["nom"]
                          . " x $quantitat = "
                          . number_format($import, 2)
                          . " €\n";
        }
    }
?>

<h3>Línies acceptades</h3>
<pre><?php echo $resumLinies; ?></pre>

<h3>Avisos</h3>
<?php foreach ($avisos as $avis): ?>
    <?php mostraAvis($avis); ?>
<?php endforeach; ?>

<p>Subtotal: <?php echo number_format($subtotal, 2); ?> €</p>
<p>Línies acceptades: <?php echo $liniesAcceptades; ?></p>
<p>Nombre d'avisos: <?php echo count($avisos); ?></p>

<h2>Apartat 6: Càlcul import final</h2>
<?php 
// 1. CALCULEM EL PERCENTATGE DE DESCOMPTE
$percentatgeDescompte = 0;

// Comprovem si el client està registrat
$missatgeRegistre = "";

if ($client["registrat"] === false) {

    $missatgeRegistre = "Cal registrar-se per tenir descompte";

} else {

    if ($subtotal >= 200) {
        $percentatgeDescompte = 15;

    } elseif ($subtotal >= 100) {
        $percentatgeDescompte = 10;

    } elseif ($subtotal >= 50) {
        $percentatgeDescompte = 5;

    } else {
        $percentatgeDescompte = 0;
    }

    // Descompte addicional per a clients vip
    if ($client["vip"]) {
        $percentatgeDescompte += 5;
    }
}

// Calculem l'import del descompte
$importDescompte = round($subtotal * $percentatgeDescompte / 100, 2);
// Calculem la base imposable
$baseImposable = $subtotal - $importDescompte;
// Calculem l'IVA 
$iva = calculaIVA($baseImposable, $ivaPercentatge);;

// Calculem les despeses d'enviament
$missatgeEnviament = "";
switch ($metodeEnviament) {

    case "estandard":
        $despesesEnviament = 4.95;
        break;

    case "express":
        $despesesEnviament = 9.95;
        break;

    case "recollida":
        $despesesEnviament = 0;
        break;

    default:
    $missatgeEnviament = "Mètode d'enviament no vàlid";
    $despesesEnviament = 0;
    
}


// Calculem el total final de la comanda
$total = $baseImposable + $iva + $despesesEnviament;
switch (date("N")) {

    case 1:
    case 2:
    case 3:
    case 4:
    case 5:
        $missatgeLliurament = "Enviament en 24-48 h laborables";
        break;

    case 6:
    case 7:
        $missatgeLliurament = "La comanda sortirà dilluns";
        break;
}

?>

<?php if ($missatgeRegistre !== ""): ?>
    <p><?php echo $missatgeRegistre; ?></p>
<?php endif; ?>

<h3>Resum de l'import final</h3>

<p>Subtotal: <?php echo number_format($subtotal, 2); ?> €</p>

<p>Percentatge de descompte:
    <?php echo $percentatgeDescompte; ?> %
</p>

<p>Import del descompte:
    <?php echo number_format($importDescompte, 2); ?> €
</p>

<p>Base imposable:
    <?php echo number_format($baseImposable, 2); ?> €
</p>

<p>IVA: <?php echo number_format($iva, 2); ?> €</p>

<p>Enviament:
    <?php echo number_format($despesesEnviament, 2); ?> €
</p>

<?php if ($missatgeEnviament !== ""): ?>
    <p><?php echo $missatgeEnviament; ?></p>
<?php endif; ?>

<p><strong>Total:
    <?php echo number_format($total, 2); ?> €
</strong></p>
<p><?php echo $missatgeLliurament; ?></p>

<p>Client vip:
    <?php echo ($client["vip"] === true) ? "Sí" : "No"; ?>
</p>

<h2>Apartat 7: Bucles i funcions</h2>
    <h3>Descomptes per volum</h3>

    <?php
    for ($unitats = 5; $unitats <= 25; $unitats += 5) {
        $descompte = $unitats / 5;

        echo "<p>A partir de $unitats unitats: $descompte % de descompte</p>";
    }
    ?>
    <h3>Compra de cables HDMI</h3>

    <?php
    $pressupostRestant = $pressupost;
    $preuCable = floatval($productes[3]["preu"]);
    $unitatsCable = 0;

    while ($pressupostRestant >= $preuCable) {
        $pressupostRestant -= $preuCable;
        $unitatsCable++;
    }
    ?>

    <p>Unitats de cable HDMI: 
        <?php echo $unitatsCable; ?></p>
    <p>Pressupost restant: 
        <?php echo number_format($pressupostRestant, 2); ?> €</p>

    
    <h3>Simulació de pagament</h3>

    <?php
    $intents = 0;

    do {
        $intents++;

        if ($intents < 3) {
            echo "<p>Intent de pagament $intents: error</p>";
        } else {
            echo "<p>Intent de pagament $intents: correcte</p>";
        }

    } while ($intents < 3);?>

    <p>Total d'intents: <?php echo $intents; ?></p>

</body>
</html>