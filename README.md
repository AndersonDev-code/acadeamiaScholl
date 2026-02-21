# Procedure d'installation du projet dans vos machine

##  Installation locale pour l'équipe

Suivez ces étapes dans l'ordre pour faire fonctionner le projet sur votre machine :

### 1. Récupérer le projet
Telecharger Xampp 
Ouvrez un terminal dans votre dossier `htdocs` et lancez :
```bash
git clone [https://github.com/AndersonDev-code/acadeamiaScholl.git](https://github.com/AndersonDev-code/acadeamiaScholl.git)
cd acadeamiaScholl

 Installez les bibliothèques PHP nécessaires en tanpant sur le cmd
composer install

creez votre fichier de configuration locale en tapant sur le cmd
copy .env.example .env

Générez la clé de sécurité :
php artisan key:generate

1. Ouvrez votre **XAMPP Control Panel** et démarrez MySQL.
2. Allez sur [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
3. Créez une nouvelle base de données nommée : `academia_school_db`.
4. Ouvrez le fichier `.env` dans VS Code et modifiez ces lignes :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=academia_school_db
DB_USERNAME=root
DB_PASSWORD=

NB: comme c'est moi qui cree les migrations( table des base de donnee) la seule chose que vous aurez a faire sera de taper dans le terminal de vs code php artisan migrate

Récupérer	git pull	Avant de commencer le travail.
Enregistrer	git commit	Dès qu'une petite tâche est finie.
Envoyer	git push	Dès qu'on veut partager son travail.
Migrer	php artisan migrate	Juste après un pull s'il y a de nouvelles tables.