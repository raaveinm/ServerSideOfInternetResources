<?php
$num = isset($_GET['num']) ? intval($_GET['num']) : 0;

$shape = $num & 0b111;
$color = ($num >> 3) & 0b1111;
$size  = ($num >> 7) & 0b11111;

$colors = [
    /*0*/ "red",       /*1*/ "green",     /*2*/ "blue",      /*3*/ "yellow",
    /*4*/ "purple",    /*5*/ "orange",    /*6*/ "black",     /*7*/ "grey",
    /*8*/ "teal",      /*9*/ "crimson",   /*10*/ "indigo",   /*11*/ "olive",
    /*12*/ "darkcyan", /*13*/ "sienna",    /*14*/ "orchid",   /*15*/ "darkslategray"
];

$finalSize = max(20, $size * 8 + 20);
header("Content-Type: image/svg+xml");

echo '<svg width="300" height="300" viewBox="0 0 300 300" xmlns="http://www.w3.org/2000/svg">';
$fillColor = $colors[$color] ?? 'black';

switch ($shape) {
    case 0: // Прямоугольник
        echo "<rect x='".(150 - $finalSize/2)."' y='".(150 - $finalSize/2)."' width='$finalSize' height='$finalSize' fill='$fillColor' />";
        break;

    case 1: // Круг
        echo "<circle cx='150' cy='150' r='".($finalSize / 2)."' fill='$fillColor' />";
        break;

    case 2: // Эллипс
        echo "<ellipse cx='150' cy='150' rx='".($finalSize / 2)."' ry='".($finalSize / 3)."' fill='$fillColor' />";
        break;

    case 3: // Трапеция
        $p1 = 150 - $finalSize/2;
        $p2 = 150 + $finalSize/2;
        echo "<polygon points='$p1,130 $p2,130 $p2,170 $p1,170' fill='$fillColor' />";
        break;

    case 4: // Пятиконечная звезда (НОВАЯ)
        $r_outer = $finalSize / 2;
        $r_inner = $r_outer * 0.4;
        $points = "";
        for ($i = 0; $i < 10; $i++) {
            $r = ($i % 2 == 0) ? $r_outer : $r_inner;
            $angle = $i * M_PI / 5 - M_PI / 2;
            $x = 150 + $r * cos($angle);
            $y = 150 + $r * sin($angle);
            $points .= "$x,$y ";
        }
        echo "<polygon points='$points' fill='$fillColor' />";
        break;

    case 5: // Равносторонний треугольник
        $h = $finalSize * sqrt(3) / 2;
        $x1 = 150;                  $y1 = 150 - $h / 2;
        $x2 = 150 - $finalSize / 2; $y2 = 150 + $h / 2;
        $x3 = 150 + $finalSize / 2; $y3 = 150 + $h / 2;
        echo "<polygon points='$x1,$y1 $x2,$y2 $x3,$y3' fill='$fillColor' />";
        break;

    case 6:
        $x1 = 150;
        $y1 = 150 - $finalSize / 2;
        $x2 = 150 + $finalSize / 2;
        $y2 = 150;
        $x3 = 150;
        $y3 = 150 + $finalSize / 2;
        $x4 = 150 - $finalSize / 2; $y4 = 150;
        echo "<polygon points='$x1,$y1 $x2,$y2 $x3,$y3 $x4,$y4' fill='$fillColor' />";
        break;

    default:
        echo "<rect x='100' y='100' width='100' height='100' fill='grey' />";
        echo "<text x='105' y='155' fill='white'>Unknown</text>";
        break;
}

echo '</svg>';