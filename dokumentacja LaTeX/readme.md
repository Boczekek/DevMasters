# DevMasters – dokumentacja pracy inżynierskiej

## Użycie ze środowiskiem student-docs-latex-template-system_docker

1. Wykonaj kopię swojego lokalnego projektu. Zachowaj osobno dane autora i podpisany formularz.
2. Skopiuj **zawartość** katalogu `dokumentacja LaTeX` bezpośrednio do roboczej kopii [środowiska Docker](https://github.com/arturpelo/student-docs-latex-template-system_docker), obok dotychczasowego `main.tex`. Zastąp pliki o tych samych nazwach, w tym `main.tex`, i scal folder `rysunki`. Nie zagnieżdżaj folderu dokumentacji. Własny plik główny pracy definiuje polecenia używane przez rozdziały.
3. Uruchom Docker Desktop w trybie kontenerów Linux i kliknij dwukrotnie `start_w_Dockert.bat`. Po udanej kompilacji otwórz nowy `main.pdf` w tym samym katalogu. Przy pierwszym uruchomieniu może być potrzebne pobranie obrazu `texlive/texlive`.

Możesz też pracować bezpośrednio w tym katalogu. Zawiera komplet publicznych źródeł i skrypt startowy. Plik `licencja.txt` dotyczy pierwotnego wzorca uczelnianego. Przy korzystaniu ze wzorca przestrzegaj jego warunków.

## Kompilacja bez Dockera

W środowisku TeX Live z pdfLaTeX, latexmk i Biber wykonaj w tym folderze to samo polecenie co w kontenerze.

```sh
latexmk -pdf -interaction=nonstopmode -file-line-error main.tex
```

Podgląd używa kroju zgodnego z Times. Przy zmianie silnika najlepiej zacząć w świeżo rozpakowanym folderze.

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
