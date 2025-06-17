# SETUP the project locally
## Important commands

to install the project :

1. run `make start`
2. run `make install`

to enter to a container (e.g. php) :

```
    make enter service=<the service name>
    
    e.g. $ make enter service=openldap
```

to start the containers :

```
    make start
```

to stop all containers :

```
    make stop
```

to build the containers run the command :

```
    make build
```

to list all running containers run the following command :

```
    make ps
```


load migrations :

```
    make migrations
```

## Other commands

install project dependencies :

```
    make install-packages
```

import users using LDAP commands :

```
    make import-ldap
```

delete all users from LDAP local container: 

```
    make clean-ldap
```

install database :

```
    make install-database
```

migrations:

```
    make migrations
```

drop the database : 
```
    make drop-database
``` 

create the database

```
    make create-database:
```

load the fixtures to the database :

```
make load-fixtures
```