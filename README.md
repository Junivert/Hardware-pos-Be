GitHub Repo Links:

Front-end: https://github.com/Junivert/Hardware-pos-Fe.git
Back-end: https://github.com/rjbelleza/triple-e-pos-be.git


Front-end Technologies:

- React + Typescript
- Tailwind CSS
- Vite


Back-end Technologies:

- Laravel 12


Step-by-Step Process:

(Front-end execution):

1. Open the terminal and run "npm install" to install dependencies.
2. Create a .env file at the root directory, copy the codes inside .env.example and paste in the .env file you created.
4. Inside .env, enter the backend URL in VITE_API_BASE_URL= (eg. VITE_API_BASE_URL=http://localhost:8000).
5. Run "npm run dev" to start the application's server.
6. Access "localhost:5173" in the browser to navigate on the application.


(Back-end execution):

1. Open the terminal and run "composer install" to install dependencies.
2. Run "cp .env.example .env" or "copy .env.example .env" to generate a .env file.
3. Run "php artisan key:generate".
4. Inside .env file, enter the database credentials.

Example:
	DB_CONNECTION=mysql
	DB_HOST=127.0.0.1
	DB_PORT=3306
	DB_DATABASE=Hardware_pos
	DB_USERNAME=root
	DB_PASSWORD=


5. Inside .env file, setup user authentication to enable session-based auth.

Example:
	SESSION_DRIVER=database
	SESSION_LIFETIME=120
	SESSION_ENCRYPT=false
	SESSION_PATH=/
	SESSION_DOMAIN=localhost
	SESSION_SAME_SITE=lax 
	SANCTUM_STATEFUL_DOMAINS=localhost:5173

6. Run "php artisan migrate" to create database (make sure database server is running).
7. Run "php artisan db:seed" to populate the database.
8. Run "php artisan serve" to start the application server.
