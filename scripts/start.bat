@echo off
chcp 65001 >nul
setlocal enabledelayedexpansion

REM ===============================================
REM Script de Démarrage BiblioTech - Windows (ASCII)
REM ===============================================

echo.
echo ----------------------------------------------
echo   Démarrage de BiblioTech Laravel
echo ----------------------------------------------
echo.

REM Vérifier si PHP est installé
where php >nul 2>&1
if errorlevel 1 (
    echo [ERREUR] PHP n'est pas installé ou pas dans le PATH
    echo [INFO] Veuillez installer XAMPP, WAMP ou PHP
    pause
    exit /b 1
)

REM Vérifier si on est dans un projet Laravel
if not exist "artisan" (
    echo [ERREUR] Console Artisan non trouvée
    echo [INFO] Assurez-vous d'être dans le répertoire du projet Laravel
    pause
    exit /b 1
)

REM Vérifier si .env existe
if not exist ".env" (
    echo [ATTENTION] Fichier .env manquant, création depuis .env.example...
    if exist ".env.example" (
        copy ".env.example" ".env" >nul
        echo [OK] Fichier .env créé
    ) else (
        echo [ERREUR] Fichier .env.example manquant
        pause
        exit /b 1
    )
)

REM Vérifier si APP_KEY est configurée
findstr /C:"APP_KEY=base64:" .env >nul 2>&1
if errorlevel 1 (
    echo [INFO] Génération de la clé d'application...
    php artisan key:generate
    if errorlevel 1 (
        echo [ERREUR] Erreur lors de la génération de la clé
        pause
        exit /b 1
    )
    echo [OK] Clé d'application générée
)

REM Vérifier les dépendances Composer
if not exist "vendor" (
    echo [INFO] Installation des dépendances PHP...
    where composer >nul 2>&1
    if errorlevel 1 (
        echo [ERREUR] Composer n'est pas installé
        echo [INFO] Téléchargez Composer depuis getcomposer.org
        pause
        exit /b 1
    )
    composer install --no-dev --optimize-autoloader
    if errorlevel 1 (
        echo [ERREUR] Erreur lors de l'installation des dépendances
        pause
        exit /b 1
    )
    echo [OK] Dépendances PHP installées
)

REM Nettoyer le cache Laravel
echo [INFO] Nettoyage du cache Laravel...
php artisan config:clear >nul 2>&1
php artisan cache:clear >nul 2>&1
php artisan view:clear >nul 2>&1

REM Vérifier la base de données
echo [INFO] Vérification de la base de données...
php artisan migrate:status >nul 2>&1
if errorlevel 1 (
    echo [ATTENTION] Base de données non configurée ou inaccessible
    echo [INFO] Vous devrez configurer la base de données dans .env
) else (
    echo [OK] Base de données accessible
)

REM Créer le lien symbolique pour le storage
if not exist "public\storage" (
    echo [INFO] Création du lien symbolique storage...
    php artisan storage:link >nul 2>&1
    if not errorlevel 1 (
        echo [OK] Lien storage créé
    )
)

REM Vérifier si le port 8000 est libre
netstat -an | findstr ":8000" >nul 2>&1
if not errorlevel 1 (
    echo [ATTENTION] Le port 8000 est déjà utilisé
    echo [INFO] L'application sera démarrée sur un autre port
    set PORT_OPTION=
) else (
    set PORT_OPTION=--port=8000
)

echo.
echo [OK] Démarrage du serveur Laravel...
echo [INFO] L'application sera accessible dans votre navigateur

echo [INFO] Appuyez sur Ctrl+C pour arrêter le serveur
echo.

REM Démarrer le serveur de développement
php artisan serve %PORT_OPTION%

echo.
echo [INFO] Serveur arrêté
pause