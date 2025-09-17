# Installation

1. `docker-compose up -d`
2. `docker exec -it symfony_meteo_app composer require twig`

# Installation Tailwind

1. `docker exec -it symfony_meteo_app composer require symfonycasts/tailwind-bundle`
2. `docker exec -it symfony_meteo_app php bin/console tailwind:init`
3. `docker exec -it symfony_meteo_app php bin/console tailwind:build`
4. Pour windows : `docker exec -it symfony_meteo_app composer update symfonycasts/tailwind-bundle`
5. `docker exec -it symfony_meteo_app composer require symfony/maker-bundle --dev`

6. Pour activer le mode watch : `docker exec -it symfony_meteo_app php bin/console tailwind:build --watch`

# Commandes utiles

- Création de controller : `docker exec -it symfony_meteo_app php bin/console make:controller NomDuController`
