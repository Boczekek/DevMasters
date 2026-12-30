# DevMasters – praca inżynierska

## Dotychczasowy sposób kompilacji w Docker Desktop

Rozpakuj cały katalog. Uruchom Docker Desktop z kontenerami Linux i kliknij dwukrotnie `start_w_Dockert.bat`. Skrypt montuje katalog z plikiem `main.tex` i wykonuje w obrazie `texlive/texlive` polecenie

```sh
latexmk -pdf -interaction=nonstopmode -file-line-error main.tex
```

Wynik znajdziesz obok skryptu jako `main.pdf`. Te same źródła działają z lokalnym pdfLaTeX, latexmk i Biber. Podgląd używa kroju zgodnego z Times. Przy zmianie silnika najlepiej zacząć w świeżo rozpakowanym folderze.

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
