SYMFONY_VERSION=7.0.*
SDIR=source

COMPOSE      = docker compose   
LDAP_SERVICE = openldap        
ALL_SERVICES = openldap php phpmyadmin database nginx_webserver  
LDAP_CONTAINER = internal_medical_managment_system-openldap-1
LDAP_BIND_DN   = "cn=admin,dc=ldaplocal,dc=com"
LDAP_PASS      = admin_pass
LDIF_DIR       = var/container/config
BASE_DN        = dc=ldaplocal,dc=com

.PHONY: import-ldap ensure-containers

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

# install: install-packages install-database

install-packages:
	docker-compose exec server composer install

import-ldap:
	@echo "Loading roles.ldif ..."
	@docker exec -i $(LDAP_CONTAINER) \ldapadd -c -x -D $(LDAP_BIND_DN) -w $(LDAP_PASS) \-f $(LDIF_DIR)/roles.ldif
	@echo "Done successfully"
	@echo "Loading users.ldif ..."
	@docker exec -i $(LDAP_CONTAINER) \ldapadd -c -x -D $(LDAP_BIND_DN) -w $(LDAP_PASS) \-f $(LDIF_DIR)/users.ldif
	@echo "Done successfully"
	


clean-ldap: 
	@echo "Purging existing roles ..."
	@docker exec -i $(LDAP_CONTAINER) \ldapdelete -c -x -D $(LDAP_BIND_DN) -w $(LDAP_PASS) \-r "ou=groups,dc=ldaplocal,dc=com" || true
	@echo "Done successfully"
	@echo "Purging existing users ..."
	@docker exec -i $(LDAP_CONTAINER) \ldapdelete -c -x -D $(LDAP_BIND_DN) -w $(LDAP_PASS) \-r "ou=users,dc=ldaplocal,dc=com" || true
	@echo "Done successfully"
	

install: 
	composer install 
	$(MAKE) ensure-containers
	$(MAKE) clean-ldap
	$(MAKE) import-ldap


update-schema: 
	docker-compose exec server php bin/console doctrine:schema:update --force

load-fixtures:
	docker-compose exec server php bin/console doctrine:fixtures:load

install-database: update-schema load-fixtures

ensure-containers:
	@echo "Ensuring Docker containers are running ..."
	$(COMPOSE) up -d $(ALL_SERVICES)
	@echo "Waiting for OpenLDAP to be healthy ..."
	@until docker exec -i $(LDAP_CONTAINER) ldapwhoami -x -D "$(LDAP_BIND_DN)" -w $(LDAP_PASS) > /dev/null 2>&1; do \
	  echo "waiting for LDAP ..."; \
	  sleep 2; \
	done
