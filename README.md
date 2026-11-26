# Название проекта

Просмотр статусов объектов на схеме, в виде точек с заданным цветом, соответствующим статусу.


## 🛠 Технологии
*   Laravel 13
*   PHP 8.x
*   MySQL 8


## 🚀 Установка и запуск
1. Клонируйте репозиторий:
    git clone https://github.com/mihailstr/security-system-monitor.git
2. Установите зависимости:
	composer install
3. Скопируйте файл конфигурации и настройте его:
	cp .env.example .env
	php artisan key:generate
4. Выполните миграции:
	php artisan migrate

## 📸 Скриншоты
![Страница мониторинга](screenshots/screenshot1.jpg)
![Страница настроек](screenshots/screenshot2.jpg)
![Главная страница](screenshots/screenshot3.jpg)