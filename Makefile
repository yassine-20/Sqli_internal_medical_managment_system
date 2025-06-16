SYMFONY_VERSION=7.0.*
SDIR=source

start:
	docker-compose up -d --no-recreate --remove-orphans

stop:
	docker container stop $$(docker container ps -qa)

build:
	docker-compose build --force-rm

enter:
	docker-compose exec server bash

ps:
	docker-compose ps

init: stop start
	docker-compose exec server composer self-update
	rm -Rf $(SDIR)
	mkdir $(SDIR)
	docker-compose exec server composer create-project symfony/skeleton:$(SYMFONY_VERSION) .
	docker-compose exec server composer require webapp

install: install-packages install-database

install-packages:
	docker-compose exec server composer install

import-ldap:
	@docker exec -i internal_medical_managment_system-openldap-1 sh -c "ldapadd -c -x -D 'cn=admin,dc=ldaplocal,dc=com' -w admin_pass -f /var/container/config/roles.ldif" || true
	@docker exec -i internal_medical_managment_system-openldap-1 sh -c "ldapadd -c -x -D 'cn=admin,dc=ldaplocal,dc=com' -w admin_pass -f /var/container/config/users.ldif" || true



update-schema: 
	docker-compose exec server php bin/console doctrine:schema:update --force

load-fixtures:
	docker-compose exec server php bin/console doctrine:fixtures:load

install-database: update-schema load-fixtures