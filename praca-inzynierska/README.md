# DevMasters – praca inżynierska

Aktualne źródła pracy znajdują się w tym katalogu. Skład jest niezależny od wcześniejszego szablonu. Użyj XeLaTeX i Biber z TeX Live lub MiKTeX. Na potrzeby ostatecznego składu zainstaluj Times New Roman. W razie braku tej czcionki podgląd korzysta z TeX Gyre Termes lub Liberation Serif.

Uruchom w katalogu zawierającym ten plik polecenie `latexmk -xelatex main.tex` lub wykonaj kolejno

```sh
xelatex main.tex
biber main
xelatex main.tex
xelatex main.tex
```

Jeśli pojawi się ostrzeżenie o zmianie odwołań, powtórz ostatnie polecenie. Wynik to `main.pdf`. Sprawdź spis treści, statystyki w abstrakcie oraz podziały stron po zmianie czcionki.

## Dane do kopii prywatnej

Bez dodatkowych plików kompiluje się wersja z pustymi polami i miejscem na oświadczenie. Aby wypełnić dane, utwórz lokalny plik `dane-lokalne.tex` z poniższymi poleceniami. Wpisz właściwe wartości wewnątrz drugiej pary nawiasów.

```tex
\renewcommand{\autorPracy}{Imię i nazwisko}
\renewcommand{\album}{Numer albumu}
\renewcommand{\urodzenie}{Rok urodzenia}
\renewcommand{\promotor}{Tytuł, imię i nazwisko}
\renewcommand{\podKierunkiem}{Tytuł, imię i nazwisko w dopełniaczu}
```

Własny jednostronicowy formularz zapisz jako `oswiadczenie-si.pdf`. Nie dodawaj danych osobowych, podpisu, protokołów ani skompilowanych dokumentów do repozytorium.

Rozdział piąty zawiera plan weryfikacji. Przed złożeniem pracy autor powinien samodzielnie opisać przeprowadzone próby i wnioski, sprawdzić odwołania oraz zaktualizować informację o wykorzystaniu SI.

## Skład zgodny z wytycznymi promotora

Na Windows uruchom w tym folderze `kompiluj-final.cmd`, gdy oba lokalne pliki są na miejscu. Wymaga poleceń xelatex i biber w PATH. Skrypt zatrzyma się, jeśli brakuje Times New Roman. Nie sprawdza poprawności danych, podpisu ani wyników testów. Sprawdź dziennik kompilacji i PDF przed złożeniem. Pusta strona 2 jest zamierzona. Pierwszy widoczny numer strony to 3 przy abstrakcie. Przy wydruku wybierz rzeczywisty rozmiar strony A4.
