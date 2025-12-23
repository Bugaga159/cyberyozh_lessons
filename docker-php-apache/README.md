# Docker‑контейнер с Apache + PHP 7.4

### Сборка образа
```bash
docker build -t cyberyozh .
```

### Запуск контейнера на порту 8000
```bash
docker run -d --name cyberyozh_container -p 8000:80 cyberyozh
```

### Откройте браузер и перейдите по адресу:
```
http://localhost:8000
```
### Проверка работы контейнера
```
docker ps
```

### Остановка и удаление образа
```
docker stop cyberyozh_container
docker rm cyberyozh_container
docker rmi cyberyozh
```