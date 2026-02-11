# Blachy zadanie rekturacyjne

## Użyte technologie: Laravel, Livewire, Filament, sqlite

## Uruchomienie

1. Sklonuj repozytorium.
2. Stwórz plik .env (skopiuj z .env.example)
3. `composer install`
4. `./vendor/bin/sail up -d`
5. `./vendor/bin/sail artisan key:generate`
6. `./vendor/bin/sail artisan migrate:fresh --seed`
7. `./vendor/bin/sail npm install && ./vendor/bin/sail npm run build`
8. `../vendor/bin/sail artisan filament:install --no-interaction`
9. Uruchom w przeglądarce http://127.0.0.1:8090/

## Dane dostępowe

1. Admin user `admin@fachjob.pl` hasło: `password`
2. Zwykły user `jk@test.pl` hasło: `password`
