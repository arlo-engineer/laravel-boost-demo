up:
	cd demo-with-boost && docker compose up -d
	cd demo-without-boost && docker compose up -d

down:
	cd demo-with-boost && docker compose down
	cd demo-without-boost && docker compose down