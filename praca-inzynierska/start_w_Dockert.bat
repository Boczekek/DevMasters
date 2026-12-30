@echo off
setlocal
cd /d "%~dp0" || exit /b 1
if not exist "main.tex" (
  echo Brak main.tex. Rozpakuj caly katalog dokumentacji.
  goto problem
)
docker info >nul 2>&1
if errorlevel 1 (
  echo Uruchom Docker Desktop w trybie kontenerow Linux i sprobuj ponownie.
  goto problem
)
echo Kompilacja DevMasters w TeX Live ^(pdfLaTeX i Biber^)...
docker run --rm -v "%CD%:/workdir" -w /workdir texlive/texlive latexmk -pdf -interaction=nonstopmode -file-line-error main.tex
if errorlevel 1 goto problem
if not exist "main.pdf" goto problem
echo Gotowe: "%CD%\main.pdf"
pause
exit /b 0
:problem
echo Kompilacja nie powiodla sie. Sprawdz komunikaty powyzej i plik main.log.
pause
exit /b 1
