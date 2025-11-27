# Local setup
**Requirements**
- PHP 7.4
- MySQL 8
- Node 16

```bash
cp .env.example .env
# Update .env

composer install
php artisan key:generate
php artisan storage:link
```


# Local setup macOS
This setup used on Apple M1, if you have some issue with platform, commit locally "platform: linux/arm64/v8" part into the docker-compose-mac.yml
<h3> 1. Homebrew install </h3>  
Run these two commands in your terminal to add Homebrew to your PATH:  
https://brew.sh/  
<code>(echo; echo 'eval "$(/opt/homebrew/bin/brew shellenv)"') >> /Users/js_develit/.zprofile</code>   
<code> eval "$(/opt/homebrew/bin/brew shellenv)"</code>


<h3>2. Install wget</h3>

<code> brew install wget</code> 


<h3>3. PHP install </h3> 

https://formulae.brew.sh/formula/php

<code> brew tap shivammathur/php</code>  </br>
<code> brew install shivammathur/php/php@7.4</code> </br>
<code> brew link php@7.4</code> 

Use brew unlink php command if you already have higher php version on your computer

<h3> 4. Install composer </h3>
<code>brew install composer</code>


<h3>5. Gitlab</h3>
Login to your gitlab account, add ssh keys and clone repository

<code>git clone git@gitlab2.develit.se:cot/cot-portal.git</code>

<code> cd /cot-portal</code>  
cp .env.mac.example .env
# Update .env

<h3>6. Local config</h3>

Open terminal and execute id command, get your value "uid=501(js_develit)" and update data into the .env file:


USERID=501  
USERNAME=js_develit  
USERGROUPID=501  
USERGROUPNAME=js_develit  

<h3>7.  Install composer</h3>

<code>composer install</code>


<h3>8. Run container</h3>


<code>docker-compose -f docker-compose-mac.yml up -d --build</code>


<h3>9. Download and Import database to your local mysql host</h3>
Source: 
https://develitab.sharepoint.com/:f:/s/cot/EgHTuAsyJNNEuIGSodpBW5QBPjrvQpsx_WW6pgjDHsVbrA?e=7uCaEJ


To import db execute:  
<code>docker-compose -f docker-compose-mac.yml exec -T cotportal-mysql mysql -ppassword cotportal < cot_portal.sql</code>



<h3>10. Run console command for data synchronization
</h3>

```bash
docker-compose run --rm app php artisan crm:sync-customer  
docker-compose run --rm app php artisan crm:sync-discounts  
docker-compose run --rm app php artisan bel:sync-categories  
docker-compose run --rm app php artisan bel:sync-inventory-parameters  
docker-compose run --rm app php artisan bel:sync-products  
docker-compose run --rm app php artisan bel:sync-relation-products  
docker-compose run --rm app php artisan sync:add_customer_and_object_info_by_orders  
docker-compose run --rm app php artisan sync:cleaned_info  
docker-compose run --rm app php artisan sync:monitoring_orders_stats  
docker-compose run --rm app php artisan sync:order_from_date_and_not_delivered  
docker-compose run --rm app php artisan sync:seller_stats  
docker-compose run --rm app php artisan sync:sellers  
docker-compose run --rm app php artisan sync:unit_info  
docker-compose run --rm app php artisan sync:update_delivered_orders_stats
```


http://localhost:8018/ - admin panel  - credentials "COT Developers" - bitwarden collection  
http://localhost:8019/ - phpmyadmin (creds into .env)


Root user: root
Root password: password

## Architectural concepts

Every entity must have a separated package called module that are put in `Modules` folder.

**Every module, class, interface should be called in the singular with `Upper Camel Case`.
For example: `Customer`, `User`, `OrderStatistic`.**

**Every method and variable should be called in the singular with `lower Camel Case`.
For example: `customerId`, `userReset`, `getOderStatistic`.**

**Every constant should be called in the singular with `Screaming Snake Case`.
For example: `CUSTOMER_TYPE`, `ORDER_STATUS`.**

**General entities should be called with `Base...` prefix, like `BaseController`, `BaseRepository` etc.**

## Code structure

Every request should be handled with the followed way:
```
    Controller -> Service -> Model
```

**Controller**

- Web Controller should be extended from `Controller`.

**Service**

- All business logic should be located inside the services methods
- If the entity has some specific business logic it should be separated into service class.

**Module**

- `Module` **MUST NOT** contain ant logic. The logic functions should be moved into `Helper`, `Repository`
  or `Service` entities.
- `Module` should match only one entity

## Accepted code conventions

**Annotations**

- Don't use except annotations for params and return types if they have already declared with PHP types.
- Always use annotations for declaring variables in `view` files and in any place where type is undefined.

## Code style

Laravel follows the PSR-2 coding standard and the PSR-4 autoload standard.<br>
https://github.com/php-fig/fig-standards/blob/master/accepted/PSR-2-coding-style-guide.md

- `View` files should be named with kebab case. E.g. `test-view-name-file.php`.
- Nullable types are required to code as `type|null`, **NOT** `?type`
- Call the variables in DI as a class name. E.g. `TestProviderService $testProviderService`
- Never put functions inside the `if` clause - move them into variables
- Place an empty line before every `if` clause
- Place an empty line before every `return` clause
- Place a space after `!` operator. E.g. `if (! empty($var))`
 
