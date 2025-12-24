# Запуск PHP 8.3 + Nginx через Docker Compose

## Что будет запущено
- **nginx_web** – контейнер с Nginx, прослушивает порт 8080 на хосте.  
- **php_container** – контейнер с PHP‑FPM 8.3.  

Оба контейнера используют общий том `./php`, поэтому `index.php` виден и Nginx, и PHP‑FPM.

## Шаги

1. **Склонировать/скопировать проект**  
```bash
git clone https://github.com/Bugaga159/cyberyozh_lessons.git
cd php-nginx-compose
```

2. **Запустить сервисы**
```bash
docker compose up -d
```
или 
```bash
docker-compose up -d
```

3. **Проверить работу**

```
http://localhost:8080
```

4. **Остановить и удалить контейнеры**
```bash
docker compose down
```