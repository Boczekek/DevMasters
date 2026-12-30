@echo off
setlocal
cd /d "%~dp0"
if not exist dane-lokalne.tex goto brak
if not exist oswiadczenie-si.pdf goto brak
call :sklad || exit /b 1
biber main || exit /b 1
call :sklad || exit /b 1
call :sklad || exit /b 1
echo Sprawdz main.pdf, numeracje, zrodla i podpis na ostatniej stronie.
exit /b 0
:sklad
xelatex -halt-on-error -interaction=nonstopmode -jobname=main "\def\WersjaKoncowa{1}\input{main.tex}"
exit /b %errorlevel%
:brak
echo Brak dane-lokalne.tex lub oswiadczenie-si.pdf. Szczegoly w README.md.
exit /b 1
