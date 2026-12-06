@echo off
title Demarrage de FiscalTrack
color 0B

echo.
echo ==========================================
echo          BIENVENUE SUR FISCALTRACK
echo ==========================================
echo.
echo Verification des fichiers...

:: Chemin du projet FiscalTrack
set "PROJECT=C:\xampp2\htdocs\projettia\FiscalTrack"

:: Chemin de PHP dans XAMPP2
set "PHP=C:\xampp2\php\php.exe"

:: Adresse locale de FiscalTrack
set "URL=http://127.0.0.1:8000"

:: Verifier que le dossier du projet existe
if not exist "%PROJECT%\artisan" (
    echo ERREUR : Projet Laravel introuvable !
    echo Verifie le chemin du projet.
    pause
    exit /b 1
)

:: Verifier que PHP existe
if not exist "%PHP%" (
    echo ERREUR : PHP introuvable dans XAMPP2 !
    pause
    exit /b 1
)

echo.
echo Projet trouve !
echo Demarrage du serveur Laravel...
echo.

:: Lancer le serveur Laravel
start "FiscalTrack - Serveur Laravel" /D "%PROJECT%" "%PHP%" artisan serve --host=127.0.0.1 --port=8000

:: Attendre le demarrage du serveur
timeout /t 5 /nobreak >nul

echo Ouverture de FiscalTrack dans Microsoft Edge...
echo.

:: Ouvrir FiscalTrack dans Edge
start "" msedge "%URL%"

echo FiscalTrack est en cours de demarrage.
echo.
exit