deploy:
	php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
	php composer-setup.php
	php -r "unlink('composer-setup.php');"
	./composer.phar install
	chmod -R 777 var/cache/

.PHONY: deploy
