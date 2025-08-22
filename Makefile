init:
	cd demo-with-boost && composer install
	cd demo-without-boost && composer install
	@make up

up:
	cd demo-with-boost && docker compose up -d
	cd demo-without-boost && docker compose up -d

down:
	cd demo-with-boost && docker compose down
	cd demo-without-boost && docker compose down