# Магазин обуви

Веб-приложение на HTML, CSS, PHP и MySQL.

## Возможности

- Регистрация покупателя
- Авторизация
- Две роли: администратор и покупатель
- Просмотр товаров
- Корзина и подтверждение заказа
- Вывод поздравления и состава заказа
- Отправка текста заказа на email покупателя через `mail()`
- Админ-панель: добавление и удаление товаров

## Запуск через MAMP

1. Скопируйте папку `shoe_shop` в:

```text
/Applications/MAMP/htdocs/
```

2. Запустите MAMP и нажмите `Start Servers`.

3. Откройте phpMyAdmin:

```text
http://localhost:8888/phpMyAdmin/
```

4. Импортируйте файл `database.sql`.

5. Откройте сайт:

```text
http://localhost:8888/shoe_shop/
```

## Данные администратора

```text
Email: admin@example.com
Пароль: admin123
```

## Важно про email

На локальном MAMP функция `mail()` часто не отправляет письма без дополнительной настройки SMTP. В коде вызов `mail()` есть, но для реальной отправки на локальном компьютере может потребоваться настройка почты.

## Загрузка в GitHub через консоль

```bash
cd /Applications/MAMP/htdocs/shoe_shop
git init
git add .
git commit -m "Initial shoe shop project"
git branch -M main
git remote add origin https://github.com/USERNAME/shoe_shop.git
git push -u origin main
```

Замените `USERNAME` на свой логин GitHub.
