# Laravel + Tailwind CSS 4 с автообновлением

Этот проект настроен с Laravel и Tailwind CSS 4 с полной поддержкой автообновления в режиме разработки.

## 🚀 Быстрый старт

### Предварительные требования
- PHP 8.2+
- Composer
- Node.js 18+
- pnpm (рекомендуется) или npm

### Установка

1. **Клонируйте проект:**
   ```bash
   git clone <your-repo-url>
   cd actor-extract-app-new
   ```

2. **Установите PHP зависимости:**
   ```bash
   composer install
   ```

3. **Установите Node.js зависимости:**
   ```bash
   pnpm install
   # или
   npm install
   ```

4. **Настройте окружение:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Запустите миграции:**
   ```bash
   php artisan migrate
   ```

## 🔥 Запуск в режиме разработки

Для работы с автообновлением запустите **два терминала**:

### Терминал 1 - Vite (автообновление CSS/JS)
```bash
pnpm run dev
# или
npm run dev
```

### Терминал 2 - Laravel сервер
```bash
php artisan serve
```

Теперь откройте браузер:
- **Главная страница:** http://localhost:8000
- **Демо страница:** http://localhost:8000/demo

## ✨ Возможности

### Tailwind CSS 4
- ✅ Новейшие возможности CSS
- ✅ Улучшенная производительность
- ✅ Автоматическое сканирование файлов
- ✅ Поддержка темной темы

### Автообновление
- ✅ Горячая перезагрузка CSS
- ✅ Автообновление при изменении Blade шаблонов
- ✅ Мгновенное применение изменений
- ✅ Поддержка WebSocket для live reload

### Структура проекта
```
├── resources/
│   ├── css/
│   │   └── app.css          # Tailwind CSS 4 конфигурация
│   ├── js/
│   │   └── app.js           # JavaScript файлы
│   └── views/
│       ├── welcome.blade.php # Главная страница
│       └── demo.blade.php    # Демо страница
├── vite.config.js           # Конфигурация Vite
└── package.json             # Node.js зависимости
```

## 🎨 Демонстрация

Откройте `/demo` для интерактивной демонстрации:
- Выбор цветов фона
- Анимации Tailwind
- Живые примеры компонентов

## 🛠 Команды разработки

```bash
# Запуск Vite в режиме разработки
pnpm run dev

# Сборка для продакшена
pnpm run build

# Предварительный просмотр продакшен сборки
pnpm run preview

# Laravel команды
php artisan serve          # Запуск сервера
php artisan migrate        # Запуск миграций
php artisan make:controller # Создание контроллера
```

## 📝 Как протестировать автообновление

1. Откройте любой файл в `resources/views/`
2. Измените текст или стили
3. Сохраните файл (Cmd+S / Ctrl+S)
4. Страница обновится автоматически!

## 🔧 Конфигурация

### Vite (vite.config.js)
```javascript
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true, // Автообновление Blade шаблонов
        }),
        tailwindcss(), // Tailwind CSS 4
    ],
});
```

### Tailwind CSS 4 (resources/css/app.css)
```css
@import 'tailwindcss';

@source '../**/*.blade.php';
@source '../**/*.js';

@theme {
    --font-sans: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
}
```

## 🎯 Следующие шаги

1. **Создайте свои компоненты** в `resources/views/components/`
2. **Добавьте JavaScript** в `resources/js/`
3. **Настройте маршруты** в `routes/web.php`
4. **Создайте контроллеры** с `php artisan make:controller`

## 📚 Полезные ссылки

- [Laravel Documentation](https://laravel.com/docs)
- [Tailwind CSS 4 Documentation](https://tailwindcss.com/docs)
- [Vite Documentation](https://vitejs.dev/guide/)

## 🐛 Решение проблем

### Порт уже используется
```bash
# Измените порт в .env
APP_PORT=8001
```

### Vite не запускается
```bash
# Очистите кэш и переустановите зависимости
rm -rf node_modules
pnpm install
```

### Автообновление не работает
1. Убедитесь, что оба сервера запущены
2. Проверьте, что файлы сохраняются
3. Очистите кэш браузера (Cmd+Shift+R / Ctrl+Shift+R)

---

**Готово к разработке! 🎉**