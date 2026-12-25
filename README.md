# linkcom
 
Вебзастосунок на Laravel з Vue (на основі Laravel Vue starter kit). Перший власний модуль — промокоди (у розробці).
 
## Технології
 
- PHP 8.2+, Laravel 12
- Inertia 2, Vue 3, TypeScript, Ziggy
- Vite, Tailwind CSS
- SQLite за замовчуванням
- Тести: Pest
 
## Локальний запуск
 
```bash
composer install
npm ci
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
composer run dev
```
 
Тести: `./vendor/bin/pest`
 
## Модуль «Промокоди»
 
Таблиця `promocodes`:
 
| Поле | Опис |
|---|---|
| `code` | унікальний код |
| `comment` | коментар, необов’язковий |
| `expires_at` | термін дії; порожнє значення означає безстроковий |
 
Маршрути: `Route::resource('promocodes', ...)`, потрібна авторизація.
 
## Поточний стан і відомі проблеми
 
- [ ] Сторінка не відкривається: контролер викликає `Promocodes/Index`, а файл лежить у `pages/promocodes/`.
- [ ] Немає перевірки прав: список промокодів доступний кожному зареєстрованому користувачу.
- [ ] `verified` не діє, бо `MustVerifyEmail` у моделі `User` закоментований.
- [ ] У `PromocodeController` реалізовано лише `index()`.
- [ ] `StorePromocodeRequest` забороняє запит (`authorize()` повертає `false`), правил валідації немає.
- [ ] `PromocodePolicy` забороняє всі дії та не використовується в контролері.
- [ ] `Index.vue` — порожня заготовка.
- [ ] `PromocodeFactory` порожня, тестів для промокодів немає.
- [ ] CI запускається для гілок `main` і `develop`, а в репозиторії є `master`.
 
## Журнал змін
 
Нові записи додаються зверху: дата, що змінено, навіщо.
 
### 2026-12-25
 
- Додано README: опис проєкту, запуск, відомі проблеми та журнал змін. Код не змінювався.
 
