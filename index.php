<?php

// Zadanie 1.1 – Utworzenie tablicy
$dane_bazowe = [7, 3, 1, 6, 9, 5, 4, 10, 2, 2];

// Zadanie 2.1 – Odczyt komórki
function odczytaj_komorke($tablica, $numer_komorki) {
	return $tablica[$numer_komorki];
}

// Zadanie 2.2 – Modyfikacja komórki
function zmien_komorke($tablica, $numer_komorki, $nowa_wartosc) {
	$tablica[$numer_komorki] = $nowa_wartosc;
	return $tablica; // zwracamy zmodyfikowaną tablicę
}

// Odczyt 5. komórki (index 4)
echo "Zawartość 5. komórki: " . odczytaj_komorke($dane_bazowe, 4) . "<br><br>";

// Modyfikacja 7. komórki (index 6)
$dane_bazowe = zmien_komorke($dane_bazowe, 6, 12);

// Zadanie 3.1 – Kopiowanie tablicy
function skopiuj_tablice($zrodlo) {
	$kopia = [];
	for ($i = 0; $i < count($zrodlo); $i++) {
		$kopia[$i] = $zrodlo[$i];
	}
	return $kopia;
}

$tablica_kopia = skopiuj_tablice($dane_bazowe);

// Zadanie 3.2 – Sumowanie indeksów
function sumuj_indeksy($tablica_a, $tablica_b) {
	$wynik = [];
	for ($i = 0; $i < count($tablica_a); $i++) {
		$wynik[$i] = $tablica_a[$i] + $tablica_b[$i];
	}
	return $wynik;
}

$tablica_sum = sumuj_indeksy($dane_bazowe, $tablica_kopia);

// Zadanie 3.3 – Odwracanie kolejności
function odwroc_kolejnosc_i_przepisz($zrodlo) {
	$wynik = [];
	$n = count($zrodlo);
	for ($i = 0; $i < $n; $i++) {
		$wynik[$i] = $zrodlo[$n - 1 - $i];
	}
	return $wynik;
}

$tablica_kopia = odwroc_kolejnosc_i_przepisz($dane_bazowe);

// Zadanie 4.1 – Średnia
function oblicz_srednia($tablica) {
	return array_sum($tablica) / count($tablica);
}

echo "Średnia wartości tablicy dane_bazowe (po modyfikacji): " . oblicz_srednia($dane_bazowe) . "<br><br>";

// Zadanie 4.2 – Maksimum
function znajdz_maksimum($tablica) {
	return max($tablica);
}

echo "Największa wartość w tablica_sum: " . znajdz_maksimum($tablica_sum) . "<br><br>";

// Krok 1: Inicjalizacja i odczyt
$tab1 = [7, 3, 1, 6, 9, 5, 4, 10, 2, 2];
echo "5. komórka tab1: " . $tab1[4] . "<br><br>";

// Krok 2: Modyfikacja
$tab1[6] = 12;

// Krok 3: Kopiowanie
$tab2 = [];
for ($i = 0; $i < count($tab1); $i++) {
	$tab2[$i] = $tab1[$i];
}

// Krok 4: Sumowanie
$tab3 = [];
for ($i = 0; $i < count($tab1); $i++) {
	$tab3[$i] = $tab1[$i] + $tab2[$i];
}

// Krok 5: Odwrócenie kolejności
$tab2 = [];
$n = count($tab1);
for ($i = 0; $i < $n; $i++) {
	$tab2[$i] = $tab1[$n - 1 - $i];
}

?>
