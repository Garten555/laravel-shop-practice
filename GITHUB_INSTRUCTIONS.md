# 🚀 Инструкция по загрузке проекта на GitHub

## Шаг 1: Создайте репозиторий на GitHub

1. Перейдите на [GitHub](https://github.com/)
2. Нажмите кнопку **"+"** в правом верхнем углу → **"New repository"**
3. Заполните форму:
   - **Repository name:** `laravel-shop-practice`
   - **Description:** "Учебный проект интернет-магазина на Laravel с пошаговой разработкой"
   - **Visibility:** Public (или Private, на ваш выбор)
   - ❌ **НЕ УСТАНАВЛИВАЙТЕ** флажки "Add a README file", "Add .gitignore", "Choose a license"
4. Нажмите **"Create repository"**

---

## Шаг 2: Подключите локальный репозиторий к GitHub

Скопируйте URL вашего нового репозитория (он будет выглядеть как `https://github.com/ваш-username/laravel-shop-practice.git`)

Откройте терминал в папке проекта `c:\ospanel\domains\laravel-shop-practice` и выполните:

```bash
# Добавьте удаленный репозиторий
git remote add origin https://github.com/ваш-username/laravel-shop-practice.git

# Проверьте, что remote добавлен
git remote -v

# Переименуйте ветку в main (если используется master)
git branch -M main

# Отправьте код на GitHub
git push -u origin main
```

---

## Шаг 3: Проверьте результат

Откройте ваш репозиторий на GitHub. Вы должны увидеть:
- ✅ Все файлы проекта
- ✅ Коммит "Practice 1: Start project and display data through controller"
- ✅ README.md с описанием проекта

---

## 📝 Для следующих практических работ

После выполнения каждой следующей практики:

```bash
# Добавить все изменения
git add .

# Создать коммит
git commit -m "Practice 2: Migrations and database work"

# Отправить на GitHub
git push origin main
```

---

## 🔐 Если требуется авторизация

### Вариант 1: HTTPS с Personal Access Token

1. Перейдите в **Settings** → **Developer settings** → **Personal access tokens** → **Tokens (classic)**
2. Нажмите **"Generate new token (classic)"**
3. Выберите срок действия и разрешения (минимум: `repo`)
4. Скопируйте токен
5. При запросе пароля вставьте токен вместо пароля

### Вариант 2: SSH

```bash
# Сгенерируйте SSH ключ
ssh-keygen -t ed25519 -C "your_email@example.com"

# Скопируйте публичный ключ
cat ~/.ssh/id_ed25519.pub

# Добавьте его в GitHub: Settings → SSH and GPG keys → New SSH key

# Измените remote на SSH
git remote set-url origin git@github.com:ваш-username/laravel-shop-practice.git
```

---

## 📊 Проверка статуса

```bash
# Посмотреть статус репозитория
git status

# Посмотреть историю коммитов
git log --oneline

# Посмотреть удаленные репозитории
git remote -v
```

---

## 🎯 Следующие шаги

После загрузки на GitHub:
1. ✅ **Практика 1** - завершена и залита
2. 📋 **Практика 2** - создание БД и миграций (следующая задача)
3. 🔄 **Практика 3** - CRUD операции
4. 🔐 **Практика 4** - аутентификация и роли

Каждая практика = отдельный коммит!

---

## 💡 Полезные команды Git

```bash
# Отменить последний коммит (если ошиблись)
git reset --soft HEAD~1

# Посмотреть изменения
git diff

# Удалить файл из индекса
git reset HEAD имя_файла

# Посмотреть содержимое коммита
git show

# Создать новую ветку
git checkout -b feature/новая-фича
```

---

**Готово! Ваш проект теперь на GitHub! 🎉**

